<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Mail\PostPublished;
use App\Mail\PostPublishedMail;
use Carbon\Carbon;
use Flux\Flux;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

new class extends Component
{
    use WithFileUploads;

    public Post $post;

    public string $title        = '';
    public string $content      = '';
    public $thumbnail;
    public string $slug         = '';
    public string $published_at = '';
    public int    $category_id  = 0;
    public array  $tag_ids      = [];
    public string $status       = 'draft';
    public $categories;
    public $tags;

    public function mount(Post $post): void
    {
        $this->post         = $post;
        $this->title        = $post->title;
        $this->content      = $post->content;
        $this->slug         = $post->slug;
        $this->published_at = $post->published_at?->format('Y-m-d\TH:i') ?? '';
        $this->category_id  = $post->category_id;
        $this->tag_ids      = $post->tags->pluck('id')->toArray();
        $this->status       = $post->status;

        $this->categories   = Category::orderBy('name')->get();
        $this->tags         = Tag::orderBy('name')->get();
    }

    public function updatedTitle(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function updatePost(): void
    {
        $this->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'thumbnail'    => 'nullable|image|max:2048',
            'slug'         => 'required|string|unique:posts,slug,' . $this->post->id,
            'published_at' => 'required|date',
            'category_id'  => 'required|exists:categories,id',
            'tag_ids'      => 'array',
            'tag_ids.*'    => 'exists:tags,id',
            'status'       => 'required|in:draft,published',
        ]);

        $oldStatus = $this->post->status;
        $utcPublishedAt = Carbon::parse($this->published_at, 'Asia/Kolkata')->utc();

        $data = [
            'title'        => $this->title,
            'content'      => $this->content,
            'slug'         => $this->slug,
            'category_id'  => $this->category_id,
            'status'       => $this->status,
            'published_at' => $utcPublishedAt,
        ];

        if ($this->thumbnail) {
            if ($this->post->thumbnail) {
                Storage::disk('public')->delete($this->post->thumbnail);
            }
            $data['thumbnail'] = $this->thumbnail->store('thumbnails', 'public');
        }

        $this->post->update($data);
        $this->post->tags()->sync($this->tag_ids);


        if ($oldStatus !== 'published' && $this->post->status === 'published') {
            Mail::to($this->post->author->email)
                ->send(new PostPublishedMail($this->post));
        }

        Flux::toast(variant: 'success', text: 'Post updated successfully!');
        $this->redirect(route('admin.posts'), navigate: true);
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
            <flux:checkbox label="{{ $tag->name }}" wire:model="tag_ids" value="{{ $tag->id }}" />
            @endforeach
        </div>
    </flux:fieldset>

    <div>
        <label class="block text-sm font-medium mb-1">Published At</label>
        <input type="datetime-local" wire:model="published_at"
            class="w-full border rounded px-3 py-2">
        @error('published_at')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror

    </div>

    <div class="col-span-2">
        <label class="block text-sm font-medium mb-1">Thumbnail</label>

        @if($post->thumbnail && !$thumbnail)
        <img src="{{ Storage::url($post->thumbnail) }}"
            class="mb-2 h-24 rounded object-cover">
        <p class="text-xs text-gray-400 mb-2">Upload a new image to replace the current one.</p>
        @endif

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
        rows="8" />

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
        <flux:button wire:click="updatePost">Update Post</flux:button>
        <a href="{{ route('admin.posts') }}"
            class="px-4 py-2 border rounded text-gray-600 hover:bg-gray-50">
            Cancel
        </a>
    </div>

</div>
