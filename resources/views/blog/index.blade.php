@extends('layouts.app')

@section('title', ($category ? $category . ' articles' : 'Blog') . ' | Sourcewise')
@section('description', 'Guides and insights on offshore staffing, hiring and running a remote team for UK businesses.')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
@if ($posts->currentPage() > 1 || $category)
    <link rel="canonical" href="{{ $posts->url($posts->currentPage()) }}">
@else
    <link rel="canonical" href="{{ route('blog.index') }}">
@endif
@endpush

@section('content')

{{-- ============ HERO ============ --}}
<section class="blog-hero">
    <div aria-hidden="true" style="position:absolute; right:-120px; top:-140px; width:460px; height:460px; border-radius:50%; border:70px solid rgba(242,113,28,0.14)"></div>
    <div class="in">
        <div class="eyebrow up">Sourcewise blog</div>
        <h1 class="up d1 h1 font-display" style="font-weight:800; font-size:68px; line-height:1.02; letter-spacing:-0.035em; margin:24px 0 18px; max-width:860px">
            @if ($category) {{ $category }} @else Insights for <em style="color:#F2711C">growing UK teams</em> @endif
        </h1>
        <p class="up d2" style="font-size:18px; line-height:1.65; color:#C9CFD9; margin:0; max-width:620px">
            Practical guides on offshore hiring, costs, compliance and managing a remote team, from the people who do it every day.
        </p>

        @if ($categories->isNotEmpty())
            <nav class="cats up d3" aria-label="Blog categories">
                <a href="{{ route('blog.index') }}" @class(['on' => ! $category])>All articles</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('blog.index', ['category' => $cat]) }}" @class(['on' => $category === $cat])>{{ $cat }}</a>
                @endforeach
            </nav>
        @endif
    </div>
</section>

{{-- ============ POSTS ============ --}}
<section class="pad-m" style="padding:96px 0 120px">
    <div style="max-width:1240px; margin:0 auto; padding:0 28px">

        @if (! $featured && $posts->isEmpty())
            <div style="text-align:center; padding:80px 24px; border:2px dashed #D9D4CA; border-radius:24px; background:#fff">
                <h2 class="font-display" style="font-size:30px; letter-spacing:-0.02em; margin:0 0 10px">No articles yet</h2>
                <p style="color:#4A5466; margin:0 0 26px">We're writing our first guides. Check back soon.</p>
                @if ($category)<a href="{{ route('blog.index') }}" style="font-weight:600">See all articles →</a>@endif
            </div>
        @endif

        @if ($featured)
            <article class="featured lift rv">
                <a href="{{ route('blog.show', $featured) }}" class="zoom">
                    @if ($featured->image_url)
                        <img src="{{ $featured->image_url }}" alt="{{ $featured->alt ?: $featured->title }}">
                    @endif
                </a>
                <div style="padding:clamp(28px, 4vw, 52px); display:flex; flex-direction:column; justify-content:center">
                    <div class="meta">
                        <span style="font-weight:700; color:#0B1320; letter-spacing:.14em; text-transform:uppercase; font-size:11.5px">Latest</span>
                        @if ($featured->category)<a class="cat" href="{{ route('blog.index', ['category' => $featured->category]) }}">{{ $featured->category }}</a>@endif
                        <span>{{ $featured->published_at->format('j M Y') }}</span><span aria-hidden="true">·</span><span>{{ $featured->read_minutes }} min read</span>
                    </div>
                    <h2 class="font-display" style="font-size:clamp(28px, 3vw, 40px); font-weight:800; line-height:1.1; letter-spacing:-0.03em; margin:18px 0 14px">
                        <a href="{{ route('blog.show', $featured) }}" style="color:#0B1320; text-decoration:none">{{ $featured->title }}</a>
                    </h2>
                    <p style="margin:0 0 28px; color:#4A5466; line-height:1.7; font-size:16.5px">{{ $featured->excerpt }}</p>
                    <div>
                        <a class="btn" href="{{ route('blog.show', $featured) }}" style="background:#F2711C; color:#0B1320; text-decoration:none; padding:15px 26px; border-radius:999px; font-weight:600; font-size:15px; display:inline-flex; align-items:center; gap:10px">
                            Read article <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        @if ($posts->isNotEmpty())
            <div class="blog-grid">
                @foreach ($posts as $post)
                    @include('blog._card', ['post' => $post])
                @endforeach
            </div>
        @endif

        @if ($posts->hasPages())
            <nav class="pager" aria-label="Pages">
                @if ($posts->onFirstPage())
                    <span class="off" aria-hidden="true">←</span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" rel="prev" aria-label="Previous page">←</a>
                @endif
                @foreach (range(1, $posts->lastPage()) as $page)
                    @if ($page === $posts->currentPage())
                        <span class="on" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $posts->url($page) }}">{{ $page }}</a>
                    @endif
                @endforeach
                @if ($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" rel="next" aria-label="Next page">→</a>
                @else
                    <span class="off" aria-hidden="true">→</span>
                @endif
            </nav>
        @endif
    </div>
</section>

@include('blog._cta')
@include('partials.footer')

@endsection
