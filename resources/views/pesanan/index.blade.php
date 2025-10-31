<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan</title>
</head>
<body>
    <h2>Data Pesanan</h2>
    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal Pesanan</th>
                <th>Nama Pelanggan</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesanan as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->tanggal_pesanan }}</td>
                <td>{{ $p->pelanggan->nama ?? '-' }}</td>
                <td>{{ number_format($p->total_harga, 2) }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
