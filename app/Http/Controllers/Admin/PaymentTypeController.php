<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentType;

class PaymentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paymentTypes = PaymentType::all();
        return view('admin.payment_types.index', compact('paymentTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.payment_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        PaymentType::create([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $paymentType = PaymentType::findOrFail($id); //database
        return view('admin.payment_types.show', compact('paymentType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) //route
    {
        $paymentType = PaymentType::findOrFail($id);
        return view('admin.payment_types.edit', compact('paymentType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) //menampung inputan dari form edit
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $paymentType = PaymentType::findOrFail($id);
        $paymentType->update([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $paymentType = PaymentType::findOrFail($id);
        $paymentType->delete();
        return redirect()->route('admin.payment-types.index')->with('success', 'Tipe pembayaran berhasil dihapus');
    }
}
