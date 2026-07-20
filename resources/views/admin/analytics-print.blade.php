<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Laporan Ekskul</title>
<style>
    body { font-family: 'Inter', sans-serif; padding: 40px; color: #1b1b18; }
    h1 { font-size: 24px; margin-bottom: 4px; }
    h2 { font-size: 16px; color: #666; font-weight: 400; margin-bottom: 30px; }
    .stats { display: flex; gap: 30px; margin-bottom: 30px; }
    .stat-box { border: 1px solid #ddd; padding: 16px 24px; border-radius: 8px; text-align: center; }
    .stat-box p { margin: 0; }
    .stat-box .num { font-size: 28px; font-weight: 700; }
    .stat-box .lbl { font-size: 11px; text-transform: uppercase; color: #666; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f5f5f5; text-align: left; padding: 10px 12px; font-size: 11px; text-transform: uppercase; border-bottom: 2px solid #ddd; }
    td { padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 13px; }
    .footer { margin-top: 40px; font-size: 11px; color: #999; text-align: center; }
    @media print { body { padding: 0; } }
</style>
</head><body>
<h1>XKUL.id - Laporan Data Ekskul</h1>
<h2>Periode: {{ now()->format('d F Y') }}</h2>
<div class="stats">
    <div class="stat-box"><p class="num">{{ $totalStudents }}</p><p class="lbl">Total Siswa</p></div>
    <div class="stat-box"><p class="num">{{ $totalExtracurriculars }}</p><p class="lbl">Total Ekskul</p></div>
    <div class="stat-box"><p class="num">{{ $totalRegistrations }}</p><p class="lbl">Pendaftaran Aktif</p></div>
</div>
<table>
    <thead><tr><th>Nama Ekskul</th><th>Kategori</th><th>Jadwal</th><th>Kuota</th><th>Terisi</th><th>Status</th></tr></thead>
    <tbody>
        @foreach($extracurriculars as $ex)
        <tr>
            <td><strong>{{ $ex->name }}</strong></td>
            <td>{{ $ex->category }}</td>
            <td>{{ $ex->schedule }}</td>
            <td>{{ $ex->total_slots }}</td>
            <td>{{ $ex->filled_slots }}</td>
            <td>{{ $ex->slots_left <= 0 ? 'Penuh' : ($ex->is_open ? 'Aktif' : 'Tutup') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">Dicetak pada {{ now()->format('d/m/Y H:i') }} | XKUL.id - Platform Manajemen Ekskul</div>
<script>window.print();</script>
</body></html>
