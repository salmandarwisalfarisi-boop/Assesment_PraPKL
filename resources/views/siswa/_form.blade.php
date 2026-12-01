<div class="form-grid">
    <div class="form-group">
        <label for="nama" class="form-label">Nama Siswa <span class="required">*</span></label>
        <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $siswa->nama ?? '') }}" required placeholder="Nama lengkap siswa">
        @error('nama')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="kelas" class="form-label">Kelas <span class="required">*</span></label>
        <input type="text" id="kelas" name="kelas" class="form-control" value="{{ old('kelas', $siswa->kelas ?? '') }}" required placeholder="Contoh: XI PPLG 1">
        @error('kelas')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="jurusan" class="form-label">Jurusan <span class="required">*</span></label>
        <input type="text" id="jurusan" name="jurusan" class="form-control" value="{{ old('jurusan', $siswa->jurusan ?? '') }}" required placeholder="Contoh: PPLG / RPL">
        @error('jurusan')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
        <div class="radio-group">
            <label class="radio-label">
                <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? 'L') == 'L' ? 'checked' : '' }}>
                Laki-laki
            </label>
            <label class="radio-label">
                <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'checked' : '' }}>
                Perempuan
            </label>
        </div>
        @error('jenis_kelamin')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="no_hp" class="form-label">No. HP Siswa / Orang Tua </label>
        <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp', $siswa->no_hp ?? '') }}" inputmode="numeric" pattern="[0-9]*" maxlength="20" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Contoh: 08123456789">
        @error('no_hp')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
</div>
