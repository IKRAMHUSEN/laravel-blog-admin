<?php

use App\Models\Tag;
use Flux\Flux;
use Livewire\Component;

new class extends Component
{

    public function render()
    {
        return view('components.admin.tags.⚡tag-list', [
            'tags' => Tag::latest()->get(),
        ]);
    }

    public function deleteTag(int $tagID): void
{
    try {
        $tag = Tag::findOrFail($tagID);

        // Optional: Pre-check to provide a friendly message before DB error
        if ($tag->posts()->exists()) {
            Flux::toast(
                variant: 'danger',
                text: 'This tag cannot be deleted because it is attached to one or more posts.'
            );
            return;
        }

        $tag->delete();

        // Success message
        Flux::toast(
            variant: 'success',
            text: 'Tag deleted successfully!'
        );

        // If using pagination, refresh the list
        $this->resetPage();

    } catch (QueryException $e) {
        // Handle foreign key constraint violation
        if ($e->getCode() === '23000') {
            Flux::toast(
                variant: 'danger',
                text: 'This tag cannot be deleted because it is attached to one or more posts.'
            );
        } else {
            Flux::toast(
                variant: 'danger',
                text: 'Something went wrong while deleting the tag.'
            );
        }
    } catch (\Exception $e) {
        // Handle any other unexpected errors
        Flux::toast(
            variant: 'danger',
            text: 'An unexpected error occurred.'
        );
    }
}
};
?>

<flux:table container:class="h-full">

    <!-- <flux:button variant="primary" href="{{ route('admin.tags.create') }}" color="green">Create New Tag</flux:button> -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Tags</h2>
        <flux:button
            variant="primary"
            href="{{ route('admin.tags.create') }}"
            color="green"
            icon="plus"
            wire:navigate>
            Create New Tag
        </flux:button>
    </div>
    <flux:table.columns sticky class="bg-white dark:bg-zinc-900">
        <flux:table.column sticky class="bg-white dark:bg-zinc-900">ID</flux:table.column>
        <flux:table.column sticky class="bg-white dark:bg-zinc-900">name</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">slug</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Actions</flux:table.column>
    </flux:table.columns>

    <flux:table.rows>
        @foreach ($tags as $tag)
        <flux:table.row :key="$tag->id" wire:key="tag-row-{{ $tag->id }}">
            <flux:table.cell sticky class="bg-white dark:bg-zinc-900">{{ $tag->id }}</flux:table.cell>
            <flux:table.cell sticky class="bg-white dark:bg-zinc-900">{{ $tag->name }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">{{ $tag->slug }}</flux:table.cell>

            <flux:table.cell class="bg-white dark:bg-zinc-900">
                <a href="{{ route('admin.tags.edit', $tag) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                <button wire:click="deleteTag({{ $tag->id }})" class="text-red-600 hover:text-red-900 ml-4">Delete</button>

            </flux:table.cell>
        </flux:table.row>
        @endforeach
    </flux:table.rows>
</flux:table>
