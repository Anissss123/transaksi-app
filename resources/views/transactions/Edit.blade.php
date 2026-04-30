<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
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
    <h2 style="color:#6f42c1;">Edit Data</h2>

    <form action="/transaksi/{{ $data->id }}" method="POST" class="card p-4 shadow">
        @csrf
        @method('PUT')

        <input type="text" name="customer_name" value="{{ $data->customer_name }}" class="form-control mb-3">
        <input type="number" name="total" value="{{ $data->total }}" class="form-control mb-3">
        <input type="date" name="date" value="{{ $data->date }}" class="form-control mb-3">

        <button class="btn btn-purple">Update</button>
        <a href="/transaksi" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>