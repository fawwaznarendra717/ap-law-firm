@extends('layouts.public')

@section('title', $insight->title . ' — AP Law Firm')

@section('content')
<article style="max-width: 820px; margin: 0 auto; padding: 120px 20px 60px;">
    <a href="{{ route('insights.index') }}" style="color: #b48a2c; text-decoration: none; font-weight: 500; font-size: 0.92rem;">
        ← Kembali ke Semua Wawasan Hukum
    </a>

    <div style="margin-top: 20px; font-size: 0.85rem; color: #b48a2c; font-weight: 600; text-transform: uppercase;">
        {{ $insight->category ?? 'Umum' }}
        @if ($insight->published_at)
            <span style="color: #64748b; font-weight: 400;"> · {{ $insight->published_at->format('d F Y') }}</span>
        @endif
    </div>

    <h1 style="font-size: 2.2rem; line-height: 1.3; margin: 12px 0 24px; color: #0f172a;">
        {{ $insight->title }}
    </h1>

    @if ($insight->thumbnail)
        <div style="margin-bottom: 32px; border-radius: 10px; overflow: hidden;">
            <img src="{{ asset('storage/' . $insight->thumbnail) }}" alt="{{ $insight->title }}" style="width: 100%; max-height: 440px; object-fit: cover;">
        </div>
    @endif

    <div style="color: #334155; font-size: 1.05rem; line-height: 1.85; white-space: pre-line;">
        {{ $insight->content }}
    </div>

    @if ($recentInsights->count() > 0)
        <hr style="margin: 56px 0 36px; border: none; border-top: 1px solid #e2e8f0;">
        <h3 style="font-size: 1.3rem; margin-bottom: 20px; color: #0f172a;">Artikel Lainnya</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
            @foreach ($recentInsights as $recent)
                <a href="{{ route('insights.show', $recent->slug) }}" style="text-decoration: none; color: inherit; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: block;">
                    <div style="font-size: 0.75rem; color: #b48a2c; font-weight: 600; margin-bottom: 6px;">
                        {{ $recent->category ?? 'Umum' }}
                    </div>
                    <div style="font-weight: 600; color: #0f172a; line-height: 1.4;">
                        {{ $recent->title }}
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</article>
@endsection