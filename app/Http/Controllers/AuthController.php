<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash; use App\Models\User;
class AuthController extends Controller {
 public function loginForm(){return view('auth.login');}
 public function login(Request $r){$d=$r->validate(['email'=>'required|email','password'=>'required|string']);if(Auth::attempt($d,$r->boolean('remember'))){$r->session()->regenerate();return redirect()->intended(route('dashboard'));}return back()->withErrors(['email'=>'Email atau kata sandi tidak cocok.'])->onlyInput('email');}
 public function registerForm(){return view('auth.register');}
 public function register(Request $r){$d=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|unique:users,email','phone'=>'nullable|string|max:30','password'=>'required|string|min:8|confirmed','account_type'=>'nullable|in:user,vendor']);$role=$d['account_type']??'user';unset($d['account_type']);$u=User::create($d+['role'=>$role]);Auth::login($u);$r->session()->regenerate();return redirect()->route('dashboard');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
}
