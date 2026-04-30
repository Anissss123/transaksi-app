<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $data = Transaction::all();
        return view('transactions.index', compact('data'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        // ✅ VALIDASI (hapus code)
        $request->validate([
            'customer_name' => 'required',
            'total' => 'required|numeric',
            'date' => 'required|date'
        ]);

        // ✅ AUTO CODE
        $last = Transaction::latest()->first();

        if ($last) {
            $lastNumber = (int) substr($last->code, 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $kode = 'TRX' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // ✅ SIMPAN DATA
        Transaction::create([
            'code' => $kode,
            'customer_name' => $request->customer_name,
            'total' => $request->total,
            'date' => $request->date
        ]);

        return redirect('/transaksi')->with('success', 'Data berhasil ditambahkan');
    }

    public function show($id)
    {
        $data = Transaction::findOrFail($id);
        return view('transactions.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Transaction::findOrFail($id);
        return view('transactions.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        // ✅ VALIDASI (hapus code)
        $request->validate([
            'customer_name' => 'required',
            'total' => 'required|numeric',
            'date' => 'required|date'
        ]);

        $data = Transaction::findOrFail($id);

        // ✅ UPDATE TANPA CODE
        $data->update([
            'customer_name' => $request->customer_name,
            'total' => $request->total,
            'date' => $request->date
        ]);

        return redirect('/transaksi')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Transaction::destroy($id);
        return redirect('/transaksi')->with('success', 'Data berhasil dihapus');
    }
}