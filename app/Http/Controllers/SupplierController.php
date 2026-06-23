<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $activeSuppliers = Supplier::where('is_active', true)->orderBy('supplier_name')->get();
        $inactiveSuppliers = Supplier::where('is_active', false)->orderBy('supplier_name')->get();

        return view('supplier', compact('activeSuppliers', 'inactiveSuppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_code' => 'required|unique:suppliers,supplier_code',
            'supplier_name' => 'required|string|max:150',
            'pic_name'      => 'nullable|string|max:150',
            'phone_number'  => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:150',
            'address'       => 'nullable|string',
        ]);

        Supplier::create([
            'supplier_code' => $request->supplier_code,
            'supplier_name' => $request->supplier_name,
            'pic_name'      => $request->pic_name,
            'phone_number'  => $request->phone_number,
            'email'         => $request->email,
            'address'       => $request->address,
            'is_active'     => true,
        ]);

        return back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'supplier_code' => 'required|unique:suppliers,supplier_code,' . $supplier->id,
            'supplier_name' => 'required|string|max:150',
            'pic_name'      => 'nullable|string|max:150',
            'phone_number'  => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:150',
            'address'       => 'nullable|string',
        ]);

        $supplier->update($request->all());

        return back()->with('success', 'Supplier berhasil diupdate.');
    }

    public function toggleStatus($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->is_active = !$supplier->is_active;
        $supplier->save();

        return back()->with('success', 'Status supplier berhasil diubah.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier berhasil dihapus permanen.');
    }
}