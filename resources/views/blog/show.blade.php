@extends('layouts.app')

@php
    $metaTitle = $blog->meta_title ?: $blog->title;
    $metaDesc = $blog->meta_description ?: \Illuminate\Support\Str::limit($blog->excerpt, 160);
    $url = route('blog.show', $blog);
@endphp

@section('title', $metaTitle . ' | Sourcewise')
@section('description', $metaDesc)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
<link rel="canonical" href="{{ $url }}">
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ $url }}">
@if ($blog->image_url)<meta property="og:image" content="{{ $blog->image_url }}">@endif
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $blog->title,
    'description' => $metaDesc,
    'image' => $blog->image_url,
    'datePublished' => $blog->published_at->toIso8601String(),
    'dateModified' => ($blog->updated_at ?? $blog->published_at)->toIso8601String(),
    'author' => ['@type' => $blog->author ? 'Person' : 'Organization', 'name' => $blog->author ?: 'Sourcewise'],
    'publisher' => ['@type' => 'Organization', 'name' => 'Sourcewise'],
    'mainEntityOfPage' => $url,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')

{{-- ============ HEADER ============ --}}
<section class="blog-hero">
    <div aria-hidden="true" style="position:absolute; right:-120px; top:-140px; width:460px; height:460px; border-radius:50%; border:70px solid rgba(242,113,28,0.14)"></div>
    <div class="in" style="max-width:920px; padding-bottom:{{ $blog->image_url ? '200px' : '90px' }}">
        <nav class="up" aria-label="Breadcrumb" style="font-size:14px; color:#A7B0BF; margin-bottom:26px">
            <a href="{{ route('home') }}" style="color:#A7B0BF; text-decoration:none">Home</a>
            <span aria-hidden="true" style="margin:0 8px">/</span>
            <a href="{{ route('blog.index') }}" style="color:#A7B0BF; text-decoration:none">Blog</a>
            @if ($blog->category)
                <span aria-hidden="true" style="margin:0 8px">/</span>
                <a href="{{ route('blog.index', ['category' => $blog->category]) }}" style="color:#F2711C; text-decoration:none">{{ $blog->category }}</a>
            @endif
        </nav>
        <h1 class="up d1 h1 font-display" style="font-weight:800; font-size:58px; line-height:1.06; letter-spacing:-0.035em; margin:0 0 22px">{{ $blog->title }}</h1>
        <p class="up d2" style="font-size:19px; line-height:1.65; color:#C9CFD9; margin:0 0 28px">{{ $blog->excerpt }}</p>
        <div class="meta up d3" style="font-size:14px">
            @if ($blog->author)<span style="color:#F6F3EC; font-weight:600">By {{ $blog->author }}</span><span aria-hidden="true">·</span>@endif
            <time datetime="{{ $blog->published_at->toDateString() }}">{{ $blog->published_at->format('j F Y') }}</time>
            <span aria-hidden="true">·</span><span>{{ $blog->read_minutes }} min read</span>
        </div>
    </div>
</section>

{{-- ============ ARTICLE ============ --}}
<article class="pad-m" style="padding:0 0 110px">
    <div style="max-width:1080px; margin:0 auto; padding:0 28px">
        @if ($blog->image_url)
            <div class="up d3" style="margin-top:-150px; position:relative; z-index:3; border-radius:26px; overflow:hidden; box-shadow:0 40px 80px -40px rgba(11,19,32,.55); aspect-ratio:16/8; background:#0B1320">
                <img src="{{ $blog->image_url }}" alt="{{ $blog->alt ?: $blog->title }}" style="width:100%; height:100%; object-fit:cover; display:block">
            </div>
        @endif

        <div style="max-width:740px; margin:72px auto 0">
            <div class="prose">{!! $blog->body_html !!}</div>

            <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:20px; margin-top:56px; padding-top:28px; border-top:1px solid #D9D4CA">
                <a href="{{ route('blog.index') }}" style="font-weight:600; text-decoration:none">← All articles</a>
                <div class="share" style="display:flex; align-items:center; gap:10px">
                    <span style="font-size:14px; color:#4A5466; margin-right:4px">Share</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($url) }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn">in</a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode($url) }}&text={{ urlencode($blog->title) }}" target="_blank" rel="noopener" aria-label="Share on X">X</a>
                    <a href="https://wa.me/?text={{ urlencode($blog->title . ' ' . $url) }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 00-7.8 13.5L3 21l4.6-1.2A9 9 0 1012 3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</article>

{{-- ============ RELATED ============ --}}
@if ($related->isNotEmpty())
    <section class="pad-m" style="background:#FFFFFF; border-top:1px solid #E7E3DA; padding:100px 0">
        <div style="max-width:1240px; margin:0 auto; padding:0 28px">
            <div style="display:flex; justify-content:space-between; align-items:end; gap:20px; flex-wrap:wrap; margin-bottom:40px">
                <div>
                    <div class="eyebrow" style="color:#C4520A; margin-bottom:16px">Keep reading</div>
                    <h2 class="h2 font-display" style="font-weight:800; font-size:44px; line-height:1.06; letter-spacing:-0.035em; margin:0">More from the blog</h2>
                </div>
                <a href="{{ route('blog.index') }}" style="font-weight:600; text-decoration:none">View all articles →</a>
            </div>
            <div class="blog-grid">
                @foreach ($related as $post)
                    @include('blog._card', ['post' => $post])
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('blog._cta')
@include('partials.footer')

@endsection
