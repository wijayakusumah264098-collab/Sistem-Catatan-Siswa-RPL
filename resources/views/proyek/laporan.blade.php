@extends('layouts.app')

@section('title', 'Laporan Catatan Proyek - DevLog')

@section('styles')
<style>
    /* Styling for printable A4 sheet layout */
    @media print {
        .no-print {
            display: none !important;
        }
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
        }
        .print-page {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }
    }
</style>
@endsection

@section('content')
<!-- Header Area (No Print) -->
<header class="no-print bg-slate-900 text-white py-4 px-8 flex justify-between items-center shadow-md sticky top-0 z-20">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm text-slate-300 hover:text-white font-semibold transition-all">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>KEMBALI KE DASHBOARD</span>
    </a>
    
    <button onclick="window.print()" class="bg-[#006097] hover:bg-sky-700 text-white font-bold py-2 px-5 rounded-lg flex items-center gap-2 transition-all text-sm shadow font-outfit">
        <i data-lucide="printer" class="w-4.5 h-4.5"></i>
        <span>Cetak Laporan / Export PDF</span>
    </button>
</header>

<!-- Printable Page Container -->
<div class="flex-grow bg-slate-100 py-10 px-4 md:px-8">
    <div class="print-page max-w-4xl bg-white border border-slate-300 shadow-xl p-8 md:p-12 mx-auto rounded-sm">
        
        <!-- Document Title -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-xl md:text-2xl font-extrabold text-slate-950 font-outfit uppercase tracking-tight">Laporan Catatan Proyek Siswa</h1>
                
                <!-- Student details grid -->
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-1.5 text-xs text-slate-800 font-medium leading-relaxed">
                    <div class="flex">
                        <span class="w-32 uppercase text-slate-500 font-bold">Nama Siswa</span>
                        <span class="mr-2">:</span>
                        <span class="text-slate-950 font-semibold">{{ $user->name }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 uppercase text-slate-500 font-bold font-outfit">Tanggal Cetak</span>
                        <span class="mr-2">:</span>
                        <span class="text-slate-950 font-semibold">{{ now()->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 uppercase text-slate-500 font-bold">ID Siswa</span>
                        <span class="mr-2">:</span>
                        <span class="text-slate-950 font-mono font-semibold">2026-DS-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex">
                        <!-- Spacer or Program Studi -->
                    </div>
                    <div class="flex col-span-2">
                        <span class="w-32 uppercase text-slate-500 font-bold">Program Studi</span>
                        <span class="mr-2">:</span>
                        <span class="text-slate-950 font-semibold">Teknik Informatika</span>
                    </div>
                </div>
            </div>
            
            <div class="text-right">
                <!-- Empty or logo placeholder -->
            </div>
        </div>

        <!-- Thick black divider line -->
        <div class="border-b-2 border-slate-950 mb-8"></div>

        <!-- Stat Row -->
        <div class="grid grid-cols-3 gap-6 mb-8 text-xs font-semibold">
            <!-- Total Proyek -->
            <div class="bg-slate-50 border border-slate-200 p-4 rounded">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Proyek</span>
                <span class="text-xl font-extrabold text-slate-900 block mt-1">{{ $totalProjects }}</span>
            </div>
            <!-- Status Selesai -->
            <div class="bg-slate-50 border border-slate-200 p-4 rounded">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status Selesai</span>
                <span class="text-xl font-extrabold text-emerald-600 block mt-1">{{ $completedCount }}</span>
            </div>
            <!-- Dalam Proses -->
            <div class="bg-slate-50 border border-slate-200 p-4 rounded">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Dalam Proses</span>
                <span class="text-xl font-extrabold text-blue-600 block mt-1">{{ $inProgressCount }}</span>
            </div>
        </div>

        <!-- Projects Table -->
        <div class="overflow-x-auto mb-12">
            <table class="w-full text-left border border-slate-300 border-collapse">
                <thead>
                    <tr class="bg-slate-950 text-white text-[11px] font-bold uppercase tracking-wider border border-slate-950 font-outfit">
                        <th class="py-3 px-4 border border-slate-950">Tanggal</th>
                        <th class="py-3 px-4 border border-slate-950">Nama Proyek</th>
                        <th class="py-3 px-4 border border-slate-950 w-1/2">Deskripsi Progres</th>
                        <th class="py-3 px-4 border border-slate-950 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="text-xs divide-y divide-slate-300 text-slate-800">
                    @forelse ($projects as $proj)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 border border-slate-300 whitespace-nowrap font-medium">{{ $proj->tanggal_mulai ? $proj->tanggal_mulai->format('d M Y') : '-' }}</td>
                            <td class="py-3 px-4 border border-slate-300 font-semibold font-outfit text-slate-950">{{ $proj->nama_proyek }}</td>
                            <td class="py-3 px-4 border border-slate-300 leading-relaxed text-justify">{{ $proj->deskripsi ?? 'Tidak ada deskripsi.' }}</td>
                            <td class="py-3 px-4 border border-slate-300 text-center whitespace-nowrap">
                                @if ($proj->status_proyek === 'Selesai')
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border border-emerald-200 bg-emerald-50 text-emerald-600 font-outfit">Completed</span>
                                @elseif ($proj->status_proyek === 'Proses')
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border border-blue-200 bg-blue-50 text-blue-600 font-outfit">Process</span>
                                @elseif ($proj->status_proyek === 'Revisi')
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border border-orange-200 bg-orange-50 text-orange-600 font-outfit">Revision</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase border border-amber-200 bg-amber-50 text-amber-600 font-outfit">Planning</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 font-medium">Belum ada catatan proyek logbook.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signature Section -->
        <div class="grid grid-cols-2 gap-8 text-center text-xs font-semibold text-slate-800 mt-12 mb-8 font-outfit">
            <!-- Supervisor -->
            <div class="flex flex-col justify-between h-32">
                <span class="uppercase">Mengetahui, Pembimbing</span>
                <div class="flex flex-col">
                    <span>______________________________________</span>
                    <span class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-wider">NIP. ......................................</span>
                </div>
            </div>
            <!-- Student -->
            <div class="flex flex-col justify-between h-32">
                <span class="uppercase">Siswa Bersangkutan</span>
                <div class="flex flex-col">
                    <span class="font-bold text-slate-950 uppercase">{{ $user->name }}</span>
                    <span class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-wider">ID. 2026-DS-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>

        <!-- Report Footer -->
        <div class="mt-16 pt-4 border-t border-slate-200 flex justify-between items-center text-[9px] font-bold text-slate-400 uppercase tracking-wider font-outfit">
            <span>Dihasilkan secara otomatis oleh Sistem DevLog Portal</span>
            <span>{{ now()->format('Y-m-d H:i:s') }}</span>
        </div>

    </div>
</div>
@endsection
