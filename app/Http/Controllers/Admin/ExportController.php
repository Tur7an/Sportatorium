<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    public function excel(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $status = $request->status ?? 'arsip';

        $filterStatus = ($status == 'surat_masuk')
            ? "status='Pending'"
            : "status!='Pending'";

        $data = DB::select("
            SELECT * FROM pengajuan
            WHERE $filterStatus
            AND MONTH(tanggal_pinjam) = ?
            AND YEAR(tanggal_pinjam) = ?
            ORDER BY id DESC
        ", [$bulan, $tahun]);

        $filename = "Laporan_Sportatorium_{$bulan}_{$tahun}.xls";

        return response()
            ->view('admin.export_excel', compact('data','bulan','tahun'))
            ->header('Content-Type','application/vnd-ms-excel')
            ->header('Content-Disposition',"attachment; filename=$filename");
    }
}
