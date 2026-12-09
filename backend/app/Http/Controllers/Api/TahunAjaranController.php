<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index(): JsonResponse
    {
        $data = TahunAjaran::withCount('kelas')
            ->orderByDesc('id')
            ->get();

        return response()->json(['data' => $data]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tahun'           => ['required', 'string', 'max:20'],
            'semester'        => ['required', 'in:Ganjil,Genap'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'status'          => ['nullable', 'in:Aktif,Arsip'],
        ]);

        $tahunAjaran = TahunAjaran::create([
            ...$validated,
            'status' => $validated['status'] ?? 'Aktif',
        ]);

        return response()->json([
            'message' => 'Tahun ajaran berhasil ditambahkan.',
            'data'    => $tahunAjaran,
        ], 201);
    }

    public function show(TahunAjaran $tahunAjaran): JsonResponse
    {
        return response()->json(['data' => $tahunAjaran->load('kelas')]);
    }

    public function update(Request $request, TahunAjaran $tahunAjaran): JsonResponse
    {
        $validated = $request->validate([
            'tahun'           => ['sometimes', 'string', 'max:20'],
            'semester'        => ['sometimes', 'in:Ganjil,Genap'],
            'tanggal_mulai'   => ['sometimes', 'date'],
            'tanggal_selesai' => ['sometimes', 'date'],
            'status'          => ['sometimes', 'in:Aktif,Arsip'],
        ]);

        $tahunAjaran->update($validated);

        return response()->json([
            'message' => 'Tahun ajaran berhasil diperbarui.',
            'data'    => $tahunAjaran,
        ]);
    }

    public function destroy(TahunAjaran $tahunAjaran): JsonResponse
    {
        $tahunAjaran->delete();

        return response()->json(['message' => 'Tahun ajaran berhasil dihapus.']);
    }
}