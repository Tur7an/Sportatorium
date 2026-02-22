<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =============================
        // CEK LOGIN ADMIN
        // =============================
        if (Session::get('admin_status') != 'login') {
            return redirect('/admin/login');
        }

        // =============================
        // PAGE & FILTER
        // =============================
        $page = $request->page ?? 'home';

        $f_bulan = $request->bulan ?? date('m');
        $f_tahun = $request->tahun ?? date('Y');

        $bulan_indo = [
            "01"=>"Januari","02"=>"Februari","03"=>"Maret",
            "04"=>"April","05"=>"Mei","06"=>"Juni",
            "07"=>"Juli","08"=>"Agustus","09"=>"September",
            "10"=>"Oktober","11"=>"November","12"=>"Desember"
        ];

        // =============================
        // SETTINGS GLOBAL
        // =============================
        $settings = DB::table('settings')->where('id',1)->first();

        $wa_admin = $settings->wa_admin ?? '628xxx';
        $qris_file = $settings->qris_image ?? 'qris.jpg';

        // =============================
        // STATISTIK DASHBOARD
        // =============================
        $c_total = DB::table('pengajuan')
            ->whereMonth('tanggal_pinjam', $f_bulan)
            ->whereYear('tanggal_pinjam', $f_tahun)
            ->count();

        $c_masuk = DB::table('pengajuan')
            ->where('status','Pending')
            ->whereMonth('tanggal_pinjam', $f_bulan)
            ->whereYear('tanggal_pinjam', $f_tahun)
            ->count();

        $c_lunas = DB::table('pengajuan')
            ->where('status','Lunas')
            ->whereMonth('tanggal_pinjam', $f_bulan)
            ->whereYear('tanggal_pinjam', $f_tahun)
            ->count();

        // =============================
        // DATA KALENDER
        // =============================
        $events = DB::table('pengajuan')
            ->whereIn('status',['Disetujui','Lunas'])
            ->get()
            ->map(function($r){
                return [
                    'title' => $r->nama_peminjam." (".$r->keperluan.")",
                    'start' => $r->tanggal_pinjam,
                    'end'   => date('Y-m-d', strtotime($r->tanggal_selesai.' +1 day')),
                    'color' => $r->status=='Lunas' ? '#10b981' : '#3b82f6'
                ];
            });

        // =============================
        // DATA TABEL PENGAJUAN
        // =============================
        // =============================
        $query = DB::table('pengajuan')
            ->whereMonth('tanggal_pinjam',$f_bulan)
            ->whereYear('tanggal_pinjam',$f_tahun);

        if($page == 'surat_masuk'){
            $query->where('status','Pending');
        }
        elseif($page == 'surat_keluar'){
            $query->where('status','Lunas');
        }

        $data = $query->orderBy('id','desc')->get();

        // =============================
        // DATA TARIF KEGIATAN (FIX PENTING)
        // =============================
        $jenis_kegiatan = DB::table('jenis_kegiatan')->get();

        // =============================
        // RETURN VIEW
        // =============================
        return view('admin.dashboard', compact(
            'page',
            'c_total',
            'c_masuk',
            'c_lunas',
            'f_bulan',
            'f_tahun',
            'data',
            'bulan_indo',
            'events',
            'wa_admin',
            'qris_file',
            'jenis_kegiatan'
        ));
    }
    public function saveSettings(Request $request)
    {
        $wa = $request->wa_admin;

        $data = [
            'wa_admin' => $wa
        ];

        // Jika upload QRIS baru
        if ($request->hasFile('qris')) {

            $file = $request->file('qris');

            $filename = 'qris_' . time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('assets/img'), $filename);

            $data['qris_image'] = $filename;
        }

        DB::table('settings')->where('id',1)->update($data);

        return redirect()->back()->with('success','Pengaturan berhasil disimpan!');
    }

    public function print($id)
    {
        $d = DB::table('pengajuan')->where('id',$id)->first();

        if(!$d){
            abort(404,'Data tidak ditemukan');
        }

        // format tanggal
        $tgl_m = date('d F Y', strtotime($d->tanggal_pinjam));
        $tgl_s = date('d F Y', strtotime($d->tanggal_selesai));

        $jadwal = ($d->tanggal_pinjam == $d->tanggal_selesai)
            ? $tgl_m
            : "$tgl_m s/d $tgl_s";

        return view('admin.print', compact('d','jadwal'));
    }
    public function updateStatus(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $catatan = $request->catatan ?? '';

        DB::table('pengajuan')
            ->where('id', $id)
            ->update([
                'status' => $status,
                'catatan_tolak' => $catatan
            ]);

        return redirect()->back()->with('success','Status berhasil diperbarui');
    }
}