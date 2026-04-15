<?php

use App\Models\Post;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

new class extends Component {

    public function deletePost(int $postId): void
    {
        $post = Post::findOrFail($postId);

        abort_if(auth()->id() !== $post->user_id, 403);

        if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->delete();

        Flux::toast(variant: 'success', text: 'Post deleted successfully!');
    }

    public function render()
    {
        return view('components.admin.posts.⚡post-list', [
            'posts' => Post::query()
                ->with(['category', 'tags', 'author'])
                ->latest()
                ->get(),
        ]);
    }
};
?>

<flux:table container:class="h-full">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Posts</h2>
        <flux:button
            variant="primary"
            href="{{ route('admin.posts.create') }}"
            color="green"
            icon="plus"
            wire:navigate>
            Create New Post
        </flux:button>
    </div>
    <flux:table.columns sticky class="bg-white dark:bg-zinc-900">
        <flux:table.column sticky class="bg-white dark:bg-zinc-900">ID</flux:table.column>
        <flux:table.column sticky class="bg-white dark:bg-zinc-900">Title</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Category</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Tags</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Status</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Author</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Published Date</flux:table.column>
        <flux:table.column class="bg-white dark:bg-zinc-900">Actions</flux:table.column>
    </flux:table.columns>

    <flux:table.rows>
        @foreach ($posts as $post)
        <flux:table.row :key="$post->id" wire:key="post-row-{{ $post->id }}">
            <flux:table.cell sticky class="bg-white dark:bg-zinc-900">{{ $post->id }}</flux:table.cell>
            <flux:table.cell sticky class="bg-white dark:bg-zinc-900">{{ $post->title }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">{{ $post->category->name }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">
                @foreach ($post->tags as $tag)
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">{{ $tag->name }}</span>
                @endforeach
            </flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">{{ $post->status }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">{{ $post->author->name }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">{{ $post->published_at ? $post->published_at->format('M d, Y') : 'N/A' }}</flux:table.cell>
            <flux:table.cell class="bg-white dark:bg-zinc-900">
                <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                @if(auth()->id() === $post->user_id)
                <button wire:click="deletePost({{ $post->id }})" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                @endif
            </flux:table.cell>
        </flux:table.row>
        @endforeach
    </flux:table.rows>
</flux:table>
