@extends('layouts.admin')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px;flex-wrap:wrap;">
    <div>
        <h1 style="margin:0;font-size:22px;">Tim & Advokat</h1>
        <p style="margin:4px 0 0;color:#64748b;font-size:14px;">Kelola profil, foto, dan urutan tampil tim di halaman utama.</p>
    </div>
    <a href="{{ route('admin.team-members.create') }}"
       style="background:#0f172a;color:#fff;padding:10px 16px;border-radius:6px;text-decoration:none;font-size:14px;font-weight:600;">
        + Tambah Anggota
    </a>
</div>

@if (session('success'))
    <div style="background:#dcfce7;color:#166534;padding:12px 16px;border-radius:6px;margin-bottom:16px;font-size:14px;">
        {{ session('success') }}
    </div>
@endif

<div style="overflow-x:auto;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <thead>
            <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;text-align:left;">
                <th style="padding:12px 16px;width:72px;">Foto</th>
                <th style="padding:12px 16px;">Nama & Jabatan</th>
                <th style="padding:12px 16px;width:90px;">Urutan</th>
                <th style="padding:12px 16px;width:110px;">Status</th>
                <th style="padding:12px 16px;width:170px;text-align:right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teamMembers as $member)
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <td style="padding:12px 16px;">
                        @if ($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}"
                                 alt="{{ $member->name }}"
                                 style="width:48px;height:48px;object-fit:cover;object-position:top;border-radius:8px;display:block;">
                        @else
                            <div style="width:48px;height:48px;border-radius:8px;background:#e2e8f0;color:#334155;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;">
                                {{ collect(explode(' ', trim($member->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
                            </div>
                        @endif
                    </td>
                    <td style="padding:12px 16px;">
                        <div style="font-weight:600;color:#0f172a;">{{ $member->name }}</div>
                        <div style="color:#64748b;font-size:13px;">{{ $member->role }}</div>
                    </td>
                    <td style="padding:12px 16px;">{{ $member->sort_order }}</td>
                    <td style="padding:12px 16px;">
                        @if ($member->is_active)
                            <span style="background:#dcfce7;color:#166534;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;">Aktif</span>
                        @else
                            <span style="background:#f1f5f9;color:#475569;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;">Nonaktif</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;text-align:right;white-space:nowrap;">
                        <a href="{{ route('admin.team-members.edit', $member) }}"
                           style="color:#0f172a;text-decoration:none;font-weight:600;margin-right:12px;">
                            Edit
                        </a>
                        <form action="{{ route('admin.team-members.destroy', $member) }}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm(@js('Hapus ' . $member->name . '?'))">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background:none;border:none;color:#dc2626;font-weight:600;cursor:pointer;padding:0;font-size:14px;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:28px 16px;text-align:center;color:#64748b;">
                        Belum ada data tim & advokat. Klik <strong>+ Tambah Anggota</strong> untuk mulai menambahkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection