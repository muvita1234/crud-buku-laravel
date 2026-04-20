@include('layout.header')

<style>
    /* Style Tombol Lonjong */
    .container .btn-aksi-custom {
        text-decoration: none !important;
        font-family: sans-serif;
        font-weight: bold;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        
        background-color: #efefef !important; 
        color: #000000 !important;
        
        padding: 8px 25px !important;
        border-radius: 50px !important;
        border: none !important;
        cursor: pointer;
        transition: 0.2s;
    }

    .container .btn-aksi-custom:hover {
        background-color: #dcdcdc !important;
    }

    /* Style Tabel Sesuai Gambar */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-family: sans-serif;
        border: 1px solid #ddd;
    }

    .table-custom thead tr {
        /* Warna Biru Slate sesuai gambar yang kamu kirim */
        background-color: #33475b !important; 
        color: white !important;
    }

    .table-custom th {
        padding: 15px;
        text-align: left;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
    }

    .table-custom tbody tr {
        background-color: #ffffff;
        border-bottom: 1px solid #eee;
    }

    .table-custom td {
        padding: 12px 15px;
        color: #333;
    }

    .text-center {
        text-align: center !important;
    }
</style>

<div class="container" style="padding-top: 20px;">
    <h3 style="color: #33475b;">Daftar Buku</h3>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('buku.create') }}" style="text-decoration: none; background: #2ecc71; color: white; padding: 10px 15px; border-radius: 4px; display: inline-block; font-weight: bold;">
            <i class="fa fa-plus"></i> Tambah Buku
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table class="table-custom">
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">No.</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($allBuku as $key => $r)
            <tr>
                <td class="text-center">{{ $key + 1 }}</td>
                <td>{{ $r->judul }}</td>
                <td>{{ $r->pengarang }}</td>
                <td>
                    <div style="display: flex; gap: 8px; justify-content: center;">
                        
                        <a href="{{ route('buku.show', $r->id) }}" class="btn-aksi-custom">
                            Detail
                        </a>
                        
                        <a href="{{ route('buku.edit', $r->id) }}" class="btn-aksi-custom">
                            Edit
                        </a>

                        <form action="{{ route('buku.destroy', $r->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-aksi-custom">
                                Hapus
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center" style="padding: 40px; color: #999;">
                    Belum ada data buku yang tersimpan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('layout.footer')