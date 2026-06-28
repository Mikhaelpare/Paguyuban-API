<div class="page-header">
  <h2>Dashboard Keuangan</h2>
  <p><?= date('l, d F Y') ?></p>
</div>
<div class="metrics" id="dash-metrics">
    <div class="metric"><div class="metric-label">Saldo Bersih</div><div class="metric-value <?= $saldo >= 0 ? 'green' : 'red' ?>" style="font-size:16px;"><?= 'Rp ' . number_format($saldo, 0, ',', '.') ?></div></div>
    <div class="metric"><div class="metric-label">Total Iuran Masuk</div><div class="metric-value blue" style="font-size:15px;"><?= 'Rp ' . number_format($tot_iuran, 0, ',', '.') ?></div></div>
    <div class="metric"><div class="metric-label">Total Pengeluaran</div><div class="metric-value red" style="font-size:15px;"><?= 'Rp ' . number_format($tot_pengeluaran, 0, ',', '.') ?></div></div>
    <div class="metric"><div class="metric-label">Piutang Pinjaman</div><div class="metric-value amber" style="font-size:15px;"><?= 'Rp ' . number_format($piutang_pinjaman, 0, ',', '.') ?></div></div>
    <div class="metric"><div class="metric-label">Pendapatan Bunga</div><div class="metric-value green" style="font-size:15px;"><?= 'Rp ' . number_format($pendapatan_bunga, 0, ',', '.') ?></div></div>
    <div class="metric"><div class="metric-label">Uang Belum Disetor</div><div class="metric-value <?= $uang_titipan > 0 ? 'red' : 'green' ?>" style="font-size:15px;"><?= 'Rp ' . number_format($uang_titipan, 0, ',', '.') ?></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
  <div class="card">
    <div class="card-title">Saldo per Pos</div>
    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-size:13px;">Kas</span>
            <span style="font-size:13px;font-weight:500;color:var(--color-text-info)"><?= 'Rp ' . number_format($pos_kas, 0, ',', '.') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-size:13px;">Konsumsi</span>
            <span style="font-size:13px;font-weight:500;color:var(--color-text-warning)"><?= 'Rp ' . number_format($pos_konsumsi, 0, ',', '.') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-size:13px;">Pendidikan</span>
            <span style="font-size:13px;font-weight:500;color:var(--color-text-success)"><?= 'Rp ' . number_format($pos_pendidikan, 0, ',', '.') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
            <span style="font-size:13px;">Sosial</span>
            <span style="font-size:13px;font-weight:500;color:var(--color-text-danger)"><?= 'Rp ' . number_format($pos_sosial, 0, ',', '.') ?></span>
        </div>
    </div>
  </div>
  <div class="card">
    <div class="card-title">Aktivitas Terkini (Segera Hadir)</div>
    <div class="empty">Belum ada aktivitas (segera hadir di update MVC)</div>
  </div>
</div>

<div class="card" style="margin-top:0;">
  <div class="card-title">Pinjaman Aktif & Jatuh Tempo</div>
  <?php if(empty($pinjaman_aktif)): ?>
    <div class="empty">Tidak ada pinjaman aktif</div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nama</th><th>Sisa Pokok</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach($pinjaman_aktif as $p): ?>
          <?php 
            $jt = strtotime($p->jatuh_tempo); 
            $now = time(); 
            $sisa_hari = ceil(($jt - $now) / 86400); 
            $badge_class = $sisa_hari < 0 ? 'red' : ($sisa_hari <= 7 ? 'amber' : 'green');
            $status_text = $sisa_hari < 0 ? 'Terlambat '.abs($sisa_hari).'h' : ($sisa_hari <= 7 ? 'Segera '.$sisa_hari.'h' : 'Oke '.$sisa_hari.'h');
          ?>
          <tr>
            <td><?= $p->nama ?></td>
            <td><?= 'Rp ' . number_format($p->sisa_pokok, 0, ',', '.') ?></td>
            <td><?= date('d M Y', strtotime($p->jatuh_tempo)) ?></td>
            <td><span class="badge <?= $badge_class ?>"><?= $status_text ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
