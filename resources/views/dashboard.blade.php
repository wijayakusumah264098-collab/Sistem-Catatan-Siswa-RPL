@extends('layouts.app')

@section('title', 'Dashboard - DevLog')

@section('styles')
<style>
    /* Custom styles for dashboard layouts */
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
                    <span class="font-outfit font-extrabold text-lg tracking-tight">DevLog</span>
                </div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-widest font-outfit">Student Portal</span>
            </div>

            <!-- Navigation Links -->
            <nav class="mt-6 px-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="sidebar-active flex items-center gap-3.5 px-4 py-3 rounded-lg text-sm font-semibold transition-all">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('proyek.index') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-lg text-sm font-semibold hover:bg-white/5 hover:text-white transition-all">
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
            <h2 class="text-xl font-extrabold font-outfit text-slate-900">Dashboard</h2>
            
            <div class="flex items-center gap-6">
                <!-- Search Box -->
                <form action="{{ route('dashboard') }}" method="GET" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        class="w-64 pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-slate-950 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-950 focus:border-slate-950 text-xs transition-all"
                        placeholder="Search projects...">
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
        <div class="flex-grow p-8 space-y-8 max-w-7xl w-full mx-auto">
            <!-- Toast notification for success operations -->
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-xl text-sm text-emerald-700 shadow-sm flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Welcome Gradient Banner -->
            <div class="bg-gradient-to-r from-slate-950 via-blue-950 to-slate-900 rounded-2xl p-8 text-white shadow-xl relative overflow-hidden flex justify-between items-center">
                <!-- Decorative absolute graphic components -->
                <div class="absolute right-12 top-0 bottom-0 flex items-center gap-3 opacity-20 pointer-events-none">
                    <div class="w-16 h-32 bg-blue-500 rounded-2xl transform rotate-12"></div>
                    <div class="w-16 h-40 bg-blue-600 rounded-2xl transform rotate-12 -translate-y-4"></div>
                    <div class="w-16 h-28 bg-blue-400 rounded-2xl transform rotate-12 translate-y-4"></div>
                </div>

                <div class="relative z-10 max-w-2xl">
                    <h2 class="text-2xl font-extrabold font-outfit tracking-tight">Halo, {{ Auth::user()->name }}!</h2>
                    <p class="text-slate-300 text-sm mt-2 font-medium leading-relaxed">
                        Selamat datang kembali di DevLog. Pantau kemajuan riset dan pengembangan proyek Anda hari ini secara real-time.
                    </p>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Card 1: Total Proyek -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between relative overflow-hidden">
                    <div class="flex justify-between items-start">
                        <div class="p-2.5 bg-blue-50 text-blue-600 rounded-xl">
                            <i data-lucide="folder" class="w-6 h-6"></i>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg font-outfit">+12%</span>
                    </div>
                    <div class="mt-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 font-outfit">Total Proyek</span>
                        <h3 class="text-3xl font-extrabold text-blue-950 mt-1 font-outfit">{{ $totalProjects }}</h3>
                    </div>
                </div>

                <!-- Card 2: Perencanaan -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start">
                        <div class="p-2.5 bg-yellow-50 text-yellow-600 rounded-xl">
                            <i data-lucide="lightbulb" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg uppercase tracking-wider font-outfit">Planning</span>
                    </div>
                    <div class="mt-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 font-outfit">Perencanaan</span>
                        <h3 class="text-3xl font-extrabold text-amber-500 mt-1 font-outfit">{{ $planningCount }}</h3>
                    </div>
                </div>

                <!-- Card 3: Proses/Revisi -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start">
                        <div class="p-2.5 bg-orange-50 text-orange-600 rounded-xl">
                            <i data-lucide="refresh-cw" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] font-bold text-red-600 bg-red-50 px-2.5 py-1 rounded-lg uppercase tracking-wider font-outfit">At Risk</span>
                    </div>
                    <div class="mt-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 font-outfit">Proses/Revisi</span>
                        <h3 class="text-3xl font-extrabold text-orange-600 mt-1 font-outfit">{{ $inProgressCount }}</h3>
                    </div>
                </div>

                <!-- Card 4: Selesai -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start">
                        <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600 bg-emerald-100 px-2.5 py-1 rounded-lg uppercase tracking-wider font-outfit font-bold">Done</span>
                    </div>
                    <div class="mt-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 font-outfit">Selesai</span>
                        <h3 class="text-3xl font-extrabold text-emerald-600 mt-1 font-outfit">{{ $completedCount }}</h3>
                    </div>
                </div>
            </div>

            <!-- Projects Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="font-bold text-slate-900 font-outfit text-base">Proyek Terbaru</h3>
                    <a href="{{ route('proyek.index') }}" class="text-xs font-extrabold text-blue-600 hover:text-blue-700 hover:underline uppercase tracking-wider font-outfit">Lihat Semua</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-400 text-[11px] font-bold uppercase tracking-wider border-b border-slate-100 font-outfit">
                                <th class="py-4 px-6">Nama Proyek</th>
                                <th class="py-4 px-6">Kategori</th>
                                <th class="py-4 px-6">Terakhir Diupdate</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($latestProjects as $proj)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4.5 px-6 font-semibold text-slate-950 font-outfit">{{ $proj->nama_proyek }}</td>
                                    <td class="py-4.5 px-6 text-slate-500 font-medium">{{ $proj->jenis_proyek }}</td>
                                    <td class="py-4.5 px-6 text-slate-500">
                                        {{ $proj->updated_at->diffForHumans() }}
                                    </td>
                                    <td class="py-4.5 px-6">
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
                                    <td class="py-4.5 px-6 text-right relative">
                                        <!-- Actions Dropdown Trigger -->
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
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        <i data-lucide="folder-open" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                        <p class="text-sm font-medium">Belum ada proyek yang dicatat.</p>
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

<!-- Floating Action Button (FAB) -->
<a href="{{ route('proyek.create') }}" class="fixed bottom-6 right-6 bg-[#006097] hover:bg-sky-700 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-xl hover:scale-105 active:scale-95 transition-all z-20" title="Tambah Proyek Baru">
    <i data-lucide="plus" class="w-7 h-7"></i>
</a>
@endsection

@section('scripts')
<script>
    // Simple script to toggle vertical dropdown menus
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
    
    // Close dropdowns on clicking outside
    document.addEventListener('click', function() {
        if (activeDropdown) {
            activeDropdown.classList.add('hidden');
            activeDropdown = null;
        }
    });
</script>
@endsection
