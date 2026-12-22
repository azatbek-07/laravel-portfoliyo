{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>Azatbek Ermalaev — Blog</title>
        <link>{{ route('blog.index') }}</link>
        <description>{{ __('meta.blog_description') }}</description>
        <language>{{ app()->getLocale() }}</language>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml" />
@foreach ($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ route('blog.show', $post) }}</link>
            <guid isPermaLink="true">{{ route('blog.show', $post) }}</guid>
            <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
            <description>{{ $post->summary }}</description>
        </item>
@endforeach
    </channel>
</rss>
