<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $keyword   = $request->input('search', '');
        $perPage   = 10;

        $materials = Material::query()
            ->when($keyword, fn($q) => $q->search($keyword))
            ->orderBy('material_name')
            ->paginate($perPage);

        if ($request->expectsJson()) {
            return response()->json([
                'data'         => $materials->items(),
                'current_page' => $materials->currentPage(),
                'last_page'    => $materials->lastPage(),
                'total'        => $materials->total(),
                'per_page'     => $materials->perPage(),
            ]);
        }

        return view('warehouse.material.index', compact('materials'));
    }

public function store(Request $request)
    {
        $validated = $request->validate([
            'material_name' => 'required|string|max:150|unique:materials,material_name',
            'dimensi'       => 'required|in:Dimensi,THK,Diameter',
            'thk'           => 'nullable|numeric|min:0',
            'diameter'      => 'nullable|numeric|min:0',
            'satuan_ukur'   => 'required|in:mm,cm,m,inch',
        ], [
            'material_name.unique' => 'Nama material ini sudah terdaftar di sistem!'
        ]);

        if ($validated['dimensi'] !== 'THK')      $validated['thk']      = 0;
        if ($validated['dimensi'] !== 'Diameter')  $validated['diameter'] = 0;

        $material = Material::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil ditambahkan!',
            'data'    => [
                'id'            => $material->id,
                'material_name' => $material->material_name,
            ]
        ]);
    }

    public function update(Request $request, string $id)
    {
        $material = Material::findOrFail($id);

        $validated = $request->validate([
            'material_name' => 'required|string|max:150',
            'dimensi'       => 'required|in:Dimensi,THK,Diameter',
            'thk'           => 'nullable|numeric|min:0',
            'diameter'      => 'nullable|numeric|min:0',
            'satuan_ukur'   => 'required|in:mm,cm,m,inch',
        ]);

        if ($validated['dimensi'] !== 'THK')      $validated['thk']      = 0;
        if ($validated['dimensi'] !== 'Diameter')  $validated['diameter'] = 0;

        $material->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil diperbarui!',
        ]);
    }

    public function destroy(string $id)
    {
        Material::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil dihapus!',
        ]);
    }
}