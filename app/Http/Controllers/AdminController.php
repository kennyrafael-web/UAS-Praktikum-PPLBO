<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\KelasGym;
use App\Models\Pendaftaran;

class AdminController extends Controller
{
   
    public function index()
    {
        return view('admin.index');
    }

    public function dashboard()
    {
        $totalMembers = Member::count();
        $totalTrainers = Trainer::count();
        $totalKelas = KelasGym::count();
        $totalPendaftaran = Pendaftaran::count();
        
        return response()->json([
            'total_members' => $totalMembers,
            'total_trainers' => $totalTrainers,
            'total_kelas' => $totalKelas,
            'total_pendaftaran' => $totalPendaftaran
        ]);
    }

    
    public function getMembers()
    {
        $members = Member::all();
        return response()->json($members);
    }

    public function addMember(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'nomor_telepon' => 'required|string',
            'alamat' => 'required|string',
            'jenis_membership' => 'required|in:Basic,Premium,VIP',
            'password' => 'required|min:4'
        ]);

        $lastMember = Member::orderBy('id', 'desc')->first();
        $newId = 'M' . str_pad(($lastMember ? intval(substr($lastMember->member_id, 1)) + 1 : 1), 3, '0', STR_PAD_LEFT);

        $member = Member::create([
            'member_id' => $newId,
            'nama' => $request->nama,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
            'jenis_membership' => $request->jenis_membership,
            'status' => 'Aktif',
            'password' => Hash::make($request->password)
        ]);

        return response()->json(['success' => true, 'message' => 'Member berhasil ditambahkan', 'member' => $member]);
    }

    public function updateMember(Request $request, $id)
    {
        $member = Member::find($id);
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Member tidak ditemukan'], 404);
        }

        $request->validate([
            'nama' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:members,email,' . $id,
            'nomor_telepon' => 'sometimes|string',
            'alamat' => 'sometimes|string',
            'jenis_membership' => 'sometimes|in:Basic,Premium,VIP',
            'status' => 'sometimes|in:Aktif,Nonaktif,Beku',
            'password' => 'sometimes|min:4'
        ]);

        $data = $request->only(['nama', 'email', 'nomor_telepon', 'alamat', 'jenis_membership', 'status']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $member->update($data);

        return response()->json(['success' => true, 'message' => 'Member berhasil diupdate', 'member' => $member]);
    }

    public function deleteMember($id)
    {
        $member = Member::find($id);
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Member tidak ditemukan'], 404);
        }

        // Hapus semua pendaftaran dan latihan member
        Pendaftaran::where('member_id', $id)->delete();
        \App\Models\Latihan::where('member_id', $id)->delete();
        $member->delete();

        return response()->json(['success' => true, 'message' => 'Member berhasil dihapus']);
    }

    
    public function getTrainers()
    {
        $trainers = Trainer::all();
        return response()->json($trainers);
    }

    public function addTrainer(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'spesialisasi' => 'required|string',
            'email' => 'nullable|email|unique:trainers,email',
            'no_telp' => 'nullable|string'
        ]);

        $lastTrainer = Trainer::orderBy('id', 'desc')->first();
        $newId = 'T' . str_pad(($lastTrainer ? intval(substr($lastTrainer->trainer_id, 1)) + 1 : 1), 3, '0', STR_PAD_LEFT);

        $trainer = Trainer::create([
            'trainer_id' => $newId,
            'nama' => $request->nama,
            'spesialisasi' => $request->spesialisasi,
            'email' => $request->email,
            'no_telp' => $request->no_telp
        ]);

        return response()->json(['success' => true, 'message' => 'Trainer berhasil ditambahkan', 'trainer' => $trainer]);
    }

    public function updateTrainer(Request $request, $id)
    {
        $trainer = Trainer::find($id);
        if (!$trainer) {
            return response()->json(['success' => false, 'message' => 'Trainer tidak ditemukan'], 404);
        }

        $request->validate([
            'nama' => 'sometimes|string|max:255',
            'spesialisasi' => 'sometimes|string',
            'email' => 'sometimes|email|unique:trainers,email,' . $id,
            'no_telp' => 'sometimes|string'
        ]);

        $trainer->update($request->only(['nama', 'spesialisasi', 'email', 'no_telp']));

        return response()->json(['success' => true, 'message' => 'Trainer berhasil diupdate', 'trainer' => $trainer]);
    }

    public function deleteTrainer($id)
    {
        $trainer = Trainer::find($id);
        if (!$trainer) {
            return response()->json(['success' => false, 'message' => 'Trainer tidak ditemukan'], 404);
        }

        // Cek apakah trainer mengajar kelas
        $kelasCount = KelasGym::where('trainer_id', $id)->count();
        if ($kelasCount > 0) {
            return response()->json([
                'success' => false, 
                'message' => "Trainer masih mengajar {$kelasCount} kelas. Pindahkan kelas terlebih dahulu."
            ], 400);
        }

        $trainer->delete();
        return response()->json(['success' => true, 'message' => 'Trainer berhasil dihapus']);
    }

    
    public function getKelas()
    {
        $kelas = KelasGym::with('trainer')->get();
    $counts = Pendaftaran::select('kelas_id')
        ->selectRaw('count(*) as total')
        ->groupBy('kelas_id')
        ->get()
        ->pluck('total', 'kelas_id')
        ->toArray();
    
    return response()->json([
        'kelas' => $kelas,
        'pendaftaran_counts' => $counts
    ]);
    }

    public function addKelas(Request $request)
    {
        try {
        $lastKelas = KelasGym::orderBy('id', 'desc')->first();
        $newId = 'K' . str_pad(($lastKelas ? intval(substr($lastKelas->kelas_id, 1)) + 1 : 1), 3, '0', STR_PAD_LEFT);
        
        $kelas = KelasGym::create([
            'kelas_id' => $newId,
            'nama_kelas' => $request->nama_kelas,
            'jadwal' => $request->jadwal,
            'trainer_id' => $request->trainer_id,
            'kapasitas' => $request->kapasitas,
            'deskripsi' => $request->deskripsi ?? null
        ]);
        
        return response()->json([
            'success' => true, 
            'message' => 'Kelas berhasil ditambahkan', 
            'kelas' => $kelas
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Gagal menambah kelas: ' . $e->getMessage()
        ], 500);
    }

    }

    public function updateKelas(Request $request, $id)
    {
        $kelas = KelasGym::find($id);
        if (!$kelas) {
            return response()->json(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_kelas' => 'sometimes|string|max:255',
            'jadwal' => 'sometimes|string',
            'trainer_id' => 'sometimes|exists:trainers,id',
            'kapasitas' => 'sometimes|integer|min:1|max:100',
            'deskripsi' => 'nullable|string'
        ]);

        $kelas->update($request->only(['nama_kelas', 'jadwal', 'trainer_id', 'kapasitas', 'deskripsi']));

        return response()->json(['success' => true, 'message' => 'Kelas berhasil diupdate', 'kelas' => $kelas->load('trainer')]);
    }

    public function deleteKelas($id)
    {
        $kelas = KelasGym::find($id);
        if (!$kelas) {
            return response()->json(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
        }

        $pesertaCount = Pendaftaran::where('kelas_id', $id)->count();
        if ($pesertaCount > 0) {
            return response()->json([
                'success' => false, 
                'message' => "Tidak bisa hapus kelas karena masih ada {$pesertaCount} peserta terdaftar"
            ], 400);
        }

        $kelas->delete();
        return response()->json(['success' => true, 'message' => 'Kelas berhasil dihapus']);
    }

    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek apakah admin (email spesifik)
        if ($request->email !== 'admin@gym.com') {
            return response()->json(['success' => false, 'message' => 'Bukan akun admin'], 401);
        }

        // Cari member dengan email admin
        $admin = Member::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin_logged_in' => true, 'admin_data' => $admin]);
            return response()->json(['success' => true, 'admin' => $admin]);
        }

        return response()->json(['success' => false, 'message' => 'Email atau password salah'], 401);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_data']);
        return response()->json(['success' => true]);
    }

    public function checkAuth()
    {
        if (session('admin_logged_in')) {
            return response()->json(['authenticated' => true, 'admin' => session('admin_data')]);
        }
        return response()->json(['authenticated' => false], 401);
    }
}