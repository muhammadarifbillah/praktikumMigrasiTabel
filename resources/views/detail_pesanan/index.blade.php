<!DOCTYPE html>
<html>
<head>
    <title>Data Detail Pesanan</title>
</head>
<body>
    <h2>Data Detail Pesanan</h2>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID Pesanan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr>
                <td>{{ $d->id }}</td>
                <td>{{ $d->pesanan_id }}</td>
                <td>{{ $d->produk->nama ?? '-' }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ number_format($d->harga_satuan, 2) }}</td>
                <td>{{ number_format($d->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
