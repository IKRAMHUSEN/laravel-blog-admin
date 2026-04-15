<?php

use App\Models\Category;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    public Category $category;
    public $name = '';
    public $slug = '';

    public function mount(Category $category):void
    {
        $this->category = $category;
        $this->name = $category->name;
        $this->slug = $category->slug;
    }

    public function updatedName(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function updateCategory():void
    {
        $this->validate([
            'name' => 'required',
            'slug' => 'required|string|unique:categories,slug,' . $this->category->id,
        ]);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
        ];

        $this->category->update($data);
         Flux::toast(variant: 'success', text: 'Category updated successfully!');
        $this->redirect(route('admin.categories'), navigate: true);
    }
};
?>

<div class="grid grid-cols-2 gap-4">

    @if(session('message'))
    <div class="col-span-2 p-3 bg-green-100 text-green-800 rounded">
        {{ session('message') }}
    </div>
    @endif

    <flux:input
        label="Name"
        wire:model.live="name"
        placeholder="Enter Name" />

    <flux:input
        label="Slug"
        wire:model="slug"
        placeholder="auto-generated from name" />


    @if($errors->any())
    <div class="col-span-2 p-3 bg-red-50 text-red-700 rounded text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="col-span-2 flex gap-3">
        <flux:button wire:click="updateCategory">Update Category</flux:button>
        <a href="{{ route('admin.categories') }}"
            class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-50">
            Cancel
        </a>
    </div>

</div>
