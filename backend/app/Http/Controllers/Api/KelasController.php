<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Kelas::with(['tahunAjaran', 'waliKelas.user', 'guruPengampu.user'])
            ->withCount('siswas')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return response()->json(['data' => $data]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajarans,id'],
            'wali_kelas_id'   => ['nullable', 'exists:gurus,id'],
            'nama_kelas'      => ['required', 'string', 'max:20'],
            'tingkat'         => ['required', 'in:VII,VIII,IX'],
            'status'          => ['nullable', 'in:Aktif,Arsip'],
        ]);

        $kelas = Kelas::create([
            ...$validated,
            'status' => $validated['status'] ?? 'Aktif',
        ]);

        return response()->json([
            'message' => 'Kelas berhasil ditambahkan.',
            'data'    => $kelas->load(['tahunAjaran', 'waliKelas.user']),
        ], 201);
    }

    public function show(Kelas $kelas): JsonResponse
    {
        return response()->json([
            'data' => $kelas->load(['tahunAjaran', 'waliKelas.user', 'guruPengampu.user', 'siswas']),
        ]);
    }

    public function update(Request $request, Kelas $kelas): JsonResponse
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['sometimes', 'exists:tahun_ajarans,id'],
            'wali_kelas_id'   => ['nullable', 'exists:gurus,id'],
            'nama_kelas'      => ['sometimes', 'string', 'max:20'],
            'tingkat'         => ['sometimes', 'in:VII,VIII,IX'],
            'status'          => ['sometimes', 'in:Aktif,Arsip'],
        ]);

        $kelas->update($validated);

        return response()->json([
            'message' => 'Data kelas berhasil diperbarui.',
            'data'    => $kelas->load(['tahunAjaran', 'waliKelas.user']),
        ]);
    }

    public function destroy(Kelas $kelas): JsonResponse
    {
        $kelas->delete();

        return response()->json(['message' => 'Data kelas berhasil dihapus.']);
    }
}