@extends('layouts.app')

@section('title', 'Team & Roles - WMS')

@section('content')
<div
    class="space-y-6"
    x-data="{
        activeTab: 'members',
        memberStatus: 'active',
    }"
>
    <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Team & Roles</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Kelola anggota tim dan permission mereka</p>
    </div>

    @if(session('success'))
        <div class="px-4 py-3 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 text-green-800 dark:text-green-300 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="px-4 py-3 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 text-red-800 dark:text-red-300 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="px-4 py-3 bg-red-100 dark:bg-red-900/30 border border-red-300 dark:border-red-700 text-red-800 dark:text-red-300 rounded-lg text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex border-b border-gray-200 dark:border-gray-700">
        <button
            @click="activeTab = 'members'"
            :class="activeTab === 'members'
                ? 'border-blue-600 text-blue-600 dark:text-blue-400'
                : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
            class="px-5 py-3 text-sm font-semibold border-b-2 transition -mb-px">
            Team Members
        </button>
        <button
            @click="activeTab = 'roles'"
            :class="activeTab === 'roles'
                ? 'border-blue-600 text-blue-600 dark:text-blue-400'
                : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300'"
            class="px-5 py-3 text-sm font-semibold border-b-2 transition -mb-px">
            Roles & Permissions
        </button>
    </div>

    <div x-show="activeTab === 'members'" x-cloak>
        
        <div class="flex items-center justify-between mb-6">
            
            <div class="flex rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden bg-white dark:bg-gray-800">
                <button
                    @click="memberStatus = 'active'"
                    :class="memberStatus === 'active' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300'"
                    class="px-4 py-2 text-sm font-medium transition flex items-center gap-2">
                    Active Members
                    <span class="bg-white/20 text-white dark:text-gray-800 dark:bg-gray-200 px-2 py-0.5 rounded-full text-xs">
                        {{ isset($activeMembers) ? $activeMembers->count() : 0 }}
                    </span>
                </button>
                <div class="w-px bg-gray-300 dark:bg-gray-600"></div>
                <button
                    @click="memberStatus = 'inactive'"
                    :class="memberStatus === 'inactive' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300'"
                    class="px-4 py-2 text-sm font-medium transition flex items-center gap-2">
                    Inactive Members
                    <span class="bg-gray-200 text-gray-600 dark:text-gray-300 dark:bg-gray-700 px-2 py-0.5 rounded-full text-xs">
                        {{ isset($inactiveMembers) ? $inactiveMembers->count() : 0 }}
                    </span>
                </button>
            </div>

            <div class="flex gap-3">
                <button @click="$dispatch('open-modal', 'send-invitation-modal')"
                    class="px-4 py-2.5 text-sm bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Invite Member
                </button>
                
                <button @click="$dispatch('open-modal', 'add-member-modal')"
                    class="px-4 py-2.5 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-medium flex items-center gap-2">
                    + Add Member
                </button>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Profile</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Username</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Phone</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                        @forelse($activeMembers as $member)
                        <tr x-show="memberStatus === 'active'" x-cloak class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}{{ strtoupper(substr(strrchr(' '.$member->name, ' '), 1, 1)) }}
                                </div>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $member->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ $member->username ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <form action="{{ route('team-members.change-role', $member->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()"
                                        class="px-2 py-1 text-xs bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="admin" {{ $member->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="user" {{ $member->role === 'user' ? 'selected' : '' }}>User</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $member->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $member->phone_number ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-xs font-medium">Active</span>
                            </td>
                            <td class="px-6 py-4 text-sm flex items-center gap-2">
                                <form action="{{ route('team-members.toggle-status', $member->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 text-xs text-white bg-red-500 hover:bg-red-600 rounded-md transition shadow-sm">
                                        Deactivate
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr x-show="memberStatus === 'active'" x-cloak>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                Belum ada anggota tim yang aktif.
                            </td>
                        </tr>
                        @endforelse

                        @forelse($inactiveMembers as $member)
                        <tr x-show="memberStatus === 'inactive'" x-cloak class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gray-400 flex items-center justify-center text-white font-bold opacity-60">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}{{ strtoupper(substr(strrchr(' '.$member->name, ' '), 1, 1)) }}
                                </div>
                                <span class="font-medium text-gray-500 line-through">{{ $member->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $member->username ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 capitalize">{{ $member->role }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $member->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $member->phone_number ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full text-xs font-medium border border-gray-200 dark:border-gray-600">Inactive</span>
                            </td>
                            <td class="px-6 py-4 text-sm flex items-center gap-2">
                                <form action="{{ route('team-members.toggle-status', $member->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 text-xs text-white bg-green-500 hover:bg-green-600 rounded-md transition shadow-sm">
                                        Activate
                                    </button>
                                </form>
                                <form action="{{ route('team-members.destroy', $member->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus anggota ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs text-white bg-gray-600 hover:bg-gray-800 rounded-md transition shadow-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr x-show="memberStatus === 'inactive'" x-cloak>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                Belum ada anggota tim yang nonaktif.
                            </td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div x-show="activeTab === 'roles'" x-cloak>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="text-center py-12">
                <i class="fas fa-user-shield text-6xl text-gray-400 mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Coming Soon</h2>
                <p class="text-gray-600 dark:text-gray-400">Roles page is under development</p>
            </div>
        </div>
    </div>

</div>

<div
    x-data="{ open: false }"
    @open-modal.window="if ($event.detail === 'send-invitation-modal') open = true"
    @close.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
>
    <div @click.away="open = false" class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl p-8 w-full max-w-md border border-gray-100 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Send Invitation</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
            Undangan dikirim melalui email. Nomor HP digunakan sebagai data pemulihan akun.
        </p>

        <form action="{{ route('team-members.invite') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Email Address</label>
                <input type="email" name="email" placeholder="nama@example.com" value="{{ old('email') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">No HP (untuk pemulihan akun)</label>
                <input type="tel" name="phone_number" placeholder="081234567890" value="{{ old('phone_number') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Role</label>
                <select name="role" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="flex gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 text-sm font-bold bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-bold bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition shadow-md">
                    Send Invite
                </button>
            </div>
        </form>
    </div>
</div>

<div
    x-data="{ open: false }"
    @open-modal.window="if ($event.detail === 'add-member-modal') open = true"
    @close.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto"
>
    <div @click.away="open = false" class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl p-8 w-full max-w-md my-8 border border-gray-100 dark:border-gray-700">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Add Member (Manual)</h2>

        <form action="{{ route('team-members.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Username</label>
                <input type="text" name="username" placeholder="johndoe" value="{{ old('username') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Full Name</label>
                <input type="text" name="name" placeholder="John Doe" value="{{ old('name') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                <input type="email" name="email" placeholder="john@example.com" value="{{ old('email') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">No HP</label>
                <input type="tel" name="phone_number" placeholder="081234567890" value="{{ old('phone_number') }}"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter"
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1.5">Role</label>
                <select name="role" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="flex gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                <button type="button" @click="open = false"
                    class="flex-1 px-4 py-2.5 text-sm font-bold bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-white rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition shadow-md">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

@endsection