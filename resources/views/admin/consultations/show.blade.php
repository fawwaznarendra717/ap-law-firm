@extends('layouts.admin')

@section('title', 'Konsultasi — ' . $consultation->full_name)

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Detail Konsultasi</div>
        <h1 class="page-title">{{ $consultation->full_name }}</h1>
        <p class="page-desc">Kontak: {{ $consultation->contact }} · Masuk {{ $consultation->created_at?->format('d M Y, H:i') }}</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.consultations.index') }}" class="btn btn-outline">&larr; Kembali</a>
        <form action="{{ route('admin.consultations.destroy', $consultation) }}"
              method="POST"
              class="inline-form"
              onsubmit="return confirm('Hapus data konsultasi ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-label">Status Saat Ini</div>
            <div class="detail-value">
                <span class="badge {{ $consultation->statusBadgeClass() }}">{{ $consultation->statusLabel() }}</span>
            </div>

            <div class="detail-label">Topik / Area Praktik</div>
            <div class="detail-value">{{ $consultation->topic_label }}</div>

            <div class="detail-divider"></div>

            <div class="detail-label">Ringkasan Kebutuhan</div>
            <div class="detail-value" style="white-space: pre-line;">{{ $consultation->message }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h2 style="margin-top:0; font-size:22px;">Tindak Lanjut Admin</h2>
        <form action="{{ route('admin.consultations.update-status', $consultation) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group" style="max-width: 320px;">
                <label for="status">Status Penanganan</label>
                <select id="status" name="status" class="form-control">
                    <option value="new" @selected(old('status', $consultation->status) === 'new')>Baru</option>
                    <option value="in_progress" @selected(old('status', $consultation->status) === 'in_progress')>Diproses</option>
                    <option value="done" @selected(old('status', $consultation->status) === 'done')>Selesai</option>
                </select>
                @error('status')
    <div style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
@enderror
            </div>

            <div class="form-group">
                <label for="admin_notes">Catatan Internal</label>
                <textarea id="admin_notes" name="admin_notes" rows="4" class="form-control" placeholder="Catatan tindak lanjut, jadwal telepon, dsb...">{{ old('admin_notes', $consultation->admin_notes) }}</textarea>
                @error('admin_notes')
    <div style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
@enderror
            </div>

            <button type="submit" class="btn btn-gold">Simpan Status &amp; Catatan</button>
        </form>
    </div>
</div>
@endsection