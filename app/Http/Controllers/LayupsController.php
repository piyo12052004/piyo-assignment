<?php

namespace App\Http\Controllers;

use App\Exports\SupplierExcelExport;
use App\Http\Requests\StoreLayupsRequest;
use App\Http\Requests\UpdateLayupsRequest;
use App\Models\Layer;
use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Http\Request;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
// use App\Imports\LayupAnalyzeImport;
// use SebastianBergmann\Environment\Console;

class LayupsController extends Controller
{
    public function index(Request $request)
    {
        return view('module.layups');
    }
    public function show($id)
    {

        $supplier = Supplier::with([
            'layups',
        ])->findOrFail($id);

        return view('module.layups', compact('supplier'));
    }
    public function store(StoreLayupsRequest $request)
    {


        try {
            $exists = Layup::where('supplier_id', $request->supplier_id)
                ->where('name', $request->name)
                ->exists();

            if ($exists) {
                return back()->with('error', 'Layup sudah ada untuk supplier ini, tidak boleh duplikat.');
            }
            $layup = Layup::create($request->validated());

            return redirect()->back()->with('success', 'Layup berhasil dibuat');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi Kesalahan Pada Pengambilan Data');
        }
    }
    public function update(UpdateLayupsRequest $request, $id)
    {
        try {
            $layups = Layup::findOrFail($id);
            $layups->update($request->validated());

            return redirect()->back()
                ->with('success', 'Layups berhasil diupdate');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat update');
        }
    }

    public function delete($id)
    {
        try {
            $layups = Layup::findOrFail($id);
            $layups->delete();

            return redirect()->back()
                ->with('success', 'Layups berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }

    public function import(Request $request)
    {
        $file = $request->file('file');
        dd($file);
        return response()->json([
            'status' => 'success',
            'message' => 'Import berhasil'
        ]);
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'id_suplayers' => 'required|exists:suppliers,id',
            'file' => 'required|mimes:xlsx'
        ]);

        // 1. Ambil supplier + relasi
        $supplier = Supplier::with('layups.layers')
            ->findOrFail($request->id_suplayers);

        // 2. Ambil data Excel
        $rows = Excel::toArray([], $request->file('file'))[0];

        // 3. hapus header
        $data_excel = array_slice($rows, 1);

        // =====================================
        // 4. MAP DATABASE (GROUP PER LAYUP)
        // =====================================
        $dbMap = [];
        foreach ($supplier->layups as $layup) {

            $dbMap[$layup->name] = [];

            foreach ($layup->layers as $layer) {
                $dbMap[$layup->name][] = [
                    'id_layup' => (int) $layup->id,
                    'layer_order' => (int) $layer->layer_order,
                    'thickness' => (float) $layer->thickness,
                    'width' => (float) $layer->width,
                    'angle' => (float) $layer->angle,
                ];
            }
        }
        // =====================================
        // 5. MAP EXCEL (GROUP PER LAYUP)
        // =====================================
        $fileMap = [];

        foreach ($data_excel as $row) {

            $row = array_slice($row, 0, 6); // buang kolom kosong

            $layupName = $row[1];

            $fileMap[$layupName][] = [
                'layer_order' => (int) $row[2],
                'thickness' => (float) $row[3],
                'width' => (float) $row[4],
                'angle' => (float) $row[5],
            ];
        }

        // =====================================
        // 6. MERGE (LAYUP TABLE + FILE)
        // =====================================
        $result = [];
        $normalizedDb = [];
        foreach ($dbMap as $name => $layers) {
            $normalizedDb[strtolower(trim($name))] = [
                'original_name' => $name,
                'layers' => $layers
            ];
        }

        $normalizedFile = [];
        foreach ($fileMap as $name => $layers) {
            $normalizedFile[strtolower(trim($name))] = [
                'original_name' => $name,
                'layers' => $layers
            ];
        }
        $result = [];

        $allKeys = array_unique(array_merge(
            array_keys($normalizedDb),
            array_keys($normalizedFile)
        ));

        foreach ($allKeys as $key) {

            $result[$key] = [
                'token' =>  (string) Str::uuid(),
                'layup' => $normalizedDb[$key]['original_name']
                    ?? $normalizedFile[$key]['original_name'],
                'data' => [
                    'table' => $normalizedDb[$key]['layers'] ?? [],
                    'file'  => $normalizedFile[$key]['layers'] ?? [],
                ]
            ];
        }
        // DEBUG
        // =====================================
        // 7. ANALYZE PER LAYER
        // =====================================
        foreach ($result as $key => $item) {

            $tableLayers = $item['data']['table'];
            $fileLayers  = $item['data']['file'];

            $analysis = [];

            $max = max(count($tableLayers), count($fileLayers));

            for ($i = 0; $i < $max; $i++) {

                $table = $tableLayers[$i] ?? null;
                $file  = $fileLayers[$i] ?? null;

                // default status
                $status = 'done';

                if ($table && $file) {

                    if (
                        $table['layer_order'] !== $file['layer_order'] ||
                        $table['thickness']   !== $file['thickness'] ||
                        $table['width']       !== $file['width'] ||
                        $table['angle']       !== $file['angle']
                    ) {
                        $status = 'conflict';
                    }
                }

                // jika salah satu null tetap done
                if (!$table || !$file) {
                    $status = 'done';
                }

                $analysis[] = [
                    'table' => $table,
                    'file' => $file,
                    'status' => $status
                ];
            }

            $result[$key]['analysis'] = $analysis;
        }

        return response()->json([
            'status' => 'success',
            'data' => $result,
            'id_suplayers' => $request->id_suplayers,
        ]);
    }

    public function overwrite(Request $request)
    {
        try {
            $datax = $request->kirim_data;
            $name_layup = $request->layup;
            $id_layup = $datax[0]['layup_id'];
            if ($id_layup) {
                Layer::where('layup_id', $id_layup)->delete();
            }

            $result = [];
            foreach ($datax as $datas) {
                $prepare_save_data = [
                    'layup_id' => $datas['layup_id'] ?? null,
                    'layer_order' => $datas['data']['layer_order'] ?? null,
                    'thickness' => $datas['data']['thickness'] ?? null,
                    'width' => $datas['data']['width'] ?? null,
                    'angle' => $datas['data']['angle'] ?? null,
                    'type' => $datas['type'] ?? null,
                    'status_file' => $datas['status_file'],
                    'id_suplayers' => $datas['id_suplayers'],
                ];
                $result[] = $prepare_save_data;
            }
            foreach ($result as $data) {
                if ($data['type'] == 'update' && $data['status_file'] == true) {

                    Layer::insert([
                        [
                            'layup_id' => $id_layup,
                            'layer_order' => $data['layer_order'],
                            'thickness' => $data['thickness'],
                            'width' => $data['width'],
                            'angle' => $data['angle'],
                        ],
                    ]);
                } else if ($data['type'] == 'insert' && $data['status_file'] == true) {
                    $exists = Layup::where('name', $name_layup)->exists();
                    $data_layup_by_name = Layup::where('name', $name_layup)->first();
                    if ($exists == false) {
                        $layup = Layup::create([
                            'name'  => $name_layup,
                            'supplier_id' => (int) $data['id_suplayers'],
                        ]);
                    }
                    Layer::insert([
                        [
                            'layup_id' => $layup->id ?? $data_layup_by_name?->id,
                            'layer_order' => $data['layer_order'],
                            'thickness' => $data['thickness'],
                            'width' => $data['width'],
                            'angle' => $data['angle'],
                        ],
                    ]);
                }
            }
            return response()->json([
                'status' => 'success',
                'message' => 'Layups berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            dd('hello');
            return back()->with('error', 'Terjadi kesalahan saat penyimpanan data');
        }
    }

    public function excel($id)
    {
        return Excel::download(
            new SupplierExcelExport($id),
            'supplier.xlsx'
        );
    }
}
