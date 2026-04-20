@include('layout.header')

<div class="container">
    <h3>Buat Kategori</h3>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf <div class="form-group">
            <label for="nama_kategori">Nama Kategori:</label>
            
            <input type="text" 
                   name="nama_kategori" 
                   id="nama_kategori" 
                   placeholder="Masukkan nama kategori" 
                   class="form-control" 
                   required>
        </div>

        <div class="button-group">
            <button type="submit" class="tombol tombol-primary">
                <i class="fa fa-save"></i> Simpan
            </button>
            <a href="{{ route('kategori.index') }}" class="tombol tombol-secondary">Kembali</a>
        </div>
    </form>

    <div class="footer">
        &copy; 2026 Hari aya
    </div>
</div>

@include('layout.footer')