@extends('layouts.admin')

@section('title', 'Permintaan Konsultasi')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Kotak Masuk</div>
        <h1 class="page-title">Permintaan Konsultasi</h1>
        <p class="page-desc">Daftar permintaan jadwal konsultasi yang masuk dari formulir beranda.</p>
    </div>
</div>

<div class="filter-pills" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px;">
    <a href="{{ route('admin.consultations.index') }}" class="btn btn-sm {{ $status === null ? 'btn-navy' : 'btn-outline' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('admin.consultations.index', ['status' => 'new']) }}" class="btn btn-sm {{ $status === 'new' ? 'btn-navy' : 'btn-outline' }}">
        Baru ({{ $counts['new'] }})
    </a>
    <a href="{{ route('admin.consultations.index', ['status' => 'in_progress']) }}" class="btn btn-sm {{ $status === 'in_progress' ? 'btn-navy' : 'btn-outline' }}">
        Diproses ({{ $counts['in_progress'] }})
    </a>
    <a href="{{ route('admin.consultations.index', ['status' => 'done']) }}" class="btn btn-sm {{ $status === 'done' ? 'btn-navy' : 'btn-outline' }}">
        Selesai ({{ $counts['done'] }})
    </a>
</div>

<div class="card">
    @if ($consultations->isEmpty())
        <div class="empty-state">
            <p>Belum ada permintaan konsultasi pada filter ini.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pemohon</th>
                        <th>Topik</th>
                        <th style="width: 220px;">Tindak Lanjut Admin</th>
                        <th style="width: 150px;">Masuk</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($consultations as $item)
                        <tr>
                            <td>
                                <div class="item-title">{{ $item->full_name }}</div>
                                <div class="item-sub">{{ $item->contact }}</div>
                            </td>
                            <td>
                                <div class="item-title">{{ $item->topic_label }}</div>
                                <div class="item-sub">{{ \Illuminate\Support\Str::limit($item->message, 70) }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $item->statusBadgeClass() }}">{{ $item->statusLabel() }}</span>
                                <div class="item-sub">{{ $item->admin_notes ? \Illuminate\Support\Str::limit($item->admin_notes, 60) : 'Belum ada catatan' }}</div>
                            </td>
                            <td>
                                <span class="item-sub">{{ $item->created_at?->format('d M Y, H:i') }}</span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('admin.consultations.show', $item) }}" class="btn btn-outline btn-sm">Detail</a>
                                    <form action="{{ route('admin.consultations.destroy', $item) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Hapus konsultasi dari ' + @js($item->full_name) + '?')"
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