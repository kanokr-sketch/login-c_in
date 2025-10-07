<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin_Employee;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'a_e_id' => 'required',
            'password' => 'required',
        ]);

        $user = Admin_Employee::where('a_e_id', $request->a_e_id)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $user->update(['last_login_at' => now()]);

            if ($user->position === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('employee.dashboard');
            }
        }

        return back()->withErrors(['a_e_id' => 'รหัสผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('kua.khun.plub')->with('success', 'ออกจากระบบเรียบร้อยแล้ว');

    }

}