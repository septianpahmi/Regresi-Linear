<?php

namespace App\Http\Controllers;

use App\Models\DataTanah;
use App\Models\Radius;
use Illuminate\Http\Request;

class CoordinatController extends Controller
{
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt'
        ]);

        $file = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($file); // baca header

        while (($row = fgetcsv($file)) !== false) {
            // asumsi urutan CSV = ground_id,x,y,latitude,longitude
            Radius::create([
                'ground_id' => $row[0],
                'x'         => $row[1],
                'y'         => $row[2],
                'latitude'  => $row[3],
                'longitude' => $row[4],
            ]);
        }

        fclose($file);

        return redirect()->back()->with('success', 'Import CSV berhasil!');
    }
}
