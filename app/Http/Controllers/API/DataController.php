<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Data;
use App\Events\DataChanged;
use Illuminate\Http\Request;

class DataController extends Controller
{
    private function notifyChange(string $action): void
    {
        try {
            event(new DataChanged($action));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function biodataRules(): array
    {
        $rules = [];
        foreach (['nama', 'alamat', 'telp', 'umur', 'pendidikan', 'provinsi', 'kota', 'kecamatan', 'kelurahan'] as $field) {
            $rules[$field] = 'required|string|max:255';
        }
        $rules['gambarBase64'] = 'nullable|string';
        return $rules;
    }

    public function index()
    {
        return response()->json(Data::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate(array_merge(
            $this->biodataRules(),
            ['kode' => 'required|string|max:255|unique:data,kode']
        ));
        $validated['version'] = 1;

        $data = Data::create($validated);
        $this->notifyChange('created');

        return response()->json($data, 201);
    }

    public function update(Request $request, $kode)
    {
        $validated = $request->validate(array_merge(
            $this->biodataRules(),
            ['version' => 'required|integer|min:1']
        ));

        $version = $validated['version'];
        $validated['version'] = $version + 1;

        $updated = Data::where('kode', $kode)
            ->where('version', $version)
            ->update($validated);

        if ($updated === 0) {
            return response()->json([
                'message' => 'Data telah berubah atau dihapus.'
            ], 409);
        }

        $this->notifyChange('updated');
        return response()->json(Data::where('kode', $kode)->first());
    }

    public function destroy($kode)
    {
        $data = Data::where('kode', $kode)->first();
        if ($data) {
            $data->delete();
            $this->notifyChange('deleted');
            return response()->json(['message' => 'Berhasil dihapus']);
        }
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }
}