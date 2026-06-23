<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" 
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }" 
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WMS - Warehouse Management System')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { primary: '#3B82F6' } } }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .nav-link { color: #9ca3af; display: flex; align-items: center; padding: 0.625rem 0.75rem; border-radius: 0.5rem; transition: all 0.15s; width: 100%; }
        .nav-link:hover { color: #ffffff; background-color: #374151; }
        .nav-link.active { background-color: #3B82F6 !important; color: #ffffff !important; }
        .sidebar { transition: width 0.25s ease; overflow: hidden; }
        .sidebar-text { transition: opacity 0.15s ease, width 0.25s ease; white-space: nowrap; overflow: hidden; }
    </style>
</head>
<body x-cloak class="bg-gray-50 dark:bg-gray-900">

<div class="flex h-screen overflow-hidden">

    {{-- ══════════════════════════════
         SIDEBAR
    ══════════════════════════════ --}}
    <aside class="sidebar bg-gray-900 dark:bg-gray-950 text-white flex flex-col flex-shrink-0"
           :style="sidebarOpen ? 'width:240px' : 'width:60px'">

        {{-- Logo --}}
        <div class="flex items-center justify-center border-b border-gray-700 flex-shrink-0"
             :style="sidebarOpen ? 'padding:16px' : 'padding:16px 0; height:72px'">
            <div class="flex items-center" :class="sidebarOpen ? 'space-x-2' : 'justify-center w-full'">
                <i class="fas fa-shield-alt text-blue-400 flex-shrink-0" :class="sidebarOpen ? 'text-xl' : 'text-2xl'"></i>
                <div class="sidebar-text" :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">
                    <div class="font-bold text-sm leading-tight">WMS</div>
                    <div class="text-xs text-gray-400">Duta Dimensi</div>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 py-3 space-y-0.5 overflow-y-auto overflow-x-hidden px-2">

            {{-- Dashboard --}}
            <div class="relative group">
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}">
                    <i class="fas fa-home flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Dashboard</span>
                </a>
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-1/2 -translate-y-1/2 ml-2 px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md shadow-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50">
                    Dashboard
                </div>
            </div>

            {{-- Management Flyout --}}
            <div x-data="{ open: false }" class="relative group">
                <button @click="if (sidebarOpen) open = !open" class="nav-link w-full {{ Str::startsWith(Route::currentRouteName() ?? '', ['incoming-material', 'process-material', 'supplier']) ? 'active' : '' }}">
                    <i class="fas fa-cube flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium flex-1 text-left"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Management</span>
                    <i class="fas fa-chevron-down text-xs transition-transform flex-shrink-0 sidebar-text"
                       :class="open && sidebarOpen ? 'rotate-180' : ''"
                       :style="sidebarOpen ? 'opacity:1' : 'opacity:0; width:0'"></i>
                </button>

                {{-- FLYOUT: muncul saat hover, hanya ketika sidebar collapsed --}}
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-0 ml-2 w-52 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 py-2 z-50 opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-opacity">
                    <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase">Management</div>
                    <a href="{{ route('incoming-material') }}"
                       class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition {{ Route::currentRouteName() == 'incoming-material' ? 'bg-blue-50 dark:bg-gray-700 text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-arrow-circle-down w-4 mr-3 text-gray-400"></i> Incoming Material
                    </a>
                    <a href="{{ route('process-material') }}"
                       class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition {{ Route::currentRouteName() == 'process-material' ? 'bg-blue-50 dark:bg-gray-700 text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-cogs w-4 mr-3 text-gray-400"></i> Process Material
                    </a>
                    @if(auth()->user()?->role === 'admin')
                    <a href="{{ route('supplier.index') }}"
                    class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition {{ Route::currentRouteName() == 'supplier.index' ? 'bg-blue-50 dark:bg-gray-700 text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-truck w-4 mr-3 text-gray-400"></i> Supplier
                    </a>
                    @endif
                </div>

                {{-- ACCORDION: muncul ke bawah saat sidebar terbuka & diklik --}}
                <div x-show="open && sidebarOpen" x-transition class="overflow-hidden">
                    <div class="pl-2 pt-0.5 space-y-0.5">
                        <a href="{{ route('incoming-material') }}"
                           class="nav-link pl-8 text-sm {{ Route::currentRouteName() == 'incoming-material' ? 'active' : '' }}">
                            <i class="fas fa-arrow-circle-down flex-shrink-0" style="width:16px; text-align:center; font-size:12px"></i>
                            <span class="ml-2">Incoming Material</span>
                        </a>
                        <a href="{{ route('process-material') }}"
                           class="nav-link pl-8 text-sm {{ Route::currentRouteName() == 'process-material' ? 'active' : '' }}">
                            <i class="fas fa-cogs flex-shrink-0" style="width:16px; text-align:center; font-size:12px"></i>
                            <span class="ml-2">Process Material</span>
                        </a>
                        @if(auth()->user()?->role === 'admin')
                        <a href="{{ route('supplier.index') }}"
                        class="nav-link pl-8 text-sm {{ Route::currentRouteName() == 'supplier.index' ? 'active' : '' }}">
                            <i class="fas fa-truck flex-shrink-0" style="width:16px; text-align:center; font-size:12px"></i>
                            <span class="ml-2">Supplier</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Stock Card --}}
            <div class="relative group">
                <a href="{{ route('stock-card') }}"
                   class="nav-link {{ Route::currentRouteName() == 'stock-card' ? 'active' : '' }}">
                    <i class="fas fa-th-large flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Stock Card</span>
                </a>
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-1/2 -translate-y-1/2 ml-2 px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md shadow-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50">
                    Stock Card
                </div>
            </div>


            {{-- Scan Barcode --}}
            <div class="relative group">
                <a href="{{ route('scan.index') }}"
                   class="nav-link {{ Route::currentRouteName() == 'scan.index' ? 'active' : '' }}">
                    <i class="fas fa-qrcode flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Scan Barcode Rak</span>
                </a>
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-1/2 -translate-y-1/2 ml-2 px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md shadow-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50">
                    Scan Barcode Rak
                </div>
            </div>

            {{-- Print Barcode (Admin Only) --}}
            @if(auth()->user()?->role === 'admin')
            <div class="relative group">
                <a href="{{ route('barcode.index') }}"
                   class="nav-link {{ Route::currentRouteName() == 'barcode.index' ? 'active' : '' }}">
                    <i class="fas fa-print flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Print Barcode Rak</span>
                </a>
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-1/2 -translate-y-1/2 ml-2 px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md shadow-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50">
                    Print Barcode Rak
                </div>
            </div>
            @endif

            {{-- Team Members (Admin Only) --}}
            @if(auth()->user()?->role === 'admin')
            <div class="relative group">
                <a href="{{ route('team-members') }}"
                   class="nav-link {{ Route::currentRouteName() == 'team-members' ? 'active' : '' }}">
                    <i class="fas fa-users flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Team Members</span>
                </a>
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-1/2 -translate-y-1/2 ml-2 px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md shadow-lg whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity z-50">
                    Team Members
                </div>
            </div>
            @endif

            {{-- Form List Flyout --}}
            <div x-data="{ open: false }" class="relative group">
                <button @click="if (sidebarOpen) open = !open" class="nav-link w-full {{ Str::startsWith(Route::currentRouteName() ?? '', ['incoming-form', 'part-list', 'mtf-form']) ? 'active' : '' }}">
                    <i class="fas fa-file-alt flex-shrink-0" style="width:20px; text-align:center; font-size:14px"></i>
                    <span class="sidebar-text ml-3 text-sm font-medium flex-1 text-left"
                          :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0'">Form List</span>
                    <i class="fas fa-chevron-down text-xs transition-transform flex-shrink-0 sidebar-text"
                       :class="open && sidebarOpen ? 'rotate-180' : ''"
                       :style="sidebarOpen ? 'opacity:1' : 'opacity:0; width:0'"></i>
                </button>

                {{-- FLYOUT: muncul saat hover, hanya ketika sidebar collapsed --}}
                <div x-show="!sidebarOpen" x-cloak
                     class="absolute left-full top-0 ml-2 w-52 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 py-2 z-50 opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-opacity">
                    <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase">Form List</div>
                    <a href="{{ route('incoming-form.index') }}"
                       class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition {{ Route::currentRouteName() == 'incoming-form.index' ? 'bg-blue-50 dark:bg-gray-700 text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-file-import w-4 mr-3 text-gray-400"></i> Incoming Form
                    </a>
                    <a href="{{ route('part-list-inventory.index') }}"
                       class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition {{ Route::currentRouteName() == 'part-list-inventory.index' ? 'bg-blue-50 dark:bg-gray-700 text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-list w-4 mr-3 text-gray-400"></i> Part List Inventory
                    </a>
                    <a href="{{ route('mtf-form.index') }}"
                       class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-blue-50 dark:hover:bg-gray-700 transition {{ Route::currentRouteName() == 'mtf-form.index' ? 'bg-blue-50 dark:bg-gray-700 text-blue-600 font-semibold' : '' }}">
                        <i class="fas fa-exchange-alt w-4 mr-3 text-gray-400"></i> MTF Form
                    </a>
                </div>

                {{-- ACCORDION: muncul ke bawah saat sidebar terbuka & diklik --}}
                <div x-show="open && sidebarOpen" x-transition class="overflow-hidden">
                    <div class="pl-2 pt-0.5 space-y-0.5">
                        <a href="{{ route('incoming-form.index') }}"
                           class="nav-link pl-8 text-sm {{ Route::currentRouteName() == 'incoming-form.index' ? 'active' : '' }}">
                            <i class="fas fa-file-import flex-shrink-0" style="width:16px; text-align:center; font-size:12px"></i>
                            <span class="ml-2">Incoming Form</span>
                        </a>
                        <a href="{{ route('part-list-inventory.index') }}"
                           class="nav-link pl-8 text-sm {{ Route::currentRouteName() == 'part-list-inventory.index' ? 'active' : '' }}">
                            <i class="fas fa-list flex-shrink-0" style="width:16px; text-align:center; font-size:12px"></i>
                            <span class="ml-2">Part List Inventory</span>
                        </a>
                        <a href="{{ route('mtf-form.index') }}"
                           class="nav-link pl-8 text-sm {{ Route::currentRouteName() == 'mtf-form.index' ? 'active' : '' }}">
                            <i class="fas fa-exchange-alt flex-shrink-0" style="width:16px; text-align:center; font-size:12px"></i>
                            <span class="ml-2">MTF Form</span>
                        </a>
                    </div>
                </div>
            </div>

        </nav>

        {{-- User Profile di Sidebar --}}
        <div class="border-t border-gray-700 p-3 flex-shrink-0">
            <div class="flex items-center bg-gray-800 rounded-lg px-3 py-2"
                 :class="sidebarOpen ? 'space-x-3' : 'justify-center'">
                @php $avatar = auth()->user()?->avatar; $name = auth()->user()?->name ?? 'User'; @endphp
                @if($avatar)
                    <img src="{{ asset('storage/' . $avatar) }}"
                         class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                @else
                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center font-bold text-sm flex-shrink-0">
                        {{ strtoupper(substr($name, 0, 1)) }}
                    </div>
                @endif
                <div class="sidebar-text min-w-0"
                     :style="sidebarOpen ? 'opacity:1; max-width:200px' : 'opacity:0; max-width:0; overflow:hidden'">
                    <p class="font-semibold text-sm truncate text-white">{{ $name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()?->email }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ══════════════════════════════
         MAIN CONTENT
    ══════════════════════════════ --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">

        {{-- Topbar --}}
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
            <div class="px-6 py-3 flex items-center justify-between">

                {{-- Left --}}
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white transition p-1 rounded">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                    {{-- Jam Real-time (JS) --}}
                    <span id="liveClock" class="text-gray-500 dark:text-gray-400 text-sm hidden sm:block font-mono"></span>
                </div>

                {{-- Right --}}
                <div class="flex items-center space-x-2">

                    {{-- Scan Rak --}}
                    <a href="{{ route('scan.index') }}"
                       class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center gap-2 transition text-sm font-medium">
                        <i class="fas fa-qrcode"></i>
                        <span class="hidden sm:inline">Scan Rak</span>
                    </a>

                    {{-- Dark Mode --}}
                    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                        class="p-2 rounded-lg text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                        <i class="fas fa-sun" x-show="!darkMode"></i>
                        <i class="fas fa-moon" x-show="darkMode"></i>
                    </button>

                    {{-- User Dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open"
                            class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            @if($avatar ?? null)
                                <img src="{{ asset('storage/' . $avatar) }}"
                                     class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center font-bold text-white text-sm">
                                    {{ strtoupper(substr($name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-200 hidden sm:block">
                                Hi, {{ $name ?? 'User' }}
                            </span>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition
                             class="absolute right-0 mt-2 w-52 bg-white dark:bg-gray-700 rounded-xl shadow-lg border border-gray-200 dark:border-gray-600 py-2 z-50">
                            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-600">
                                <div class="flex items-center gap-3">
                                    @if($avatar ?? null)
                                        <img src="{{ asset('storage/' . $avatar) }}"
                                             class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold text-white flex-shrink-0">
                                            {{ strtoupper(substr($name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold truncate text-gray-900 dark:text-white">{{ $name }}</p>
                                        <p class="text-xs text-gray-400 truncate">{{ auth()->user()?->email }}</p>
                                        <span class="text-xs px-2 py-0.5 rounded-full mt-1 inline-block font-medium
                                            {{ auth()->user()?->role === 'admin' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-300' }}">
                                            {{ ucfirst(auth()->user()?->role ?? 'user') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('profile') }}"
                               class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                <i class="fas fa-user w-4 mr-3 text-gray-400"></i>
                                Profile Account
                            </a>
                            <hr class="my-1 border-gray-200 dark:border-gray-600">
                            <a href="{{ route('logout') }}"
                               class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                                <i class="fas fa-sign-out-alt w-4 mr-3"></i>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-auto bg-gray-50 dark:bg-gray-900">
            <div class="p-6">

                {{-- Flash Messages --}}
                @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-4 flex items-center gap-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 px-4 py-3 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 flex-shrink-0"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                @endif

                @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-4 flex items-center gap-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 px-4 py-3 rounded-lg">
                    <i class="fas fa-exclamation-circle text-red-500 flex-shrink-0"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                    <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- Alert Modal --}}
<div id="alertModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[100] flex">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-sm w-full mx-4">
        <div class="p-6 text-center">
            <div id="alertIcon" class="w-12 h-12 rounded-full mx-auto mb-4 flex items-center justify-center"></div>
            <h3 id="alertTitle" class="text-lg font-bold mb-2 text-gray-900 dark:text-white"></h3>
            <p id="alertMessage" class="text-gray-500 dark:text-gray-400 text-sm mb-6"></p>
            <button onclick="closeAlert()" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2.5 rounded-lg transition">OK</button>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div id="deleteModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[100] flex">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-sm w-full mx-4">
        <div class="p-6">
            <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-bold text-center mb-2 text-gray-900 dark:text-white">Konfirmasi Hapus</h3>
            <p id="deleteMessage" class="text-gray-500 dark:text-gray-400 text-sm text-center mb-6"></p>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 text-gray-700 dark:text-gray-300 font-semibold py-2.5 rounded-lg transition">Batal</button>
                <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg transition">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<script>
    // ── Live Clock ──────────────────────────────
    function updateClock() {
        const now = new Date();
        const pad = n => String(n).padStart(2, '0');
        const day   = pad(now.getDate());
        const month = pad(now.getMonth() + 1);
        const year  = now.getFullYear();
        const h     = pad(now.getHours());
        const m     = pad(now.getMinutes());
        const s     = pad(now.getSeconds());
        const el = document.getElementById('liveClock');
        if (el) el.textContent = `${day}/${month}/${year} - ${h}:${m}:${s}`;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ── Alert Modal ─────────────────────────────
    let deleteCallback = null;

    function showAlert(message, title = 'Notifikasi', type = 'info') {
        const cfg = {
            success: { bg: 'bg-green-100 dark:bg-green-900/30', icon: '<i class="fas fa-check-circle text-green-600 text-2xl"></i>' },
            error:   { bg: 'bg-red-100 dark:bg-red-900/30',   icon: '<i class="fas fa-times-circle text-red-600 text-2xl"></i>' },
            info:    { bg: 'bg-blue-100 dark:bg-blue-900/30',  icon: '<i class="fas fa-info-circle text-blue-600 text-2xl"></i>' },
        };
        const c = cfg[type] || cfg.info;
        const icon = document.getElementById('alertIcon');
        icon.className = 'w-12 h-12 rounded-full mx-auto mb-4 flex items-center justify-center ' + c.bg;
        icon.innerHTML = c.icon;
        document.getElementById('alertTitle').textContent   = title;
        document.getElementById('alertMessage').textContent = message;
        document.getElementById('alertModal').classList.remove('hidden');
    }

    function closeAlert() {
        document.getElementById('alertModal').classList.add('hidden');
    }

    function showDeleteModal(message, callback) {
        document.getElementById('deleteMessage').textContent = message;
        deleteCallback = callback;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        deleteCallback = null;
    }

    function confirmDelete() {
        if (deleteCallback) deleteCallback();
        closeDeleteModal();
    }
</script>

@stack('scripts')
</body>
</html>