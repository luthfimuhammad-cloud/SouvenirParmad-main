<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function create()
    {
        $provinces = [];

        $response = Http::timeout(5)->get("{$this->baseUrl}/provinces.json");
        if ($response->successful()) {
            $provinces = $response->json();
        }

        return view('orders.create', compact('provinces'));
    }

    public function regencies(string $provinceId)
    {
        $response = Http::timeout(5)->get("{$this->baseUrl}/regencies/{$provinceId}.json");

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json([], 500);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'province_name' => 'required|string',
            'regency_name'  => 'required|string',
        ]);

        return back()->with('success', "Pesanan atas nama {$request->customer_name} tujuan {$request->regency_name}, {$request->province_name} berhasil dicatat!");
    }
}
