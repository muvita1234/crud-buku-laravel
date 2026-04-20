@include('layout.header')

<div class="container">
    {{-- Hapus bagian navigasi <ul> di sini jika sudah ada di header --}}
    
    <div style="padding: 20px;">
        <h3 style="margin-top: 0;">Daftar Kategori</h3>

        {{-- Tombol Tambah --}}
        <div style="margin-bottom: 20px;">
            <a href="{{ route('kategori.create') }}" class="tombol tombol-primary">
                <i class="fa fa-plus"></i> Tambah Kategori Baru
            </a>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div style="background: #2ecc71; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #e74c3c; color: white; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel --}}
        <table>
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">NO.</th>
                    <th>NAMA KATEGORI</th>
                    <th style="text-align: center; width: 250px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($allKategori as $key => $item)
                <tr>
                    <td style="text-align: center;">{{ $allKategori->firstItem() + $key }}</td>
                    <td><strong>{{ $item->nama_kategori }}</strong></td>
                    <td>
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <a href="{{ route('kategori.show', $item->id) }}" class="tombol" style="background: #3498db; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px;">Detail</a>
                            <a href="{{ route('kategori.edit', $item->id) }}" class="tombol" style="background: #f39c12; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px;">Edit</a>
                            
                            <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tombol" style="background: #e74c3c; color: white; padding: 6px 12px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center; padding: 20px;">Data kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $allKategori->links() }}
        </div>
    </div>
</div>

@include('layout.footer')