@include('layout.header')

<h3>Buat Penerbit</h3>

{{-- Bagian untuk menampilkan error jika ada yang kosong --}}
@if ($errors->any())
    <div style="color:red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('penerbit.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Penerbit:</label>
        {{-- Sesuai gambar error kamu, 'name' harus nsms_penerbit agar terbaca oleh Controller --}}
        <input type="text" 
               name="nsms_penerbit" 
               value="{{ old('nsms_penerbit') }}" 
               placeholder="Masukkan nama penerbit"
               style="display: block; width: 100%; padding: 8px; margin-top: 5px;">
    </div>

    <div class="form-action" style="margin-top: 20px;">
        {{-- Pastikan class 'tombol' dan 'tombol-batal' sudah ada di CSS kamu --}}
        <button type="submit" class="tombol" style="cursor: pointer;">Simpan</button>
        <a href="{{ route('penerbit.index') }}" class="tombol-batal" style="text-decoration: none; margin-left: 10px;">Batal</a>
    </div>

</form>

@include('layout.footer')