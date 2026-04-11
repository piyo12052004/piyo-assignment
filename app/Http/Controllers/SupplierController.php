<?php

namespace App\Http\Controllers;

// request
use App\Http\Requests\SupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
// model
use App\Models\Supplier;
use Illuminate\Http\Request;
// use PDO;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        // SEARCH
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $suppliers = $query
            ->latest()
            ->paginate(5)
            ->appends($request->all()); // penting agar search tidak hilang saat pagination

        return view('module.suppliers', compact('suppliers'));
    }

    public function store(SupplierRequest $request)
    {
        Supplier::create($request->validated());

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    public function update(UpdateSupplierRequest $request, $id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->update($request->validated());

            return redirect()->route('suppliers.index')
                ->with('success', 'Supplier berhasil diupdate');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat update');
        }
    }

    public function delete($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return redirect()->route('suppliers.index')
                ->with('success', 'Supplier berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }

    public function export(Supplier $supplier)
    {
        $supplier->load('layups.layers');
        $data = [
            'supplier' => [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'layups' => $supplier->layups->map(function ($layup) {
                    return [
                        'id' => $layup->id,
                        'name' => $layup->name,
                        'layers' => $layup->layers->map(function ($layer) {
                            return [
                                'layer_order' => $layer->layer_order,
                                'thickness' => $layer->thickness,
                                'width' => $layer->width,
                                'angle' => $layer->angle,
                            ];
                        })->values()
                    ];
                })->values()
            ]
        ];

        $result = [
            'nama_suplayers' => $supplier->name,
            'data' => $data
        ];
        return response()->json($result);
    }

    public function export_all(Request $request)
    {
        $suppliers = Supplier::with('layups.layers')->get();

        $data = $suppliers->map(function ($supplier) {
            return [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'layups' => $supplier->layups->map(function ($layup) {
                    return [
                        'id' => $layup->id,
                        'name' => $layup->name,
                        'layers' => $layup->layers->map(function ($layer) {
                            return [
                                'layer_order' => $layer->layer_order,
                                'thickness' => $layer->thickness,
                                'width' => $layer->width,
                                'angle' => $layer->angle,
                            ];
                        })->values()
                    ];
                })->values()
            ];
        });
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}
