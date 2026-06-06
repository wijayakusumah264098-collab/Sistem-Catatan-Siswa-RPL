@extends('layouts.app')

@section('title', 'Data Proyek - DevLog')

@section('styles')
<style>
    .sidebar-active {
        background-color: rgba(255, 255, 255, 0.08);
        border-left: 4px solid #3b82f6;
        color: #ffffff;
    }
</style>
@endsection

@section('content')
<div class="flex min-h-screen">
    <!-- Sidebar Navigation (Dark) -->
    <aside class="w-64 bg-slate-950 text-slate-400 flex flex-col justify-between flex-shrink-0 border-r border-slate-900 z-30">
        <div>
            <!-- Branding -->
            <div class="p-6 border-b border-slate-900">
                <div class="flex items-center gap-3 text-white mb-1">
                    <div class="bg-blue-600 p-1.5 rounded-lg flex items-center justify-center">
                        <i data-lucide="terminal" class="w-5 h-5"></i>
                    </div>
                    <span class="font-outfit font-bold text-lg tracking-tight">DevLog</span>
                </div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-widest font-outfit">Student Portal</span>
            </div>

            <!-- Navigation Links -->
            <nav class="mt-6 px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-white/5 hover:text-white transition-all">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('proyek.index') }}" class="sidebar-active flex items-center gap-3.5 px-4 py-3 rounded-lg text-sm font-semibold transition-all">
                    <i data-lucide="folder" class="w-5 h-5"></i>
                    <span>Data Proyek</span>
                </a>
                <a href="{{ route('proyek.laporan') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-white/5 hover:text-white transition-all">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    <span>Laporan</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer & Logout -->
        <div class="p-4 border-t border-slate-900">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3.5 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-red-500/10 hover:text-red-400 transition-all text-left">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow bg-slate-50 flex flex-col min-h-screen">
        <!-- Main Header -->
        <header class="bg-white border-b border-slate-200 py-4 px-8 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <h2 class="text-xl font-extrabold font-outfit text-slate-900">Data Proyek</h2>
            
            <div class="flex items-center gap-6">
                <!-- Search Box -->
                <form action="{{ route('proyek.index') }}" method="GET" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        class="w-64 pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-xs transition-all"
                        placeholder="Cari proyek...">
                </form>

                <!-- Profile Avatar -->
                <div class="flex items-center gap-2 border-l border-slate-200 pl-4">
                    <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden flex items-center justify-center border border-slate-300">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150&auto=format&fit=crop" class="w-full h-full object-cover" alt="Avatar">
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body Container -->
        <div class="flex-grow p-8 max-w-7xl w-full mx-auto">
            <!-- Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                    <div>
                        <h3 class="font-bold text-slate-900 font-outfit text-base">Semua Catatan Proyek</h3>
                        <p class="text-slate-500 text-xs mt-1">Daftar lengkap seluruh proyek logbook Anda.</p>
                    </div>
                    <a href="{{ route('proyek.create') }}" class="bg-[#006097] hover:bg-sky-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 transition-all text-xs font-outfit shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Tambah Proyek</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100 font-outfit">
                                <th class="py-4 px-6">Nama Proyek</th>
                                <th class="py-4 px-6">Kategori / Jenis</th>
                                <th class="py-4 px-6">Teknologi</th>
                                <th class="py-4 px-6">Mulai</th>
                                <th class="py-4 px-6">Selesai</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($projects as $proj)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 px-6 font-semibold text-slate-950 font-outfit">{{ $proj->nama_proyek }}</td>
                                    <td class="py-4 px-6 text-slate-500 font-medium">{{ $proj->jenis_proyek }}</td>
                                    <td class="py-4 px-6 text-slate-500 font-medium font-mono text-xs">{{ $proj->teknologi }}</td>
                                    <td class="py-4 px-6 text-slate-500">{{ $proj->tanggal_mulai ? $proj->tanggal_mulai->format('d M Y') : '-' }}</td>
                                    <td class="py-4 px-6 text-slate-500">{{ $proj->tanggal_selesai ? $proj->tanggal_selesai->format('d M Y') : '-' }}</td>
                                    <td class="py-4 px-6">
                                        @if ($proj->status_proyek === 'Selesai')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase bg-emerald-50 text-emerald-600 font-outfit border border-emerald-100">Selesai</span>
                                        @elseif ($proj->status_proyek === 'Proses')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase bg-blue-50 text-blue-600 font-outfit border border-blue-100">Proses</span>
                                        @elseif ($proj->status_proyek === 'Revisi')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase bg-orange-50 text-orange-600 font-outfit border border-orange-100">Revisi</span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase bg-amber-50 text-amber-600 font-outfit border border-amber-100">Perencanaan</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right relative">
                                        <!-- Actions Menu -->
                                        <div class="inline-block text-left" x-data="{ open: false }">
                                            <button onclick="toggleRowMenu('dropdown-{{ $proj->id }}')" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                                                <i data-lucide="more-vertical" class="w-5 h-5"></i>
                                            </button>
                                            
                                            <!-- Dropdown Menu Box -->
                                            <div id="dropdown-{{ $proj->id }}" class="hidden absolute right-6 mt-1 w-32 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-30">
                                                <a href="{{ route('proyek.edit', $proj->id) }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                    <i data-lucide="edit-3" class="w-4.5 h-4.5"></i>
                                                    <span>Edit Proyek</span>
                                                </a>
                                                <form action="{{ route('proyek.destroy', $proj->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 text-left">
                                                        <i data-lucide="trash-2" class="w-4.5 h-4.5"></i>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        <i data-lucide="folder-open" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                        <p class="text-sm font-semibold text-slate-500">Tidak ada proyek ditemukan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sticky Footer -->
        <footer class="bg-white border-t border-slate-200 py-4 px-8 flex justify-between items-center text-xs text-slate-500 mt-auto font-medium">
            <span>&copy; 2026 DevLog Student Portal. All rights reserved.</span>
            <div class="flex gap-4">
                <a href="#" class="hover:text-slate-700">Panduan Pengguna</a>
                <a href="#" class="hover:text-slate-700">Kebijakan</a>
            </div>
        </footer>
    </main>
</div>
@endsection

@section('scripts')
<script>
    let activeDropdown = null;
    
    function toggleRowMenu(id) {
        event.stopPropagation();
        const dropdown = document.getElementById(id);
        
        if (activeDropdown && activeDropdown !== dropdown) {
            activeDropdown.classList.add('hidden');
        }
        
        dropdown.classList.toggle('hidden');
        
        if (!dropdown.classList.contains('hidden')) {
            activeDropdown = dropdown;
        } else {
            activeDropdown = null;
        }
    }
    
    document.addEventListener('click', function() {
        if (activeDropdown) {
            activeDropdown.classList.add('hidden');
            activeDropdown = null;
        }
    });
</script>
@endsection
