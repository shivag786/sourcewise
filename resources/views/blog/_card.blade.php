{{-- One post in a grid. Pass: $post --}}
<article class="lift rv" style="background:#FFFFFF; border:1px solid #E7E3DA; border-radius:22px; overflow:hidden; display:flex; flex-direction:column">
    <a href="{{ route('blog.show', $post) }}" class="zoom" style="display:block; aspect-ratio:16/10; background:#0B1320">
        @if ($post->image_url)
            <img src="{{ $post->image_url }}" alt="{{ $post->alt ?: $post->title }}" loading="lazy" style="width:100%; height:100%; object-fit:cover; display:block">
        @endif
    </a>
    <div style="padding:26px 26px 28px; display:flex; flex-direction:column; flex:1">
        <div class="meta">
            @if ($post->category)<a class="cat" href="{{ route('blog.index', ['category' => $post->category]) }}">{{ $post->category }}</a>@endif
            <span>{{ $post->published_at->format('j M Y') }}</span><span aria-hidden="true">·</span><span>{{ $post->read_minutes }} min read</span>
        </div>
        <h3 class="font-display" style="font-size:22px; font-weight:700; line-height:1.25; letter-spacing:-0.02em; margin:14px 0 10px">
            <a href="{{ route('blog.show', $post) }}" style="color:#0B1320; text-decoration:none">{{ $post->title }}</a>
        </h3>
        <p style="margin:0 0 20px; color:#4A5466; line-height:1.65; font-size:15px">{{ \Illuminate\Support\Str::limit($post->excerpt, 160) }}</p>
        <a href="{{ route('blog.show', $post) }}" style="margin-top:auto; font-weight:600; font-size:14.5px; text-decoration:none; display:inline-flex; gap:8px; align-items:center">
            Read article <span class="arrow" aria-hidden="true">→</span><span class="sr">: {{ $post->title }}</span>
        </a>
    </div>
</article>
