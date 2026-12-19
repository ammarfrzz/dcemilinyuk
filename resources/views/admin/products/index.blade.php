@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
    {{-- Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Manajemen Produk</h1>
            <p class="page-subtitle">Daftar inventaris makanan beku lengkap dengan informasi stok dan harga.</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn-primary" onclick="openModal('modalAddProduct')">
                <i class="fa-solid fa-plus"></i> Tambah Produk
            </button>
        </div>
    </div>

    {{-- Filter Toolbar (Optional search & category filter) --}}
    <div class="toolbar-row">
        <form action="{{ route('admin.products.index') }}" method="GET" class="toolbar-left">
            <div class="search-input-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" 
                       name="search" 
                       class="search-input" 
                       placeholder="Cari nama produk atau SKU..." 
                       value="{{ request('search') }}">
            </div>
            <select name="category" class="filter-select" onchange="this.form.submit()">
                <option value="Semua" {{ request('category') == 'Semua' ? 'selected' : '' }}>Kategori: Semua</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->name }}" {{ request('category') == $cat->name ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Table Card --}}
    <div class="content-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">FOTO</th>
                        <th>PRODUK & SKU</th>
                        <th>KATEGORI</th>
                        <th>HARGA SATUAN</th>
                        <th>STOK</th>
                        <th>STATUS</th>
                        <th style="text-align: center; width: 110px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->image_url }}" 
                                     alt="{{ $product->name }}" 
                                     class="product-photo-thumb"
                                     loading="lazy"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?w=120&auto=format&fit=crop&fm=webp&q=80';">
                            </td>
                            <td class="product-info-cell">
                                <div class="prod-title">{{ $product->name }}</div>
                                <div class="prod-sku">{{ $product->sku ?? 'SKU-00' . $product->id }}</div>
                            </td>
                            <td>{{ $product->display_category }}</td>
                            <td class="price-text">{{ $product->formatted_price }}</td>
                            <td>{{ $product->stock }} Pcs</td>
                            <td>
                                <span class="badge {{ $product->status_class }}">
                                    {{ $product->status_label }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <div class="product-action-buttons">
                                    <button type="button" 
                                            class="btn-icon-edit" 
                                            title="Edit Produk"
                                            aria-label="Edit Produk {{ $product->name }}"
                                            onclick="openEditProductModal({{ json_encode($product) }}, {{ json_encode($product->image_url) }})">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <button type="button"
                                            class="btn-icon-delete"
                                            title="Hapus Produk"
                                            aria-label="Hapus Produk {{ $product->name }}"
                                            onclick="openDeleteProductModal({{ $product->id }}, {{ json_encode($product->name) }})">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 36px;">
                                Belum ada data produk tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="table-footer-row">
            <div class="table-footer-info">
                Menampilkan {{ $products->count() }} dari {{ $totalProductsCount }} Produk
            </div>
            <div class="table-footer-pagination">
                @include('admin.partials.pagination', ['paginator' => $products])
            </div>
        </div>
    </div>
@endsection

@section('modals')
    {{-- Modal Tambah Produk --}}
    <div class="modal-backdrop" id="modalAddProduct">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Produk Baru</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalAddProduct')">&times;</button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_form" value="add">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="add_name">Nama Produk</label>
                        <input type="text" name="name" id="add_name" class="form-input" placeholder="Contoh: Nugget Ayam Premium" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_image">Gambar Produk (Opsional)</label>
                        <input type="file" name="image" id="add_image" class="form-input" accept="image/jpeg,image/png,image/webp">
                        <small style="display: block; margin-top: 6px; font-size: 12px; color: #94a3b8;">Format JPG, PNG, atau WEBP. Maksimal 2MB.</small>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="add_sku">SKU (Opsional)</label>
                            <input type="text" name="sku" id="add_sku" class="form-input" placeholder="Contoh: NUG-001">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="add_category">Kategori</label>
                            <select name="category_name" id="add_category" class="form-select-full" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="add_price">Harga Satuan (Rp)</label>
                            <input type="number" name="price" id="add_price" class="form-input" placeholder="Contoh: 48000" min="0" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="add_stock">Stok Awal</label>
                            <input type="number" name="stock" id="add_stock" class="form-input" placeholder="Contoh: 45" min="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_min_stock">Ambang Batas Minimum Restock</label>
                        <input type="number" name="min_stock" id="add_min_stock" class="form-input" value="10" min="1">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="add_desc">Deskripsi Singkat</label>
                        <textarea name="description" id="add_desc" class="form-textarea" rows="3" placeholder="Informasi rasa, bahan, dan kemasan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalAddProduct')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Produk --}}
    <div class="modal-backdrop" id="modalEditProduct">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">Edit Data Produk</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalEditProduct')">&times;</button>
            </div>
            <form id="formEditProduct" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="edit_name">Nama Produk</label>
                        <input type="text" name="name" id="edit_name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_image">Gambar Produk</label>
                        <div class="edit-image-preview-wrap">
                            <img id="edit_image_preview" src="" alt="Preview gambar produk" class="edit-image-preview">
                        </div>
                        <input type="file" name="image" id="edit_image" class="form-input" accept="image/jpeg,image/png,image/webp">
                        <small style="display: block; margin-top: 6px; font-size: 12px; color: #94a3b8;">Biarkan kosong jika tidak ingin mengganti gambar. Format JPG, PNG, atau WEBP, maksimal 2MB.</small>
                        <label style="display: flex; align-items: center; gap: 8px; margin-top: 10px; font-size: 13px; color: #64748b; font-weight: 500; cursor: pointer;">
                            <input type="checkbox" name="remove_image" id="edit_remove_image" value="1">
                            Hapus gambar saat ini
                        </label>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label class="form-label" for="edit_sku">SKU</label>
                            <input type="text" name="sku" id="edit_sku" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="edit_category">Kategori</label>
                            <select name="category_name" id="edit_category" class="form-select-full" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_price">Harga Satuan (Rp)</label>
                        <input type="number" name="price" id="edit_price" class="form-input" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_min_stock">Ambang Batas Minimum</label>
                        <input type="number" name="min_stock" id="edit_min_stock" class="form-input" min="1" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_desc">Deskripsi Singkat</label>
                        <textarea name="description" id="edit_desc" class="form-textarea" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalEditProduct')">Batal</button>
                    <button type="submit" class="btn-primary">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus Produk --}}
    <div class="modal-backdrop" id="modalDeleteProduct">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3 class="modal-title">Hapus Produk</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalDeleteProduct')">&times;</button>
            </div>
            <form id="formDeleteProduct" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 42px; height: 42px; border-radius: 12px; background-color: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-trash-can"></i>
                        </div>
                        <p style="font-size: 14px; color: #475569; margin: 0; line-height: 1.6;">
                            Apakah Anda yakin ingin menghapus produk <strong id="deleteProductName" style="color: #0f172a;"></strong>?
                            <br><span style="color: #dc2626; font-size: 13px;">Tindakan ini tidak dapat dibatalkan.</span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalDeleteProduct')">Batal</button>
                    <button type="submit" class="btn-danger">Hapus Produk</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    @if ($errors->any() && old('_form') === 'add')
        document.addEventListener('DOMContentLoaded', function () {
            openModal('modalAddProduct');
        });
    @endif

    function openDeleteProductModal(productId, productName) {
        document.getElementById('deleteProductName').textContent = productName;
        document.getElementById('formDeleteProduct').action = `/admin/products/${productId}`;
        openModal('modalDeleteProduct');
    }

    const editImageInput = document.getElementById('edit_image');
    const editImagePreview = document.getElementById('edit_image_preview');
    const editRemoveImage = document.getElementById('edit_remove_image');

    if (editImageInput) {
        editImageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                editRemoveImage.checked = false;
                editImagePreview.src = URL.createObjectURL(this.files[0]);
            }
        });
    }

    if (editRemoveImage) {
        editRemoveImage.addEventListener('change', function () {
            if (this.checked) {
                editImageInput.value = '';
                editImagePreview.style.visibility = 'hidden';
            } else {
                editImagePreview.style.visibility = 'visible';
            }
        });
    }

    function openEditProductModal(product, imageUrl) {
        document.getElementById('edit_image').value = '';
        document.getElementById('edit_remove_image').checked = false;
        editImagePreview.src = imageUrl || '';
        editImagePreview.style.visibility = 'visible';
        document.getElementById('edit_name').value = product.name || '';
        document.getElementById('edit_sku').value = product.sku || ('DC-00' + (product.id || ''));
        
        const catSelect = document.getElementById('edit_category');
        const targetCat = (product.display_category || product.category_name || product.category || '').toLowerCase();
        for (let i = 0; i < catSelect.options.length; i++) {
            if (catSelect.options[i].value.toLowerCase() === targetCat) {
                catSelect.selectedIndex = i;
                break;
            }
        }
        
        document.getElementById('edit_price').value = product.price || 0;
        document.getElementById('edit_min_stock').value = product.min_stock || 10;
        document.getElementById('edit_desc').value = product.description || '';
        document.getElementById('formEditProduct').action = `/admin/products/${product.id}`;
        openModal('modalEditProduct');
    }
</script>
@endpush
