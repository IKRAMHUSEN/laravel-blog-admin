<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::livewire('/blog', 'blog.post-index')->name('blog.index');
Route::livewire('/blog/{slug}', 'blog.post-show')->name('blog.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::livewire('/admin/posts', 'admin.posts.post-list')->name('admin.posts');
        Route::livewire('/admin/posts/create', 'admin.posts.post-create')->name('admin.posts.create');
        Route::livewire('/admin/posts/{post}/edit', 'admin.posts.post-edit')->name('admin.posts.edit');

        Route::livewire('/admin/categories', 'admin.categories.category-list')->name('admin.categories');
        Route::livewire('/admin/categories/create', 'admin.categories.category-create')->name('admin.categories.create');
        Route::livewire('/admin/categories/{category}/edit', 'admin.categories.category-edit')->name('admin.categories.edit');

        Route::livewire('/admin/tags', 'admin.tags.tag-list')->name('admin.tags');
        Route::livewire('/admin/tags/create', 'admin.tags.tag-create')->name('admin.tags.create');
        Route::livewire('/admin/tags/{tag}/edit', 'admin.tags.tag-edit')->name('admin.tags.edit');
    });
});
require __DIR__ . '/settings.php';
