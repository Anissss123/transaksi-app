<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f0ff;
        }
        .navbar {
            background-color: #6f42c1;
        }
        .btn-purple {
            background-color: #6f42c1;
            color: white;
        }
        .btn-purple:hover {
            background-color: #5a32a3;
            color: white;
        }
        .table thead {
            background-color: #6f42c1;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand">Aplikasi Transaksi</span>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="text-center mb-4" style="color:#6f42c1;">Data Transaksi</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="/transaksi/create" class="btn btn-purple mb-3">+ Tambah Data</a>

    <table class="table table-bordered shadow">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        @foreach($data as $d)
            <tr>
                <td>{{ $d->code }}</td>
                <td>{{ $d->customer_name }}</td>
                <td>Rp {{ number_format($d->total) }}</td>
                <td>{{ $d->date }}</td>
                <td>
                    <a href="/transaksi/{{ $d->id }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="/transaksi/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                    <form action="/transaksi/{{ $d->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

</body>
</html>