<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GYM SYSTEM - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #0d0f14;
            --bg2: #161921;
            --bg3: #1e2230;
            --card: #1a1d27;
            --border: rgba(255,255,255,0.07);
            --green: #22c55e;
            --green-dark: #16a34a;
            --text: #f0f2f8;
            --text2: #8b90a0;
            --text3: #555c70;
            --accent: #3b82f6;
            --red: #ef4444;
            --radius: 14px;
            --radius-sm: 8px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); }
        .login-screen {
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
        .login-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 32px;
            letter-spacing: 3px;
            color: var(--green);
        }
        .login-sub { font-size: 13px; color: #8b90a0; margin-bottom: 32px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; color: #8b90a0; margin-bottom: 8px; text-transform: uppercase; }
        .form-group input {
            width: 100%;
            background: #1e2230;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 8px;
            padding: 12px 14px;
            color: white;
            outline: none;
        }
        .form-group input:focus { border-color: #22c55e; }
        .btn-green {
            width: 100%;
            background: #22c55e;
            border: none;
            border-radius: 8px;
            padding: 13px;
            color: #000;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-green:hover { background: #16a34a; }
        .login-error { color: #ef4444; font-size: 13px; margin-top: 12px; display: none; }
        #app { display: none; min-height: 100vh; flex-direction: column; }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            height: 60px;
            background: #161921;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }
        .nav-logo { font-family: 'Bebas Neue', sans-serif; font-size: 22px; color: #22c55e; }
        .nav-tabs { display: flex; gap: 8px; }
        .nav-tab {
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #8b90a0;
            background: none;
            border: none;
        }
        .nav-tab:hover { color: white; background: #1e2230; }
        .nav-tab.active { color: #22c55e; background: rgba(34,197,94,0.15); }
        .btn-logout {
            padding: 6px 14px;
            border-radius: 8px;
            cursor: pointer;
            background: none;
            border: 1px solid rgba(255,255,255,0.07);
            color: #8b90a0;
        }
        .btn-logout:hover { border-color: #ef4444; color: #ef4444; }
        .main { flex: 1; padding: 28px; max-width: 1400px; margin: 0 auto; width: 100%; }
        .view { display: none; }
        .view.active { display: block; }
        .greeting h1 { font-size: 26px; font-weight: 600; }
        .greeting h1 span { color: #22c55e; }
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: #1a1d27;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stat-icon { font-size: 40px; }
        .stat-value { font-size: 32px; font-weight: 700; }
        .stat-label { font-size: 12px; color: #555c70; }
        .table-container { background: #1a1d27; border-radius: 14px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.07); }
        th { color: #8b90a0; font-size: 12px; }
        .btn-icon { background: none; border: none; cursor: pointer; padding: 6px 10px; border-radius: 8px; }
        .btn-edit { color: #3b82f6; }
        .btn-delete { color: #ef4444; }
        .btn-add {
            background: #22c55e;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            color: #000;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-active { background: rgba(34,197,94,0.15); color: #22c55e; }
        .badge-inactive { background: rgba(239,68,68,0.1); color: #ef4444; }
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: #1a1d27;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            padding: 28px;
            width: 500px;
            max-width: 90%;
        }
        .modal-title { font-size: 20px; font-weight: 600; margin-bottom: 20px; }
        .modal-input {
            width: 100%;
            background: #1e2230;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 8px;
            padding: 12px;
            color: white;
            margin-bottom: 16px;
        }
        .modal-input:focus { outline: none; border-color: #22c55e; }
        .modal-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 20px; }
        .modal-actions button { padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .toast {
            position: fixed;
            bottom: 28px;
            right: 28px;
            background: #22c55e;
            color: #000;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.3s;
            z-index: 999;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast.error { background: #ef4444; color: white; }
    </style>
</head>
<body>

<!-- LOGIN SCREEN -->
<div id="login-screen" class="login-screen">
    <div class="login-box">
        <div class="login-logo">GYM SYSTEM</div>
        <div class="login-sub">Admin Panel</div>
        <div class="form-group">
            <label>Email Admin</label>
            <input type="email" id="login-email" placeholder="admin@gym.com">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" id="login-pass" placeholder="••••••••">
        </div>
        <button class="btn-green" id="login-btn">Login sebagai Admin</button>
        <div class="login-error" id="login-error">Email atau password salah.</div>
        <div style="margin-top: 20px; text-align: center; font-size: 12px; color: #555c70;">
            <i class="fas fa-shield-alt"></i> Hanya untuk administrator gym
        </div>
    </div>
</div>

<!-- APP ADMIN -->
<div id="app">
    <nav class="navbar">
        <div class="nav-logo">GYM SYSTEM <span style="font-size:12px">Admin Panel</span></div>
        <div class="nav-tabs">
            <button class="nav-tab active" data-view="dashboard"><i class="fas fa-chart-line"></i> Dashboard</button>
            <button class="nav-tab" data-view="members"><i class="fas fa-users"></i> Data Member</button>
            <button class="nav-tab" data-view="trainers"><i class="fas fa-chalkboard-user"></i> Data Trainer</button>
            <button class="nav-tab" data-view="kelas"><i class="fas fa-calendar-alt"></i> Jadwal Kelas</button>
        </div>
        <div class="nav-right">
            <span class="nav-user" id="nav-admin-name"></span>
            <button class="btn-logout" id="logout-btn">Keluar</button>
        </div>
    </nav>
    <div class="main">
        <div class="view active" id="view-dashboard">
            <div class="greeting"><h1>Dashboard <span>Admin</span></h1><p>Selamat datang di panel manajemen Gym System</p></div>
            <div class="stat-grid">
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div class="stat-info"><div class="stat-value" id="total-members">0</div><div class="stat-label">Total Member</div></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-chalkboard-user"></i></div><div class="stat-info"><div class="stat-value" id="total-trainers">0</div><div class="stat-label">Total Trainer</div></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-calendar-alt"></i></div><div class="stat-info"><div class="stat-value" id="total-kelas">0</div><div class="stat-label">Total Kelas</div></div></div>
                <div class="stat-card"><div class="stat-icon"><i class="fas fa-pen-alt"></i></div><div class="stat-info"><div class="stat-value" id="total-pendaftaran">0</div><div class="stat-label">Total Pendaftaran</div></div></div>
            </div>
        </div>

        <div class="view" id="view-members">
            <div class="section-header"><div class="greeting"><h1>Data <span>Member</span></h1></div><button class="btn-add" id="add-member-btn"><i class="fas fa-plus"></i> Tambah Member</button></div>
            <div class="table-container"><table><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Membership</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="members-list"></tbody></table></div>
        </div>

        <div class="view" id="view-trainers">
            <div class="section-header"><div class="greeting"><h1>Data <span>Trainer</span></h1></div><button class="btn-add" id="add-trainer-btn"><i class="fas fa-plus"></i> Tambah Trainer</button></div>
            <div class="table-container"><table><thead><tr><th>ID</th><th>Nama</th><th>Spesialisasi</th><th>Email</th><th>No. Telepon</th><th>Aksi</th></tr></thead><tbody id="trainers-list"></tbody></table></div>
        </div>

        <div class="view" id="view-kelas">
            <div class="section-header"><div class="greeting"><h1>Jadwal <span>Kelas</span></h1></div><button class="btn-add" id="add-kelas-btn"><i class="fas fa-plus"></i> Tambah Kelas</button></div>
            <div class="table-container"><table><thead><tr><th>ID</th><th>Nama Kelas</th><th>Jadwal</th><th>Trainer</th><th>Kapasitas</th><th>Terdaftar</th><th>Aksi</th></tr></thead><tbody id="kelas-list"></tbody></table></div>
        </div>
    </div>
</div>

<!-- MODALS -->
<div class="modal-overlay" id="member-modal"><div class="modal-box"><div class="modal-title" id="member-modal-title">Tambah Member</div><input type="hidden" id="member-id"><input type="text" id="member-nama" class="modal-input" placeholder="Nama Lengkap"><input type="email" id="member-email" class="modal-input" placeholder="Email"><input type="text" id="member-telepon" class="modal-input" placeholder="Nomor Telepon"><textarea id="member-alamat" class="modal-input" placeholder="Alamat" rows="2"></textarea><select id="member-membership" class="modal-input"><option value="Basic">Basic</option><option value="Premium">Premium</option><option value="VIP">VIP</option></select><select id="member-status" class="modal-input"><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option><option value="Beku">Beku</option></select><input type="password" id="member-password" class="modal-input" placeholder="Password"><div class="modal-actions"><button id="close-member-modal" style="background:#1e2230;border:none;padding:10px20px;border-radius:8px">Batal</button><button id="save-member-btn" style="background:#22c55e;border:none;padding:10px20px;border-radius:8px;color:#000;font-weight:600">Simpan</button></div></div></div>

<div class="modal-overlay" id="trainer-modal"><div class="modal-box"><div class="modal-title" id="trainer-modal-title">Tambah Trainer</div><input type="hidden" id="trainer-id"><input type="text" id="trainer-nama" class="modal-input" placeholder="Nama Trainer"><input type="text" id="trainer-spesialisasi" class="modal-input" placeholder="Spesialisasi"><input type="email" id="trainer-email" class="modal-input" placeholder="Email"><input type="text" id="trainer-telp" class="modal-input" placeholder="No. Telepon"><div class="modal-actions"><button id="close-trainer-modal" style="background:#1e2230;border:none;padding:10px20px;border-radius:8px">Batal</button><button id="save-trainer-btn" style="background:#22c55e;border:none;padding:10px20px;border-radius:8px;color:#000;font-weight:600">Simpan</button></div></div></div>

<div class="modal-overlay" id="kelas-modal"><div class="modal-box"><div class="modal-title" id="kelas-modal-title">Tambah Kelas</div><input type="hidden" id="kelas-id"><input type="text" id="kelas-nama" class="modal-input" placeholder="Nama Kelas"><input type="text" id="kelas-jadwal" class="modal-input" placeholder="Jadwal"><select id="kelas-trainer" class="modal-input"><option value="">Pilih Trainer</option></select><input type="number" id="kelas-kapasitas" class="modal-input" placeholder="Kapasitas"><textarea id="kelas-deskripsi" class="modal-input" placeholder="Deskripsi" rows="2"></textarea><div class="modal-actions"><button id="close-kelas-modal" style="background:#1e2230;border:none;padding:10px20px;border-radius:8px">Batal</button><button id="save-kelas-btn" style="background:#22c55e;border:none;padding:10px20px;border-radius:8px;color:#000;font-weight:600">Simpan</button></div></div></div>

<div class="toast" id="toast"></div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    function showToast(msg, isError = false) {
        const t = document.getElementById('toast');
        t.textContent = msg;
        t.className = 'toast' + (isError ? ' error' : '');
        setTimeout(() => t.classList.add('show'), 10);
        setTimeout(() => t.classList.remove('show'), 2800);
    }

    // LOGIN
    document.getElementById('login-btn').addEventListener('click', async () => {
        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-pass').value;
        const errorDiv = document.getElementById('login-error');
        
        try {
            const res = await fetch('/admin/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ email, password })
            });
            const data = await res.json();
            if (data.success) {
                errorDiv.style.display = 'none';
                document.getElementById('login-screen').style.display = 'none';
                document.getElementById('app').style.display = 'flex';
                document.getElementById('nav-admin-name').textContent = data.admin.nama;
                loadDashboard();
                loadMembers();
                loadTrainers();
                loadKelas();
                loadTrainerDropdown();
            } else {
                errorDiv.style.display = 'block';
                errorDiv.textContent = data.message;
            }
        } catch(e) {
            errorDiv.style.display = 'block';
            errorDiv.textContent = 'Koneksi error';
        }
    });

    document.getElementById('login-pass').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') document.getElementById('login-btn').click();
    });

    // LOGOUT
    document.getElementById('logout-btn').addEventListener('click', async () => {
        await fetch('/admin/logout', { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } });
        document.getElementById('login-screen').style.display = 'flex';
        document.getElementById('app').style.display = 'none';
        document.getElementById('login-email').value = '';
        document.getElementById('login-pass').value = '';
    });

    // NAVIGATION
    document.querySelectorAll('.nav-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            const view = btn.getAttribute('data-view');
            document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
            document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
            document.getElementById(`view-${view}`).classList.add('active');
            btn.classList.add('active');
            if (view === 'dashboard') loadDashboard();
            if (view === 'members') loadMembers();
            if (view === 'trainers') loadTrainers();
            if (view === 'kelas') { loadKelas(); loadTrainerDropdown(); }
        });
    });

    // DASHBOARD
    async function loadDashboard() {
        const res = await fetch('/admin/api/dashboard');
        const data = await res.json();
        document.getElementById('total-members').textContent = data.total_members;
        document.getElementById('total-trainers').textContent = data.total_trainers;
        document.getElementById('total-kelas').textContent = data.total_kelas;
        document.getElementById('total-pendaftaran').textContent = data.total_pendaftaran;
    }

    // MEMBERS
    async function loadMembers() {
        const res = await fetch('/admin/api/members');
        const members = await res.json();
        document.getElementById('members-list').innerHTML = members.map(m => `
            <tr>
                <td>${m.member_id}</td>
                <td>${m.nama}</td>
                <td>${m.email}</td>
                <td>${m.nomor_telepon}</td>
                <td><span class="badge badge-active">${m.jenis_membership}</span></td>
                <td><span class="badge ${m.status === 'Aktif' ? 'badge-active' : 'badge-inactive'}">${m.status}</span></td>
                <td>
                    <button class="btn-icon btn-edit" onclick="editMember(${m.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn-icon btn-delete" onclick="deleteMember(${m.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    window.editMember = async (id) => {
        const res = await fetch('/admin/api/members');
        const members = await res.json();
        const m = members.find(x => x.id === id);
        if (m) {
            document.getElementById('member-id').value = m.id;
            document.getElementById('member-nama').value = m.nama;
            document.getElementById('member-email').value = m.email;
            document.getElementById('member-telepon').value = m.nomor_telepon;
            document.getElementById('member-alamat').value = m.alamat;
            document.getElementById('member-membership').value = m.jenis_membership;
            document.getElementById('member-status').value = m.status;
            document.getElementById('member-password').value = '';
            document.getElementById('member-modal-title').textContent = 'Edit Member';
            document.getElementById('member-modal').classList.add('show');
        }
    };

    window.deleteMember = async (id) => {
        if (confirm('Yakin hapus member ini?')) {
            const res = await fetch(`/admin/api/members/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } });
            const data = await res.json();
            if (data.success) { showToast(data.message); loadMembers(); loadDashboard(); }
            else showToast(data.message, true);
        }
    };

    document.getElementById('add-member-btn').addEventListener('click', () => {
        document.getElementById('member-id').value = '';
        document.getElementById('member-nama').value = '';
        document.getElementById('member-email').value = '';
        document.getElementById('member-telepon').value = '';
        document.getElementById('member-alamat').value = '';
        document.getElementById('member-membership').value = 'Basic';
        document.getElementById('member-status').value = 'Aktif';
        document.getElementById('member-password').value = '';
        document.getElementById('member-modal-title').textContent = 'Tambah Member';
        document.getElementById('member-modal').classList.add('show');
    });

    document.getElementById('close-member-modal').addEventListener('click', () => {
        document.getElementById('member-modal').classList.remove('show');
    });

    document.getElementById('save-member-btn').addEventListener('click', async () => {
        const id = document.getElementById('member-id').value;
        const data = {
            nama: document.getElementById('member-nama').value,
            email: document.getElementById('member-email').value,
            nomor_telepon: document.getElementById('member-telepon').value,
            alamat: document.getElementById('member-alamat').value,
            jenis_membership: document.getElementById('member-membership').value,
            status: document.getElementById('member-status').value,
            password: document.getElementById('member-password').value
        };
        const url = id ? `/admin/api/members/${id}` : '/admin/api/members';
        const method = id ? 'PUT' : 'POST';
        const res = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify(data) });
        const result = await res.json();
        if (result.success) { showToast(result.message); document.getElementById('member-modal').classList.remove('show'); loadMembers(); loadDashboard(); }
        else showToast(result.message, true);
    });

    // TRAINERS
    async function loadTrainers() {
        const res = await fetch('/admin/api/trainers');
        const trainers = await res.json();
        document.getElementById('trainers-list').innerHTML = trainers.map(t => `
            <tr>
                <td>${t.trainer_id}</td>
                <td>${t.nama}</td>
                <td>${t.spesialisasi}</td>
                <td>${t.email || '-'}</td>
                <td>${t.no_telp || '-'}</td>
                <td>
                    <button class="btn-icon btn-edit" onclick="editTrainer(${t.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn-icon btn-delete" onclick="deleteTrainer(${t.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    window.editTrainer = async (id) => {
        const res = await fetch('/admin/api/trainers');
        const trainers = await res.json();
        const t = trainers.find(x => x.id === id);
        if (t) {
            document.getElementById('trainer-id').value = t.id;
            document.getElementById('trainer-nama').value = t.nama;
            document.getElementById('trainer-spesialisasi').value = t.spesialisasi;
            document.getElementById('trainer-email').value = t.email || '';
            document.getElementById('trainer-telp').value = t.no_telp || '';
            document.getElementById('trainer-modal-title').textContent = 'Edit Trainer';
            document.getElementById('trainer-modal').classList.add('show');
        }
    };

    window.deleteTrainer = async (id) => {
        if (confirm('Yakin hapus trainer ini?')) {
            const res = await fetch(`/admin/api/trainers/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } });
            const data = await res.json();
            if (data.success) { showToast(data.message); loadTrainers(); loadDashboard(); loadTrainerDropdown(); }
            else showToast(data.message, true);
        }
    };

    document.getElementById('add-trainer-btn').addEventListener('click', () => {
        document.getElementById('trainer-id').value = '';
        document.getElementById('trainer-nama').value = '';
        document.getElementById('trainer-spesialisasi').value = '';
        document.getElementById('trainer-email').value = '';
        document.getElementById('trainer-telp').value = '';
        document.getElementById('trainer-modal-title').textContent = 'Tambah Trainer';
        document.getElementById('trainer-modal').classList.add('show');
    });

    document.getElementById('close-trainer-modal').addEventListener('click', () => {
        document.getElementById('trainer-modal').classList.remove('show');
    });

    document.getElementById('save-trainer-btn').addEventListener('click', async () => {
        const id = document.getElementById('trainer-id').value;
        const data = {
            nama: document.getElementById('trainer-nama').value,
            spesialisasi: document.getElementById('trainer-spesialisasi').value,
            email: document.getElementById('trainer-email').value,
            no_telp: document.getElementById('trainer-telp').value
        };
        const url = id ? `/admin/api/trainers/${id}` : '/admin/api/trainers';
        const method = id ? 'PUT' : 'POST';
        const res = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify(data) });
        const result = await res.json();
        if (result.success) { showToast(result.message); document.getElementById('trainer-modal').classList.remove('show'); loadTrainers(); loadDashboard(); loadTrainerDropdown(); }
        else showToast(result.message, true);
    });

    // KELAS
    async function loadTrainerDropdown() {
        const res = await fetch('/admin/api/trainers');
        const trainers = await res.json();
        const select = document.getElementById('kelas-trainer');
        select.innerHTML = '<option value="">Pilih Trainer</option>' + trainers.map(t => `<option value="${t.id}">${t.nama} - ${t.spesialisasi}</option>`).join('');
    }

    async function loadKelas() {
        const res = await fetch('/admin/api/kelas');
        const data = await res.json();
        document.getElementById('kelas-list').innerHTML = data.kelas.map(k => `
            <tr>
                <td>${k.kelas_id}</td>
                <td>${k.nama_kelas}</td>
                <td>${k.jadwal}</td>
                <td>${k.trainer ? k.trainer.nama : '-'}</td>
                <td>${k.kapasitas}</td>
                <td>${data.pendaftaran_counts[k.id] || 0}</td>
                <td>
                    <button class="btn-icon btn-edit" onclick="editKelas(${k.id})"><i class="fas fa-edit"></i></button>
                    <button class="btn-icon btn-delete" onclick="deleteKelas(${k.id})"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    window.editKelas = async (id) => {
        const res = await fetch('/admin/api/kelas');
        const data = await res.json();
        const k = data.kelas.find(x => x.id === id);
        if (k) {
            document.getElementById('kelas-id').value = k.id;
            document.getElementById('kelas-nama').value = k.nama_kelas;
            document.getElementById('kelas-jadwal').value = k.jadwal;
            document.getElementById('kelas-kapasitas').value = k.kapasitas;
            document.getElementById('kelas-deskripsi').value = k.deskripsi || '';
            document.getElementById('kelas-trainer').value = k.trainer_id;
            document.getElementById('kelas-modal-title').textContent = 'Edit Kelas';
            document.getElementById('kelas-modal').classList.add('show');
        }
    };

    window.deleteKelas = async (id) => {
        if (confirm('Yakin hapus kelas ini?')) {
            const res = await fetch(`/admin/api/kelas/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': csrfToken } });
            const data = await res.json();
            if (data.success) { showToast(data.message); loadKelas(); loadDashboard(); }
            else showToast(data.message, true);
        }
    };

    document.getElementById('add-kelas-btn').addEventListener('click', () => {
        document.getElementById('kelas-id').value = '';
        document.getElementById('kelas-nama').value = '';
        document.getElementById('kelas-jadwal').value = '';
        document.getElementById('kelas-kapasitas').value = '';
        document.getElementById('kelas-deskripsi').value = '';
        document.getElementById('kelas-trainer').value = '';
        document.getElementById('kelas-modal-title').textContent = 'Tambah Kelas';
        document.getElementById('kelas-modal').classList.add('show');
    });

    document.getElementById('close-kelas-modal').addEventListener('click', () => {
        document.getElementById('kelas-modal').classList.remove('show');
    });

    document.getElementById('save-kelas-btn').addEventListener('click', async () => {
        const id = document.getElementById('kelas-id').value;
        const data = {
            nama_kelas: document.getElementById('kelas-nama').value,
            jadwal: document.getElementById('kelas-jadwal').value,
            trainer_id: document.getElementById('kelas-trainer').value,
            kapasitas: document.getElementById('kelas-kapasitas').value,
            deskripsi: document.getElementById('kelas-deskripsi').value
        };
        const url = id ? `/admin/api/kelas/${id}` : '/admin/api/kelas';
        const method = id ? 'PUT' : 'POST';
        const res = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify(data) });
        const result = await res.json();
        if (result.success) { showToast(result.message); document.getElementById('kelas-modal').classList.remove('show'); loadKelas(); loadDashboard(); }
        else showToast(result.message, true);
    });
</script>
</body>
</html>