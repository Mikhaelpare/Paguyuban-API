<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bendahara Digital</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

:root {
  --font-sans: 'Inter', system-ui, -apple-system, sans-serif;
  --color-background-primary: #ffffff;
  --color-background-secondary: #f8fafc;
  --color-background-tertiary: #f1f5f9;
  --color-text-primary: #0f172a;
  --color-text-secondary: #475569;
  --color-text-tertiary: #94a3b8;
  --color-border-primary: #cbd5e1;
  --color-border-secondary: #e2e8f0;
  --color-border-tertiary: #e2e8f0;
  --color-background-info: #eff6ff;
  --color-text-info: #2563eb;
  --color-border-info: #bfdbfe;
  --color-background-success: #f0fdf4;
  --color-text-success: #16a34a;
  --color-border-success: #bbf7d0;
  --color-background-warning: #fffbeb;
  --color-text-warning: #d97706;
  --color-border-warning: #fde68a;
  --color-background-danger: #fef2f2;
  --color-text-danger: #dc2626;
  --color-border-danger: #fecaca;
  --border-radius-lg: 12px;
  --border-radius-md: 8px;
  --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  --shadow-card: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
}

* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: var(--font-sans); background: var(--color-background-tertiary); color: var(--color-text-primary); font-size: 14px; }
.app { display: flex; height: 100vh; min-height: 600px; }

.sidebar { width: 220px; min-width: 220px; background: var(--color-background-primary); border-right: 1px solid var(--color-border-tertiary); display: flex; flex-direction: column; padding: 16px 0; z-index: 10; box-shadow: var(--shadow-sm); }
.sidebar-logo { padding: 0 16px 16px; border-bottom: 1px solid var(--color-border-tertiary); margin-bottom: 8px; }
.sidebar-logo h1 { font-size: 14px; font-weight: 600; color: var(--color-text-primary); line-height: 1.3; }
.sidebar-logo p { font-size: 11px; color: var(--color-text-secondary); margin-top: 2px; }

.nav-item { display: flex; align-items: center; gap: 8px; padding: 8px 16px; cursor: pointer; font-size: 13px; color: var(--color-text-secondary); border-radius: 0; transition: all 0.15s; border: none; background: none; width: 100%; text-align: left; text-decoration: none; }
.nav-item:hover { background: var(--color-background-secondary); color: var(--color-text-primary); }
.nav-item.active { background: var(--color-background-info); color: var(--color-text-info); font-weight: 500; }
.nav-item i { font-size: 16px; }
.nav-section { font-size: 10px; font-weight: 500; color: var(--color-text-tertiary); padding: 12px 16px 4px; text-transform: uppercase; letter-spacing: 0.05em; }

.main { flex: 1; overflow-y: auto; padding: 20px; }
.page-header { margin-bottom: 20px; }
.page-header h2 { font-size: 18px; font-weight: 500; }
.page-header p { font-size: 13px; color: var(--color-text-secondary); margin-top: 2px; }

.card { background: var(--color-background-primary); border: 1px solid var(--color-border-tertiary); border-radius: var(--border-radius-lg); padding: 20px; margin-bottom: 20px; box-shadow: var(--shadow-card); }
.card-title { font-size: 13px; font-weight: 500; margin-bottom: 12px; color: var(--color-text-secondary); }

.metrics { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; margin-bottom: 16px; }
.metric { background: var(--color-background-secondary); border-radius: var(--border-radius-md); padding: 12px; }
.metric-label { font-size: 11px; color: var(--color-text-secondary); margin-bottom: 4px; }
.metric-value { font-size: 18px; font-weight: 500; }
.metric-value.green { color: var(--color-text-success); }
.metric-value.red { color: var(--color-text-danger); }
.metric-value.blue { color: var(--color-text-info); }
.metric-value.amber { color: var(--color-text-warning); }

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
.form-row.single { grid-template-columns: 1fr; }
.form-group label { display: block; font-size: 12px; color: var(--color-text-secondary); margin-bottom: 4px; }
.form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid var(--color-border-primary); border-radius: var(--border-radius-md); background: var(--color-background-primary); color: var(--color-text-primary); font-size: 13px; font-family: inherit; transition: all 0.2s; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: var(--color-border-info); box-shadow: 0 0 0 2px rgba(59,130,246,0.1); }

.btn { padding: 10px 16px; border-radius: var(--border-radius-md); border: 1px solid var(--color-border-primary); background: var(--color-background-primary); color: var(--color-text-primary); font-size: 13px; font-family: inherit; cursor: pointer; transition: all 0.15s; font-weight: 500; box-shadow: var(--shadow-sm); display: inline-flex; align-items: center; justify-content: center; gap: 6px; text-decoration: none;}
.btn:hover { background: var(--color-background-secondary); }
.btn.primary { background: var(--color-background-info); color: var(--color-text-info); border-color: var(--color-border-info); }
.btn.danger { background: var(--color-background-danger); color: var(--color-text-danger); border-color: var(--color-border-danger); }
.btn-row { display: flex; gap: 8px; flex-wrap: wrap; }

.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 12px; }
th { text-align: left; padding: 8px 10px; background: var(--color-background-secondary); color: var(--color-text-secondary); font-weight: 500; border-bottom: 1px solid var(--color-border-tertiary); white-space: nowrap; }
td { padding: 8px 10px; border-bottom: 1px solid var(--color-border-tertiary); color: var(--color-text-primary); }
tr:last-child td { border-bottom: none; }
tr:hover td { background: var(--color-background-secondary); }

.badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 500; }
.badge.green { background: var(--color-background-success); color: var(--color-text-success); }
.badge.red { background: var(--color-background-danger); color: var(--color-text-danger); }
.badge.amber { background: var(--color-background-warning); color: var(--color-text-warning); }

.alert { padding: 10px 14px; border-radius: var(--border-radius-md); font-size: 13px; margin-bottom: 12px; }
.alert.info { background: var(--color-background-info); color: var(--color-text-info); border: 1px solid var(--color-border-info); }
.alert.danger { background: var(--color-background-danger); color: var(--color-text-danger); border: 1px solid var(--color-border-danger); }
.alert.success { background: var(--color-background-success); color: var(--color-text-success); border: 1px solid var(--color-border-success); }
.empty { text-align: center; padding: 32px; color: var(--color-text-tertiary); font-size: 13px; }
</style>
</head>
<body>
<div class="app">
  <div class="sidebar">
    <div class="sidebar-logo">
      <h1>Bendahara Digital</h1>
      <p>Aplikasi Keuangan MVC</p>
    </div>
    <span class="nav-section">Utama</span>
    <a href="<?= base_url('dashboard') ?>" class="nav-item <?= $this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '' ? 'active' : '' ?>"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
    <a href="<?= base_url('iuran') ?>" class="nav-item <?= $this->uri->segment(1) == 'iuran' ? 'active' : '' ?>"><i class="ti ti-cash"></i> Iuran Masuk</a>
    <a href="<?= base_url('pengeluaran') ?>" class="nav-item <?= $this->uri->segment(1) == 'pengeluaran' ? 'active' : '' ?>"><i class="ti ti-arrow-up-circle"></i> Pengeluaran</a>
    <span class="nav-section">Pinjaman</span>
    <a href="<?= base_url('pinjaman') ?>" class="nav-item <?= $this->uri->segment(1) == 'pinjaman' ? 'active' : '' ?>"><i class="ti ti-credit-card"></i> Pinjaman</a>
    <a href="<?= base_url('angsuran') ?>" class="nav-item <?= $this->uri->segment(1) == 'angsuran' ? 'active' : '' ?>"><i class="ti ti-refresh"></i> Angsuran</a>
    <span class="nav-section">Lain-lain</span>
    <a href="<?= base_url('arisan') ?>" class="nav-item <?= $this->uri->segment(1) == 'arisan' ? 'active' : '' ?>"><i class="ti ti-users"></i> Arisan</a>
    <a href="<?= base_url('admin_fees') ?>" class="nav-item <?= $this->uri->segment(1) == 'admin_fees' ? 'active' : '' ?>"><i class="ti ti-building-bank"></i> Biaya Admin</a>
    <a href="<?= base_url('titipan') ?>" class="nav-item <?= $this->uri->segment(1) == 'titipan' ? 'active' : '' ?>"><i class="ti ti-alert-circle"></i> Uang Titipan</a>
  </div>
  <div class="main">
