<div class="form-grid">
    <div class="form-group">
        <label for="siswa_id" class="form-label">Siswa <span class="required">*</span></label>
        <select id="siswa_id" name="siswa_id" class="form-control" required>
            <option value="">Pilih Siswa</option>
            @foreach ($siswa as $s)
                <option value="{{ $s->id }}" {{ old('siswa_id', $kunjungan->siswa_id ?? '') == $s->id ? 'selected' : '' }}>
                    {{ $s->nama }} - {{ $s->kelas }}
                </option>
            @endforeach
        </select>
        @error('siswa_id')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="obat_id" class="form-label">Obat / Perlengkapan P3K <span class="required">*</span></label>
        <select id="obat_id" name="obat_id" class="form-control" required>
            <option value="">Pilih Obat</option>
            @foreach ($obat as $o)
                <option value="{{ $o->id }}" {{ old('obat_id', $kunjungan->obat_id ?? '') == $o->id ? 'selected' : '' }}>
                    {{ $o->nama_obat }} (stok: {{ $o->jumlah_stok }} {{ $o->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan <span class="required">*</span></label>
        <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control" value="{{ old('tanggal_kunjungan', isset($kunjungan) && $kunjungan->tanggal_kunjungan ? $kunjungan->tanggal_kunjungan->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('tanggal_kunjungan')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="jumlah_obat" class="form-label">Jumlah Obat <span class="required">*</span></label>
        <input type="number" id="jumlah_obat" name="jumlah_obat" class="form-control" min="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}" required>
        @error('jumlah_obat')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <label for="keluhan" class="form-label">Keluhan Siswa <span class="required">*</span></label>
        <textarea id="keluhan" name="keluhan" class="form-control" style="height: 100px; resize: vertical;" required placeholder="Ceritakan keluhan sakit yang dirasakan siswa...">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
        @error('keluhan')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
</div>
