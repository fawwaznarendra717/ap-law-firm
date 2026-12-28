@extends('layouts.admin')

@section('title', 'Detail: ' . $practiceArea->title)

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Detail Area Praktik · {{ $practiceArea->code ?: '—' }}</div>
        <h1 class="page-title">{{ $practiceArea->title }}</h1>
        <p class="page-desc">Tinjau rincian layanan sebelum tampil ke pengunjung website.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.practice-areas.index') }}" class="btn btn-outline">&larr; Kembali</a>
        <a href="{{ route('admin.practice-areas.edit', $practiceArea) }}" class="btn btn-navy">Edit</a>
        <form action="{{ route('admin.practice-areas.destroy', $practiceArea) }}"
              method="POST"
              class="inline-form"
              onsubmit="return confirm('Hapus area praktik {{ addslashes($practiceArea->title) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-label">Nomor / Urutan</div>
            <div class="detail-value">
                <span class="code-pill">{{ $practiceArea->code ?: str_pad((string) $practiceArea->sort_order, 2, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="detail-label">Slug</div>
            <div class="detail-value"><code>{{ $practiceArea->slug }}</code></div>

            <div class="detail-label">Status</div>
            <div class="detail-value">
                @if ($practiceArea->is_active)
                    <span class="badge badge-active">Aktif</span>
                @else
                    <span class="badge badge-inactive">Nonaktif</span>
                @endif
            </div>

            <div class="detail-divider"></div>

            <div class="detail-label">Ringkasan Singkat</div>
            <div class="detail-value">{{ $practiceArea->summary }}</div>

            <div class="detail-label">Deskripsi Lengkap</div>
            <div class="detail-value">{{ $practiceArea->description ?: '—' }}</div>

            <div class="detail-label">Cakupan Layanan</div>
            <div class="detail-value">
                @if (count($practiceArea->scopesList()) > 0)
                    <ul class="scope-list">
                        @foreach ($practiceArea->scopesList() as $scope)
                            <li>{{ $scope }}</li>
                        @endforeach
                    </ul>
                @else
                    <span>—</span>
                @endif
            </div>

            <div class="detail-divider"></div>

            <div class="detail-label">Dibuat</div>
            <div class="detail-value">{{ $practiceArea->created_at?->format('d M Y, H:i') ?? '—' }}</div>

            <div class="detail-label">Terakhir Diperbarui</div>
            <div class="detail-value">{{ $practiceArea->updated_at?->format('d M Y, H:i') ?? '—' }}</div>
        </div>
    </div>
</div>
@endsection