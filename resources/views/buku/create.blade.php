@include('layout.header')

<h3>Tambah Buku</h3>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('buku.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" value="{{ old('judul') }}">
    </div>

    <div class="form-group">
        <label>Pengarang</label>
        <input type="text" name="pengarang" value="{{ old('pengarang') }}">
    </div>

    <div class="form-group">
        <label>Tahun</label>
        <input type="text" name="tahun_terbit" value="{{ old('tahun_terbit') }}">
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="kategori_id">
            <option value="">-- Pilih --</option>
            {{-- Perbaikan: variabel $kategoris dan nama_kategori --}}
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Penerbit</label>
        <select name="penerbit_id">
            <option value="">-- Pilih --</option>
            {{-- Perbaikan: variabel $penerbits --}}
            @foreach($penerbits as $p)
                <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-action">
        <button type="submit" class="tombol">Simpan</button>
        <a href="{{ route('buku.index') }}" class="tombol-batal">Batal</a>
    </div>

</form>

@include('layout.footer')