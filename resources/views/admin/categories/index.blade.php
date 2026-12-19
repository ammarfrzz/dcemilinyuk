@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
    {{-- Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Manajemen Kategori</h1>
            <p class="page-subtitle">Atur klasifikasi kelompok cemilan dan minuman beku di toko.</p>
        </div>
        <div class="page-actions">
            <div class="category-header-badges">
                <div class="stat-pill-box">
                    <div class="stat-pill-title">TOTAL KATEGORI</div>
                    <div class="stat-pill-num">{{ $totalCount }} Kategori</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subheader & Action Button --}}
    <div class="toolbar-row" style="margin-top: 10px; margin-bottom: 24px;">
        <div style="font-size: 14.5px; font-weight: 500; color: #475569;">
            Daftar pengelompokan produk aktif
        </div>
        <div>
            <button type="button" class="btn-primary" onclick="openModal('modalAddCategory')">
                <i class="fa-solid fa-plus"></i> Tambah Kategori
            </button>
        </div>
    </div>

    {{-- Categories Grid (3 Columns) --}}
    <div class="categories-grid">
        @forelse ($categories as $category)
            <div class="category-card">
                <div>
                    <h3 class="cat-title">{{ $category->name }}</h3>
                    <p class="cat-desc">{{ $category->description }}</p>
                </div>
                <div class="cat-footer">
                    <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-secondary' }}">
                        {{ $category->is_active ? 'Aktif' : 'Non-aktif' }}
                    </span>
                    <div class="product-action-buttons">
                        <button type="button"
                                class="btn-icon-edit"
                                title="Edit Kategori"
                                aria-label="Edit Kategori {{ $category->name }}"
                                onclick="openEditCategoryModal({{ json_encode($category) }})">
                            <i class="fa-solid fa-pencil"></i>
                        </button>
                        <button type="button"
                                class="btn-icon-delete"
                                title="Hapus Kategori"
                                aria-label="Hapus Kategori {{ $category->name }}"
                                onclick="openDeleteCategoryModal({{ $category->id }}, {{ json_encode($category->name) }})">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; color: #94a3b8; padding: 48px; background: #fff; border-radius: 16px;">
                Belum ada kategori terdaftar.
            </div>
        @endforelse
    </div>
@endsection

@section('modals')
    {{-- Modal Tambah Kategori --}}
    <div class="modal-backdrop" id="modalAddCategory">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Kategori Baru</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalAddCategory')">&times;</button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="add_cat_name">Nama Kategori</label>
                        <input type="text" name="name" id="add_cat_name" class="form-input" placeholder="Contoh: Aneka Sosis & Bakso" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_cat_code">Kode Kategori (Opsional)</label>
                        <input type="text" name="code" id="add_cat_code" class="form-input" placeholder="Contoh: CAT-007">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_cat_desc">Deskripsi Kategori</label>
                        <textarea name="description" id="add_cat_desc" class="form-textarea" rows="4" placeholder="Jelaskan jenis dan ciri khas produk di kategori ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalAddCategory')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Kategori --}}
    <div class="modal-backdrop" id="modalEditCategory">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">Edit Data Kategori</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalEditCategory')">&times;</button>
            </div>
            <form id="formEditCategory" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit_cat_name">Nama Kategori</label>
                        <input type="text" name="name" id="edit_cat_name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_cat_desc">Deskripsi Kategori</label>
                        <textarea name="description" id="edit_cat_desc" class="form-textarea" rows="4"></textarea>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; font-weight: 600; color: #334155;">
                            <input type="checkbox" name="is_active" id="edit_cat_active" value="1" style="accent-color: #ff6a00;">
                            <span>Status Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalEditCategory')">Batal</button>
                    <button type="submit" class="btn-primary">Perbarui Kategori</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus Kategori --}}
    <div class="modal-backdrop" id="modalDeleteCategory">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3 class="modal-title">Hapus Kategori</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalDeleteCategory')">&times;</button>
            </div>
            <form id="formDeleteCategory" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 42px; height: 42px; border-radius: 12px; background-color: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-trash-can"></i>
                        </div>
                        <p style="font-size: 14px; color: #475569; margin: 0; line-height: 1.6;">
                            Apakah Anda yakin ingin menghapus kategori <strong id="deleteCategoryName" style="color: #0f172a;"></strong>?
                            <br><span style="color: #dc2626; font-size: 13px;">Tindakan ini tidak dapat dibatalkan.</span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalDeleteCategory')">Batal</button>
                    <button type="submit" class="btn-danger">Hapus Kategori</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditCategoryModal(category) {
        document.getElementById('edit_cat_name').value = category.name || '';
        document.getElementById('edit_cat_desc').value = category.description || '';
        document.getElementById('edit_cat_active').checked = !!category.is_active;
        document.getElementById('formEditCategory').action = `/admin/categories/${category.id}`;
        openModal('modalEditCategory');
    }

    function openDeleteCategoryModal(categoryId, categoryName) {
        document.getElementById('deleteCategoryName').textContent = categoryName;
        document.getElementById('formDeleteCategory').action = `/admin/categories/${categoryId}`;
        openModal('modalDeleteCategory');
    }
</script>
@endpush
