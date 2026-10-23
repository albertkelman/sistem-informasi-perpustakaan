<h1>Daftar Buku</h1>
<table border="1" cellpadding="6">
    <tr>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Kategori</th>
        <th>Stok</th>
    </tr>
    
    @foreach ($books as $book)
    <tr>
        <td>{{ $book->title }}</td>
        <td>{{ $book->author }}</td>
        <td>{{ $book->category->name }}</td>
        <td>{{ $book->stok }}</td>
    </tr>

    @endforeach
</table>