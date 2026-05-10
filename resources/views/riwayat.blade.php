<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat QR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-center mb-4">Riwayat QR Code</h2>

    <a href="/" class="btn btn-primary mb-3">Kembali</a>

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Jenis QR</th>
                <th>Isi QR</th>
                <th>Hasil Scan</th>
                <th>QR Code</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->jenis_qr }}</td>
                    <td>{{ $item->isi_qr }}</td>
                    <td>{{ $item->hasil_qr }}</td>
                    <td>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($item->hasil_qr) }}">
                    </td>
                    <td>{{ $item->created_at }}</td>
                    <td>
                        <a href="/hapus/{{ $item->id }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>