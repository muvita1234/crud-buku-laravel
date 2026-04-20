@include('layout.header')
<h3>Penerbit</h3>

<a href="{{ route('penerbit.create') }}" class="tombol">Tambah</a>

<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama Penerbit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($allPenerbit as $key => $r)
        <tr>
            <td style="text-align: center;">{{ $key + 1 }}</td>
            
            {{-- PERBAIKAN: Ganti nsms_penerbit menjadi nama_penerbit agar sesuai database --}}
            <td>{{ $r->nama_penerbit }}</td>
            
            <td>
                <form action="{{ route('penerbit.destroy', $r->id) }}" method="POST" style="display: inline;">
                    <a href="{{ route('penerbit.show', $r->id) }}" class="tombol">Detail</a>
                    <a href="{{ route('penerbit.edit', $r->id) }}" class="tombol">Edit</a>

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="tombol" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" style="text-align: center;">Data penerbit belum ada</td>
        </tr>
        @endforelse
    </tbody>
</table>

@include('layout.footer')