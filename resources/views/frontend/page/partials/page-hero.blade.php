{{-- Page Hero Header — dipakai semua template non-GrapesJS --}}
<div class="page-hero-wrap">
    <div class="page-hero">
        <div class="page-hero-inner">
            {{-- Breadcrumb --}}
            <nav class="page-hero-breadcrumb">
                <a href="/">Beranda</a>
                @foreach($breadcrumbs as $i => $crumb)
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
                    @if(!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @else
                        <span>{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
            {{-- Title --}}
            <h1 class="page-hero-title">{{ $page->title }}</h1>
            {{-- Meta description if exists --}}
            @if(!empty($page->meta_description))
            <p class="page-hero-desc">{{ $page->meta_description }}</p>
            @endif
            {{-- Updated at --}}
            <div class="page-hero-meta">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Diperbarui {{ $page->updated_at->translatedFormat('d F Y') }}
            </div>
        </div>
        {{-- Decorative shapes --}}
        <div class="page-hero-deco page-hero-deco-1"></div>
        <div class="page-hero-deco page-hero-deco-2"></div>
    </div>
</div>

<style>
.page-hero-wrap{background:linear-gradient(135deg,#0f2a1e 0%,#1a4a35 50%,#0d9e6a 100%);position:relative;overflow:hidden;}
.page-hero{max-width:1200px;margin:0 auto;padding:52px 24px 48px;position:relative;z-index:2;}
.page-hero-inner{max-width:720px;}
.page-hero-breadcrumb{display:flex;align-items:center;gap:4px;font-size:13px;color:rgba(255,255,255,.65);margin-bottom:20px;flex-wrap:wrap;}
.page-hero-breadcrumb a{color:rgba(255,255,255,.65);text-decoration:none;transition:color .2s;}
.page-hero-breadcrumb a:hover{color:#fff;}
.page-hero-breadcrumb svg{color:rgba(255,255,255,.35);flex-shrink:0;}
.page-hero-breadcrumb span{color:rgba(255,255,255,.9);}
.page-hero-title{font-size:clamp(1.75rem,4vw,2.75rem);font-weight:800;color:#fff;margin:0 0 12px;line-height:1.15;letter-spacing:-.02em;}
.page-hero-desc{font-size:1.05rem;color:rgba(255,255,255,.8);margin:0 0 20px;line-height:1.65;max-width:600px;}
.page-hero-meta{display:flex;align-items:center;gap:6px;font-size:12px;color:rgba(255,255,255,.5);}
.page-hero-deco{position:absolute;border-radius:50%;background:rgba(255,255,255,.04);}
.page-hero-deco-1{width:400px;height:400px;top:-100px;right:-80px;}
.page-hero-deco-2{width:200px;height:200px;bottom:-60px;right:200px;background:rgba(255,255,255,.03);}
</style>
