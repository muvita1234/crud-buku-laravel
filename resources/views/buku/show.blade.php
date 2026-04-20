@include('layout.header')
<h3>Detail Buku</h3>
<table>
    <tbody>
        <tr>
            <td width="150px">Judul Buku</td>
            <td width="2px">:</td>
            <td>{{ $buku->nama_buku }}</td>
        </tr>
    </tbody>
</table>
@include('layout.footer')