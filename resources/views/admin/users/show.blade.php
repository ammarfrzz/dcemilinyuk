@extends('layouts.admin')

@section('title', 'Detail Pengguna ' . $user->name)

@section('content')
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Detail Pengguna</h1>
            <p class="page-subtitle">
                Informasi akun <strong style="color: #0f172a;">{{ $user->name }}</strong>
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola Pengguna
            </a>
        </div>
    </div>

    <div class="order-detail-grid">
        <div class="content-card order-detail-card">
            <h2 class="card-title">
                <i class="fa-solid fa-user"></i> Informasi Akun
            </h2>
            <div class="detail-info-list">
                <div class="detail-info-row">
                    <span class="detail-info-label">Nama Lengkap</span>
                    <span class="detail-info-value">{{ $user->name }}</span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Email</span>
                    <span class="detail-info-value">{{ $user->email }}</span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Nomor HP</span>
                    <span class="detail-info-value {{ $user->phone ? '' : 'muted' }}">
                        {{ $user->phone ?: '-' }}
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Role</span>
                    <span class="detail-info-value">
                        <span class="badge {{ $user->isSuperAdmin() ? 'badge-info' : ($user->isAdmin() ? 'badge-warning' : 'badge-secondary') }}">
                            {{ $user->role_label }}
                        </span>
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Status Akun</span>
                    <span class="detail-info-value">
                        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </span>
                </div>
            </div>
        </div>

        <div class="content-card order-detail-card">
            <h2 class="card-title">
                <i class="fa-solid fa-circle-info"></i> Informasi Lainnya
            </h2>
            <div class="detail-info-list">
                <div class="detail-info-row">
                    <span class="detail-info-label">Alamat</span>
                    <span class="detail-info-value {{ $user->address ? '' : 'muted' }}">
                        {{ $user->address ?: 'Tidak ada alamat' }}
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Login Terakhir</span>
                    <span class="detail-info-value {{ $user->last_login_at ? '' : 'muted' }}">
                        {{ $user->last_login_at ? $user->last_login_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Terdaftar Pada</span>
                    <span class="detail-info-value">
                        {{ $user->created_at ? $user->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Terakhir Diperbarui</span>
                    <span class="detail-info-value">
                        {{ $user->updated_at ? $user->updated_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection
