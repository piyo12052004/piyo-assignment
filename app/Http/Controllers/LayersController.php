<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayersRequest;
use App\Http\Requests\UpdateLayersRequest;
use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class LayersController extends Controller
{
    public function index(Request $request)
    {
        return view('module.layers');
    }

    public function show($id)
    {
        $layers = Layup::with([
            'layers',
            'supplier'
        ])->findOrFail($id);

        return view('module.layers', compact('layers'));
    }

    public function store(StoreLayersRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            $layer = Layer::create($data);

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Layer berhasil ditambahkan');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(UpdateLayersRequest $request, $id)
    {
        try {

            $layer = Layer::findOrFail($id);

            $layer->update([
                'layer_order' => $request->layer_order,
                'thickness'   => $request->thickness,
                'width'       => $request->width,
                'angle'       => $request->angle,
            ]);

            return redirect()
                ->back()
                ->with('success', 'Layer berhasil diupdate');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', 'Gagal update layer: ' . $e->getMessage());
        }
    }

    public function delete($id){
        try {
            $layups = Layer::findOrFail($id);
            $layups->delete();
    
            return redirect()->back()
                ->with('success', 'Layups berhasil dihapus');
    
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }
}
