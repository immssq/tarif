<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TariffController extends Controller
{
    /**
     * Render halaman tarif.
     */
    public function index()
    {
        return view('tarif.index');
    }

    
    public function services()
    {
        return response()->json([
            ['id' => 1, 'code' => 'PK',   'name' => 'Pengujian dan Kalibrasi'],
            ['id' => 2, 'code' => 'SP',   'name' => 'Sertifikasi Produk & Sertifikasi Sistem Manajemen Mutu'],
            ['id' => 3, 'code' => 'HAL',  'name' => 'Sertifikasi Halal'],
            ['id' => 4, 'code' => 'TKDN', 'name' => 'Verifikasi TKDN'],
            ['id' => 5, 'code' => 'GRK',  'name' => 'Verifikasi dan Validasi Gas Rumah Kaca'],
        ]);
    }

    public function labs(Request $request)
    {
        // TODO: ganti ke DB (labs table)
        return response()->json([
            ['id' => 10, 'name' => 'Lab Kimia'],
            ['id' => 20, 'name' => 'Lab Mikrobiologi'],
        ]);
    }

    
    public function commoditiesByLab($lab, Request $request)
    {
        $q = strtolower(trim((string) $request->get('search', '')));

        // TODO: ganti ke DB (commodities table filtered by lab_id)
        $all = [
            10 => [
                ['id' => 101, 'name' => 'Komoditi A', 'note' => 'Punya paket (termasuk preparasi)'],
                ['id' => 102, 'name' => 'Komoditi B', 'note' => 'Tanpa paket'],
            ],
            20 => [
                ['id' => 201, 'name' => 'Komoditi C', 'note' => 'Punya paket (termasuk preparasi)'],
            ],
        ];

        $items = isset($all[(int)$lab]) ? $all[(int)$lab] : [];

        if ($q !== '') {
            $items = array_values(array_filter($items, function ($c) use ($q) {
                return strpos(strtolower($c['name']), $q) !== false;
            }));
        }

        return response()->json($items);
    }

   
    public function commodityDetail($commodity)
    {
        // TODO: ganti ke DB:
        // - parameters by commodity
        // - parameter tariffs by lab (bila diperlukan)
        // - mapping parameter -> preparation category

      
        $data = [
            101 => [
                'has_package' => true,
                'parameters' => [
                    ['id' => 1, 'name' => 'Parameter A', 'price' => 10000, 'preparation_code' => 'A', 'preparation_label' => 'Preparasi A'],
                    ['id' => 2, 'name' => 'Parameter B', 'price' => 12000, 'preparation_code' => 'A', 'preparation_label' => 'Preparasi A'],
                    ['id' => 3, 'name' => 'Parameter C', 'price' => 11000, 'preparation_code' => 'B', 'preparation_label' => 'Preparasi B'],
                    ['id' => 4, 'name' => 'Parameter D', 'price' => 15000, 'preparation_code' => 'B', 'preparation_label' => 'Preparasi B'],
                    ['id' => 5, 'name' => 'Parameter E', 'price' => 15000, 'preparation_code' => 'C', 'preparation_label' => 'Preparasi C'],
                ],
                'package_price' => 80000, // contoh
            ],
            102 => [
                'has_package' => false,
                'parameters' => [
                    ['id' => 6, 'name' => 'Parameter X', 'price' => 9000,  'preparation_code' => 'A', 'preparation_label' => 'Preparasi A'],
                    ['id' => 7, 'name' => 'Parameter Y', 'price' => 14000, 'preparation_code' => 'B', 'preparation_label' => 'Preparasi B'],
                ],
                'package_price' => null,
            ],
        ];

        $commodityId = (int)$commodity;
        $payload = isset($data[$commodityId]) ? $data[$commodityId] : ['has_package' => false, 'parameters' => [], 'package_price' => null];

        return response()->json([
            'has_package' => (bool)$payload['has_package'],
            'package_price' => $payload['package_price'],
            'parameters' => $payload['parameters'],
        ]);
    }

    /**
     * POST /tarif/calculate
     * Body: { commodity_id, parameter_ids[] }
     *
     * Mengembalikan:
     * { parameter_total, preparation_total, package_applied, grand_total }
     *
     * RULE:
     * - Preparasi A: ONCE (kalau ada >=1 parameter berprep A)
     * - Preparasi B/C: PER PARAMETER (qty = jumlah parameter yang memicu)
     * - Paket hanya jika user memilih semua parameter komoditi,
     *   dan paket (jika ada) sudah termasuk preparasi -> total = package_price, prep dianggap included.
     */
    public function calculate(Request $request)
    {
        // ---- Input & sanitasi ----
        $commodityId = (int) $request->get('commodity_id');

        $selectedIds = $request->get('parameter_ids', []);
        $selectedIds = is_array($selectedIds) ? array_map('intval', $selectedIds) : [];
        $selectedIds = array_values(array_unique(array_filter($selectedIds, function ($v) {
            return $v > 0;
        })));

        // ---- Ambil data komoditi + parameter (sementara dummy via helper) ----
        $detail = $this->getCommodityDataForCalc($commodityId);

        $allParams    = $detail['parameters'] ?? [];
        $hasPackage   = !empty($detail['has_package']);
        $packagePrice = $detail['package_price'] ?? null;

        // Map parameter id -> parameter data
        $paramMap = [];
        foreach ($allParams as $p) {
            $pid = isset($p['id']) ? (int)$p['id'] : 0;
            if ($pid > 0) $paramMap[$pid] = $p;
        }

        // Filter parameter terpilih yang valid (ada di komoditi)
        $selectedParams = [];
        foreach ($selectedIds as $pid) {
            if (isset($paramMap[$pid])) {
                $selectedParams[] = $paramMap[$pid];
            }
        }

        // ---- Subtotal parameter ----
        $parameterTotal = 0;
        foreach ($selectedParams as $p) {
            $parameterTotal += (int) ($p['price'] ?? 0);
        }

        // ---- Cek apakah "pilih semua parameter komoditi" ----
        $allParamIds = array_keys($paramMap);
        sort($allParamIds);

        $picked = $selectedIds;
        sort($picked);

        $pickedAll = (count($allParamIds) > 0 && $picked === $allParamIds);

        // ---- Jika paket diterapkan (paket includes preparasi) ----
        if ($pickedAll && $hasPackage && $packagePrice !== null) {
            return response()->json([
                'parameter_total' => 0,
                'preparation_total' => 0,

                'package_applied' => true,
                'package_price' => (int) $packagePrice,
                'package_includes_preparation' => true,

                'picked_all' => true,
                'selected_parameter_count' => count($selectedParams),
                'all_parameter_count' => count($allParams),

                'preparation_breakdown' => [],
                'grand_total' => (int) $packagePrice,
            ]);
        }

        // ---- Preparasi tariffs (dummy) ----
        // Nanti ganti ini ambil dari DB (preparation_tariffs) per lab/periode
        $prepPrice = [
            'A' => 10000, // ONCE (bisa banyak parameter, tetap 1x)
            'B' => 20000, // PER_PARAMETER
            'C' => 15000, // PER_PARAMETER
        ];

        // ---- Hitung preparasi sesuai rule kamu ----
        $hasPrepA = false;
        $countB = 0;
        $countC = 0;

        foreach ($selectedParams as $p) {
            $code = (string) ($p['preparation_code'] ?? '');

            if ($code === 'A') $hasPrepA = true;
            if ($code === 'B') $countB++;
            if ($code === 'C') $countC++;
        }

        $prepA = $hasPrepA ? (int)$prepPrice['A'] : 0;
        $prepB = (int)$countB * (int)$prepPrice['B'];
        $prepC = (int)$countC * (int)$prepPrice['C'];

        $prepTotal = $prepA + $prepB + $prepC;

        $grandTotal = $parameterTotal + $prepTotal;

        // ---- Breakdown untuk UI & audit ----
        $breakdown = [
            [
                'code' => 'A',
                'label' => 'Preparasi A',
                'mode' => 'ONCE',
                'qty' => $hasPrepA ? 1 : 0,
                'price' => (int)$prepPrice['A'],
                'subtotal' => $prepA,
            ],
            [
                'code' => 'B',
                'label' => 'Preparasi B',
                'mode' => 'PER_PARAMETER',
                'qty' => (int)$countB,
                'price' => (int)$prepPrice['B'],
                'subtotal' => $prepB,
            ],
            [
                'code' => 'C',
                'label' => 'Preparasi C',
                'mode' => 'PER_PARAMETER',
                'qty' => (int)$countC,
                'price' => (int)$prepPrice['C'],
                'subtotal' => $prepC,
            ],
        ];

        return response()->json([
            'parameter_total' => (int)$parameterTotal,
            'preparation_total' => (int)$prepTotal,

            'package_applied' => false,
            'package_price' => $packagePrice !== null ? (int)$packagePrice : null,
            'package_includes_preparation' => $hasPackage ? true : null,

            'picked_all' => $pickedAll,
            'selected_parameter_count' => count($selectedParams),
            'all_parameter_count' => count($allParams),

            'preparation_breakdown' => $breakdown,
            'grand_total' => (int)$grandTotal,
        ]);
    }


    /**
     * GET /tarif/services/{code}
     * List harga untuk layanan selain PK (SP/HAL/TKDN/GRK).
     * View kamu memanggil fetch(`/tarif/services/${selectedService}`)
     */
    public function serviceItems($code)
    {
        $code = strtoupper(trim((string)$code));

        // TODO: ganti ke DB (service_price_items)
        $items = [];

        if ($code === 'SP') {
            $items = [
                ['id' => 1, 'name' => 'IKM',         'price' => 0, 'note' => 'placeholder'],
                ['id' => 2, 'name' => 'Besar',       'price' => 0, 'note' => 'placeholder'],
                ['id' => 3, 'name' => 'Luar Negeri', 'price' => 0, 'note' => 'placeholder'],
            ];
        } elseif ($code === 'TKDN') {
            $items = [
                ['id' => 11, 'name' => 'IKM (BOM 1-10)',  'price' => 0, 'note' => 'placeholder'],
                ['id' => 12, 'name' => 'Non-IKM (BOM 1-10)', 'price' => 0, 'note' => 'placeholder'],
            ];
        } elseif ($code === 'GRK') {
            $items = [
                ['id' => 21, 'name' => 'Limited (Mandays 1)', 'price' => 0, 'note' => 'placeholder'],
                ['id' => 22, 'name' => 'Reasonable (Mandays 1)', 'price' => 0, 'note' => 'placeholder'],
                ['id' => 23, 'name' => 'Tenaga Ahli', 'price' => 0, 'note' => 'placeholder'],
                ['id' => 24, 'name' => 'Alih Bahasa Sertifikat', 'price' => 0, 'note' => 'placeholder'],
            ];
        } elseif ($code === 'HAL') {
            $items = [
                ['id' => 31, 'name' => 'Sesuai BPJPH', 'price' => 0, 'note' => 'placeholder'],
            ];
        }

        return response()->json($items);
    }

    /**
     * Helper dummy untuk kalkulasi.
     * Nanti ini diganti query DB / repository.
     */
    private function getCommodityDataForCalc($commodityId)
    {
        $commodityId = (int)$commodityId;

        // Sama seperti commodityDetail() dummy
        $data = [
            101 => [
                'has_package' => true,
                'package_price' => 80000,
                'parameters' => [
                    ['id' => 1, 'name' => 'Parameter A', 'price' => 10000, 'preparation_code' => 'A', 'preparation_label' => 'Preparasi A'],
                    ['id' => 2, 'name' => 'Parameter B', 'price' => 12000, 'preparation_code' => 'A', 'preparation_label' => 'Preparasi A'],
                    ['id' => 3, 'name' => 'Parameter C', 'price' => 11000, 'preparation_code' => 'B', 'preparation_label' => 'Preparasi B'],
                    ['id' => 4, 'name' => 'Parameter D', 'price' => 15000, 'preparation_code' => 'B', 'preparation_label' => 'Preparasi B'],
                    ['id' => 5, 'name' => 'Parameter E', 'price' => 15000, 'preparation_code' => 'C', 'preparation_label' => 'Preparasi C'],
                ],
            ],
            102 => [
                'has_package' => false,
                'package_price' => null,
                'parameters' => [
                    ['id' => 6, 'name' => 'Parameter X', 'price' => 9000,  'preparation_code' => 'A', 'preparation_label' => 'Preparasi A'],
                    ['id' => 7, 'name' => 'Parameter Y', 'price' => 14000, 'preparation_code' => 'B', 'preparation_label' => 'Preparasi B'],
                ],
            ],
        ];

        return isset($data[$commodityId]) ? $data[$commodityId] : ['has_package' => false, 'package_price' => null, 'parameters' => []];
    }
}
