<div class="page-header">
  <h2>Pengeluaran</h2>
  <p>Catat semua pengeluaran dari tiap pos anggaran</p>
</div>

<div class="card">
  <div class="card-title">Input Pengeluaran</div>
  <form action="<?= base_url('pengeluaran/simpan') ?>" method="post">
      <div class="form-row">
        <div class="form-group">
          <label>Tanggal</label>
          <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>">
        </div>
        <div class="form-group">
          <label>Pos Anggaran</label>
          <select name="pos" required>
            <option value="kas">Kas</option>
            <option value="konsumsi">Konsumsi</option>
            <option value="pendidikan">Pendidikan</option>
            <option value="sosial">Sosial</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Keterangan</label>
          <input type="text" name="keterangan" required placeholder="Untuk apa...">
        </div>
        <div class="form-group">
          <label>Jumlah (Rp)</label>
          <input type="number" name="jumlah" required placeholder="0" min="0">
        </div>
      </div>
      <button type="submit" class="btn primary"><i class="ti ti-plus"></i> Simpan</button>
  </form>
</div>

<div class="card">
  <div class="card-title">Rekap Pengeluaran per Pos</div>
  <div class="metrics">
      <div class="metric"><div class="metric-label">Kas</div><div class="metric-value blue"><?= 'Rp ' . number_format($tot_kas, 0, ',', '.') ?></div></div>
      <div class="metric"><div class="metric-label">Konsumsi</div><div class="metric-value amber"><?= 'Rp ' . number_format($tot_konsumsi, 0, ',', '.') ?></div></div>
      <div class="metric"><div class="metric-label">Pendidikan</div><div class="metric-value green"><?= 'Rp ' . number_format($tot_pendidikan, 0, ',', '.') ?></div></div>
      <div class="metric"><div class="metric-label">Sosial</div><div class="metric-value red"><?= 'Rp ' . number_format($tot_sosial, 0, ',', '.') ?></div></div>
  </div>
  
  <hr style="border: none; border-top: 1px solid var(--color-border-tertiary); margin: 20px 0;">
  
  <div class="card-title">Riwayat Pengeluaran</div>
  <div class="table-wrap">
      <table>
        <thead><tr><th>Tanggal</th><th>Pos</th><th>Keterangan</th><th>Jumlah</th><th></th></tr></thead>
        <tbody>
          <?php if(empty($pengeluaran_list)): ?>
            <tr><td colspan="5"><div class="empty">Belum ada pengeluaran</div></td></tr>
          <?php else: ?>
              <?php foreach($pengeluaran_list as $row): 
                $colors = ['kas'=>'blue','konsumsi'=>'amber','pendidikan'=>'green','sosial'=>'red'];
                $color = isset($colors[$row->pos]) ? $colors[$row->pos] : 'blue';
              ?>
              <tr>
                <td><?= date('d M Y', strtotime($row->tanggal)) ?></td>
                <td><span class="badge <?= $color ?>"><?= ucfirst($row->pos) ?></span></td>
                <td><?= $row->keterangan ?></td>
                <td><?= 'Rp ' . number_format($row->jumlah, 0, ',', '.') ?></td>
                <td>
                    <a href="<?= base_url('pengeluaran/hapus/'.$row->id) ?>" class="btn danger" style="padding:4px 8px;font-size:11px;" onclick="return confirm('Hapus pengeluaran ini?');">Hapus</a>
                </td>
              </tr>
              <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
  </div>
</div>
