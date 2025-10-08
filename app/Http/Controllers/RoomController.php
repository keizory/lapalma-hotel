<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        // Nanti bisa ambil data dari database,
        // untuk sementara dummy dulu
        $rooms = [
            ['name' => 'Deluxe Room', 'price' => 450000],
            ['name' => 'Suite Room', 'price' => 750000],
            ['name' => 'Family Room', 'price' => 650000],
        ];

        return view('rooms.index', compact('rooms'));
    }
}
