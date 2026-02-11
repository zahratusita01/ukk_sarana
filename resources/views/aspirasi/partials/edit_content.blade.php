<form id="editAspirasiForm" action="{{ route('siswa.aspirasi.update', $aspirasi) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="id_kategori">Kategori</label>
        <select name="id_kategori" id="id_kategori" class="form-control" required>
            <option value="">Pilih Kategori</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id_kategori }}" {{ $aspirasi->id_kategori == $kategori->id_kategori ? 'selected' : '' }}>
                    {{ $kategori->ket_kategori }}
                </option>
            @endforeach
        </select>
        @error('id_kategori')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="lokasi">Lokasi</label>
        <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ $aspirasi->lokasi }}" maxlength="50" required>
        @error('lokasi')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="ket">Keterangan</label>
        <textarea name="ket" id="ket" class="form-control" rows="4" maxlength="50" required>{{ $aspirasi->ket }}</textarea>
        @error('ket')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="gambar">Gambar</label>
        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
        <small class="form-text text-muted">Format: JPG, JPEG, PNG. Ukuran maksimal: 2MB</small>
        @error('gambar')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Update Aspirasi</button>
    </div>
</form>

<script>
// Handle form submission via AJAX
document.getElementById('editAspirasiForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    var form = this;
    var formData = new FormData(form);
    var url = form.getAttribute('action');
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function(response) {
        if (!response.ok) {
            return response.text().then(function(text) {
                throw new Error(text);
            });
        }
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            // Close modal
            $('#editAspirasiModal').modal('hide');
            // Show success message
            alert('Aspirasi berhasil diupdate');
            // Reload page setelah 1 detik
            setTimeout(function() {
                window.location.reload();
            }, 1000);
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        alert('Gagal mengupdate aspirasi. Coba lagi.');
    });
});
</script>
