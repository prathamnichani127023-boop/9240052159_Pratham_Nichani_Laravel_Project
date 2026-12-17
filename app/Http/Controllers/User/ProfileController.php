<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit() { return view('user.profile.edit', ['user' => auth()->user()]); }

    public function update(Request $r)
    {
        $u = $r->user();
        $u->update($r->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $u->id,
            'phone' => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
        ]));
        return back()->with('success', 'Profile updated.');
    }

    public function password(Request $r)
    {
        $r->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:8|confirmed',
        ]);
        $r->user()->update(['password' => Hash::make($r->password)]);
        return back()->with('success', 'Password changed.');
    }
}
