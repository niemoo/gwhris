<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // =========================================================
    // Halaman Pilih PT
    // =========================================================
    public function index()
    {
        // Kalau sudah login, langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $ptConfig = config('PT');
        $data = [
            'ptList' => $ptConfig->list,
        ];

        return view('auth/select_pt', $data);
    }

    // =========================================================
    // Proses Pilih PT (POST)
    // =========================================================
    public function selectPT()
    {
        $selectedPT = $this->request->getPost('pt');
        $ptConfig   = config('PT');

        // Validasi PT yang dipilih valid
        if (!array_key_exists($selectedPT, $ptConfig->list)) {
            return redirect()->to('/')->with('error', 'PT tidak valid.');
        }

        // Simpan PT yang dipilih ke session sementara
        session()->set('selected_pt_temp', $selectedPT);
        session()->set('selected_pt_name', $ptConfig->list[$selectedPT]['name']);

        return redirect()->to('/login');
    }

    // =========================================================
    // Halaman Login
    // =========================================================
    public function login()
    {
        // Kalau sudah login, langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        // Kalau belum pilih PT, balik ke halaman pilih PT
        if (!session()->get('selected_pt_temp')) {
            return redirect()->to('/')->with('error', 'Silakan pilih PT terlebih dahulu.');
        }

        return view('auth/login');
    }

    // =========================================================
    // Proses Login (POST)
    // =========================================================
    public function attemptLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Set active_pt dari session sementara agar BaseModel bisa konek
        $selectedPT = session()->get('selected_pt_temp');
        session()->set('active_pt', $selectedPT);

        $userModel = new UserModel();
        $user      = $userModel->where('alamatemail', $email)->first();

        // Cek user ada dan password cocok
        if (!$user || !password_verify($password, $user['password'])) {
            session()->remove('active_pt');
            return redirect()->to('/login')->with('error', 'Email atau password salah.');
        }

        // Set session login
        session()->set([
            'isLoggedIn'       => true,
            'active_pt'        => $selectedPT,
            'active_pt_name'   => session()->get('selected_pt_name'),
            'user_nik'         => $user['nik'],
            'user_nama'        => $user['nama_lengkap'],
            'user_email'       => $user['alamatemail'],
        ]);

        // Hapus session sementara
        session()->remove('selected_pt_temp');
        session()->remove('selected_pt_name');

        return redirect()->to('/dashboard');
    }

    // =========================================================
    // Logout
    // =========================================================
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}