@extends('layouts.app')

@section('content')
<div
    x-data="supplierPage()"
    class="min-h-screen bg-gray-50 dark:bg-gray-900">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Supplier Management</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage supplier master data</p>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700
                    text-green-800 dark:text-green-300 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div class="flex gap-2 bg-white dark:bg-gray-800 rounded-lg p-1 shadow-sm w-fit">
            <button @click="tab = 'active'"
                :class="tab === 'active' ? 'bg-blue-600 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                class="px-6 py-2 rounded-lg font-medium transition-all duration-200 text-sm">
                Active Supplier
                <span class="ml-1 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400
                             text-xs font-bold px-1.5 py-0.5 rounded-full">
                    {{ $activeSuppliers->count() }}
                </span>
            </button>
            <button @click="tab = 'inactive'"
                :class="tab === 'inactive' ? 'bg-blue-600 text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                class="px-6 py-2 rounded-lg font-medium transition-all duration-200 text-sm">
                Inactive Supplier
                <span class="ml-1 bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400
                             text-xs font-bold px-1.5 py-0.5 rounded-full">
                    {{ $inactiveSuppliers->count() }}
                </span>
            </button>
        </div>

        <div class="relative flex-1 md:flex-none md:w-72">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text"
                   x-model="search"
                   placeholder="Search supplier..."
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm
                          focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
        </div>

        <button @click="openAddModal()"
            class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-5 py-2.5
                   transition-colors duration-200 flex items-center gap-2 whitespace-nowrap text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Supplier
        </button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">

        <div x-show="tab === 'active'" class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">No</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Supplier PO Prefix</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Supplier Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">PIC Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Phone</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeSuppliers as $supplier)
                    <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                        x-show="filterRow('{{ addslashes($supplier->supplier_code) }}', '{{ addslashes($supplier->supplier_name) }}', '{{ addslashes($supplier->pic_name) }}')">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-mono font-medium text-gray-900 dark:text-white">{{ $supplier->supplier_code }}</td>
                        <td class="px-6 py-4 text-gray-900 dark:text-gray-200">{{ $supplier->supplier_name }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $supplier->pic_name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $supplier->phone_number ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                         bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                Active
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <button @click="openEditModal({{ $supplier->toJson() }})"
                                    class="bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-lg
                                           px-3 py-1.5 text-xs transition-colors flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </button>
                                <form action="{{ route('supplier.toggle-status', $supplier) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg
                                               px-3 py-1.5 text-xs transition-colors flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                        Deactivate
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                            Tidak ada supplier aktif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="tab === 'inactive'" class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">No</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Supplier PO Prefix</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Supplier Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">PIC Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Phone</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700 dark:text-gray-300">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inactiveSuppliers as $supplier)
                    <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                        x-show="filterRow('{{ addslashes($supplier->supplier_code) }}', '{{ addslashes($supplier->supplier_name) }}', '{{ addslashes($supplier->pic_name) }}')">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-mono font-medium text-gray-900 dark:text-white">{{ $supplier->supplier_code }}</td>
                        <td class="px-6 py-4 text-gray-900 dark:text-gray-200">{{ $supplier->supplier_name }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $supplier->pic_name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $supplier->phone_number ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                         bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                                Inactive
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <form action="{{ route('supplier.toggle-status', $supplier) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg
                                               px-3 py-1.5 text-xs transition-colors flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Activate
                                    </button>
                                </form>
                                <button @click="openDeleteModal({{ $supplier->toJson() }})"
                                    class="bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg
                                           px-3 py-1.5 text-xs transition-colors flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                            Tidak ada supplier inactive
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div x-show="showAdd"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
         style="display:none;">
        <div @click.away="showAdd = false"
             class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">

            <div class="bg-blue-600 text-white px-6 py-5 flex items-start justify-between rounded-t-xl">
                <div>
                    <h2 class="text-xl font-bold">Add Supplier</h2>
                    <p class="text-blue-100 text-sm mt-0.5">Tambahkan supplier baru</p>
                </div>
                <button @click="showAdd = false" class="text-blue-200 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('supplier.store') }}" method="POST" class="p-6 space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Supplier PO Prefix / Format <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="supplier_code" placeholder="e.g. PODD-AMB-" required
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Supplier Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="supplier_name" required
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">PIC Name</label>
                        <input type="text" name="pic_name"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Phone Number</label>
                        <input type="tel" name="phone_number"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Email</label>
                        <input type="email" name="email"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Address</label>
                        <textarea name="address" rows="3"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Status</label>
                        <select name="status"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white transition-all">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" @click="showAdd = false"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300
                               bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                        Save Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showEdit"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
         style="display:none;">
        <div @click.away="showEdit = false"
             class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">

            <div class="bg-amber-500 text-white px-6 py-5 flex items-start justify-between rounded-t-xl">
                <div>
                    <h2 class="text-xl font-bold">Edit Supplier</h2>
                    <p class="text-amber-100 text-sm mt-0.5" x-text="'Prefix: ' + (editData.supplier_code ?? '-')"></p>
                </div>
                <button @click="showEdit = false" class="text-amber-200 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form :action="'/supplier/' + editData.id" method="POST" class="p-6 space-y-5">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Supplier PO Prefix / Format <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="supplier_code" :value="editData.supplier_code" required
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">
                            Supplier Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="supplier_name" :value="editData.supplier_name" required
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">PIC Name</label>
                        <input type="text" name="pic_name" :value="editData.pic_name"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Phone Number</label>
                        <input type="tel" name="phone_number" :value="editData.phone_number"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Email</label>
                        <input type="email" name="email" :value="editData.email"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Address</label>
                        <textarea name="address" rows="3" x-text="editData.address"
                            class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2.5 text-sm
                                   focus:ring-2 focus:ring-amber-500 dark:bg-gray-700 dark:text-white transition-all resize-none"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" @click="showEdit = false"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300
                               bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-lg transition">
                        Update Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showDelete"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
         style="display:none;">
        <div @click.away="showDelete = false"
             class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md">
            <div class="p-6 text-center">

                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Hapus Supplier?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kamu akan menghapus permanen:</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white mb-1"
                   x-text="deleteData.supplier_name ?? '-'"></p>
                <p class="text-xs text-gray-400 mb-5">Tindakan ini tidak dapat dibatalkan.</p>

                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4 text-left mb-5 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">Supplier PO Prefix</span>
                        <span class="font-mono font-medium text-gray-900 dark:text-white" x-text="deleteData.supplier_code ?? '-'"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">PIC Name</span>
                        <span class="font-medium text-gray-900 dark:text-white" x-text="deleteData.pic_name ?? '-'"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500">Status</span>
                        <span class="font-medium text-red-500">Inactive</span>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button @click="showDelete = false"
                        class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300
                               bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <form :action="'/supplier/' + deleteData.id" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-full px-4 py-2.5 text-sm font-medium text-white
                                   bg-red-600 hover:bg-red-700 rounded-lg transition">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function supplierPage() {
    return {
        tab        : 'active',
        search     : '',
        showAdd    : false,
        showEdit   : false,
        showDelete : false,
        editData   : {},
        deleteData : {},

        filterRow(code, name, pic) {
            if (!this.search) return true;
            const q = this.search.toLowerCase();
            return (code ?? '').toLowerCase().includes(q)
                || (name ?? '').toLowerCase().includes(q)
                || (pic  ?? '').toLowerCase().includes(q);
        },

        openAddModal() {
            this.showAdd = true;
        },

        openEditModal(supplier) {
            this.editData  = supplier;
            this.showEdit  = true;
        },

        openDeleteModal(supplier) {
            this.deleteData  = supplier;
            this.showDelete  = true;
        },
    }
}
</script>

@endsection