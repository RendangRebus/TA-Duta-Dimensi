<?php

namespace App\Http\Controllers;

use App\Models\Invite;
use App\Models\User;
use App\Mail\TeamInviteMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class InviteController extends Controller
{
    public function sendInvite(Request $request)
    {
        $request->validate([
            'email'        => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20',
            'role'         => 'required|in:admin,user'
        ]);

        Invite::where('email', $request->email)->delete();

        $invite = Invite::create([
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'role'         => $request->role,
            'token'        => Str::random(60),
        ]);

        Mail::to($request->email)->send(new TeamInviteMail($invite));

        return back()->with('success', 'Undangan berhasil dikirim ke ' . $request->email);
    }

    public function showAcceptForm($token)
    {
        $invite = Invite::where('token', $token)->firstOrFail();
        return view('auth.accept-invite', compact('invite'));
    }

    public function processAccept(Request $request, $token)
    {
        $invite = Invite::where('token', $token)->firstOrFail();

        $request->validate([
            'name'         => 'required|string|max:255',
            'username'     => 'required|string|max:255|unique:users,username',
            'phone_number' => 'required|string|max:20',
            'password'     => 'required|min:8|confirmed',
        ]);

        DB::beginTransaction();
        try {
            User::create([
                'name'         => $request->name,
                'username'     => $request->username,
                'email'        => $invite->email,
                'phone_number' => $request->phone_number,
                'password'     => Hash::make($request->password),
                'role'         => $invite->role,
                'status'       => 'active',
            ]);

            $invite->delete();
            DB::commit();
            
            return redirect()->route('login')->with('success', 'Akun berhasil diaktifkan. Silakan login.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}