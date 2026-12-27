<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentType;
use Illuminate\Http\Request;

class PaymentTypeController extends Controller
{
    public function index()
    {
        $paymentTypes = PaymentType::latest()->get();
        return view('admin.payment_types.index', compact('paymentTypes'));
    }

    public function create()
    {
        return view('admin.payment_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:payment_types,name',
        ], [
            'name.required' => 'Nama tipe pembayaran wajib diisi.',
            'name.unique'   => 'Tipe pembayaran tersebut sudah ada.',
            'name.max'      => 'Nama tipe pembayaran maksimal 100 karakter.',
        ]);

        PaymentType::create($validated);

        return redirect()
            ->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil ditambahkan.');
    }

    public function edit(PaymentType $paymentType)
    {
        return view('admin.payment_types.edit', compact('paymentType'));
    }

    public function update(Request $request, PaymentType $paymentType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:payment_types,name,' . $paymentType->id,
        ], [
            'name.required' => 'Nama tipe pembayaran wajib diisi.',
            'name.unique'   => 'Tipe pembayaran tersebut sudah ada.',
            'name.max'      => 'Nama tipe pembayaran maksimal 100 karakter.',
        ]);

        $paymentType->update($validated);

        return redirect()
            ->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentType $paymentType)
    {
        $paymentType->delete();

        return redirect()
            ->route('admin.payment-types.index')
            ->with('success', 'Tipe pembayaran berhasil dihapus.');
    }
}
