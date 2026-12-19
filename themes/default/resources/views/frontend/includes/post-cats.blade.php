@if (isset($blog->blog_category) && count($blog->blog_category))
    <div>
        @foreach ($blog->blog_category as $cat)
            <a class="ud-cat" href="{{ route('theme.default.blogByCategory', $cat->permalink) }}">{{ $cat->name }}</a>
        @endforeach
    </div>
@endif
