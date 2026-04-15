<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Mail\PostPublished;
use App\Mail\PostPublishedMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Flux\Flux;

new class extends Component
{
    use WithFileUploads;


    public string $title       = '';
    public string $content     = '';
    public $thumbnail;
    public string $slug        = '';
    public string $published_at = '';
    public int    $category_id  = 0;
    public array  $tag_ids      = [];
    public string $status      = 'draft';
    public $categories;
    public $tags;

    public function updatedTitle(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function createPost(): void
    {
        $this->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'thumbnail'    => 'required|image|max:2048',
            'slug'         => 'required|string|unique:posts,slug',
            'published_at' => 'required|date',
            'category_id'  => 'required|exists:categories,id',
            'tag_ids'      => 'array',
            'tag_ids.*'    => 'exists:tags,id',
            'status'       => 'required|in:draft,published',
        ]);

        $thumbnailPath = $this->thumbnail->store('thumbnails', 'public');

        $utcPublishedAt = Carbon::parse($this->published_at,'Asia/Kolkata')->utc();

        $post = Post::create([
            'title'        => $this->title,
            'content'      => $this->content,
            'thumbnail'    => $thumbnailPath,
            'slug'         => $this->slug,
            'category_id'  => $this->category_id,
            'status'       => $this->status,
            'published_at' => $utcPublishedAt,
            'user_id'      => auth()->id(),
        ]);

        $post->tags()->sync($this->tag_ids);

        if ($post->status === 'published') {
            Mail::to($post->author->email)
                ->send(new PostPublishedMail($post));
        }

        Flux::toast(variant: 'success', text: 'Post created successfully!');

        $this->redirect(route('admin.posts'), navigate: true);
    }

    public function mount()
    {
        $this->categories = Category::orderBy('name')->get();
        $this->tags       = Tag::orderBy('name')->get();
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
        label="Title"
        wire:model.live="title"
        placeholder="Enter post title" />

    <flux:input
        label="Slug"
        wire:model="slug"
        placeholder="auto-generated from title" />

    <flux:select label="Category" wire:model="category_id">
        <option value="">Select Category</option>
        @foreach ($categories as $category)
        <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </flux:select>

    <flux:select label="Status" wire:model="status">
        <option value="draft">Draft</option>
        <option value="published">Published</option>
    </flux:select>

    <flux:fieldset>
        <flux:legend>Tags</flux:legend>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-3">
            @foreach ($tags as $tag)
            <flux:checkbox
                wire:model="tag_ids"
                value="{{ $tag->id }}"
                label="{{ $tag->name }}" />
            @endforeach
        </div>
        @error('tag_ids')
        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </flux:fieldset>

    <div>
        <label class="block text-sm font-medium mb-1">Published At</label>
        <input wire:model="published_at" type="datetime-local" id="published_at_local"
            class="w-full border rounded px-3 py-2"
            value="{{ $published_at }}">
        @error('published_at')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="col-span-2">
        <label class="block text-sm font-medium mb-1">Thumbnail</label>
        <input type="file" wire:model="thumbnail" accept="image/*"
            class="w-full border rounded px-3 py-2">
        @if($thumbnail)
        <img src="{{ $thumbnail->temporaryUrl() }}"
            class="mt-2 h-24 rounded object-cover">
        @endif
        @error('thumbnail')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>


    <flux:textarea
        label="Content"
        wire:model="content"
        class="col-span-2"
        rows="8"
        placeholder="Write your post content..." />

    @if($errors->any())
    <div class="col-span-2 p-3 bg-red-50 text-red-700 rounded text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div wire:ignore>
        <textarea name="details" id=details class="form-control summernote" wire:model="details"></textarea>
        </div>

    <flux:button wire:click="createPost" class="col-span-2">
        Create Post
    </flux:button>

</div>
