<?php

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts.blog')] class extends Component {

    public Post $post;

    public function mount(string $slug)
    {
        $this->post = Post::with(['author', 'category', 'tags'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();
    }

    public function render()
    {
        return view('components.blog.⚡post-show');
    }
};
?>

<div class="bg-white dark:bg-zinc-900">
    <!-- Hero Section -->
    <div class="max-w-4xl mx-auto px-6 pt-12 pb-6 text-center">
        <p class="text-sm text-blue-600 font-semibold uppercase tracking-wide">
            {{ $post->category->name ?? 'Uncategorized' }}
        </p>

        <h1 class="mt-3 text-4xl md:text-5xl font-bold text-zinc-900 dark:text-white leading-tight">
            {{ $post->title }}
        </h1>

        <p class="mt-4 text-zinc-500 dark:text-zinc-400">
            By <span class="font-medium">{{ $post->author->name ?? 'Unknown' }}</span>
            · {{ optional($post->published_at)->format('F d, Y') }}
        </p>

        <!-- Tags -->
        <div class="mt-4 flex flex-wrap justify-center gap-2">
            @foreach($post->tags as $tag)
                <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                    {{ $tag->name }}
                </span>
            @endforeach
        </div>
    </div>

    <!-- Featured Image -->
    @if($post->thumbnail)
        <div class="max-w-5xl mx-auto px-6">
            <img
                src="{{ asset('storage/' . $post->thumbnail) }}"
                alt="{{ $post->title }}"
                class="w-full rounded-2xl shadow-lg mb-10"
            >
        </div>
    @endif

    <!-- Article Content -->
    <article class="max-w-3xl mx-auto px-6 pb-16">
        <div class="prose prose-lg dark:prose-invert max-w-none">
            {!! $post->content !!}
        </div>
    </article>

    <!-- Author Box -->
    <div class="max-w-3xl mx-auto px-6 pb-16">
        <div class="flex items-center gap-4 p-6 bg-zinc-100 dark:bg-zinc-800 rounded-2xl">
            <div class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center text-white text-lg font-bold">
                {{ strtoupper(substr($post->author->name ?? 'U', 0, 1)) }}
            </div>
            <div>
                <h3 class="font-semibold text-zinc-900 dark:text-white">
                    {{ $post->author->name ?? 'Unknown Author' }}
                </h3>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Content creator and technical writer.
                </p>
            </div>
        </div>
    </div>

    <!-- Back to Blog -->
    <div class="text-center pb-20">
        <a href="{{ route('blog.index') }}"
           class="inline-flex items-center gap-2 text-blue-600 hover:underline font-medium">
            ← Back to Blog
        </a>
    </div>
</div>
