<?php

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('layouts.blog')]  class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $posts = Post::with(['author', 'category', 'tags'])
            ->published()
            ->latest('published_at')
            ->paginate(6);

        return view('components.blog.⚡post-index', [
            'posts' => $posts,
        ]);
    }
};
?>

<div class="max-w-7xl mx-auto px-6 py-12">

    <!-- Page Header -->
    <div class="text-center mb-14">
        <h1 class="text-4xl md:text-5xl font-bold text-zinc-900 dark:text-white">
            Blog
        </h1>
        <p class="mt-4 text-lg text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto">
            Discover insights, tutorials, and updates from our latest articles.
        </p>
    </div>

    <!-- Posts Grid -->
    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($posts as $post)
            <article
                class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 shadow-sm hover:shadow-xl transition-all duration-300">

                <!-- Thumbnail -->
                @if($post->thumbnail)
                    <a href="{{ route('blog.show', $post->slug) }}" class="overflow-hidden">
                        <img
                            src="{{ asset('storage/' . $post->thumbnail) }}"
                            alt="{{ $post->title }}"
                            class="w-full h-52 object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                    </a>
                @else
                    <!-- Placeholder if no image -->
                    <a href="{{ route('blog.show', $post->slug) }}"
                       class="flex items-center justify-center w-full h-52 bg-zinc-100 dark:bg-zinc-800 text-zinc-400">
                        <span class="text-sm">No Image</span>
                    </a>
                @endif

                <!-- Content -->
                <div class="p-6 flex flex-col flex-1">

                    <!-- Category -->
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-600 dark:text-blue-400">
                        {{ $post->category->name ?? 'Uncategorized' }}
                    </p>

                    <!-- Title -->
                    <h2 class="mt-2 text-xl font-semibold text-zinc-900 dark:text-white leading-snug">
                        <a href="{{ route('blog.show', $post->slug) }}"
                           class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            {{ $post->title }}
                        </a>
                    </h2>

                    <!-- Meta Information -->
                    <div class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
                        <span>By {{ $post->author->name ?? 'Unknown' }}</span>
                        <span class="mx-1">·</span>
                        <span>{{ optional($post->published_at)->format('M d, Y') }}</span>
                        <span class="mx-1">·</span>
                        <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} min read</span>
                    </div>

                    <!-- Excerpt -->
                    <p class="mt-4 text-zinc-600 dark:text-zinc-400 flex-1 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                    </p>

                    <!-- Tags -->
                    @if($post->tags->count())
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($post->tags->take(3) as $tag)
                                <span class="text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 px-2.5 py-1 rounded-full">
                                    {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <!-- Read More -->
                    <div class="mt-6">
                        <a href="{{ route('blog.show', $post->slug) }}"
                           class="inline-flex items-center text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                            Read More
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="ml-1 h-4 w-4 transition-transform duration-300 group-hover:translate-x-1"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full text-center py-16">
                <p class="text-lg text-zinc-500 dark:text-zinc-400">
                    No posts available.
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-16 flex justify-center">
        {{ $posts->links() }}
    </div>
</div>
