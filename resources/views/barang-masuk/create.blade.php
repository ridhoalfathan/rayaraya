@extends('layouts.main')

@section('title', 'Tambah Barang Masuk - RAYA-E')

@section('styles')
<style>
    .page-header {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1e3a8a;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }
    
    .page-title i {
        color: #22c55e;
    }
    
    .breadcrumb {
        background: none;
        padding: 0;
        margin: 0.5rem 0 0 0;
    }
    
    .breadcrumb-item {
        display: inline-block;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        padding: 0 0.5rem;
        color: #cbd5e1;
    }
    
    .breadcrumb-item a {
        color: #2563EB;
        text-decoration: none;
        font-weight: 600;
    }
    
    .breadcrumb-item.active {
        color: #64748b;
    }
    
    .form-card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.5rem;
        display: block;
        font-size: 0.95rem;
    }
    
    .form-label .required {
        color: #ef4444;
    }
    
    .form-control, .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        outline: none;
    }
    
    .form-text {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.5rem;
        display: block;
    }
    
    .is-invalid {
        border-color: #ef4444 !important;
    }
    
    .invalid-feedback {
        color: #ef4444;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: block;
    }
    
    .serial-preview {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 1.5rem;
        border-radius: 12px;
        border: 2px solid #22c55e;
        margin-top: 1rem;
    }
    
    .preview-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #166534;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .preview-info {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }
    
    .preview-label {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }
    
    .preview-value {
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        font-weight: 700;
        color: #166534;
    }
    
    .serial-examples {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    
    .serial-example {
        background: white;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: #166534;
        font-size: 0.85rem;
    }
    
    .btn-group {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #f1f5f9;
    }
    
    .btn {
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 700;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        cursor: pointer;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(34, 197, 94, 0.4);
    }
    
    .btn-secondary {
        background: #94a3b8;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #64748b;
        transform: translateY(-2px);
        color: white;
    }
    
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        border: none;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }
    
    .alert-danger ul {
        margin: 0.5rem 0 0 1.25rem;
        padding: 0;
    }
    
    .info-box {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        padding: 1rem 1.25rem;
        border-radius: 10px;
        border-left: 4px solid #2563EB;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }
    
    .info-box i {
        font-size: 1.25rem;
        margin-top: 0.125rem;
    }
    
    .input-group {
        position: relative;
    }
    
    .currency-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-weight: 600;
        pointer-events: none;
        z-index: 1;
    }
    
    .form-control.with-currency {
        padding-left: 2.5rem;
    }

    .barang-select-row {
        display: flex;
        align-items: stretch;
        gap: 0.5rem;
    }

    .barang-select-row .form-select {
        flex: 1;
    }

    .btn-add-barang {
        width: 48px;
        min-width: 48px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #2563EB 0%, #1e40af 100%);
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        transition: all 0.25s ease;
    }

    .btn-add-barang:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }

    .quick-modal {
        position: fixed;
        inset: 0;
        z-index: 1100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background: rgba(15, 23, 42, 0.55);
    }

    .quick-modal.show {
        display: flex;
    }

    .quick-modal-panel {
        width: min(720px, 100%);
        max-height: 92vh;
        overflow-y: auto;
        background: white;
        border-radius: 14px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
    }

    .quick-modal-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .quick-modal-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 800;
        color: #1e3a8a;
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .quick-modal-close {
        border: none;
        background: #f1f5f9;
        color: #475569;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .quick-modal-close:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .quick-modal-body {
        padding: 1.5rem;
    }

    .quick-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding-top: 1.25rem;
        border-top: 2px solid #f1f5f9;
    }

    .quick-modal .form-group {
        position: relative;
    }

    .modal-alert {
        display: none;
        background: #fee2e2;
        color: #991b1b;
        padding: 0.875rem 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .modal-alert.show {
        display: block;
    }

    .modal-alert ul {
        margin: 0.5rem 0 0 1.25rem;
        padding: 0;
    }

    .kategori-suggestions {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        max-height: 180px;
        overflow-y: auto;
        z-index: 1200;
        display: none;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.15);
        margin-top: 0.25rem;
    }

    .kategori-suggestions.show {
        display: block;
    }

    .suggestion-item {
        padding: 0.75rem 1rem;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 600;
        color: #1e3a8a;
    }

    .suggestion-item:last-child {
        border-bottom: none;
    }

    .suggestion-item:hover {
        background: rgba(37, 99, 235, 0.08);
        color: #2563EB;
    }
    
    @media (max-width: 768px) {
        .form-card {
            padding: 1.5rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }

        .barang-select-row {
            align-items: stretch;
        }

        .quick-modal-footer {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title">
        <i class="bi bi-box-arrow-in-down-fill"></i>
        Tambah Barang Masuk
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('barang-masuk.index') }}">Barang Masuk</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<!-- Form Card -->
<div class="form-card">
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong><i class="bi bi-exclamation-triangle"></i> Oops!</strong> Ada beberapa masalah dengan input Anda:
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('barang-masuk.store') }}" method="POST" id="formBarangMasuk">
        @csrf
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">
                        Barang <span class="required">*</span>
                    </label>
                    <div class="barang-select-row">
                        <select name="barang_id" id="barang_id" class="form-select @error('barang_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barang as $item)
                            <option value="{{ $item->id }}"
                                    data-kategori="{{ $item->kategori }}"
                                    {{ old('barang_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_barang }} - {{ $item->nama_barang }} ({{ $item->kategori }})
                            </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn-add-barang" id="openBarangModal" title="Tambah barang baru">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    @error('barang_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">
                        Jumlah <span class="required">*</span>
                    </label>
                    <input type="number" 
                           name="jumlah" 
                           id="jumlah" 
                           class="form-control @error('jumlah') is-invalid @enderror" 
                           placeholder="Masukkan jumlah" 
                           value="{{ old('jumlah', 1) }}" 
                           min="1" 
                           required>
                    <small class="form-text">Serial number akan di-generate otomatis sejumlah ini</small>
                    @error('jumlah')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">
                        Harga Beli (per unit) <span class="required">*</span>
                    </label>
                    <div class="input-group">
                        <span class="currency-icon">Rp</span>
                        <input type="text" 
                               name="harga_beli_display" 
                               id="harga-input"
                               class="form-control with-currency @error('harga_beli') is-invalid @enderror" 
                               placeholder="0"
                               value="{{ old('harga_beli') ? number_format(old('harga_beli'), 0, ',', '.') : '' }}" 
                               required>
                        <input type="hidden" name="harga_beli" id="harga-hidden" value="{{ old('harga_beli', 0) }}">
                    </div>
                    @error('harga_beli')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">
                        Tanggal Masuk <span class="required">*</span>
                    </label>
                    <input type="date" 
                           name="tanggal_masuk" 
                           id="tanggal_masuk"
                           class="form-control @error('tanggal_masuk') is-invalid @enderror" 
                           value="{{ old('tanggal_masuk', date('Y-m-d')) }}" 
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('tanggal_masuk')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Supplier</label>
                    <input type="text" 
                           name="supplier" 
                           class="form-control @error('supplier') is-invalid @enderror" 
                           placeholder="Nama supplier (opsional)" 
                           value="{{ old('supplier') }}">
                    @error('supplier')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <!-- Serial Number Preview -->
        <div class="serial-preview" id="serialPreview" style="display: none;">
            <div class="preview-title">
                <i class="bi bi-upc-scan"></i>
                Preview Serial Number
            </div>
            
            <div class="preview-info">
                <div class="preview-label">Format Serial Number</div>
                <div class="preview-value" id="formatPreview">-</div>
            </div>
            
            <div class="preview-info">
                <div class="preview-label">Serial Number yang akan di-generate:</div>
                <div class="serial-examples" id="examplesContainer">
                    <!-- Will be filled by JavaScript -->
                </div>
            </div>
            
        </div>
        
        <div class="info-box">
            <i class="bi bi-info-circle"></i>
            <div>
                <strong>Info:</strong> Serial number akan di-generate otomatis dengan format: 
                <code style="background: rgba(37, 99, 235, 0.1); padding: 0.25rem 0.5rem; border-radius: 4px; font-weight: 700;">{KATEGORI}{YYMMDD}-{URUT}</code>
            </div>
        </div>
        
        <div class="btn-group">
            <a href="{{ route('barang-masuk.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-circle"></i>
                Batal
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>

<div class="quick-modal" id="barangModal" aria-hidden="true">
    <div class="quick-modal-panel" role="dialog" aria-modal="true" aria-labelledby="barangModalTitle">
        <div class="quick-modal-header">
            <h2 class="quick-modal-title" id="barangModalTitle">
                <i class="bi bi-plus-circle-fill"></i>
                Tambah Barang Baru
            </h2>
            <button type="button" class="quick-modal-close" id="closeBarangModal" title="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="quick-modal-body">
            <div class="modal-alert" id="barangModalAlert"></div>

            <form id="quickBarangForm">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Nama Barang <span class="required">*</span>
                            </label>
                            <input type="text"
                                   name="nama_barang"
                                   id="quick_nama_barang"
                                   class="form-control"
                                   placeholder="Contoh: Samsung Smart TV 43 Inch"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Kategori <span class="required">*</span>
                            </label>
                            <input type="text"
                                   name="kategori"
                                   id="quick_kategori"
                                   class="form-control"
                                   placeholder="TV, AC, Kulkas, dll"
                                   required
                                   autocomplete="off">
                            <div id="quickKategoriSuggestions" class="kategori-suggestions">
                                @if(isset($categories) && $categories->count() > 0)
                                    @foreach($categories as $cat)
                                        <div class="suggestion-item" data-value="{{ $cat }}">{{ $cat }}</div>
                                    @endforeach
                                @else
                                    <div class="suggestion-item" data-value="TV">TV</div>
                                    <div class="suggestion-item" data-value="AC">AC</div>
                                    <div class="suggestion-item" data-value="Kulkas">Kulkas</div>
                                    <div class="suggestion-item" data-value="Mesin Cuci">Mesin Cuci</div>
                                    <div class="suggestion-item" data-value="Dispenser">Dispenser</div>
                                @endif
                            </div>
                            <small class="form-text">Kode barang dibuat otomatis dari kategori.</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Merk <span class="required">*</span>
                            </label>
                            <input type="text"
                                   name="merk"
                                   id="quick_merk"
                                   class="form-control"
                                   placeholder="Contoh: Samsung, LG, Sharp"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                Stok Minimum <span class="required">*</span>
                            </label>
                            <input type="number"
                                   name="stok_minimum"
                                   id="quick_stok_minimum"
                                   class="form-control"
                                   value="5"
                                   min="1"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="quick-modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelBarangModal">
                        <i class="bi bi-x-circle"></i>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveQuickBarang">
                        <i class="bi bi-save"></i>
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const barangSelect = document.getElementById('barang_id');
    const jumlahInput = document.getElementById('jumlah');
    const tanggalInput = document.getElementById('tanggal_masuk');
    const serialPreview = document.getElementById('serialPreview');
    const formatPreview = document.getElementById('formatPreview');
    const examplesContainer = document.getElementById('examplesContainer');
    const form = document.getElementById('formBarangMasuk');
    const openBarangModal = document.getElementById('openBarangModal');
    const barangModal = document.getElementById('barangModal');
    const closeBarangModal = document.getElementById('closeBarangModal');
    const cancelBarangModal = document.getElementById('cancelBarangModal');
    const quickBarangForm = document.getElementById('quickBarangForm');
    const saveQuickBarang = document.getElementById('saveQuickBarang');
    const barangModalAlert = document.getElementById('barangModalAlert');
    const quickNamaBarang = document.getElementById('quick_nama_barang');
    const quickKategoriInput = document.getElementById('quick_kategori');
    const quickKategoriSuggestions = document.getElementById('quickKategoriSuggestions');
    const quickStokMinimum = document.getElementById('quick_stok_minimum');

    function showBarangModal() {
        barangModal.classList.add('show');
        barangModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        clearModalAlert();
        setTimeout(() => quickNamaBarang.focus(), 50);
    }

    function hideBarangModal() {
        barangModal.classList.remove('show');
        barangModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        quickKategoriSuggestions.classList.remove('show');
    }

    function clearModalAlert() {
        barangModalAlert.classList.remove('show');
        barangModalAlert.innerHTML = '';
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showModalErrors(errors) {
        const messages = [];

        if (errors && typeof errors === 'object') {
            Object.values(errors).forEach(group => {
                group.forEach(message => messages.push(message));
            });
        }

        barangModalAlert.innerHTML = messages.length
            ? `<strong>Data belum lengkap:</strong><ul>${messages.map(message => `<li>${escapeHtml(message)}</li>`).join('')}</ul>`
            : '<strong>Gagal menyimpan barang.</strong> Coba periksa lagi datanya.';
        barangModalAlert.classList.add('show');
    }

    function addKategoriSuggestion(kategori) {
        if (!kategori) {
            return;
        }

        const exists = Array.from(quickKategoriSuggestions.querySelectorAll('.suggestion-item'))
            .some(item => item.getAttribute('data-value').toLowerCase() === kategori.toLowerCase());

        if (!exists) {
            const item = document.createElement('div');
            item.className = 'suggestion-item';
            item.dataset.value = kategori;
            item.textContent = kategori;
            item.addEventListener('click', function() {
                quickKategoriInput.value = this.dataset.value;
                quickKategoriSuggestions.classList.remove('show');
            });
            quickKategoriSuggestions.appendChild(item);
        }
    }

    openBarangModal.addEventListener('click', showBarangModal);
    closeBarangModal.addEventListener('click', hideBarangModal);
    cancelBarangModal.addEventListener('click', hideBarangModal);

    barangModal.addEventListener('click', function(e) {
        if (e.target === barangModal) {
            hideBarangModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && barangModal.classList.contains('show')) {
            hideBarangModal();
        }
    });

    quickKategoriInput.addEventListener('focus', function() {
        quickKategoriSuggestions.classList.add('show');
    });

    quickKategoriInput.addEventListener('input', function() {
        const value = this.value.toLowerCase();
        const items = quickKategoriSuggestions.querySelectorAll('.suggestion-item');
        let hasMatch = false;

        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(value)) {
                item.style.display = 'block';
                hasMatch = true;
            } else {
                item.style.display = 'none';
            }
        });

        if (hasMatch || value === '') {
            quickKategoriSuggestions.classList.add('show');
        } else {
            quickKategoriSuggestions.classList.remove('show');
        }
    });

    quickKategoriSuggestions.querySelectorAll('.suggestion-item').forEach(item => {
        item.addEventListener('click', function() {
            quickKategoriInput.value = this.dataset.value;
            quickKategoriSuggestions.classList.remove('show');
        });
    });

    document.addEventListener('click', function(e) {
        if (!quickKategoriInput.contains(e.target) && !quickKategoriSuggestions.contains(e.target)) {
            quickKategoriSuggestions.classList.remove('show');
        }
    });

    quickBarangForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        clearModalAlert();

        saveQuickBarang.disabled = true;
        saveQuickBarang.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan...';

        try {
            const response = await fetch('{{ route('barang-masuk.barang.store') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: new FormData(quickBarangForm),
            });

            const data = await response.json();

            if (!response.ok) {
                showModalErrors(data.errors);
                return;
            }

            const option = new Option(data.barang.label, data.barang.id, true, true);
            option.dataset.kategori = data.barang.kategori;
            barangSelect.add(option);
            barangSelect.value = data.barang.id;
            addKategoriSuggestion(data.barang.kategori);
            updatePreview();

            quickBarangForm.reset();
            quickStokMinimum.value = '5';
            hideBarangModal();
        } catch (error) {
            barangModalAlert.innerHTML = '<strong>Gagal menyimpan barang.</strong> Koneksi atau server sedang bermasalah.';
            barangModalAlert.classList.add('show');
        } finally {
            saveQuickBarang.disabled = false;
            saveQuickBarang.innerHTML = '<i class="bi bi-save"></i> Simpan Barang';
        }
    });
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    tanggalInput.setAttribute('min', today);
    
    // Validate date on change
    tanggalInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const currentDate = new Date(today);
        
        if (selectedDate < currentDate) {
            alert('Tanggal masuk tidak boleh sebelum hari ini!');
            this.value = today;
        }
    });
    
    // Validate on form submit
    form.addEventListener('submit', function(e) {
        const selectedDate = new Date(tanggalInput.value);
        const currentDate = new Date(today);
        
        if (selectedDate < currentDate) {
            e.preventDefault();
            alert('Tanggal masuk tidak boleh sebelum hari ini!');
            tanggalInput.focus();
            return false;
        }
    });
    
    // Format Harga dengan Thousand Separator
    const hargaInput = document.getElementById('harga-input');
    const hargaHidden = document.getElementById('harga-hidden');
    
    if (hargaInput && hargaHidden) {
        hargaInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^\d]/g, '');
            this.value = formatNumber(value);
            hargaHidden.value = value;
        });
        
        hargaInput.addEventListener('blur', function() {
            if (this.value === '' || this.value === '0') {
                this.value = '0';
                hargaHidden.value = '0';
            }
        });
        
        // Set initial value if exists
        const initialValue = hargaHidden.value;
        if (initialValue && initialValue !== '0') {
            hargaInput.value = formatNumber(initialValue);
        }
    }
    
    // Format number with thousand separator
    function formatNumber(num) {
        return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    
    // Update preview when any input changes
    function updatePreview() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        const kategori = selectedOption.getAttribute('data-kategori');
        const jumlah = parseInt(jumlahInput.value) || 0;
        const tanggal = new Date(tanggalInput.value);
        
        if (!kategori || !jumlah || isNaN(tanggal.getTime())) {
            serialPreview.style.display = 'none';
            return;
        }
        
        // Show preview
        serialPreview.style.display = 'block';
        
        // Generate format
        const prefix = kategori.substring(0, 3).toUpperCase();
        const yy = tanggal.getFullYear().toString().slice(-2);
        const mm = String(tanggal.getMonth() + 1).padStart(2, '0');
        const dd = String(tanggal.getDate()).padStart(2, '0');
        const dateCode = yy + mm + dd;
        
        const format = `${prefix}${dateCode}-XXXX`;
        formatPreview.textContent = format;
        
        // Generate examples
        examplesContainer.innerHTML = '';
        const maxExamples = Math.min(jumlah, 5);
        
        for (let i = 1; i <= maxExamples; i++) {
            const exampleSerial = `${prefix}${dateCode}-${String(i).padStart(4, '0')}`;
            const span = document.createElement('span');
            span.className = 'serial-example';
            span.textContent = exampleSerial;
            examplesContainer.appendChild(span);
        }
        
        if (jumlah > 5) {
            const moreSpan = document.createElement('span');
            moreSpan.className = 'serial-example';
            moreSpan.style.background = 'transparent';
            moreSpan.style.color = '#64748b';
            moreSpan.textContent = `... dan ${jumlah - 5} lainnya`;
            examplesContainer.appendChild(moreSpan);
        }
    }
    
    // Add event listeners
    barangSelect.addEventListener('change', updatePreview);
    jumlahInput.addEventListener('input', updatePreview);
    tanggalInput.addEventListener('change', updatePreview);
    
    // Initial update if values exist
    if (barangSelect.value && jumlahInput.value && tanggalInput.value) {
        updatePreview();
    }
});
</script>
@endsection
