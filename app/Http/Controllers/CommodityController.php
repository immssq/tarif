<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commodity;
use Maatwebsite\Excel\Facades\Excel;

class CommodityController extends Controller
{
    public function index()
    {
       return view('excel.commodity_import');
    }

    public function import(Request $request)
{
    $this->validate($request, [
        'file_excel' => 'required|mimes:xls,xlsx,csv'
    ]);

    if ($request->hasFile('file_excel')) {
        $file = $request->file('file_excel');

        Excel::load($file, function($reader) {
            // Kita ambil sheet pertama dan jadikan array murni
            $results = $reader->getActiveSheet()->toArray();

            // DEBUG: Hapus tanda // di bawah ini kalau mau intip isinya di browser
            // dd($results);

            foreach ($results as $index => $row) {
                // Baris 0 adalah Header (name, description, dll), jadi kita lewati
                if ($index == 0) continue;

                // Pastikan kolom 'name' (index 1) tidak kosong
                // Catatan: Di file CSV kamu, id ada di index 0, name di index 1, desc di index 2
                if (!empty($row[1])) {
                    \App\Models\Commodity::create([
                        'name'        => $row[1],
                        'description' => $row[2],
                        'is_active'   => (isset($row[3]) && ($row[3] == 'True' || $row[3] == 1)) ? 1 : 0,
                    ]);
                }
            }
        });

        return back()->with('success', 'Import Berhasil!');
    }
}
}
