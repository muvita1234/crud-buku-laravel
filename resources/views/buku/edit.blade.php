@include('layout.header')
<h3>Buat Penerbit</h3>
<form action="{{ route('buku.update', $buku ->id) }}" method="post
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Judul Buku:</label>
        <input type="text" name="judul" placeholder=""value="{{$buku->judul }}">
    </div>

    <div class="form-group">
        <label>Pengarang:</label>
        <input type="text" name="pengarang" id="" value="{{ $buku->pengarang }}">
    </div>

    <div class="form-group">
        <label>Tahun Terbit:</label>
        <input type="text" name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}"> 
    </div>

    <div class="form-group">
        <label>Kategori:</label>
        <select name="kategori_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" {{ ($p->id == $buku->penerbit_id) ? 'selected':''}}>{{ $k->nsms_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Penerbit:</label>
        <select name="penerbit_id">
            <option value="">-- Pilih Penerbit --</option>
            @foreach ($penerbit as $p)
                <option value="{{ $k->id }}"{{ ($p->id == $buku->kategori_id) ? 'selected':''}}>{{ $k->nsms_kategori }}>{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
    </div>

    <br>

    <button type="submit" class="tombol">Simpan</button>
</form>

@include('layout.footer')
<buttom type="submit" class=tombol>Update</button>
</form>
@include('layout.footer')