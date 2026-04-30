<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f0ff; }
        .card { border-top: 5px solid #6f42c1; }
        .btn-purple {
            background-color: #6f42c1;
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <h2 style="color:#6f42c1;">Tambah Data</h2>

    <form action="/transaksi" method="POST" class="card p-4 shadow">
        @csrf

        <div class="mb-3">
            <label>Nama Customer</label>
            <input type="text" name="customer_name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Total</label>
            <input type="number" name="total" class="form-control">
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="date" class="form-control">
        </div>

        <button class="btn btn-purple">Simpan</button>
        <a href="/transaksi" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>