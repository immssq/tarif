<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Lab;
use App\Models\Commodity;
use App\Models\PreparationTariff;
use App\Models\CommodityPackage;

class TariffCalculatorController extends Controller
{
    /**
     * Mengambil Detail Komoditi & Parameter (Poin 2, 4, 5, 6, 8)
     */
    public function getDetails(Request $request, $commodityId)
    {
        $labId = $request->query('lab_id');
        $today = now()->format('Y-m-d');

        // Parameter + Harga Lab + Kategori Preparasi
        $parameters = DB::table('parameters as p')
            ->join('commodity_parameters as cp', 'p.id', '=', 'cp.parameter_id')
            ->join('parameter_tariffs as pt', 'p.id', '=', 'pt.parameter_id')
            ->leftJoin('parameter_preparations as pp', 'p.id', '=', 'pp.parameter_id')
            ->leftJoin('preparation_categories as pc', 'pp.preparation_category_id', '=', 'pc.id')
            ->where('cp.commodity_id', $commodityId)
            ->where('pt.lab_id', $labId)
            ->where('pt.is_active', 1)
            ->where(function($q) use ($today) {
                $q->whereNull('pt.effective_to')->orWhere('pt.effective_to', '>=', $today);
            })
            ->select('p.id', 'p.name', 'pt.price', 'pc.code as prep_code', 'pc.name as prep_label')
            ->orderBy('cp.sort_order')
            ->get();

        $package = CommodityPackage::where('commodity_id', $commodityId)
            ->where('is_active', 1)
            ->where(function($q) use ($today) {
                $q->whereNull('effective_to')->orWhere('effective_to', '>=', $today);
            })->first();

        return response()->json([
            'parameters' => $parameters,
            'package' => $package
        ]);
    }

    /**
     * Logika Kalkulasi Harga Akhir (Poin 7, 9, 10)
     */
    public function calculate(Request $request)
    {
        // Validasi input wajib ada
        $request->validate([
            'lab_id' => 'required|integer',
            'commodity_id' => 'required|integer',
            'parameter_ids' => 'required|array'
        ]);

        $labId = $request->lab_id;
        $commodityId = $request->commodity_id;
        $selectedIds = $request->parameter_ids;

        // 1. Cek Kelayakan Paket (Poin 10)
        $totalInDb = DB::table('commodity_parameters')
            ->where('commodity_id', $commodityId)
            ->where('is_active', 1)
            ->count();

        $package = CommodityPackage::where('commodity_id', $commodityId)
            ->where('is_active', 1)
            ->first();

        // Rule: Paket aktif jika semua parameter dipilih (ALL_PARAMETERS)
        if (count($selectedIds) === $totalInDb && $package) {
            return response()->json([
                'status' => 'success',
                'package_applied' => true,
                'package_name' => $package->name,
                'grand_total' => (int) $package->price
            ]);
        }

        // 2. Hitung Harga Eceran Parameter (Poin 6)
        $selectedParams = DB::table('parameter_tariffs as pt')
            ->join('parameters as p', 'p.id', '=', 'pt.parameter_id')
            ->leftJoin('parameter_preparations as pp', 'p.id', '=', 'pp.parameter_id')
            ->leftJoin('preparation_categories as pc', 'pp.preparation_category_id', '=', 'pc.id')
            ->whereIn('pt.parameter_id', $selectedIds)
            ->where('pt.lab_id', $labId)
            ->where('pt.is_active', 1)
            ->select('pt.price', 'pc.id as cat_id', 'pc.calc_mode', 'pc.name as cat_name')
            ->get();

        if ($selectedParams->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'No parameters found'], 404);
        }

        $paramSubtotal = $selectedParams->sum('price');

        // 3. Hitung Harga Preparasi (Poin 7 & 9)
        $prepTotal = 0;
        $prepBreakdown = [];

        // Ambil tarif preparasi per lab
        $prepTariffs = PreparationTariff::where('lab_id', $labId)
            ->where('is_active', 1)
            ->get()
            ->keyBy('preparation_category_id');

        // Grouping parameter berdasarkan kategori preparasi
        $grouped = $selectedParams->whereNotNull('cat_id')->groupBy('cat_id');

        foreach ($grouped as $catId => $params) {
            $tariff = $prepTariffs->get($catId);
            if (!$tariff) continue;

            $mode = $params->first()->calc_mode;

            // LOGIKA POIN 7: ONCE vs PER_PARAMETER
            $qty = (strtoupper($mode) === 'ONCE') ? 1 : $params->count();

            $sub = $qty * $tariff->price;
            $prepTotal += $sub;

            $prepBreakdown[] = [
                'name' => $params->first()->cat_name,
                'qty' => $qty,
                'price' => (int) $tariff->price,
                'subtotal' => (int) $sub
            ];
        }

        return response()->json([
            'status' => 'success',
            'package_applied' => false,
            'summary' => [
                'parameter_subtotal' => (int) $paramSubtotal,
                'preparation_total' => (int) $prepTotal,
                'grand_total' => (int) ($paramSubtotal + $prepTotal)
            ],
            'preparation_details' => $prepBreakdown
        ]);
    }
}
