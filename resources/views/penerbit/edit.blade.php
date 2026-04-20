@include('layout.header')

<h3>Edit Penerbit</h3>

{{-- Menampilkan error jika validasi gagal --}}
@if ($errors->any())
    <div style="color:red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('penerbit.update', $penerbit->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama Penerbit:</label>
        {{-- 1. Name harus 'nsms_penerbit' agar sesuai dengan Controller --}}
        {{-- 2. Gunakan old() agar jika error, inputan terakhir tidak hilang --}}
        <input type="text" 
               name="nsms_penerbit" 
               value="{{ old('nsms_penerbit', $penerbit->nama_penerbit) }}"
               style="display: block; width: 100%; padding: 8px; margin-top: 5px;">
    </div>

    <div class="form-action" style="margin-top: 20px;">
        {{-- Perbaikan: 'button' bukan 'buttom' --}}
        <button type="submit" class="tombol">Update</button>
        <a href="{{ route('penerbit.index') }}" class="tombol-batal" style="margin-left: 10px; text-decoration: none;">Batal</a>
    </div>
</form>

@include('layout.footer')