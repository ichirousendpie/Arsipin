<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private function getJsonData()
    {
        // Mengambil file dari storage/app/json/data_master.json
        $path = storage_path('app/json/data_master.json');
        
        if (!file_exists($path)) {
            return []; // Biar gak error kalau file belum ada
        }

        $json = file_get_contents($path);
        return json_decode($json, true);
    }

    public function index()
    {
        $data = $this->getJsonData();
        return view('dashboard.main', compact('data'));
    }

    public function details($platform)
    {
        $allData = $this->getJsonData();
        
        // Filter data berdasarkan platform (ig, tiktok, dll)
        $detail = collect($allData['platforms'])->first(function($item) use ($platform) {
            return strtolower($item['sumber']) === strtolower($platform);
        });

        if (!$detail) abort(404);

        return view('dashboard.detail', compact('detail', 'allData'));
    }
}