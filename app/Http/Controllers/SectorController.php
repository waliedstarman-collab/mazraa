<?php

namespace App\Http\Controllers;

use App\Models\Sector;
use App\Models\Season;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index()
    {
        $sectors = Sector::with('season')->latest()->get();
        $seasons = Season::latest()->get();
        return view('sectors.index', compact('sectors', 'seasons'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'crop_name' => 'required|string|max:255',
            'area_hectares' => 'required|numeric|min:0.01',
            'season_id' => 'required|exists:seasons,id',
        ]);
        
        $data['status'] = 'planned';
        Sector::create($data);
        
        return back()->with('success', 'تم إضافة القطاع بنجاح');
    }

    public function update(Request $request, Sector $sector)
    {
        $data = $request->validate([
            'crop_name' => 'required|string|max:255',
            'area_hectares' => 'required|numeric|min:0.01',
            'season_id' => 'required|exists:seasons,id',
            'status' => 'required|in:planned,growing,harvested,closed',
        ]);

        $sector->update($data);
        return back()->with('success', 'تم تحديث القطاع بنجاح');
    }

    public function destroy(Sector $sector)
    {
        $sector->delete();
        return back()->with('success', 'تم حذف القطاع');
    }
}