<!DOCTYPE html>
<html>
<head>
    <title>Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f0ff; }
        .card { border-left: 5px solid #6f42c1; }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 style="color:#6f42c1;">Detail Transaksi</h3>

        <p><b>Kode:</b> {{ $data->code }}</p>
        <p><b>Nama:</b> {{ $data->customer_name }}</p>
        <p><b>Total:</b> Rp {{ number_format($data->total) }}</p>
        <p><b>Tanggal:</b> {{ $data->date }}</p>

        <a href="/transaksi" class="btn btn-purple">Kembali</a>
    </div>
</div>

</body>
</html>