<center>
    <h2>DATA PENGAJUAN SPORTATORIUM</h2>
    <h4>Periode: {{ $bulan }} - {{ $tahun }}</h4>
</center>

<table border="1">
    <thead>
        <tr style="background-color:#e2e8f0;">
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Organisasi</th>
            <th>No WA</th>
            <th>Keperluan</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Selesai</th>
            <th>Jam</th>
            <th>Harga Estimasi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $i=>$d)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $d->nama_peminjam }}</td>
            <td>{{ $d->organisasi }}</td>
            <td>'{{ $d->no_wa }}</td>
            <td>{{ $d->keperluan }}</td>
            <td>{{ date('d/m/Y', strtotime($d->tanggal_pinjam)) }}</td>
            <td>{{ date('d/m/Y', strtotime($d->tanggal_selesai)) }}</td>
            <td>{{ substr($d->jam_mulai,0,5) }} - {{ substr($d->jam_selesai,0,5) }}</td>
            <td>{{ number_format($d->harga_estimasi,0,',','.') }}</td>
            <td>{{ $d->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="10" align="center">Tidak ada data ditemukan</td>
        </tr>
        @endforelse
    </tbody>
</table>