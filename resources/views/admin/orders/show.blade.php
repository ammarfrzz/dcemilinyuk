@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    {{-- Header --}}
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Detail Pesanan</h1>
            <p class="page-subtitle">
                No. Pesanan <strong style="color: #0f172a;">{{ $order->order_number }}</strong>
            </p>
        </div>
        <div class="page-actions order-detail-actions">
            <button type="button"
                    class="btn-primary"
                    onclick="openStatusModal({{ $order->id }}, '{{ $order->order_number }}', '{{ $order->status }}')">
                <i class="fa-solid fa-pen-to-square"></i> Ubah Status
            </button>
            <button type="button" class="btn-danger"
                    onclick="openDeleteModal({{ $order->id }}, '{{ $order->order_number }}')">
                <i class="fa-solid fa-trash-can"></i> Hapus Pesanan
            </button>
            <a href="{{ route('admin.orders.index') }}" class="btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat Pesanan
            </a>
        </div>
    </div>

    {{-- Ringkasan Status --}}
    <div class="order-detail-grid">
        {{-- Informasi Pesanan --}}
        <div class="content-card order-detail-card">
            <h2 class="card-title">
                <i class="fa-solid fa-receipt"></i> Informasi Pesanan
            </h2>
            <div class="detail-info-list">
                <div class="detail-info-row">
                    <span class="detail-info-label">No. Pesanan</span>
                    <span class="detail-info-value">{{ $order->order_number }}</span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Tanggal Pesanan</span>
                    <span class="detail-info-value">
                        {{ $order->order_date ? $order->order_date->translatedFormat('d M Y, H:i').' WIB' : '-' }}
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Status Pesanan</span>
                    <span class="detail-info-value">
                        <span class="badge {{ $order->status_badge_class }}">{{ $order->status }}</span>
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Metode Pembayaran</span>
                    <span class="detail-info-value">{{ $order->payment_method_label }}</span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Catatan Pesanan</span>
                    <span class="detail-info-value {{ $order->order_notes ? '' : 'muted' }}">
                        {{ $order->order_notes ?: 'Tidak ada catatan' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Data Pemesan --}}
        <div class="content-card order-detail-card">
            <h2 class="card-title">
                <i class="fa-solid fa-user"></i> Data Pemesan
            </h2>
            <div class="detail-info-list">
                <div class="detail-info-row">
                    <span class="detail-info-label">Nama Pemesan</span>
                    <span class="detail-info-value">{{ $order->customer_name }}</span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">No. WhatsApp / HP</span>
                    <span class="detail-info-value">{{ $order->customer_phone }}</span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Email</span>
                    <span class="detail-info-value {{ $order->customer_email ? '' : 'muted' }}">
                        {{ $order->customer_email ?: 'Tidak ada email' }}
                    </span>
                </div>
                <div class="detail-info-row">
                    <span class="detail-info-label">Alamat Pengiriman</span>
                    <span class="detail-info-value">{{ $order->shipping_address }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Produk --}}
    <div class="content-card" style="margin-bottom: 20px;">
        <div class="content-card-header">
            <h2 class="card-title" style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-box-open" style="color: #ff6a00;"></i> Daftar Produk
            </h2>
            <span class="badge badge-secondary">{{ $order->items_count }} item</span>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NAMA PRODUK</th>
                        <th>HARGA SATUAN</th>
                        <th>JUMLAH</th>
                        <th>SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($order->items->isNotEmpty())
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="text-bold">{{ $item->product_name }}</td>
                                <td>{{ $item->formatted_unit_price }}</td>
                                <td>{{ $item->quantity }}x</td>
                                <td class="price-text">{{ $item->formatted_subtotal }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td class="text-bold">{{ $order->product_name }}</td>
                            <td>{{ $order->formatted_unit_price }}</td>
                            <td>{{ $order->items_count }}x</td>
                            <td class="price-text">
                                Rp {{ number_format($order->unit_price * $order->items_count, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ringkasan Pembayaran --}}
    <div class="content-card">
        <div class="content-card-header">
            <h2 class="card-title" style="display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-wallet" style="color: #ff6a00;"></i> Rincian Pembayaran
            </h2>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <tbody>
                    <tr>
                        <td style="width: 70%; color: #64748b; font-weight: 500;">Subtotal Produk</td>
                        <td class="price-text" style="text-align: right;">{{ $order->formatted_subtotal }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: 500;">Biaya Pengiriman</td>
                        <td class="price-text" style="text-align: right;">{{ $order->formatted_shipping_fee }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b; font-weight: 500;">Biaya Layanan</td>
                        <td class="price-text" style="text-align: right;">{{ $order->formatted_service_fee }}</td>
                    </tr>
                    <tr class="order-summary-total-row">
                        <td>Total Pembayaran</td>
                        <td style="text-align: right;">{{ $order->formatted_total }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
    {{-- Modal Hapus Pesanan --}}
    <div class="modal-backdrop" id="modalDeleteOrder">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3 class="modal-title">Hapus Pesanan</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalDeleteOrder')">&times;</button>
            </div>
            <form id="formDeleteOrder" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <div style="display: flex; align-items: flex-start; gap: 14px;">
                        <div style="width: 42px; height: 42px; border-radius: 12px; background-color: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                            <i class="fa-solid fa-trash-can"></i>
                        </div>
                        <p style="font-size: 14px; color: #475569; margin: 0; line-height: 1.6;">
                            Apakah Anda yakin ingin menghapus pesanan <strong id="deleteOrderNumber" style="color: #0f172a;"></strong> dari riwayat?
                            <br><span style="color: #dc2626; font-size: 13px;">Tindakan ini tidak dapat dibatalkan.</span>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalDeleteOrder')">Batal</button>
                    <button type="submit" class="btn-danger">Hapus Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Ubah Status --}}
    <div class="modal-backdrop" id="modalChangeStatus">
        <div class="modal-box" style="max-width: 420px;">
            <div class="modal-header">
                <h3 class="modal-title">Ubah Status Pesanan</h3>
                <button type="button" class="modal-close-btn" onclick="closeModal('modalChangeStatus')">&times;</button>
            </div>
            <form id="formChangeStatus" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <p style="font-size: 14px; color: #64748b; margin-bottom: 16px;">
                        Pilih status baru untuk pesanan <strong id="modalOrderNumber" style="color: #0f172a;"></strong>:
                    </p>
                    <div class="form-group">
                        <label class="form-label" for="orderStatusSelect">Status Pesanan</label>
                        <select name="status" id="orderStatusSelect" class="form-select-full">
                            <option value="Diproses" {{ $order->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Dikirim" {{ $order->status === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                            <option value="Selesai" {{ $order->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal('modalChangeStatus')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openDeleteModal(orderId, orderNumber) {
        document.getElementById('deleteOrderNumber').textContent = orderNumber;
        document.getElementById('formDeleteOrder').action = `/admin/orders/${orderId}`;
        openModal('modalDeleteOrder');
    }

    function openStatusModal(orderId, orderNumber, currentStatus) {
        document.getElementById('modalOrderNumber').textContent = orderNumber;
        document.getElementById('orderStatusSelect').value = currentStatus;
        document.getElementById('formChangeStatus').action = `/admin/orders/${orderId}/status`;
        openModal('modalChangeStatus');
    }
</script>
@endpush
