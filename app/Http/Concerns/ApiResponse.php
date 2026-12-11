<?php

namespace App\Http\Concerns;

use Illuminate\Contracts\Validation\Validator;

/**
 * Respon JSON yang sama untuk semua controller, tidak bergantung pada
 * header Accept dari client (Postman/Flutter).
 */
trait ApiResponse
{
    protected function gagalValidasi(Validator $validator)
    {
        return response()->json([
            'message' => 'Data tidak valid',
            'errors' => $validator->errors(),
        ], 422);
    }

    protected function tidakDitemukan(string $nama)
    {
        return response()->json([
            'message' => "Data {$nama} tidak ditemukan",
        ], 404);
    }
}
