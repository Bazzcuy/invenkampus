<?php
namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function create()
    {
        return view('login');
    }

    public function login(Request $r)
    {
        $d = $r->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|max:255',
        ], [], ['email' => 'Email', 'password' => 'Password']);

        $u = User::where('email', $d['email'])->first();
        if (!$u || !Hash::check($d['password'], $u->password)) {
            return back()->withInput($r->only('email'))->with('error', 'Email atau password salah');
        }

        $r->session()->put('user_id', $u->id);
        $r->session()->put('user_name', $u->name);

        return redirect()->route('home');
    }

    public function register(Request $r)
    {
        if (!$r->filled('name') || !$r->filled('email') || !$r->filled('password')) {
            return back()->withInput()->with('error', 'Semua field wajib diisi');
        }
        if (strlen((string) $r->input('password')) < 6) {
            return back()->withInput()->with('error', 'Password minimal 6 karakter');
        }
        if (User::where('email', $r->input('email'))->exists()) {
            return back()->withInput()->with('error', 'Email sudah terdaftar');
        }

        $d = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|max:255',
        ]);

        $u = User::create([
            'name' => $d['name'],
            'email' => $d['email'],
            'password' => Hash::make($d['password']),
        ]);

        $r->session()->put('user_id', $u->id);
        $r->session()->put('user_name', $u->name);

        return redirect()->route('home');
    }

    public function logout(Request $r)
    {
        $r->session()->forget(['user_id', 'user_name']);

        return redirect()->route('home');
    }

    public function adminCreate()
    {
        return view('admin.login');
    }

    public function adminLogin(Request $r)
    {
        $d = $r->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|max:255',
        ]);

        $a = Admin::where('email', $d['email'])->where('is_active', true)->first();
        if (!$a || !Hash::check($d['password'], $a->password)) {
            return back()->withInput($r->only('email'))->with('error', 'Email atau password salah');
        }

        $r->session()->put('admin_id', $a->id);
        $r->session()->put('admin_name', $a->name);

        return redirect()->route('admin.dashboard');
    }

    public function adminLogout(Request $r)
    {
        $r->session()->forget(['admin_id', 'admin_name']);

        return redirect()->route('admin.login');
    }
}
