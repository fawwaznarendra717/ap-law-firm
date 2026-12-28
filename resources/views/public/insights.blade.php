@extends('layouts.public')

@section('title', 'Wawasan Hukum — AP Law Firm')

@section('content')
<section class="section section-alt" style="padding-top: 120px; min-height: 75vh;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 36px;">
            <a href="{{ route('home') }}#wawasan" class="card-link" style="display: inline-block; margin-bottom: 16px;">
                &larr; Kembali ke Beranda
            </a>
            <span class="eyebrow" style="display: block;">Wawasan Hukum</span>
            <h1 class="section-title">Semua Artikel &amp; Edukasi Hukum</h1>
            <p class="section-desc">
                Kumpulan catatan, pembaruan regulasi, dan edukasi hukum umum dari AP Law Firm.
            </p>
        </div>

        <div class="cards-grid cards-grid-3">
            @forelse ($insights as $article)
                @php
                    $categoryLabel = $article->category ?? 'Umum';
                    $dateLabel = $article->published_at
                        ? $article->published_at->translatedFormat('d M Y')
                        : $article->created_at->translatedFormat('d M Y');
                @endphp
                <article class="article-card">
                    @if ($article->thumbnail)
                        <div style="margin: -4px 0 14px; border-radius: 6px; overflow: hidden; height: 170px;">
                            <img src="{{ asset('storage/' . $article->thumbnail) }}"
                                 alt="{{ $article->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        </div>
                    @endif
                    <div class="article-meta">
                        <span class="article-tag">{{ $categoryLabel }}</span>
                        <span class="article-date">{{ $dateLabel }}</span>
                    </div>
                    <h3>
                        <a href="{{ route('insights.show', $article->slug) }}" style="color: inherit; text-decoration: none;">
                            {{ $article->title }}
                        </a>
                    </h3>
                    <p>{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}</p>
                    <a href="{{ route('insights.show', $article->slug) }}" class="card-link">
                        Baca selengkapnya &rarr;
                    </a>
                </article>
            @empty
                <p class="section-desc">Belum ada artikel Wawasan Hukum yang dipublikasikan saat ini.</p>
            @endforelse
        </div>

        @if ($insights->hasPages())
            <div style="margin-top: 40px; display: flex; justify-content: center;">
                {{ $insights->links() }}
            </div>
        @endif
    </div>
</section>
@endsection