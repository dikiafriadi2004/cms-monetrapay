{{-- Template: Dokumentasi — TOC sticky kiri, konten panjang --}}
@extends('frontend.layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('seo')
<x-seo-meta :title="$metaTags['title']" :description="$metaTags['description']" :keywords="$metaTags['keywords']" :canonicalUrl="$canonicalUrl" :ogTags="$ogTags" :twitterTags="$twitterTags" :structuredData="$structuredData"/>
@endsection

@section('content')
@include('frontend.page.partials.page-hero')

<div class="docs-body">
    <div class="docs-container">

        {{-- TOC Sidebar --}}
        <aside class="docs-toc-wrap">
            <div class="docs-toc-box">
                <div class="docs-toc-label">Daftar Isi</div>
                <nav id="toc-nav">
                    <p class="docs-toc-loading">Memuat…</p>
                </nav>
            </div>

            @php
                $docPages = \App\Models\Page::where('status','published')
                    ->where('template','docs')->whereNull('deleted_at')
                    ->orderBy('title')->limit(10)->get();
            @endphp
            @if($docPages->count() > 1)
            <div class="docs-toc-box" style="margin-top:16px;">
                <div class="docs-toc-label">Dokumentasi Lainnya</div>
                <ul class="docs-sibling-list">
                    @foreach($docPages as $dp)
                    <li>
                        <a href="{{ url('/'.$dp->slug) }}" class="{{ $dp->id === $page->id ? 'active' : '' }}">
                            {{ $dp->title }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </aside>

        {{-- Main --}}
        <main class="docs-main">
            <div class="docs-main-inner">
                @if($page->featured_image)
                <img src="{{ Storage::url($page->featured_image) }}" alt="{{ $page->title }}"
                     style="width:100%;border-radius:12px;object-fit:cover;max-height:320px;margin-bottom:36px;">
                @endif

                <div id="docs-content" class="prose-enhanced">
                    {!! $page->content !!}
                </div>

                {{-- Prev / Next --}}
                @php
                    $allDocs = \App\Models\Page::where('status','published')->whereNull('deleted_at')->orderBy('title')->get();
                    $idx = $allDocs->search(fn($p) => $p->id === $page->id);
                    $prevPage = $idx > 0 ? $allDocs[$idx - 1] : null;
                    $nextPage = $idx < $allDocs->count() - 1 ? $allDocs[$idx + 1] : null;
                @endphp
                @if($prevPage || $nextPage)
                <div class="docs-pagination">
                    @if($prevPage)
                    <a href="{{ url('/'.$prevPage->slug) }}" class="docs-pag-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                        <div><small>Sebelumnya</small><span>{{ $prevPage->title }}</span></div>
                    </a>
                    @else <div></div> @endif
                    @if($nextPage)
                    <a href="{{ url('/'.$nextPage->slug) }}" class="docs-pag-btn docs-pag-next">
                        <div><small>Selanjutnya</small><span>{{ $nextPage->title }}</span></div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </main>
    </div>
</div>

<style>
.docs-body{background:#f8fafc;padding:48px 24px 80px;}
.docs-container{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:260px 1fr;gap:32px;align-items:start;}
@media(max-width:900px){.docs-container{grid-template-columns:1fr;}}
.docs-toc-wrap{position:sticky;top:88px;display:flex;flex-direction:column;}
.docs-toc-box{background:#fff;border-radius:14px;padding:20px;box-shadow:0 2px 16px rgba(0,0,0,.05);}
.docs-toc-label{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:1.2px;margin-bottom:14px;}
.docs-toc-loading{font-size:12px;color:#94a3b8;margin:0;}
#toc-nav a{display:block;font-size:12.5px;padding:5px 8px;border-radius:6px;color:#475569;text-decoration:none;transition:all .2s;line-height:1.4;}
#toc-nav a:hover{background:#f0fdf9;color:#3D9E7A;}
#toc-nav a.h3{padding-left:20px;color:#64748b;font-size:12px;}
.docs-sibling-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:2px;}
.docs-sibling-list li a{display:block;font-size:12.5px;padding:7px 10px;border-radius:8px;color:#475569;text-decoration:none;transition:all .2s;}
.docs-sibling-list li a:hover{background:#f0fdf9;color:#3D9E7A;}
.docs-sibling-list li a.active{background:#3D9E7A;color:#fff;font-weight:600;}
.docs-main{min-width:0;}
.docs-main-inner{background:#fff;border-radius:16px;padding:44px 48px;box-shadow:0 2px 16px rgba(0,0,0,.05);}
@media(max-width:640px){.docs-main-inner{padding:28px 20px;}}
.docs-pagination{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:48px;padding-top:32px;border-top:1px solid #f1f5f9;}
.docs-pag-btn{display:flex;align-items:center;gap:12px;padding:16px 20px;border-radius:12px;border:1px solid #e2e8f0;text-decoration:none;color:#1e293b;transition:all .2s;background:#fff;}
.docs-pag-btn:hover{border-color:#3D9E7A;box-shadow:0 4px 20px rgba(61,158,122,.12);}
.docs-pag-btn small{display:block;font-size:11px;color:#94a3b8;margin-bottom:3px;}
.docs-pag-btn span{display:block;font-size:13px;font-weight:600;}
.docs-pag-next{justify-content:flex-end;text-align:right;}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var content = document.getElementById('docs-content');
    var toc = document.getElementById('toc-nav');
    if (!content || !toc) return;
    var headings = content.querySelectorAll('h2,h3');
    if (!headings.length) { toc.innerHTML = '<p class="docs-toc-loading">Tidak ada daftar isi.</p>'; return; }
    toc.innerHTML = '';
    headings.forEach(function(h, i) {
        if (!h.id) h.id = 'h-' + i;
        var a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent;
        a.className = h.tagName === 'H3' ? 'h3' : '';
        toc.appendChild(a);
    });
});
</script>
@endsection
