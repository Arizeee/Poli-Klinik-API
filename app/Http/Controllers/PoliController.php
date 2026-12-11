<?php

namespace App\Http\Controllers;

use App\Http\Concerns\ApiResponse;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PoliController extends Controller
{
    use ApiResponse;

    private function aturan(): array
    {
        return [
            'nama_poli' => 'required|string|max:100',
        ];
    }

    // GET /api/poli
    public function index()
    {
        return response()->json(Poli::orderBy('id')->get());
    }

    // POST /api/poli
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan());
        if ($validator->fails()) {
            return $this->gagalValidasi($validator);
        }

        $poli = Poli::create($validator->validated());

        return response()->json($poli, 201);
    }

    // GET /api/poli/{id}
    public function show($id)
    {
        $poli = Poli::find($id);
        if (!$poli) {
            return $this->tidakDitemukan('poli');
        }

        return response()->json($poli);
    }

    // PUT /api/poli/{id}
    public function update(Request $request, $id)
    {
        $poli = Poli::find($id);
        if (!$poli) {
            return $this->tidakDitemukan('poli');
        }

        $validator = Validator::make($request->all(), $this->aturan());
        if ($validator->fails()) {
            return $this->gagalValidasi($validator);
        }

        $poli->update($validator->validated());

        return response()->json($poli);
    }

    // DELETE /api/poli/{id}
    public function destroy($id)
    {
        $poli = Poli::find($id);
        if (!$poli) {
            return $this->tidakDitemukan('poli');
        }

        $poli->delete();

        return response()->json($poli);
    }
}
