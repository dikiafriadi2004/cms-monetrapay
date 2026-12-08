{{-- Template: Sidebar Kanan — konten 2/3 kiri, sidebar 1/3 kanan --}}
@extends('frontend.layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('seo')
<x-seo-meta :title="$metaTags['title']" :description="$metaTags['description']" :keywords="$metaTags['keywords']" :canonicalUrl="$canonicalUrl" :ogTags="$ogTags" :twitterTags="$twitterTags" :structuredData="$structuredData"/>
@endsection

@section('content')
@include('frontend.page.partials.page-hero')

<div class="page-body-sb">
    <div class="page-sb-container">

        {{-- Main --}}
        <main class="page-sb-main">
            @if($page->featured_image)
            <figure class="page-featured-image">
                <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}" loading="lazy">
            </figure>
            @endif

            <div class="prose-enhanced">
                {!! $page->content !!}
            </div>
        </main>

        {{-- Sidebar --}}
        <aside class="page-sb-aside">

            {{-- Related pages --}}
            <div class="sb-widget">
                <h3 class="sb-widget-title">Halaman Lainnya</h3>
                @php
                    $relatedPages = \App\Models\Page::where('status','published')
                        ->where('id','!=',$page->id)
                        ->whereNull('deleted_at')
                        ->orderBy('title')->limit(8)->get();
                @endphp
                <ul class="sb-page-list">
                    @foreach($relatedPages as $rp)
                    <li>
                        <a href="{{ url('/'.$rp->slug) }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                            {{ $rp->title }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- CTA Widget --}}
            <div class="sb-widget sb-cta">
                <div class="sb-cta-icon">💬</div>
                <h3>Ada Pertanyaan?</h3>
                <p>Tim kami siap membantu Anda 24/7.</p>
                <a href="{{ url('/kontak') }}" class="sb-cta-btn">Hubungi Kami</a>
            </div>

            {{-- Recent Blog --}}
            @php $recentBlogs = \App\Models\Blog::published()->latest('published_at')->limit(3)->get(); @endphp
            @if($recentBlogs->isNotEmpty())
            <div class="sb-widget">
                <h3 class="sb-widget-title">Artikel Terbaru</h3>
                <ul class="sb-blog-list">
                    @foreach($recentBlogs as $blog)
                    <li>
                        <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                        <span>{{ $blog->published_at?->diffForHumans() }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

        </aside>
    </div>
</div>

<style>
.page-body-sb{background:#f8fafc;padding:48px 24px 80px;}
.page-sb-container{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 320px;gap:40px;align-items:start;}
@media(max-width:900px){.page-sb-container{grid-template-columns:1fr;}}
.page-sb-main{background:#fff;border-radius:16px;padding:40px;box-shadow:0 2px 16px rgba(0,0,0,.05);}
.page-featured-image{margin:0 0 32px;}
.page-featured-image img{width:100%;border-radius:12px;object-fit:cover;max-height:360px;}
.page-sb-aside{display:flex;flex-direction:column;gap:20px;}
.sb-widget{background:#fff;border-radius:16px;padding:24px;box-shadow:0 2px 16px rgba(0,0,0,.05);}
.sb-widget-title{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:1.2px;margin:0 0 16px;}
.sb-page-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:4px;}
.sb-page-list li a{display:flex;align-items:center;gap:6px;padding:8px 10px;border-radius:8px;font-size:13px;color:#475569;text-decoration:none;transition:all .2s;}
.sb-page-list li a:hover{background:#f0fdf9;color:#3D9E7A;}
.sb-page-list li a svg{color:#cbd5e1;flex-shrink:0;}
.sb-cta{background:linear-gradient(135deg,#0f2a1e,#1a4a35);text-align:center;padding:32px 24px;}
.sb-cta-icon{font-size:2rem;margin-bottom:12px;}
.sb-cta h3{font-size:1.1rem;font-weight:700;color:#fff;margin:0 0 8px;}
.sb-cta p{font-size:13px;color:rgba(255,255,255,.7);margin:0 0 20px;}
.sb-cta-btn{display:inline-block;background:#3D9E7A;color:#fff;padding:10px 24px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;transition:background .2s;}
.sb-cta-btn:hover{background:#2d7a5e;}
.sb-blog-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px;}
.sb-blog-list li{border-bottom:1px solid #f1f5f9;padding-bottom:12px;}
.sb-blog-list li:last-child{border:none;padding:0;}
.sb-blog-list li a{display:block;font-size:13px;font-weight:600;color:#1e293b;text-decoration:none;line-height:1.5;margin-bottom:3px;transition:color .2s;}
.sb-blog-list li a:hover{color:#3D9E7A;}
.sb-blog-list li span{font-size:11px;color:#94a3b8;}
</style>
@endsection
