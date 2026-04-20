<div style="display: flex; gap: 5px; justify-content: center;">
    <a href="{{ route('kategori.show', $r->id) }}" class="tombol" title="Detail">
        <i class="fa fa-eye"></i>
    </a>

    <a href="{{ route('kategori.edit', $r->id) }}" class="tombol" title="Edit">
        <i class="fa fa-edit"></i>
    </a>

    <form action="{{ route('kategori.destroy', $r->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="tombol tombol-danger" onclick="return confirm('Yakin ingin menghapus?')">
            <i class="fa fa-trash"></i>
        </button>
    </form>
</div>