<div class="form-grid">
    <div class="form-group">
        <label for="nama_obat" class="form-label">Nama Obat / Perlengkapan <span class="required">*</span></label>
        <input type="text" id="nama_obat" name="nama_obat" class="form-control" value="{{ old('nama_obat', $obat->nama_obat ?? '') }}" required placeholder="Contoh: Paracetamol">
        @error('nama_obat')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="kategori" class="form-label">Kategori <span class="required">*</span></label>
        <input type="text" id="kategori" name="kategori" class="form-control" value="{{ old('kategori', $obat->kategori ?? '') }}" required placeholder="Contoh: Obat Demam, Obat Maag, Perlengkapan P3K">
        @error('kategori')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="jumlah_stok" class="form-label">Jumlah Stok <span class="required">*</span></label>
        <input type="number" id="jumlah_stok" name="jumlah_stok" class="form-control" min="0" value="{{ old('jumlah_stok', $obat->jumlah_stok ?? 0) }}" required placeholder="Jumlah stok">
        @error('jumlah_stok')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="satuan" class="form-label">Satuan <span class="required">*</span></label>
        <input type="text" id="satuan" name="satuan" class="form-control" value="{{ old('satuan', $obat->satuan ?? '') }}" required placeholder="Contoh: tablet, pcs, botol, sachet">
        @error('satuan')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa (Opsional)</label>
        <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" class="form-control" value="{{ old('tanggal_kadaluarsa', isset($obat->tanggal_kadaluarsa) ? \Carbon\Carbon::parse($obat->tanggal_kadaluarsa)->format('Y-m-d') : '') }}">
        @error('tanggal_kadaluarsa')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="gambar" class="form-label">Gambar Obat (Opsional)</label>
        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
        @error('gambar')
            <div class="form-error">{{ $message }}</div>
        @enderror

        @if (!empty($obat->gambar))
            <div class="image-preview-container" style="margin-top: 8px;">
                <span style="font-size: 0.85rem; color: var(--muted);">Gambar saat ini:</span>
                @if (file_exists(public_path('assets/obat/' . $obat->gambar)))
                    <img src="{{ asset('assets/obat/' . $obat->gambar) }}" alt="{{ $obat->nama_obat }}" class="current-image-preview">
                @else
                    <img src="{{ asset('storage/' . $obat->gambar) }}" alt="{{ $obat->nama_obat }}" class="current-image-preview">
                @endif
            </div>
        @endif
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
</div>
