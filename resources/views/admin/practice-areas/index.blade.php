@extends('layouts.admin')

@section('title', 'Area Praktik')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Modul 01</div>
        <h1 class="page-title">Area Praktik</h1>
        <p class="page-desc">Kelola daftar layanan hukum yang ditampilkan di halaman beranda.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.practice-areas.create') }}" class="btn btn-gold">+ Tambah Area Praktik</a>
    </div>
</div>

<div class="card">
    @if ($practiceAreas->isEmpty())
        <div class="empty-state">
            <p>Belum ada data area praktik.</p>
            <div style="margin-top: 14px;">
                <a href="{{ route('admin.practice-areas.create') }}" class="btn btn-gold btn-sm">Tambah Data Pertama</a>
            </div>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Nomor</th>
                        <th>Nama Layanan &amp; Slug</th>
                        <th style="width: 110px;">Status</th>
                        <th style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($practiceAreas as $area)
                        <tr>
                            <td>
                                <span class="code-pill">{{ $area->code ?: str_pad((string) $area->sort_order, 2, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td>
                                <div class="item-title">{{ $area->title }}</div>
                                <div class="item-sub">Slug: <code>{{ $area->slug }}</code> · {{ count($area->scopesList()) }} cakupan</div>
                            </td>
                            <td>
                                @if ($area->is_active)
                                    <span class="badge badge-active">Aktif</span>
                                @else
                                    <span class="badge badge-inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('admin.practice-areas.show', $area) }}" class="btn btn-outline btn-sm">Detail</a>
                                    <a href="{{ route('admin.practice-areas.edit', $area) }}" class="btn btn-navy btn-sm">Edit</a>
                                    <form action="{{ route('admin.practice-areas.destroy', $area) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Hapus area praktik {{ addslashes($area->title) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection