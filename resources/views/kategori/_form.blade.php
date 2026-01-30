@csrf

<div class="form-group">
    <label for="ket_kategori">Keterangan Kategori</label>
    <input type="text" name="ket_kategori" id="ket_kategori" class="form-control" value="{{ old('ket_kategori', $kategori->ket_kategori ?? '') }}" required>
    @error('ket_kategori')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
