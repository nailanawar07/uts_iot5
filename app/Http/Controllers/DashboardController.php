<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index() {
        $response = Http::get('http://192.168.1.105/suhu');
    
        $data = $response->json();
    
        // Cek apakah data ada dan valid
        if (!$data || !isset($data['suhu'], $data['servo'])) {
            $data = [
                'suhu' => 0,
                'servo' => 0
            ];
        }
    
        return view('dashboard', [
            'suhu' => $data['suhu'],
            'servo' => $data['servo'],
            'buzzer' => $data['suhu'] > 30 ? 'MENYALA' : 'MATI'
        ]);
    }
    
}
