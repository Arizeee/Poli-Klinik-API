<?php

namespace App\Http\Controllers;

use App\Http\Concerns\ApiResponse;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    use ApiResponse;

    private function aturan($id = null): array
    {
        return [
            'nomor_rm' => ['required', 'string', 'max:30', Rule::unique('pasien', 'nomor_rm')->ignore($id)],
            'nama' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ];
    }

    // GET /api/pasien
    public function index()
    {
        return response()->json(Pasien::orderBy('id')->get());
    }

    // POST /api/pasien
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan());
        if ($validator->fails()) {
            return $this->gagalValidasi($validator);
        }

        $pasien = Pasien::create($validator->validated());

        return response()->json($pasien, 201);
    }

    // GET /api/pasien/{id}
    public function show($id)
    {
        $pasien = Pasien::find($id);
        if (!$pasien) {
            return $this->tidakDitemukan('pasien');
        }

        return response()->json($pasien);
    }

    // PUT /api/pasien/{id}
    public function update(Request $request, $id)
    {
        $pasien = Pasien::find($id);
        if (!$pasien) {
            return $this->tidakDitemukan('pasien');
        }

        $validator = Validator::make($request->all(), $this->aturan($pasien->id));
        if ($validator->fails()) {
            return $this->gagalValidasi($validator);
        }

        $pasien->update($validator->validated());

        return response()->json($pasien);
    }

    // DELETE /api/pasien/{id}
    public function destroy($id)
    {
        $pasien = Pasien::find($id);
        if (!$pasien) {
            return $this->tidakDitemukan('pasien');
        }

        $pasien->delete();

        return response()->json($pasien);
    }
}
