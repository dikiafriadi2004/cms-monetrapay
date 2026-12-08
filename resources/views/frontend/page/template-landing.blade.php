{{-- Template: Landing Page — fokus konversi, tanpa distraksi --}}
@extends('frontend.layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('seo')
<x-seo-meta :title="$metaTags['title']" :description="$metaTags['description']" :keywords="$metaTags['keywords']" :canonicalUrl="$canonicalUrl" :ogTags="$ogTags" :twitterTags="$twitterTags" :structuredData="$structuredData"/>
@endsection

@section('content')
{{-- Landing: hero lebih besar, tanpa breadcrumb, fokus CTA --}}
<div class="lp-hero">
    <div class="lp-hero-inner">
        <div class="lp-hero-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            Platform Digital Terpercaya
        </div>
        <h1 class="lp-hero-title">{{ $page->title }}</h1>
        @if(!empty($page->meta_description))
        <p class="lp-hero-desc">{{ $page->meta_description }}</p>
        @endif
        <div class="lp-hero-actions">
            <a href="{{ url('/kontak') }}" class="lp-btn-primary">Mulai Sekarang →</a>
            <a href="{{ url('/layanan') }}" class="lp-btn-secondary">Pelajari Lebih</a>
        </div>
    </div>
    @if($page->featured_image)
    <div class="lp-hero-image">
        <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}" loading="lazy">
    </div>
    @endif
    <div class="lp-hero-deco lp-hero-deco-1"></div>
    <div class="lp-hero-deco lp-hero-deco-2"></div>
</div>

{{-- Content --}}
<div class="lp-body">
    <div class="lp-body-container">
        <div class="prose-enhanced lp-prose">
            {!! $page->content !!}
        </div>
    </div>
</div>

{{-- Bottom CTA --}}
<div class="lp-bottom-cta">
    <div class="lp-cta-container">
        <h2>Siap Bergabung Bersama Kami?</h2>
        <p>Daftarkan diri Anda sekarang dan rasakan manfaatnya.</p>
        <a href="{{ url('/kontak') }}" class="lp-btn-primary">Hubungi Kami Sekarang</a>
    </div>
</div>

<style>
.lp-hero{background:linear-gradient(135deg,#0f2a1e 0%,#1a4a35 60%,#0d7a52 100%);padding:72px 24px 80px;position:relative;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:48px;min-height:420px;}
.lp-hero-inner{max-width:580px;position:relative;z-index:2;flex-shrink:0;}
.lp-hero-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.12);color:rgba(255,255,255,.9);font-size:12px;font-weight:600;padding:6px 14px;border-radius:999px;border:1px solid rgba(255,255,255,.2);margin-bottom:20px;}
.lp-hero-title{font-size:clamp(2rem,5vw,3.5rem);font-weight:800;color:#fff;margin:0 0 16px;line-height:1.1;letter-spacing:-.02em;}
.lp-hero-desc{font-size:1.1rem;color:rgba(255,255,255,.8);margin:0 0 36px;line-height:1.65;}
.lp-hero-actions{display:flex;gap:16px;flex-wrap:wrap;}
.lp-btn-primary{display:inline-flex;align-items:center;background:#3D9E7A;color:#fff;padding:14px 32px;border-radius:10px;font-size:15px;font-weight:700;text-decoration:none;transition:all .2s;box-shadow:0 8px 24px rgba(61,158,122,.35);}
.lp-btn-primary:hover{background:#2d7a5e;transform:translateY(-1px);}
.lp-btn-secondary{display:inline-flex;align-items:center;background:rgba(255,255,255,.12);color:#fff;padding:14px 32px;border-radius:10px;font-size:15px;font-weight:600;text-decoration:none;border:1.5px solid rgba(255,255,255,.25);transition:all .2s;}
.lp-btn-secondary:hover{background:rgba(255,255,255,.2);}
.lp-hero-image{flex-shrink:0;width:420px;position:relative;z-index:2;}
.lp-hero-image img{width:100%;border-radius:16px;box-shadow:0 24px 64px rgba(0,0,0,.3);}
@media(max-width:900px){.lp-hero{flex-direction:column;}.lp-hero-image{width:100%;}}
.lp-hero-deco{position:absolute;border-radius:50%;background:rgba(255,255,255,.04);}
.lp-hero-deco-1{width:500px;height:500px;top:-150px;right:-100px;}
.lp-hero-deco-2{width:250px;height:250px;bottom:-80px;right:300px;background:rgba(255,255,255,.03);}
.lp-body{background:#fff;padding:72px 24px 80px;}
.lp-body-container{max-width:860px;margin:0 auto;}
.lp-prose{font-size:1.05rem;}
.lp-bottom-cta{background:linear-gradient(135deg,#f0fdf9,#e8f5f0);padding:72px 24px;text-align:center;border-top:1px solid #d1fae5;}
.lp-cta-container{max-width:600px;margin:0 auto;}
.lp-bottom-cta h2{font-size:2rem;font-weight:800;color:#1e293b;margin:0 0 12px;}
.lp-bottom-cta p{font-size:1.05rem;color:#64748b;margin:0 0 32px;}
</style>
@endsection
