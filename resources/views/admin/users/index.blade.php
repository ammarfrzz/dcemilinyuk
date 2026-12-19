@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Kelola Pengguna</h1>
            <p class="page-subtitle">Atur role, status aktif, dan akun admin toko.</p>
        </div>
        <button type="button" class="btn-primary" onclick="openModal('modalAddUser')">
            <i class="fa-solid fa-user-plus"></i>&nbsp; Tambah Pengguna
        </button>
    </div>

    <div class="content-card">
        <div class="content-card-header">
            <h2 class="card-title">Daftar Pengguna</h2>
        </div>

        <form method="GET" class="table-responsive">
            <div class="user-filter-row" style="padding: 0 20px 16px;">
                <input type="text" name="search" class="form-input" placeholder="Cari nama / email / no. HP..."
                       value="{{ request('search') }}">
                <select name="role" class="form-select-full">
                    <option value="Semua">Semua Role</option>
                    @foreach(['superadmin' => 'Super Admin', 'admin' => 'Admin'] as $key => $label)
                        <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select-full">
                    <option value="Semua">Semua Status</option>
                    <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn-primary">Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NAMA</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th>STATUS</th>
                        <th>LOGIN TERAKHIR</th>
                        <th style="text-align: center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="text-bold">{{ $user->name }}</div>
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn-detail-order">Detail Pengguna</a>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isSuperAdmin() ? 'badge-info' : ($user->isAdmin() ? 'badge-warning' : 'badge-secondary') }}">
                                    {{ $user->role_label }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>{{ $user->last_login_at ? $user->last_login_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}</td>
                            <td style="text-align: center;">
                                <div class="product-action-buttons">
                                    <button type="button" class="btn-icon-edit"
                                            title="Edit Pengguna"
                                            aria-label="Edit Pengguna {{ $user->name }}"
                                            data-user-id="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-user-email="{{ $user->email }}"
                                            data-user-phone="{{ $user->phone }}"
                                            data-user-address="{{ $user->address }}"
                                            data-user-role="{{ $user->role }}"
                                            data-user-active="{{ $user->is_active ? 1 : 0 }}"
                                            onclick="editUser(this)">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline; margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn-icon-delete"
                                                    title="Hapus Pengguna"
                                                    aria-label="Hapus Pengguna {{ $user->name }}"
                                                    onclick="openDeleteUserModal({{ $user->id }}, {{ json_encode($user->name) }})">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #94a3b8; padding: 36px;">
                                Tidak ada pengguna ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 16px 20px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection

@section('modals')
    {{-- Modal Tambah --}}
    <div class="modal-backdrop" id="modalAddUser">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Pengguna</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalAddUser')">&times;</button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    @include('admin.users.partials.form', ['user' => null])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalAddUser')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal-backdrop" id="modalEditUser">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">Edit Pengguna</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalEditUser')">&times;</button>
            </div>
            <form id="formEditUser" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="edit_user_name">Nama Lengkap</label>
                            <input type="text" name="name" id="edit_user_name" class="form-input" required maxlength="100">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_user_email">Email</label>
                            <input type="email" name="email" id="edit_user_email" class="form-input" required maxlength="150">
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="edit_user_phone">Nomor HP</label>
                            <input type="text" name="phone" id="edit_user_phone" class="form-input" maxlength="25">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_user_role">Role</label>
                            <select name="role" id="edit_user_role" class="form-select-full" required>
                                <option value="admin">Admin</option>
                                <option value="superadmin">Super Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_user_address">Alamat</label>
                        <textarea name="address" id="edit_user_address" class="form-textarea" rows="2" maxlength="500"></textarea>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="edit_user_password">Password Baru</label>
                            <input type="password" name="password" id="edit_user_password" class="form-input" minlength="8">
                            <small style="color:#94a3b8; font-size:12px;">Kosongkan jika tidak ingin mengubah password.</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_user_password_confirmation">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="edit_user_password_confirmation" class="form-input" minlength="8">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; font-size:14px; color:#334155;">
                            <input type="checkbox" name="is_active" id="edit_user_active" value="1" style="width:16px; height:16px;">
                            Akun aktif (bisa login)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalEditUser')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus Pengguna --}}
    <div class="modal-backdrop" id="modalDeleteUser">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3 class="modal-title">Hapus Pengguna</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalDeleteUser')">&times;</button>
            </div>
            <form id="formDeleteUser" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 42px; height: 42px; border-radius: 12px; background-color: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-trash-can"></i>
                        </div>
                        <p style="font-size: 14px; color: #475569; margin: 0; line-height: 1.6;">
                            Apakah Anda yakin ingin menghapus pengguna <strong id="deleteUserName" style="color: #0f172a;"></strong>?
                            <br><span style="color: #dc2626; font-size: 13px;">Tindakan ini tidak dapat dibatalkan.</span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalDeleteUser')">Batal</button>
                    <button type="submit" class="btn-danger">Hapus Pengguna</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function editUser(button) {
            const d = button.dataset;
            const form = document.getElementById('formEditUser');
            form.action = `{{ url('admin/users') }}/${d.userId}`;

            form.querySelector('[name="name"]').value = d.userName ?? '';
            form.querySelector('[name="email"]').value = d.userEmail ?? '';
            form.querySelector('[name="phone"]').value = d.userPhone ?? '';
            form.querySelector('[name="address"]').value = d.userAddress ?? '';
            form.querySelector('[name="role"]').value = d.userRole || 'admin';
            form.querySelector('[name="is_active"]').checked = d.userActive === '1';
            form.querySelector('[name="password"]').value = '';
            form.querySelector('[name="password_confirmation"]').value = '';

            openModal('modalEditUser');
        }

        function openDeleteUserModal(userId, userName) {
            document.getElementById('deleteUserName').textContent = userName;
            document.getElementById('formDeleteUser').action = `/admin/users/${userId}`;
            openModal('modalDeleteUser');
        }
    </script>
@endpush