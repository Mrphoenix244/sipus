<div class="grid grid-2">
    <div class="form-row"><label>Kode Buku</label><input name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku ?? '') }}" required></div>
    <div class="form-row"><label>ISBN</label><input name="isbn" value="{{ old('isbn', $buku->isbn ?? '') }}"></div>
    <div class="form-row"><label>Judul</label><input name="judul" value="{{ old('judul', $buku->judul ?? '') }}" required></div>
    <div class="form-row"><label>Pengarang</label><input name="pengarang" value="{{ old('pengarang', $buku->pengarang ?? '') }}" required></div>
    <div class="form-row"><label>Penerbit</label><input name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}"></div>
    <div class="form-row"><label>Tahun Terbit</label><input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}"></div>
    <div class="form-row"><label>Kategori</label><select name="id_kategori" required>@foreach($kategori as $k)<option value="{{ $k->id }}" @selected(old('id_kategori', $buku->id_kategori ?? '') == $k->id)>{{ $k->nama_kategori }}</option>@endforeach</select></div>
    <div class="form-row"><label>Rak</label><select name="id_rak" required>@foreach($rak as $r)<option value="{{ $r->id }}" @selected(old('id_rak', $buku->id_rak ?? '') == $r->id)>{{ $r->kode_rak }} - {{ $r->nama_rak }}</option>@endforeach</select></div>
    <div class="form-row"><label>Stok</label><input type="number" min="0" name="stok" value="{{ old('stok', $buku->stok ?? 0) }}" required></div>
</div>
<div class="form-row"><label>Deskripsi</label><textarea name="deskripsi">{{ old('deskripsi', $buku->deskripsi ?? '') }}</textarea></div>
<button class="btn" type="submit">Simpan</button>
<a class="btn light" href="{{ route('buku.index') }}">Batal</a>
