<?php

namespace App\Http\Controllers;

use App\Models\Furniture;
use App\Models\Admin;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahFurniture = Furniture::count();
        $jumlahAdmin = Admin::count();
        $jumlahKategori = Furniture::distinct('category')->count('category');

        return view('admin.dashboard', compact(
            'jumlahFurniture',
            'jumlahAdmin',
            'jumlahKategori'
        ));
    }
}