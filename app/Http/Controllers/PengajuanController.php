<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pengajuan;
use App\Models\JenisKegiatan;
use Carbon\Carbon;

class PengajuanController extends Controller
{
    public function form()
    {
        $list_kegiatan = JenisKegiatan::orderBy('nama_kegiatan')->get();

        $hari_ini = date('Y-m-d');

        $bookings = Pengajuan::whereIn('status', ['Disetujui','Lunas'])
            ->where('tanggal_selesai','>=',$hari_ini)
            ->get();

        $events = [];

        foreach($bookings as $b){
            $events[] = [
                'title'=>'TERISI',
                'start'=>$b->tanggal_pinjam,
                'end'=>Carbon::parse($b->tanggal_selesai)->addDay()->format('Y-m-d'),
                'display'=>'block',
                'color'=>'#ef4444',
                'allDay'=>true
            ];
        }

        return view('pengajuan.form', compact('list_kegiatan','events','hari_ini'));
    }

    public function store(Request $r)
    {
        if($r->tanggal_selesai < $r->tanggal_mulai){
            return back()->with('error','⚠️ GAGAL: Tanggal selesai tidak boleh sebelum tanggal mulai!');
        }

        $bentrok = Pengajuan::whereIn('status',['Disetujui','Lunas'])
            ->where(function($q) use ($r){
                $q->whereBetween('tanggal_pinjam',[$r->tanggal_mulai,$r->tanggal_selesai])
                  ->orWhereBetween('tanggal_selesai',[$r->tanggal_mulai,$r->tanggal_selesai]);
            })->exists();

        if($bentrok){
            return back()->with('error','⚠️ GAGAL: Tanggal tersebut sudah dibooking orang lain.');
        }

        Pengajuan::create([
            'nama_peminjam'=>$r->nama,
            'no_wa'=>$r->no_wa,
            'tanggal_pinjam'=>$r->tanggal_mulai,
            'tanggal_selesai'=>$r->tanggal_selesai,
            'jam_mulai'=>$r->jam_mulai,
            'jam_selesai'=>$r->jam_selesai,
            'organisasi'=>$r->organisasi,
            'keperluan'=>$r->keperluan,
            'status'=>'Pending',
            'harga_estimasi'=>$r->total_harga_input
        ]);

        return back()->with('success','✨ Berhasil! Pengajuan terkirim.');
    }
    public function cekStatus(Request $request)
    {
        $wa_admin = DB::table('settings')->where('id', 1)->value('wa_admin') ?? '628xxx';

        $data = [];

        if ($request->nomor) {
            $data = DB::table('pengajuan')
                ->where('no_wa', $request->nomor)
                ->orderByDesc('id')
                ->limit(2)
                ->get();
        }

        return view('pengajuan.cek_status', [
            'wa_admin' => $wa_admin,
            'data' => $data,
            'nomor' => $request->nomor
        ]);
    }
}