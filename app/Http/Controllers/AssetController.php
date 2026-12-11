<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMaintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::withSum('maintenance', 'cost')->latest('purchase_date')->paginate(15);
        
        $totalPurchaseCost = Asset::sum('purchase_cost');
        $totalMaintenanceCost = AssetMaintenance::sum('cost');

        return view('assets.index', compact('assets', 'totalPurchaseCost', 'totalMaintenanceCost'));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateAsset($request);
        $data['client_id'] = (string) Str::ulid();
        Asset::create($data);

        return redirect()->route('assets.index')->with('success', 'تم إضافة الأصل بنجاح');
    }

    public function show(Asset $asset)
    {
        $asset->load(['maintenance' => function($q) {
            $q->latest('maintenance_date');
        }]);
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $data = $this->validateAsset($request);
        $asset->update($data);

        return redirect()->route('assets.index')->with('success', 'تم تحديث الأصل بنجاح');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'تم حذف الأصل');
    }

    public function storeMaintenance(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'maintenance_date' => 'required|date',
            'description' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'technician' => 'nullable|string|max:255',
        ]);

        $data['asset_id'] = $asset->id;
        $data['client_id'] = (string) Str::ulid();
        AssetMaintenance::create($data);

        return redirect()->route('assets.show', $asset)->with('success', 'تم تسجيل الصيانة بنجاح');
    }

    public function destroyMaintenance(AssetMaintenance $maintenance)
    {
        $assetId = $maintenance->asset_id;
        $maintenance->delete();
        return redirect()->route('assets.show', $assetId)->with('success', 'تم حذف سجل الصيانة');
    }

        public function export()
    {
        $assets = Asset::withSum('maintenance', 'cost')->latest('purchase_date')->get();
        $filename = 'assets_' . now()->format('Y-m-d_H-i') . '.xls';

        $html = '<html dir="rtl" lang="ar"><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1" cellpadding="5" cellspacing="0" style="text-align:right; font-family: Arial;">';
        $html .= '<thead><tr style="background-color:#f3f4f6; font-weight:bold;">
            <th>الأصل</th><th>الفئة</th><th>تاريخ الشراء</th><th>تكلفة الشراء</th><th>تكلفة الصيانة</th><th>الحالة</th>
        </tr></thead><tbody>';

        foreach ($assets as $asset) {
            $statusMap = ['active' => 'يعمل', 'maintenance' => 'صيانة', 'sold' => 'مباع', 'scrapped' => 'تالف'];
            $status = $statusMap[$asset->status] ?? $asset->status;
            $maintCost = $asset->maintenance_sum_cost ?? 0;
            $html .= "<tr>
                <td>{$asset->name}</td>
                <td>{$asset->category}</td>
                <td>{$asset->purchase_date->format('Y-m-d')}</td>
                <td>" . number_format($asset->purchase_cost, 2) . "</td>
                <td>" . number_format($maintCost, 2) . "</td>
                <td>{$status}</td>
            </tr>";
        }
        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function validateAsset(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'purchase_date' => 'required|date',
            'purchase_cost' => 'required|numeric|min:0',
            'status' => 'required|in:active,maintenance,sold,scrapped',
            'serial_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);
        $data['currency'] = 'MRU';
        return $data;
    }
}