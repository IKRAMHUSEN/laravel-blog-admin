<?php

use App\Models\Category;
use Flux\Flux;
use Illuminate\Database\QueryException;
use Livewire\Component;

new class extends Component
{

    public function render()
    {
        return view('components.admin.categories.⚡category-list', [
            'categories' => Category::latest()->get(),
        ]);
    }

    public function deleteCategory(int $categoryID): void
    {
        try {
            $category = Category::findOrFail($categoryID);

            // Pre-check: Prevent deletion if category has posts
            if ($category->posts()->exists()) {
                Flux::toast(
                    variant: 'danger',
                    text: 'This category cannot be deleted because it contains posts.'
                );
                return;
            }

            $category->delete();

            Flux::toast(
                variant: 'success',
                text: 'Category deleted successfully!'
            );

            if (method_exists($this, 'resetPage')) {
                $this->resetPage();
            }
        } catch (QueryException $e) {

            if ($e->getCode() === '23000') {
                Flux::toast(
                    variant: 'danger',
                    text: 'This category cannot be deleted because it contains posts.'
                );
            } else {
                Flux::toast(
                    variant: 'danger',
                    text: 'Something went wrong while deleting the category.'
                );
            }
        } catch (\Exception $e) {
            Flux::toast(
                variant: 'danger',
                text: 'An unexpected error occurred.'
            );
        }
    }
};
?>

<flux:table container:class="h-full">

    <!-- <flux:button variant="primary" href="{{ route('admin.categories.create') }}" color="green">Create New Category</flux:button> -->

   <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Categories</h2>
        <flux:button
            variant="primary"
            href="{{ route('admin.categories.create') }}"
            color="green"
            icon="plus"
            wire:navigate>
            Create New Category
        </flux:button>
    </div>
    <flux:table.columns sticky class="bg-white dark:bg-zinc-900">
        <flux:table.column sticky class="bg-white dark:bg-zinc-900">ID</flux:table.column>
        <flux:table.column sticky class="bg-white dark:bg-zinc-900">name</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">slug</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Actions</flux:table.column>
    </flux:table.columns>

    <flux:table.rows>
        @foreach ($categories as $category)
        <flux:table.row :key="$category->id" wire:key="category-row-{{ $category->id }}">
            <flux:table.cell sticky class="bg-white dark:bg-zinc-900">{{ $category->id }}</flux:table.cell>
            <flux:table.cell sticky class="bg-white dark:bg-zinc-900">{{ $category->name }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">{{ $category->slug }}</flux:table.cell>

            <flux:table.cell class="bg-white dark:bg-zinc-900">
                <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                <button wire:click="deleteCategory({{ $category->id }})" class="text-red-600 hover:text-red-900 ml-4">Delete</button>

            </flux:table.cell>
        </flux:table.row>
        @endforeach
    </flux:table.rows>
</flux:table>
