<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LoketController extends Controller
{
    public function index(): JsonResponse
    {
        $lokets = Loket::orderBy('id')->get();
        return response()->json($lokets);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_loket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $loket = Loket::create($data);
        return response()->json($loket, 201);
    }

    public function show(Loket $loket): JsonResponse
    {
        return response()->json($loket);
    }

    public function update(Request $request, Loket $loket): JsonResponse
    {
        $data = $request->validate([
            'nama_loket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $loket->update($data);
        return response()->json($loket);
    }

    public function destroy(Loket $loket): JsonResponse
    {
        $loket->delete();
        return response()->json(null, 204);
    }
}
