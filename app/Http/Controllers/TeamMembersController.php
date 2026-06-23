<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeamMembersController extends Controller
{
    public function index()
    {
        $activeMembers = User::where('status', 'active')->get();
        $inactiveMembers = User::where('status', 'inactive')->get();

        return view('roles', compact('activeMembers', 'inactiveMembers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|unique:users',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'active',
        ]);

        return back()->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'phone_number' => 'required|string|max:20',
        ]);

        $user->update($request->only('name', 'username', 'phone_number'));

        return back()->with('success', 'Data anggota tim berhasil diubah.');
    }

    public function toggleStatus(User $user)
    {
        $user->update([
            'status' => $user->status === 'active' ? 'inactive' : 'active',
            'session_id' => null 
        ]);
        return back()->with('success', 'Status anggota berhasil diubah.');
    }

    public function changeRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,user']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role anggota berhasil diubah.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'Anggota tim dihapus permanen.');
    }
}