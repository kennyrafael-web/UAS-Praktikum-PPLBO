<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GymTrack — Manajemen Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0d0f14;
            --bg2: #161921;
            --bg3: #1e2230;
            --card: #1a1d27;
            --border: rgba(255,255,255,0.07);
            --green: #22c55e;
            --green-dark: #16a34a;
            --green-glow: rgba(34,197,94,0.15);
            --text: #f0f2f8;
            --text2: #8b90a0;
            --text3: #555c70;
            --accent: #3b82f6;
            --red: #ef4444;
            --amber: #f59e0b;
            --radius: 14px;
            --radius-sm: 8px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

        #login-screen {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(ellipse at 30% 50%, rgba(34,197,94,0.08) 0%, transparent 60%), var(--bg);
        }
        .login-box {
            width: 380px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 40px 36px;
        }
        .login-logo { font-family: 'Bebas Neue', sans-serif; font-size: 32px; letter-spacing: 3px; color: var(--green); }
        .login-sub { font-size: 13px; color: var(--text2); margin-bottom: 32px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; font-weight: 500; color: var(--text2); margin-bottom: 8px; text-transform: uppercase; }
        .form-group input {
            width: 100%; background: var(--bg3); border: 1px solid var(--border);
            border-radius: var(--radius-sm); padding: 12px 14px; color: var(--text);
            font-family: 'DM Sans', sans-serif; font-size: 14px; outline: none;
        }
        .form-group input:focus { border-color: var(--green); }
        .btn-green {
            width: 100%; background: var(--green); border: none; border-radius: var(--radius-sm);
            padding: 13px; color: #000; font-weight: 600; cursor: pointer;
        }
        .btn-green:hover { background: var(--green-dark); }
        .login-error { color: var(--red); font-size: 13px; margin-top: 12px; display: none; }

        #app { display: none; min-height: 100vh; flex-direction: column; }
        .navbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; height: 60px; background: var(--bg2);
            border-bottom: 1px solid var(--border);
        }
        .nav-logo { font-family: 'Bebas Neue', sans-serif; font-size: 22px; color: var(--green); }
        .nav-tabs { display: flex; gap: 4px; }
        .nav-tab {
            padding: 7px 16px; border-radius: var(--radius-sm); cursor: pointer;
            font-size: 14px; font-weight: 500; color: var(--text2);
            background: none; border: none;
        }
        .nav-tab:hover { color: var(--text); background: var(--bg3); }
        .nav-tab.active { color: var(--green); background: var(--green-glow); }
        .nav-right { display: flex; gap: 12px; align-items: center; }
        .nav-user { font-size: 13px; color: var(--text2); }
        .btn-logout {
            padding: 6px 14px; border-radius: var(--radius-sm); cursor: pointer;
            font-size: 13px; background: none; border: 1px solid var(--border);
            color: var(--text2);
        }
        .btn-logout:hover { border-color: var(--red); color: var(--red); }
        .main { flex: 1; padding: 28px; max-width: 1200px; margin: 0 auto; width: 100%; }
        .view { display: none; }
        .view.active { display: block; }
        .greeting { margin-bottom: 24px; }
        .greeting h1 { font-size: 26px; font-weight: 600; }
        .greeting h1 span { color: var(--green); }
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 20px 22px;
        }
        .stat-label { font-size: 12px; color: var(--text3); text-transform: uppercase; margin-bottom: 8px; }
        .stat-val { font-size: 30px; font-weight: 600; }
        .stat-val.green { color: var(--green); }
        .stat-val.blue { color: var(--accent); }
        .stat-val.amber { color: var(--amber); }
        .section-title { font-size: 16px; font-weight: 600; margin-bottom: 14px; }
        .kelas-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
        .kelas-card {
            background: var(--card); border: 1px solid var(--border); border-radius: var(--radius);
            padding: 20px;
        }
        .kelas-name { font-size: 18px; font-weight: 600; margin-bottom: 8px; }
        .kelas-info { font-size: 13px; color: var(--text2); margin-bottom: 4px; }
        .kelas-badge {
            display: inline-block; margin-top: 10px; padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }
        .badge-green { background: var(--green-glow); color: var(--green); }
        .badge-red { background: rgba(239,68,68,0.1); color: var(--red); }
        .btn-daftar {
            padding: 8px 20px; border-radius: var(--radius-sm); cursor: pointer;
            font-size: 13px; font-weight: 600; background: var(--green);
            border: none; color: #000;
        }
        .btn-daftar:hover { background: var(--green-dark); }
        .btn-daftar:disabled { background: var(--bg3); color: var(--text3); cursor: not-allowed; }
        .latihan-wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .latihan-form, .latihan-history {
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 24px;
        }
        .input-row { margin-bottom: 16px; }
        .input-row label { display: block; font-size: 12px; color: var(--text2); margin-bottom: 7px; text-transform: uppercase; }
        .input-row input, .input-row select {
            width: 100%; background: var(--bg3); border: 1px solid var(--border);
            border-radius: var(--radius-sm); padding: 11px 13px; color: var(--text);
        }
        .three-cols { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        .riwayat-list { display: flex; flex-direction: column; gap: 10px; max-height: 480px; overflow-y: auto; }
        .riwayat-item {
            background: var(--bg3); border: 1px solid var(--border);
            border-radius: var(--radius-sm); padding: 13px 15px;
        }
        .riwayat-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .riwayat-nama { font-size: 14px; font-weight: 600; }
        .riwayat-tgl { font-size: 12px; color: var(--text3); }
        .btn-delete {
            background: none; border: none; cursor: pointer; color: var(--text3);
            padding: 2px 6px; border-radius: 4px;
        }
        .btn-delete:hover { color: var(--red); background: rgba(239,68,68,0.1); }
        .empty-state { text-align: center; padding: 40px; color: var(--text3); }
        .pendaftaran-list { display: flex; flex-direction: column; gap: 12px; }
        .pendaftaran-item {
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 18px 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .btn-batal {
            padding: 7px 16px; border-radius: var(--radius-sm); cursor: pointer;
            font-size: 13px; background: none; border: 1px solid rgba(239,68,68,0.3);
            color: var(--red);
        }
        .btn-batal:hover { background: rgba(239,68,68,0.1); }
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.6); z-index: 200;
            align-items: center; justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: var(--card); border: 1px solid var(--border);
            border-radius: var(--radius); padding: 28px;
            width: 340px; text-align: center;
        }
        .modal-actions { display: flex; gap: 10px; margin-top: 20px; }
        .modal-actions button { flex: 1; padding: 10px; border-radius: var(--radius-sm); cursor: pointer; font-weight: 600; }
        .toast {
            position: fixed; bottom: 28px; right: 28px;
            background: var(--green); color: #000; padding: 12px 20px;
            border-radius: var(--radius-sm); font-weight: 600;
            transform: translateY(80px); opacity: 0; transition: all 0.3s;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast.error { background: var(--red); color: #fff; }
        @media (max-width: 700px) {
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .latihan-wrap { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div id="login-screen">
    <div class="login-box">
        <div class="login-logo">GymTrack</div>
        <div class="login-sub">Manajemen Gym & Latihan</div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" id="login-email" placeholder="member@gym.com">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" id="login-pass" placeholder="••••••••">
        </div>
        <div class="login-hint" style="font-size:12px; color:#555c70; margin-bottom:24px; padding:10px; background:#1e2230; border-radius:8px;">
            Demo: <b>kenny@gym.com</b> / <b>1234</b> &nbsp;|&nbsp; <b>budi@gym.com</b> / <b>1234</b>
        </div>
        <button class="btn-green" onclick="doLogin()">Masuk</button>
        <div class="login-error" id="login-error">Email atau password salah.</div>
    </div>
</div>

<div id="app">
    <nav class="navbar">
        <div class="nav-logo">GymTrack</div>
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="showView('dashboard')">Dashboard</button>
            <button class="nav-tab" onclick="showView('kelas')">Kelas</button>
            <button class="nav-tab" onclick="showView('latihan')">Latihan</button>
            <button class="nav-tab" onclick="showView('pendaftaran')">Pendaftaran Saya</button>
        </div>
        <div class="nav-right">
            <span class="nav-user" id="nav-user-name"></span>
            <button class="btn-logout" onclick="doLogout()">Keluar</button>
        </div>
    </nav>
    <div class="main">
        <div class="view active" id="view-dashboard">
            <div class="greeting"><h1>Halo, <span id="dash-name"></span> 👋</h1><p id="dash-date"></p></div>
            <div class="stat-grid">
                <div class="stat-card"><div class="stat-label">Total Latihan</div><div class="stat-val green" id="stat-latihan">0</div><div class="stat-sub">sesi tercatat</div></div>
                <div class="stat-card"><div class="stat-label">Kelas Didaftar</div><div class="stat-val blue" id="stat-kelas">0</div><div class="stat-sub">kelas aktif</div></div>
                <div class="stat-card"><div class="stat-label">Status Member</div><div class="stat-val amber" id="stat-status">-</div><div class="stat-sub" id="stat-jenis"></div></div>
            </div>
            <div class="section-title">Riwayat Latihan Terbaru</div>
            <div class="activity-list" id="dash-activity"></div>
        </div>

        <div class="view" id="view-kelas">
            <div class="greeting"><h1>Kelas Gym</h1><p>Pilih dan daftar kelas yang kamu inginkan</p></div>
            <div class="kelas-grid" id="kelas-grid"></div>
        </div>

        <div class="view" id="view-latihan">
            <div class="greeting"><h1>Catat Latihan</h1><p>Rekam sesi latihan harianmu</p></div>
            <div class="latihan-wrap">
                <div class="latihan-form">
                    <div class="section-title">Form Latihan</div>
                    <div class="input-row"><label>Nama Latihan</label><input type="text" id="f-nama" placeholder="e.g. Bench Press"></div>
                    <div class="input-row"><label>Kelompok Otot</label><select id="f-otot"><option value="">Pilih</option><option>Dada</option><option>Punggung</option><option>Bahu</option><option>Lengan</option><option>Kaki</option><option>Perut</option><option>Kardio</option></select></div>
                    <div class="three-cols">
                        <div class="input-row"><label>Beban (kg)</label><input type="number" id="f-beban" placeholder="0"></div>
                        <div class="input-row"><label>Set</label><input type="number" id="f-set" placeholder="0"></div>
                        <div class="input-row"><label>Repetisi</label><input type="number" id="f-rep" placeholder="0"></div>
                    </div>
                    <button class="btn-green" onclick="simpanLatihan()" style="margin-top:8px">Simpan Latihan</button>
                </div>
                <div class="latihan-history">
                    <div class="section-title">Riwayat Latihan</div>
                    <div class="riwayat-list" id="riwayat-list"></div>
                </div>
            </div>
        </div>

        <div class="view" id="view-pendaftaran">
            <div class="greeting"><h1>Pendaftaran Saya</h1><p>Kelas yang sedang kamu ikuti</p></div>
            <div class="pendaftaran-list" id="pend-list"></div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modal-overlay">
    <div class="modal-box">
        <div class="modal-icon">⚠️</div>
        <div class="modal-title">Batalkan Pendaftaran?</div>
        <div class="modal-desc" id="modal-desc"></div>
        <div class="modal-actions">
            <button class="btn-modal-cancel" onclick="closeModal()">Tidak</button>
            <button class="btn-modal-confirm" id="modal-confirm-btn">Ya, Batalkan</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let currentUser = null;
let pendingCancelId = null;


async function doLogin() {
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-pass').value;
    const errDiv = document.getElementById('login-error');
    
    try {
        const res = await fetch('/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ email, password })
        });
        const data = await res.json();
        if (data.success) {
            errDiv.style.display = 'none';
            currentUser = data.member;
            document.getElementById('login-screen').style.display = 'none';
            document.getElementById('app').style.display = 'flex';
            document.getElementById('nav-user-name').textContent = currentUser.nama;
            await initDashboard();
            await renderKelas();
            await renderRiwayat();
            await renderPendaftaran();
        } else {
            errDiv.style.display = 'block';
            errDiv.textContent = data.message;
        }
    } catch(e) {
        console.error('Login error:', e);
        errDiv.style.display = 'block';
        errDiv.textContent = 'Terjadi kesalahan koneksi';
    }
}

document.getElementById('login-pass').addEventListener('keypress', e => { if (e.key === 'Enter') doLogin(); });

async function doLogout() {
    await fetch('/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } });
    document.getElementById('login-screen').style.display = 'flex';
    document.getElementById('app').style.display = 'none';
    currentUser = null;
}


function showView(name) {
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('view-' + name).classList.add('active');
    const tabs = { dashboard: 0, kelas: 1, latihan: 2, pendaftaran: 3 };
    document.querySelectorAll('.nav-tab')[tabs[name]].classList.add('active');
    if (name === 'dashboard') initDashboard();
    if (name === 'kelas') renderKelas();
    if (name === 'latihan') renderRiwayat();
    if (name === 'pendaftaran') renderPendaftaran();
}


async function initDashboard() {
    try {
        const res = await fetch('/api/dashboard');
        const data = await res.json();
        document.getElementById('dash-name').textContent = data.member.nama;
        document.getElementById('dash-date').textContent = new Date().toLocaleDateString('id-ID');
        document.getElementById('stat-latihan').textContent = data.total_latihan;
        document.getElementById('stat-kelas').textContent = data.total_kelas;
        document.getElementById('stat-status').textContent = data.member.status;
        document.getElementById('stat-jenis').textContent = data.member.jenis_membership;
        const cont = document.getElementById('dash-activity');
        if (data.latest_latihan.length === 0) {
            cont.innerHTML = '<div class="empty-state">Belum ada latihan</div>';
        } else {
            cont.innerHTML = data.latest_latihan.map(l => `
                <div class="activity-item" style="background:var(--card);padding:14px;border-radius:8px;margin-bottom:8px">
                    <div><strong>${l.nama_latihan}</strong><br>${l.kelompok_otot} • ${l.beban}kg x ${l.jumlah_set} set x ${l.jumlah_rep} rep</div>
                </div>
            `).join('');
        }
    } catch(e) { console.error(e); }
}


async function renderKelas() {
    try {
        const res = await fetch('/api/kelas');
        const data = await res.json();
        const container = document.getElementById('kelas-grid');
        if (!data.kelas || data.kelas.length === 0) {
            container.innerHTML = '<div class="empty-state">Belum ada kelas</div>';
            return;
        }
        const myPendaftaran = data.my_pendaftaran || [];
        container.innerHTML = data.kelas.map(k => {
            const sudahDaftar = myPendaftaran.includes(k.id);
            const peserta = (data.pendaftaran_counts && data.pendaftaran_counts[k.id]) || 0;
            const penuh = peserta >= k.kapasitas;
            return `
                <div class="kelas-card">
                    <div class="kelas-name">${k.nama_kelas}</div>
                    <div class="kelas-info">🕐 ${k.jadwal}</div>
                    <div class="kelas-info">👤 ${k.trainer ? k.trainer.nama : '-'}</div>
                    <div class="kelas-info">👥 ${peserta}/${k.kapasitas}</div>
                    <span class="kelas-badge ${penuh ? 'badge-red' : 'badge-green'}">${penuh ? 'Penuh' : 'Tersedia'}</span>
                    <div class="kelas-footer" style="margin-top:12px">
                        <button class="btn-daftar" onclick="daftarKelas(${k.id})" ${sudahDaftar || penuh ? 'disabled' : ''}>
                            ${sudahDaftar ? 'Sudah Daftar' : penuh ? 'Penuh' : 'Daftar'}
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    } catch(e) {
        console.error(e);
        document.getElementById('kelas-grid').innerHTML = '<div class="empty-state">Gagal memuat data</div>';
    }
}

async function daftarKelas(kelasId) {
    try {
        const res = await fetch(`/api/kelas/${kelasId}/daftar`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        });
        const data = await res.json();
        if (data.success) {
            showToast('Berhasil daftar kelas!');
            await renderKelas();
            await renderPendaftaran();
            await initDashboard();
        } else {
            showToast(data.message || 'Gagal daftar', true);
        }
    } catch(e) { showToast('Error', true); }
}


async function simpanLatihan() {
    const nama = document.getElementById('f-nama').value.trim();
    const otot = document.getElementById('f-otot').value;
    const beban = parseFloat(document.getElementById('f-beban').value) || 0;
    const set = parseInt(document.getElementById('f-set').value) || 0;
    const rep = parseInt(document.getElementById('f-rep').value) || 0;
    if (!nama || !otot || set < 1 || rep < 1) { showToast('Isi semua field!', true); return; }
    try {
        const res = await fetch('/api/latihan', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ nama, otot, beban, set, rep })
        });
        const data = await res.json();
        if (data.success) {
            showToast('Latihan disimpan!');
            document.getElementById('f-nama').value = '';
            document.getElementById('f-otot').value = '';
            document.getElementById('f-beban').value = '';
            document.getElementById('f-set').value = '';
            document.getElementById('f-rep').value = '';
            await renderRiwayat();
            await initDashboard();
        } else { showToast(data.message || 'Gagal', true); }
    } catch(e) { showToast('Error', true); }
}

async function renderRiwayat() {
    try {
        const res = await fetch('/api/latihan');
        const latihan = await res.json();
        const container = document.getElementById('riwayat-list');
        if (latihan.length === 0) {
            container.innerHTML = '<div class="empty-state">Belum ada latihan</div>';
            return;
        }
        container.innerHTML = latihan.map(l => `
            <div class="riwayat-item">
                <div class="riwayat-top"><span class="riwayat-nama">${l.nama_latihan}</span><button class="btn-delete" onclick="hapusLatihan(${l.id})">✕</button></div>
                <div>${l.beban}kg x ${l.jumlah_set} set x ${l.jumlah_rep} rep</div>
                <div class="riwayat-otot" style="color:var(--green);font-size:11px">${l.kelompok_otot}</div>
                <div class="riwayat-tgl">${new Date(l.tanggal_latihan).toLocaleDateString()}</div>
            </div>
        `).join('');
    } catch(e) { console.error(e); }
}

async function hapusLatihan(id) {
    if (confirm('Hapus catatan ini?')) {
        const res = await fetch(`/api/latihan/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } });
        const data = await res.json();
        if (data.success) { showToast('Dihapus'); await renderRiwayat(); await initDashboard(); }
        else showToast(data.message || 'Gagal', true);
    }
}


async function renderPendaftaran() {
    try {
        const res = await fetch('/api/pendaftaran');
        const pendaftaran = await res.json();
        const container = document.getElementById('pend-list');
        if (pendaftaran.length === 0) {
            container.innerHTML = '<div class="empty-state">Belum ada pendaftaran kelas</div>';
            return;
        }
        container.innerHTML = pendaftaran.map(p => `
            <div class="pendaftaran-item">
                <div><strong>${p.kelas_gym ? p.kelas_gym.nama_kelas : '-'}</strong><br><small>${p.kelas_gym ? p.kelas_gym.jadwal : ''}</small><br><small>Daftar: ${new Date(p.tanggal_daftar).toLocaleDateString()}</small></div>
                <button class="btn-batal" onclick="batalPendaftaran(${p.id})">Batalkan</button>
            </div>
        `).join('');
    } catch(e) { console.error(e); }
}

function batalPendaftaran(id) {
    pendingCancelId = id;
    document.getElementById('modal-desc').textContent = 'Yakin batalkan pendaftaran kelas ini?';
    document.getElementById('modal-overlay').classList.add('show');
    document.getElementById('modal-confirm-btn').onclick = async () => {
        const res = await fetch(`/api/pendaftaran/${pendingCancelId}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } });
        const data = await res.json();
        if (data.success) {
            closeModal();
            showToast('Pendaftaran dibatalkan');
            await renderPendaftaran();
            await renderKelas();
            await initDashboard();
        } else { showToast(data.message || 'Gagal', true); }
    };
}

function closeModal() { document.getElementById('modal-overlay').classList.remove('show'); }
document.getElementById('modal-overlay').addEventListener('click', e => { if (e.target === this) closeModal(); });

function showToast(msg, isError = false) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'toast' + (isError ? ' error' : '');
    setTimeout(() => t.classList.add('show'), 10);
    setTimeout(() => t.classList.remove('show'), 2800);
}
</script>
</body>
</html>