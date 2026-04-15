@component('mail::message')
# Hello {{ $post->author->name }}

Your post **{{ $post->title }}** has been successfully published.

@component('mail::button', ['url' => route('blog.show', $post->slug)])
View Post
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
