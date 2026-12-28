@extends('layouts.admin')

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('admin.team-members.index') }}" style="color:#475569;text-decoration:none;font-size:14px;">&larr; Kembali ke daftar tim</a>
    <h1 style="margin:8px 0 0;font-size:22px;">Edit Anggota Tim</h1>
</div>

<form action="{{ route('admin.team-members.update', $teamMember) }}"
      method="POST"
      enctype="multipart/form-data"
      style="max-width:680px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:24px;">
    @csrf
    @method('PUT')

    <div style="margin-bottom:16px;">
        <label for="name" style="display:block;font-weight:600;font-size:14px;margin-bottom:6px;">Nama Lengkap *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $teamMember->name) }}" required maxlength="150"
               style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #cbd5e1;border-radius:6px;">
        @error('name') <small style="color:#dc2626;">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label for="role" style="display:block;font-weight:600;font-size:14px;margin-bottom:6px;">Jabatan / Peran *</label>
        <input type="text" id="role" name="role" value="{{ old('role', $teamMember->role) }}" required maxlength="150"
               style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #cbd5e1;border-radius:6px;">
        @error('role') <small style="color:#dc2626;">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label for="photo" style="display:block;font-weight:600;font-size:14px;margin-bottom:6px;">Ganti Foto Profil (opsional, maks. 2 MB)</label>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
               style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cbd5e1;border-radius:6px;">
        <small style="color:#64748b;display:block;margin-top:4px;">Biarkan kosong jika tidak ingin mengganti foto saat ini.</small>
        <img id="photo-preview"
             src="{{ $teamMember->photo ? asset('storage/' . $teamMember->photo) : '' }}"
             alt="Preview foto {{ $teamMember->name }}"
             style="display:{{ $teamMember->photo ? 'block' : 'none' }};margin-top:12px;width:120px;height:140px;object-fit:cover;object-position:top;border-radius:8px;border:1px solid #e2e8f0;">
        @error('photo') <small style="color:#dc2626;display:block;">{{ $message }}</small> @enderror
    </div>

    <div style="margin-bottom:16px;">
        <label for="bio" style="display:block;font-weight:600;font-size:14px;margin-bottom:6px;">Bio Singkat</label>
        <textarea id="bio" name="bio" rows="4" maxlength="2000"
                  style="width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #cbd5e1;border-radius:6px;">{{ old('bio', $teamMember->bio) }}</textarea>
        @error('bio') <small style="color:#dc2626;">{{ $message }}</small> @enderror
    </div>

    <div style="display:flex;gap:24px;align-items:center;margin-bottom:24px;flex-wrap:wrap;">
        <div>
            <label for="sort_order" style="display:block;font-weight:600;font-size:14px;margin-bottom:6px;">Urutan Tampil</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $teamMember->sort_order) }}" min="1"
                   style="width:110px;box-sizing:border-box;padding:10px 12px;border:1px solid #cbd5e1;border-radius:6px;">
            @error('sort_order') <small style="color:#dc2626;display:block;">{{ $message }}</small> @enderror
        </div>

        <label style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;margin-top:22px;cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" {{ (old('_token') ? old('is_active') : $teamMember->is_active) ? 'checked' : '' }}>
            Tampilkan di website
        </label>
    </div>

    <button type="submit"
            style="background:#0f172a;color:#fff;border:none;padding:10px 20px;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;">
        Simpan Perubahan
    </button>
</form>

<script>
    document.getElementById('photo')?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        const preview = document.getElementById('photo-preview');
        if (!file || !preview) return;
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
</script>
@endsection