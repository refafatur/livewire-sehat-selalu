<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Loket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class AntrianController extends Controller
{
    /**
     * Display a listing of antrian.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Antrian::query()->with('loket');
        
        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by loket if provided
        if ($request->has('loket_id')) {
            $query->where('loket_id', $request->loket_id);
        }

        $antrians = $query->orderBy('created_at', 'desc')->get();
        return response()->json($antrians);
    }

    /**
     * Store a newly created antrian.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'loket_id' => 'required|exists:lokets,id',
            'nomor_antrian' => 'required|string|unique:antrians',
            'status' => 'required|in:menunggu,dipanggil,selesai',
        ]);

        $antrian = Antrian::create($data);
        return response()->json($antrian, 201);
    }

    /**
     * Display the specified antrian.
     */
    public function show(Antrian $antrian): JsonResponse
    {
        return response()->json($antrian->load('loket'));
    }

    /**
     * Update the specified antrian.
     */
    public function update(Request $request, Antrian $antrian): JsonResponse
    {
        $data = $request->validate([
            'loket_id' => 'sometimes|exists:lokets,id',
            'nomor_antrian' => 'sometimes|string|unique:antrians,nomor_antrian,' . $antrian->id,
            'status' => 'sometimes|in:menunggu,dipanggil,selesai',
        ]);

        $antrian->update($data);
        return response()->json($antrian);
    }

    /**
     * Remove the specified antrian.
     */
    public function destroy(Antrian $antrian): JsonResponse
    {
        $antrian->delete();
        return response()->json(null, 204);
    }

    /**
     * Get statistics about antrian.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total' => Antrian::count(),
            'menunggu' => Antrian::where('status', 'menunggu')->count(),
            'dipanggil' => Antrian::where('status', 'dipanggil')->count(),
            'selesai' => Antrian::where('status', 'selesai')->count(),
            'per_loket' => Loket::withCount(['antrians', 
                'antrians as menunggu_count' => function ($query) {
                    $query->where('status', 'menunggu');
                },
                'antrians as dipanggil_count' => function ($query) {
                    $query->where('status', 'dipanggil');
                },
                'antrians as selesai_count' => function ($query) {
                    $query->where('status', 'selesai');
                }
            ])->get()
        ];
        
        return response()->json($stats);
    }

    /**
     * Get display data for antrian board.
     */
    public function getDisplay(): JsonResponse
    {
        $display = [
            'called' => Antrian::with('loket')
                ->where('status', 'dipanggil')
                ->orderBy('waktu_panggil', 'desc')
                ->take(5)
                ->get(),
            'waiting' => Loket::withCount(['antrians' => function ($query) {
                $query->where('status', 'menunggu');
            }])->get()
        ];
        
        return response()->json($display);
    }
    // Generate a new antrian nomor for a given loket
    public function take(Request $request, Loket $loket): JsonResponse
    {
        // Count last number for this loket
        $last = Antrian::where('loket_id', $loket->id)
            ->orderByDesc('id')
            ->first();

        // Generate prefix (A, B, C) based on loket ID
        $prefix = chr(64 + $loket->id); // ASCII: 1->A, 2->B, 3->C, etc.
        
        if (!$last) {
            $nextNumber = 1;
        } else {
            // try to parse numeric part of last nomor_antrian
            if (preg_match('/(\d+)$/', $last->nomor_antrian, $m)) {
                $nextNumber = intval($m[1]) + 1;
            } else {
                $nextNumber = 1;
            }
        }

        $nomor = sprintf('%s%03d', $prefix, $nextNumber);

        $antrian = Antrian::create([
            'loket_id' => $loket->id,
            'nomor_antrian' => $nomor,
            'status' => 'menunggu',
        ]);

        return response()->json($antrian, 201);
    }

    // Update status (dipanggil / selesai)
    public function updateStatus(Request $request, Antrian $antrian): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|in:menunggu,dipanggil,selesai',
        ]);

        $antrian->status = $data['status'];
        if ($data['status'] === 'dipanggil') {
            $antrian->waktu_panggil = now();
        }
        if ($data['status'] === 'menunggu') {
            $antrian->waktu_panggil = null;
        }
        $antrian->save();

        return response()->json($antrian);
    }

    // Return currently called antrians (dipanggil) for all or a specific loket
    public function getCalled(Request $request): JsonResponse
    {
        $loketId = $request->query('loket_id');

        $query = Antrian::where('status', 'dipanggil')->with('loket')->orderBy('waktu_panggil', 'desc');
        if ($loketId) {
            $query->where('loket_id', $loketId);
        }

        $called = $query->get();
        return response()->json($called);
    }
}
