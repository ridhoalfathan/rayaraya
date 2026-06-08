@extends('layouts.main')

@section('title', 'Barang Masuk - RAYA-E')

@section('styles')
<style>
    .harga-modal {
        position: fixed;
        inset: 0;
        z-index: 1100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background: rgba(15, 23, 42, 0.55);
    }

    .harga-modal.show {
        display: flex;
    }

    .harga-modal-panel {
        width: min(640px, 100%);
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }

    .harga-modal-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .harga-modal-title {
        margin: 0;
        color: #1e3a8a;
        font-size: 1.1rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .harga-modal-close {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .harga-modal-close:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .harga-modal-body {
        padding: 1.5rem;
    }

    .harga-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin: 1.25rem 0;
    }

    .harga-info-box {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem;
    }

    .harga-info-label {
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
    }

    .harga-info-value {
        color: #1e3a8a;
        font-size: 1.15rem;
        font-weight: 900;
    }

    .harga-form-label {
        color: #334155;
        font-weight: 800;
        margin-bottom: 0.5rem;
        display: block;
    }

    .harga-input-group {
        position: relative;
    }

    .harga-currency {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #2563EB;
        font-weight: 900;
        pointer-events: none;
    }

    .harga-input {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        font-size: 1rem;
        font-weight: 700;
        transition: all 0.25s ease;
    }

    .harga-input:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }

    .harga-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 2px solid #f1f5f9;
    }

    .harga-btn {
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1.25rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .harga-btn-secondary {
        background: #94a3b8;
        color: #ffffff;
    }

    .harga-btn-secondary:hover {
        background: #64748b;
    }

    .harga-btn-primary {
        background: linear-gradient(135deg, #2563EB 0%, #1e40af 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .harga-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }

    .harga-error {
        color: #dc2626;
        display: block;
        margin-top: 0.5rem;
        font-weight: 700;
        font-size: 0.85rem;
    }

    @media (max-width: 768px) {
        .harga-info-grid {
            grid-template-columns: 1fr;
        }

        .harga-modal-footer {
            flex-direction: column;
        }

        .harga-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
@php
    $updateHargaJual = session('update_harga_jual');
@endphp

<!-- Alerts -->
@if(session('success'))
<div class="alert-box alert-box-success">
    <i class="bi bi-check-circle-fill"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div class="alert-box alert-box-danger">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-box-arrow-in-down-fill"></i>
        Barang Masuk
    </h1>
    <a href="{{ route('barang-masuk.create') }}" class="btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Barang Masuk
    </a>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-responsive">
        @if($barangMasuk->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NO TRANSAKSI</th>
                    <th>TANGGAL</th>
                    <th>BARANG</th>
                    <th>KATEGORI</th>
                    <th>JUMLAH</th>
                    <th>HARGA BELI</th>
                    <th>TOTAL</th>
                    <th>SUPPLIER</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangMasuk as $index => $item)
                <tr>
                    <td>{{ $barangMasuk->firstItem() + $index }}</td>
                    <td>
                        <strong style="font-family: 'Courier New', monospace; color: #2563EB;">
                            {{ $item->nomor_transaksi }}
                        </strong>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ $item->barang->nama_barang }}</strong><br>
                        <small style="color: #64748b;">{{ $item->barang->kode_barang }}</small>
                    </td>
                    <td>
                        <span class="badge-category">
                            {{ $item->barang->kategori }}
                        </span>
                    </td>
                    <td><strong>{{ $item->jumlah }}</strong> Unit</td>
                    <td style="color: #ef4444; font-weight: 600;">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td><strong style="color: #10b981;">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong></td>
                    <td>{{ $item->supplier ?? '-' }}</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('barang-masuk.show', $item->id) }}" class="btn-action btn-action-view" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('barang-masuk.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Serial numbers akan ikut terhapus!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-action-delete" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h4>Tidak Ada Data</h4>
            <p>Belum ada transaksi barang masuk. Klik tombol "Tambah Barang Masuk" untuk menambah data.</p>
        </div>
        @endif
    </div>
</div>

<!-- Pagination -->
@if($barangMasuk->count() > 0)
<div class="pagination-wrap">
    {{ $barangMasuk->links('pagination::bootstrap-5') }}
</div>
@endif

@if($updateHargaJual)
<div class="harga-modal show" id="hargaJualModal" aria-hidden="false">
    <div class="harga-modal-panel" role="dialog" aria-modal="true" aria-labelledby="hargaJualModalTitle">
        <div class="harga-modal-header">
            <h2 class="harga-modal-title" id="hargaJualModalTitle">
                <i class="bi bi-tags-fill"></i>
                Update Harga Jual
            </h2>
            <button type="button" class="harga-modal-close" id="closeHargaJualModal" title="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="harga-modal-body">
            <strong style="color:#1e3a8a;">{{ $updateHargaJual['kode_barang'] }} - {{ $updateHargaJual['nama_barang'] }}</strong>
            <div style="color:#64748b; margin-top:0.25rem;">Kategori: {{ $updateHargaJual['kategori'] }}</div>

            <div class="harga-info-grid">
                <div class="harga-info-box">
                    <div class="harga-info-label">Harga Jual Saat Ini</div>
                    <div class="harga-info-value">Rp {{ number_format($updateHargaJual['harga_jual_lama'], 0, ',', '.') }}</div>
                </div>
                <div class="harga-info-box">
                    <div class="harga-info-label">Harga Beli Transaksi</div>
                    <div class="harga-info-value">Rp {{ number_format($updateHargaJual['harga_beli'], 0, ',', '.') }}</div>
                </div>
            </div>

            <form action="{{ route('barang-masuk.harga-jual.update') }}" method="POST" id="hargaJualForm">
                @csrf
                <input type="hidden" name="barang_id" value="{{ $updateHargaJual['barang_id'] }}">
                <input type="hidden" name="harga_beli_referensi" value="{{ $updateHargaJual['harga_beli'] }}">

                <label class="harga-form-label" for="hargaJualInput">Harga Jual Baru</label>
                <div class="harga-input-group">
                    <span class="harga-currency">Rp</span>
                    <input type="text"
                           id="hargaJualInput"
                           class="harga-input @error('harga_jual') is-invalid @enderror"
                           value="{{ old('harga_jual') !== null ? number_format((float) old('harga_jual'), 0, ',', '.') : number_format($updateHargaJual['harga_jual_lama'], 0, ',', '.') }}"
                           placeholder="0"
                           required>
                    <input type="hidden"
                           name="harga_jual"
                           id="hargaJualHidden"
                           value="{{ old('harga_jual', $updateHargaJual['harga_jual_lama']) }}">
                </div>
                @error('harga_jual')
                    <span class="harga-error">{{ $message }}</span>
                @enderror

                <div class="harga-modal-footer">
                    <button type="button" class="harga-btn harga-btn-secondary" id="skipHargaJualUpdate">
                        <i class="bi bi-arrow-right-circle"></i>
                        Lewati
                    </button>
                    <button type="submit" class="harga-btn harga-btn-primary">
                        <i class="bi bi-save"></i>
                        Simpan Harga Jual
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('hargaJualModal');
    const closeButton = document.getElementById('closeHargaJualModal');
    const skipButton = document.getElementById('skipHargaJualUpdate');
    const hargaInput = document.getElementById('hargaJualInput');
    const hargaHidden = document.getElementById('hargaJualHidden');
    const form = document.getElementById('hargaJualForm');

    document.body.style.overflow = 'hidden';
    setTimeout(() => hargaInput.focus(), 50);

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function formatNumber(value) {
        return value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function syncHargaValue() {
        const value = hargaInput.value.replace(/[^\d]/g, '');
        hargaInput.value = formatNumber(value);
        hargaHidden.value = value || '0';
    }

    closeButton.addEventListener('click', closeModal);
    skipButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });

    hargaInput.addEventListener('input', syncHargaValue);
    hargaInput.addEventListener('blur', function() {
        if (hargaInput.value === '') {
            hargaInput.value = '0';
            hargaHidden.value = '0';
        }
    });

    form.addEventListener('submit', syncHargaValue);
});
</script>
@endif
@endsection
