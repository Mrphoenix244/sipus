<div class="grid grid-2">
    <div class="form-row"><label>Nomor Anggota</label><input name="nomor_anggota" value="{{ old('nomor_anggota', $anggota->nomor_anggota ?? '') }}" required></div>
    <div class="form-row"><label>Nama</label><input name="nama" value="{{ old('nama', $anggota->nama ?? '') }}" required></div>
    <div class="form-row"><label>Jenis Anggota</label><select name="jenis_anggota"><option value="siswa" @selected(old('jenis_anggota', $anggota->jenis_anggota ?? '')==='siswa')>Siswa</option><option value="guru" @selected(old('jenis_anggota', $anggota->jenis_anggota ?? '')==='guru')>Guru</option><option value="petugas" @selected(old('jenis_anggota', $anggota->jenis_anggota ?? '')==='petugas')>Petugas</option></select></div>
    <div class="form-row"><label>NIS/NIP</label><input name="nis_nip" value="{{ old('nis_nip', $anggota->nis_nip ?? '') }}"></div>
    <div class="form-row"><label>Kelas</label><input name="kelas" value="{{ old('kelas', $anggota->kelas ?? '') }}"></div>
    <div class="form-row"><label>Jurusan</label><input name="jurusan" value="{{ old('jurusan', $anggota->jurusan ?? '') }}"></div>
    <div class="form-row"><label>Jenis Kelamin</label><select name="jenis_kelamin"><option value="">-</option><option value="L" @selected(old('jenis_kelamin', $anggota->jenis_kelamin ?? '')==='L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin', $anggota->jenis_kelamin ?? '')==='P')>Perempuan</option></select></div>
    <div class="form-row"><label>No. HP</label><input name="no_hp" value="{{ old('no_hp', $anggota->no_hp ?? '') }}"></div>
    <div class="form-row"><label>Status</label><select name="status"><option value="aktif" @selected(old('status', $anggota->status ?? 'aktif')==='aktif')>Aktif</option><option value="nonaktif" @selected(old('status', $anggota->status ?? '')==='nonaktif')>Nonaktif</option></select></div>
</div>
<div class="form-row"><label>Alamat</label><textarea name="alamat">{{ old('alamat', $anggota->alamat ?? '') }}</textarea></div>
<button class="btn" type="submit">Simpan</button>
<a class="btn light" href="{{ route('anggota.index') }}">Batal</a>
