<?php

namespace App\Http\Controllers;

use App\Models\Radius;
use App\Models\DataTanah;
use App\Helpers\GeoHelper;
use Illuminate\Http\Request;

class MapsController extends Controller
{
    public function index()
    {
        $year = DataTanah::all()->unique('location_name')->sortBy('year');
        $data = DataTanah::with('coordinates')->get();
        $points = Radius::all();
        $coordinates = $points->map(function ($p) {
            return [$p->latitude, $p->longitude]; // format Leaflet [lng, lat]
        });

        return view('users.maps', [
            'years' => $year,
            'coordinates' => $coordinates,
            'data' => $data,
        ]);
    }
    public function getLocations()
    {
        $locations = DataTanah::with("coordinates")->get();

        return response()->json($locations->map(function ($loc) {
            return [
                'id' => $loc->id,
                'location_name' => $loc->location_name,
                'price_per_m2' => $loc->price_per_m2,
                'description' => $loc->description,
                'image' => $loc->image,
                'year' => $loc->year,
                'coordinates' => $loc->coordinates->map(fn($r) => [
                    'latitude' => $r->latitude,
                    'longitude' => $r->longitude,
                ])
            ];
        }));
    }
    // public function predictFromCoordinates(Request $request)
    // {
    //     $lat = $request->input('lat');
    //     $lng = $request->input('lng');
    //     $radius = $request->input('radius'); // dalam meter
    //     // Contoh dummy — bisa dihubungkan ke DB dan hitung jarak Haversine
    //     return response()->json([
    //         'predicted_price_per_m2' => 100000,
    //         'message' => "Prediksi berdasarkan area radius {$radius} meter"
    //     ]);
    // }
    public function locationDetail(Request $request)
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');

        $point = ['lat' => $lat, 'lng' => $lng];

        // cek semua tanah
        $grounds = DataTanah::with('coordinates')->get();

        foreach ($grounds as $ground) {
            $polygon = $ground->coordinates->map(function ($c) {
                return ['lat' => $c->latitude, 'lng' => $c->longitude];
            })->toArray();

            if (GeoHelper::pointInPolygon($point, $polygon)) {
                // Ambil historis harga berdasarkan lokasi_name
                $historis = DataTanah::where('location_name', $ground->location_name)
                    ->orderBy('year', 'asc')
                    ->get(['year', 'price_per_m2']);

                $hargaTerbaru = $historis->last();

                return response()->json([
                    'harga' => $hargaTerbaru->price_per_m2,
                    'deskripsi' => $ground->description,
                    'historis' => $historis
                ]);
            }
        }

        return response()->json(['message' => 'Tidak ada data lokasi ditemukan.'], 404);
    }
    public function filteredLocations(Request $request)
    {
        $search = $request->input('search');
        $year = $request->input('year');

        $query = DataTanah::query();

        if ($search) {
            $query->where('location_name', 'LIKE', '%' . strtolower($search) . '%');
        }
        if ($year) {
            $query->where('year', $year);
        }
        $locations = $query->get();

        return response()->json($locations);
    }

    public function prediksiHarga(Request $request)
    {
        $year = (int) $request->input('year');
        $lokasi = $request->input('location_name');
        $data = DataTanah::where('location_name', $lokasi)
            ->orderBy('year')
            ->get(['year', 'price_per_m2']);

        $x = $data->pluck('year')->toArray();
        $y = $data->pluck('price_per_m2')->toArray();

        $n = count($x);
        if ($n < 2) {
            return response()->json(['error' => 'Data tidak cukup'], 400);
        }

        $x_mean = array_sum($x) / $n;
        $y_mean = array_sum($y) / $n;

        $numerator = 0;
        $denominator = 0;
        for ($i = 0; $i < $n; $i++) {
            $numerator += ($x[$i] - $x_mean) * ($y[$i] - $y_mean);
            $denominator += pow($x[$i] - $x_mean, 2);
        }

        $a = $denominator ? $numerator / $denominator : 0;
        $b = $y_mean - $a * $x_mean;

        $predicted = $a * $year + $b;

        return response()->json([
            'lokasi' => $lokasi,
            'year' => $year,
            'predicted_price' => round($predicted),
        ]);
    }
    public function hitungHarga(Request $request)
    {
        $locationName = $request->location_name;
        $sertifikat = $request->sertifikatInput;
        $luasTanah = floatval($request->luasTanah);
        $luasBangunan = floatval($request->luasBangunan);

        $tanah = DataTanah::where('location_name', $locationName)->first();

        if (!$tanah) {
            return response()->json(['error' => 'Data lokasi tidak ditemukan.'], 400);
        }
        if (!$luasTanah) {
            return response()->json(['error' => 'Luas tanah tidak boleh kosong.'], 400);
        }
        $basePrice = $tanah->price_per_m2;
        $markup = 0;
        if ($sertifikat === 'Ya' && $luasBangunan > 0) {
            $markup = 0.2;
        } elseif ($sertifikat === 'Tidak' && $luasBangunan > 0) {
            $markup = 0.1;
        } elseif ($sertifikat === 'Tidak') {
            $markup = -0.1;
        } elseif ($luasBangunan > 0) {
            $markup = 0.2;
        }

        $Price = $basePrice + ($basePrice * $markup);

        $finalPrice = $Price * $luasTanah;

        return response()->json([
            'finalCount' => round($finalPrice)
        ]);
    }
}
