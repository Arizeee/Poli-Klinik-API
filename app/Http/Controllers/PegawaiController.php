<?php

namespace App\Http\Controllers;

use App\Http\Concerns\ApiResponse;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    use ApiResponse;

    private function aturan($id = null): array
    {
        return [
            'nip' => ['required', 'string', 'max:30', Rule::unique('pegawai', 'nip')->ignore($id)],
            'nama' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'nomor_telepon' => 'required|string|max:20',
            'email' => ['required', 'email', 'max:100', Rule::unique('pegawai', 'email')->ignore($id)],
            // saat tambah: wajib. saat ubah: boleh kosong (password lama dipertahankan)
            'password' => $id === null ? 'required|string|min:6' : 'nullable|string|min:6',
        ];
    }

    // GET /api/pegawai
    public function index()
    {
        return response()->json(Pegawai::orderBy('id')->get());
    }

    // POST /api/pegawai
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->aturan());
        if ($validator->fails()) {
            return $this->gagalValidasi($validator);
        }

        $pegawai = Pegawai::create($validator->validated());

        return response()->json($pegawai, 201);
    }

    // GET /api/pegawai/{id}
    public function show($id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai) {
            return $this->tidakDitemukan('pegawai');
        }

        return response()->json($pegawai);
    }

    // PUT /api/pegawai/{id}
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai) {
            return $this->tidakDitemukan('pegawai');
        }

        $validator = Validator::make($request->all(), $this->aturan($pegawai->id));
        if ($validator->fails()) {
            return $this->gagalValidasi($validator);
        }

        $data = $validator->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pegawai->update($data);

        return response()->json($pegawai);
    }

    // DELETE /api/pegawai/{id}
    public function destroy($id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai) {
            return $this->tidakDitemukan('pegawai');
        }

        $pegawai->delete();

        return response()->json($pegawai);
    }
}
