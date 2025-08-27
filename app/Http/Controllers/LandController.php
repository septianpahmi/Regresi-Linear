<?php

namespace App\Http\Controllers;

use App\Models\Radius;
use App\Models\DataTanah;
use Illuminate\Http\Request;

class LandController extends Controller
{
    public function index()
    {
        $data = DataTanah::all();
        return view('admin.components.datatanah', compact('data'));
    }

    public function delete($id)
    {
        $data = DataTanah::find($id);
        $data->delete();
        return redirect('data-tanah')->with('success', 'Data tanah berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'location_name' => 'required',
            'price_per_m2' => 'required',
            'year' => 'required',
            'description' => 'required'
        ]);
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $request->image->move('LandImage', $filename);

        $land = new DataTanah();
        $land->location_name = $request->location_name;
        $land->price_per_m2 = $request->price_per_m2;
        $land->year = $request->year;
        $land->description = $request->description;
        $land->image = $filename;
        $land->save();

        return redirect('data-tanah')->with('success', 'Data tanah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'location_name' => 'required',
            'price_per_m2' => 'required',
            'year' => 'required',
            'description' => 'required'
        ]);

        $land = DataTanah::find($id);
        $land->location_name = $request->location_name;
        $land->price_per_m2 = $request->price_per_m2;
        $land->year = $request->year;
        $land->description = $request->description;

        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $request->image->move('LandImage', $filename);
        $land->image = $filename;
        $land->save();

        return redirect('data-tanah')->with('success', 'Data tanah berhasil ditambahkan.');
    }

    public function ground($id)
    {
        $data = DataTanah::find($id);
        $ground = Radius::where('ground_id', $id)->get();
        return view('admin.components.ground', compact('data', 'ground'));
    }
    public function groundDelete($id)
    {
        $ground = Radius::find($id);
        $ground->delete();
        return redirect()->back()->with('success', 'Data tanah berhasil ditambahkan.');
    }
    public function groundStore(Request $request, $id)
    {
        $ground = new Radius();
        $ground->ground_id = $id;
        $ground->x = $request->x;
        $ground->y = $request->y;
        $ground->latitude = $request->latitude;
        $ground->longitude = $request->longitude;
        $ground->save();
        return redirect()->back()->with('success', 'Data tanah berhasil ditambahkan.');
    }
}
