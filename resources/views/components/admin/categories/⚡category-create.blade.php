<?php

use App\Models\Category;
use Flux\Flux;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    public $name;
    public $slug;


    public function updatedName(string $value): void
    {
        $this->slug = Str::slug($value);
    }


    public function createCategory(): void
    {
        $this->validate([
            'name' => 'required',
            'slug' => 'required|string|unique:categories,slug',
        ]);

        $category = Category::create([
            'name' => $this->name,
            'slug' => $this->slug,
        ]);
        Flux::toast(variant: 'success', text: 'Category created successfully!');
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

    <flux:button wire:click="createCategory" class="col-span-2">
        Create Category
    </flux:button>

</div>
