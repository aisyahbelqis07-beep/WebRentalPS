<?php

namespace App\Http\Controllers;

use App\Models\Playstation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUnit = Playstation::count();

        $available = Playstation::where(
            'status',
            'Available'
        )->count();

        $rented = Playstation::where(
            'status',
            'Disewa'
        )->count();

        $maintenance = Playstation::where(
            'status',
            'Maintenance'
        )->count();

        $playstations = Playstation::latest()->get();

        return view('dashboard', compact(
            'totalUnit',
            'available',
            'rented',
            'maintenance',
            'playstations'
        ));
    }
}
