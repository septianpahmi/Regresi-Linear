<?php

namespace App\Http\Controllers;

use App\Models\DataTanah;
use Illuminate\Http\Request;

class RegresiController extends Controller
{
    public function index()
    {
        $data = DataTanah::all()->unique('location_name');
        return view('admin.components.regresi-linear', compact('data'));
    }

    public function calculate(Request $request)
    {
        $mean = DataTanah::where('location_name', $request->location_name)->get();
        $tahun = $request->year;
        $location = $request->location_name;
        $x = [];
        $y = [];
        foreach ($mean as $item) {
            array_push($x, $item->year);
            array_push($y, $item->price_per_m2);
        }

        $n = count($x);
        $sumX = array_sum($x) / $n;
        $sumY = array_sum($y) / $n;

        //numerator
        $numerator = 0;
        for ($i = 0; $i < $n; $i++) {
            $numerator += ($x[$i] - ($sumX)) * ($y[$i] - ($sumY));
        }
        //denominator
        $denominator = 0;
        for ($i = 0; $i < $n; $i++) {
            $denominator += pow(($x[$i] - ($sumX)), 2);
        }
        //nilai (b)
        $b = $numerator / $denominator;
        //nilai (a)
        $a = ($sumY) - ($b * ($sumX));
        //persamaan regresi
        $regresi = [];
        foreach ($mean as $item) {
            $regresi[] = [
                'year' => $item->year,
                'price_per_m2' => $a + ($b * $item->year),
            ];
        }
        $prediksi = $a + ($b * $tahun);
        $labels = [];
        $data = [];  

        foreach ($mean as $item) {
            $labels[] = $item->year;
            $data[] = $a + ($b * $item->year);
        }
        return view('admin.components.calculate', compact('location', 'tahun', 'mean', 'n', 'sumX', 'sumY', 'numerator', 'denominator', 'b', 'a', 'regresi', 'prediksi', 'labels', 'data'));
    }
}
