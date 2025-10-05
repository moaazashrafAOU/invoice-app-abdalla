<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PasswordController extends Controller
{
    // لازم يكون المستخدم مسجل دخول
    public function __construct()
    {
        $this->middleware('auth');
    }

    // تحديث كلمة المرور
    public function update(Request $request)
    {
        $request->validate([
            'current_password'      => ['required', 'string'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        // التأكد من كلمة المرور الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }

        // تحديث كلمة المرور الجديدة
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'تم تحديث كلمة المرور بنجاح');
    }
}
