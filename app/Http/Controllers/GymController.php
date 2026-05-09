<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;
use App\Models\KelasGym;
use App\Models\Pendaftaran;
use App\Models\Latihan;
use App\Models\Trainer;
use Carbon\Carbon;

class GymController extends Controller
{
    public function index()
    {
        return view('gym.index');
    }

    public function login(Request $request)
    {
        $member = Member::where('email', $request->email)->first();
        
        if ($member && Hash::check($request->password, $member->password)) {
            
            session(['member_id' => $member->id]);
            return response()->json([
                'success' => true, 
                'member' => [
                    'id' => $member->id,
                    'nama' => $member->nama,
                    'email' => $member->email,
                    'status' => $member->status,
                    'jenis_membership' => $member->jenis_membership
                ]
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'Email atau password salah'], 401);
    }

    public function logout()
    {
        session()->forget('member_id');
        return response()->json(['success' => true]);
    }

    
    private function getMember()
    {
        $memberId = session('member_id');
        if (!$memberId) {
            return null;
        }
        return Member::find($memberId);
    }

    public function dashboardData()
    {
        $member = $this->getMember();
        if (!$member) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $latihan = Latihan::where('member_id', $member->id)->get();
        $pendaftaran = Pendaftaran::where('member_id', $member->id)->get();
        
        return response()->json([
            'member' => $member,
            'total_latihan' => $latihan->count(),
            'total_kelas' => $pendaftaran->count(),
            'latest_latihan' => $latihan->sortByDesc('created_at')->take(5)->values()
        ]);
    }

    public function getKelas()
    {
        $kelas = KelasGym::with('trainer')->get();
        
        $member = $this->getMember();
        $myPendaftaran = [];
        
        if ($member) {
            $myPendaftaran = Pendaftaran::where('member_id', $member->id)->pluck('kelas_id')->toArray();
        }
        
        $pendaftaranCounts = Pendaftaran::select('kelas_id')
            ->selectRaw('count(*) as total')
            ->groupBy('kelas_id')
            ->get()
            ->pluck('total', 'kelas_id')
            ->toArray();
        
        return response()->json([
            'kelas' => $kelas,
            'my_pendaftaran' => $myPendaftaran,
            'pendaftaran_counts' => $pendaftaranCounts
        ]);
    }

    public function daftarKelas($id)
    {
        $member = $this->getMember();
        if (!$member) {
            return response()->json(['success' => false, 'message' => 'Harap login'], 401);
        }
        
        $kelas = KelasGym::find($id);
        if (!$kelas) {
            return response()->json(['success' => false, 'message' => 'Kelas tidak ditemukan'], 404);
        }
        
        $sudahDaftar = Pendaftaran::where('member_id', $member->id)->where('kelas_id', $id)->exists();
        if ($sudahDaftar) {
            return response()->json(['success' => false, 'message' => 'Sudah terdaftar'], 400);
        }
        
        $pendaftaran = new Pendaftaran();
        $pendaftaran->pendaftaran_id = 'PD' . time();
        $pendaftaran->member_id = $member->id;
        $pendaftaran->kelas_id = $id;
        $pendaftaran->tanggal_daftar = Carbon::now();
        $pendaftaran->status = 'Aktif';
        $pendaftaran->save();
        
        return response()->json(['success' => true, 'message' => 'Berhasil daftar kelas']);
    }

    public function batalKelas($id)
    {
        $member = $this->getMember();
        $pendaftaran = Pendaftaran::where('id', $id)->where('member_id', $member->id)->first();
        
        if ($pendaftaran) {
            $pendaftaran->delete();
            return response()->json(['success' => true, 'message' => 'Pendaftaran dibatalkan']);
        }
        
        return response()->json(['success' => false, 'message' => 'Pendaftaran tidak ditemukan'], 404);
    }

    public function getPendaftaran()
    {
        $member = $this->getMember();
        $pendaftaran = Pendaftaran::where('member_id', $member->id)->with('kelasGym.trainer')->get();
        return response()->json($pendaftaran);
    }

    public function simpanLatihan(Request $request)
    {
        $member = $this->getMember();
        
        $latihan = new Latihan();
        $latihan->latihan_id = 'CAT' . time();
        $latihan->member_id = $member->id;
        $latihan->nama_latihan = $request->nama;
        $latihan->kelompok_otot = $request->otot;
        $latihan->beban = $request->beban;
        $latihan->jumlah_set = $request->set;
        $latihan->jumlah_rep = $request->rep;
        $latihan->tanggal_latihan = Carbon::now();
        $latihan->save();
        
        return response()->json(['success' => true, 'message' => 'Latihan disimpan']);
    }

    public function getLatihan()
    {
        $member = $this->getMember();
        $latihan = Latihan::where('member_id', $member->id)->orderBy('created_at', 'desc')->get();
        return response()->json($latihan);
    }

    public function hapusLatihan($id)
    {
        $member = $this->getMember();
        $latihan = Latihan::where('id', $id)->where('member_id', $member->id)->first();
        
        if ($latihan) {
            $latihan->delete();
            return response()->json(['success' => true, 'message' => 'Latihan dihapus']);
        }
        
        return response()->json(['success' => false, 'message' => 'Latihan tidak ditemukan'], 404);
    }

    public function currentMember()
    {
        $member = $this->getMember();
        return response()->json($member);
    }
}