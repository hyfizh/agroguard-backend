<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Detection;
use Illuminate\Http\Request;

class DetectionController extends Controller
{
    // Simpan hasil deteksi
    public function store(Request $request)
    {
        $request->validate([
            'object' => 'required|string',
            'confidence' => 'required|numeric',
            'image' => 'nullable|string'
        ]);

        $detection = Detection::create([
            'object' => $request->object,
            'confidence' => $request->confidence,
            'image' => $request->image
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Deteksi berhasil disimpan',
            'data' => $detection
        ], 201);
    }

    // Ambil semua riwayat deteksi
    public function history()
    {
        $detections = Detection::latest()->get();

        return response()->json($detections);
    }
}