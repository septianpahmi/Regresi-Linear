<?php

namespace App\Http\Controllers;

use App\Models\DataTanah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $all = DataTanah::count();
        $data = DataTanah::all()->unique('location_name')->count();
        return view('admin.dashboard', compact('all', 'data'));
    }
}
