{{-- Bagian Foto (Tampil di atas secara rapi & simetris) --}}
<div class="row mb-4 pb-3 border-bottom align-items-center" style="border-color: #f1e5d7 !important;">
    @if (!empty($product->foto))
        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
            <label class="form-label fw-bold small text-muted d-block mb-2">
                Foto Produk Saat Ini
            </label>
            <div class="d-inline-block p-1 rounded-4 shadow-sm bg-white" style="border: 1px solid #f1e5d7;">
                <img src="{{ asset('storage/' . $product->foto) }}"
                    class="rounded-4"
                    style="width: 110px; height: 110px; object-fit: cover;">
            </div>
        </div>
    @endif

    <div class="{{ !empty($product->foto) ? 'col-md-6' : 'col-md-12' }}">
        <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
            Unggah / Ganti Foto
        </label>
        <div class="input-group">
            <input type="file"
                name="foto"
                onchange="previewImage(this)"
                class="form-control @error('foto') is-invalid @enderror"
                style="border-color: #f1e5d7; padding: 0.6rem 1rem; border-radius: 12px; background-color: #fdfbf7; font-size: 0.85rem;">
        </div>
        @error('foto')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
        @enderror
        
        {{-- Pratinjau kecil jika foto baru dipilih --}}
        <div id="preview-container" class="mt-2" style="display: none;">
            <span class="small text-muted d-block mb-1">Pratinjau Foto Baru:</span>
            <img id="preview" class="rounded-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover; border: 1px solid #f1e5d7;">
        </div>
    </div>
</div>

{{-- Bagian Form Teks ke Bawah Secara Rapi --}}
<div class="mb-3">
    <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
        Nama Produk
    </label>
    <input type="text" name="nama"
        class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama', $product->nama ?? '') }}"
        placeholder="Contoh: Flower Bento Cake"
        style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 12px; background-color: #fdfbf7;">
    @error('nama')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- Bahan Utama --}}
<div class="mb-3">
    <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
        Bahan Utama
    </label>
    <input type="text" name="bahan"
        class="form-control @error('bahan') is-invalid @enderror"
        value="{{ old('bahan', $product->bahan ?? '') }}"
        placeholder="Contoh: Tepung terigu, mentega, telur, cokelat"
        style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 12px; background-color: #fdfbf7;">
    @error('bahan')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- Jenis Selai / Filling --}}
<div class="mb-3">
    <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
        Jenis Selai / Filling
    </label>
    <input type="text" name="selai"
        class="form-control @error('selai') is-invalid @enderror"
        value="{{ old('selai', $product->selai ?? '') }}"
        placeholder="Contoh: Choco Ganache / Selai Stroberi"
        style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 12px; background-color: #fdfbf7;">
    @error('selai')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- Deskripsi / Detail Kue --}}
<div class="mb-3">
    <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
        Deskripsi / Detail Kue
    </label>
    <textarea name="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror"
        placeholder="Soft sponge cake dengan hiasan..."
        style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 12px; background-color: #fdfbf7;">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

{{-- Harga Pokok & Harga Jual (Otomatis Margin 30%) --}}
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
            Harga Pokok
        </label>
        <div class="input-group">
            <span class="input-group-text" style="background-color: #faf5ee; border-color: #f1e5d7; border-radius: 12px 0 0 12px; color: var(--primary-dark); font-weight: 600; font-size: 0.85rem;">Rp</span>
            <input type="number" name="harga_beli" id="hargaPokok"
                class="form-control @error('harga_beli') is-invalid @enderror"
                value="{{ old('harga_beli', $product->harga_beli ?? '') }}"
                placeholder="69000"
                style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 0 12px 12px 0; background-color: #fdfbf7;">
        </div>
        @error('harga_beli')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
        @enderror
    </div>
    
    <div class="col-md-6">
        <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
            Harga Jual (Otomatis 30%)
        </label>
        <div class="input-group">
            <span class="input-group-text" style="background-color: #faf5ee; border-color: #f1e5d7; border-radius: 12px 0 0 12px; color: var(--primary-dark); font-weight: 600; font-size: 0.85rem;">Rp</span>
            <input type="number" name="harga_jual" id="hargaJual" readonly
                class="form-control @error('harga_jual') is-invalid @enderror"
                value="{{ old('harga_jual', $product->harga_jual ?? '') }}"
                placeholder="Otomatis"
                style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 0 12px 12px 0; background-color: #f4eee3;">
        </div>
        @error('harga_jual')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold" style="color: var(--primary-dark); font-size: 0.875rem;">
        Stok Produk
    </label>
    <input type="number" name="stok"
        class="form-control @error('stok') is-invalid @enderror"
        value="{{ old('stok', $product->stok ?? '') }}"
        placeholder="Jumlah stok"
        style="border-color: #f1e5d7; padding: 0.65rem 1rem; border-radius: 12px; background-color: #fdfbf7;">
    @error('stok')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<style>
    .form-control:focus {
        border-color: var(--brand-warm) !important;
        box-shadow: 0 0 0 0.25rem rgba(217, 119, 6, 0.15) !important;
    }
</style>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    const container = document.getElementById('preview-container');
    const file = input.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
}

// Script Hitung Otomatis Harga Jual (Margin 30%)
document.addEventListener('DOMContentLoaded', function () {
    const inputHargaPokok = document.getElementById('hargaPokok');
    const inputHargaJual = document.getElementById('hargaJual');
    const marginKeuntungan = 0.30; // 30%

    function hitungOtomatisHargaJual() {
        let hargaPokok = parseFloat(inputHargaPokok.value) || 0;
        if (hargaPokok > 0) {
            let hargaJual = hargaPokok + (hargaPokok * marginKeuntungan);
            inputHargaJual.value = Math.round(hargaJual);
        } else {
            inputHargaJual.value = '';
        }
    }

    if (inputHargaPokok && inputHargaJual) {
        hitungOtomatisHargaJual();
        inputHargaPokok.addEventListener('input', hitungOtomatisHargaJual);
    }
});
</script>