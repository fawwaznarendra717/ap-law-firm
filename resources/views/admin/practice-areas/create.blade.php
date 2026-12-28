@extends('layouts.admin')

@section('title', 'Tambah Area Praktik')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Area Praktik</div>
        <h1 class="page-title">Tambah Area Praktik</h1>
        <p class="page-desc">Tambahkan bidang layanan hukum baru ke database.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.practice-areas.index') }}" class="btn btn-outline">&larr; Kembali</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Mohon periksa kembali isian berikut:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.practice-areas.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Nama Area Praktik <span class="req">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="Contoh: Hukum Properti & Pertanahan"
                           required>
                    @error('title') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="slug">Slug URL</label>
                    <input type="text"
                           id="slug"
                           name="slug"
                           value="{{ old('slug') }}"
                           class="form-control @error('slug') is-invalid @enderror"
                           placeholder="Kosongkan agar dibuat otomatis dari nama">
                    <div class="form-hint">Contoh hasil otomatis: <code>hukum-properti-dan-pertanahan</code></div>
                    @error('slug') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group" style="max-width: 320px;">
                <label for="sort_order">Nomor / Urutan Tampil</label>
                <input type="number"
                       id="sort_order"
                       name="sort_order"
                       value="{{ old('sort_order', $nextOrder) }}"
                       min="1"
                       class="form-control @error('sort_order') is-invalid @enderror">
                <div class="form-hint">Otomatis jadi kode kartu (01, 02, dst.). Jika diisi nomor yang sudah terpakai, item lain otomatis bergeser.</div>
                @error('sort_order') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="summary">Ringkasan Singkat <span class="req">*</span></label>
                <textarea id="summary"
                          name="summary"
                          rows="3"
                          class="form-control @error('summary') is-invalid @enderror"
                          placeholder="Teks singkat yang tampil di kartu beranda..."
                          required>{{ old('summary') }}</textarea>
                @error('summary') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Lengkap</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Penjelasan lebih rinci yang tampil saat modal/detail dibuka...">{{ old('description') }}</textarea>
                @error('description') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="scopes">Cakupan Layanan (1 poin per baris)</label>
                <textarea id="scopes"
                          name="scopes"
                          rows="5"
                          class="form-control @error('scopes') is-invalid @enderror"
                          placeholder="Pemeriksaan sertifikat & dokumen tanah&#10;Penyusunan perjanjian jual beli&#10;Pendampingan sengketa batas lahan">{{ old('scopes') }}</textarea>
                <div class="form-hint">Tekan Enter untuk membuat poin baru.</div>
                @error('scopes') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <input type="hidden" name="is_active" value="0">
                <label class="checkbox-row">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', true))>
                    <span><strong>Tampilkan di website publik (Aktif)</strong></span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-gold">Simpan Area Praktik</button>
                <a href="{{ route('admin.practice-areas.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection