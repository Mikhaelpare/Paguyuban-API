<div class="page-header">
  <h2>Input Iuran Masuk</h2>
  <p>Rp 100.000/bulan: Kas 50rb | Konsumsi 30rb | Pendidikan 10rb | Sosial 10rb</p>
</div>
<div class="card">
  <div class="card-title">Input Pembayaran Iuran</div>
  <form action="<?= base_url('iuran/simpan') ?>" method="post">
      <div class="form-row">
        <div class="form-group">
          <label>Nama Anggota</label>
          <input type="text" name="nama" required placeholder="Nama anggota...">
        </div>
        <div class="form-group">
          <label>Bulan & Tahun</label>
          <input type="month" name="bulan" required>
        </div>
      </div>
      <div class="form-row" style="margin-bottom:8px;">
        <div class="form-group"><label>Kas (Rp)</label><input type="number" name="kas" id="iuran-kas" value="50000" min="0"></div>
        <div class="form-group"><label>Konsumsi (Rp)</label><input type="number" name="konsumsi" id="iuran-konsumsi" value="30000" min="0"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Pendidikan (Rp)</label><input type="number" name="pendidikan" id="iuran-pendidikan" value="10000" min="0"></div>
        <div class="form-group"><label>Sosial (Rp)</label><input type="number" name="sosial" id="iuran-sosial" value="10000" min="0"></div>
      </div>
      <div class="form-row single">
        <div class="form-group">
          <label>Catatan (opsional)</label>
          <input type="text" name="catatan" placeholder="e.g. Bayar 2 bulan sekaligus">
        </div>
      </div>
      <div class="alert info" style="margin-bottom:12px;">
        <strong>Total:</strong> Rp <span id="iuran-total">100.000</span>
      </div>
      <div class="btn-row">
        <button type="submit" class="btn primary"><i class="ti ti-plus"></i> Simpan</button>
      </div>
  </form>
</div>
<div class="card">
  <div class="card-title">Riwayat Iuran</div>
  <div class="table-wrap">
      <table>
        <thead><tr><th>Anggota</th><th>Bulan</th><th>Kas</th><th>Konsumsi</th><th>Pendidikan</th><th>Sosial</th><th>Total</th><th>Catatan</th><th></th></tr></thead>
        <tbody>
          <?php if(empty($iuran_list)): ?>
            <tr><td colspan="9"><div class="empty"><i class="ti ti-cash-off" style="font-size:24px;display:block;margin-bottom:8px;"></i>Belum ada data iuran</div></td></tr>
          <?php else: ?>
              <?php foreach($iuran_list as $row): 
                $total = $row->kas + $row->konsumsi + $row->pendidikan + $row->sosial;
              ?>
              <tr>
                <td><?= $row->nama ?></td>
                <td><?= date('F Y', strtotime($row->bulan)) ?></td>
                <td><?= number_format($row->kas, 0, ',', '.') ?></td>
                <td><?= number_format($row->konsumsi, 0, ',', '.') ?></td>
                <td><?= number_format($row->pendidikan, 0, ',', '.') ?></td>
                <td><?= number_format($row->sosial, 0, ',', '.') ?></td>
                <td><strong><?= number_format($total, 0, ',', '.') ?></strong></td>
                <td style="color:var(--color-text-secondary);font-size:11px;"><?= $row->catatan ?: '-' ?></td>
                <td>
                    <a href="<?= base_url('iuran/hapus/'.$row->id) ?>" class="btn danger" style="padding:4px 8px;font-size:11px;" onclick="return confirm('Hapus data ini?');">Hapus</a>
                </td>
              </tr>
              <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
  </div>
</div>

<script>
document.getElementById('iuran-kas').oninput = document.getElementById('iuran-konsumsi').oninput = document.getElementById('iuran-pendidikan').oninput = document.getElementById('iuran-sosial').oninput = function() {
  const t = (+document.getElementById('iuran-kas').value||0) + (+document.getElementById('iuran-konsumsi').value||0) + (+document.getElementById('iuran-pendidikan').value||0) + (+document.getElementById('iuran-sosial').value||0);
  document.getElementById('iuran-total').textContent = t.toLocaleString('id-ID');
};
</script>
