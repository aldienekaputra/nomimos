@extends('layouts.crew')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 md:space-y-8 py-2">

    <!-- HEADER & WELCOME -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-slate-300 pb-5 md:pb-6">
        <div>
            <h1 class="font-serif-title text-2xl sm:text-3xl md:text-4xl font-bold text-black tracking-tight">
                Dashboard Tim Crew
            </h1>
            <p class="font-serif-title text-xs sm:text-sm md:text-base text-slate-600 mt-1">
                Selamat bekerja, {{ $crew->nama_crew ?? Auth::user()->username }}! Berikut adalah daftar penugasan event Anda.
            </p>
        </div>
        <div class="bg-white px-4 sm:px-5 py-3 rounded-2xl shadow-sm border border-slate-200 flex items-center gap-3 w-full sm:w-auto">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#1e314b] text-white flex items-center justify-center font-bold text-base sm:text-lg font-serif-title shrink-0">
                {{ strtoupper(substr($crew->nama_crew ?? Auth::user()->username, 0, 1)) }}
            </div>
            <div>
                <span class="block text-[10px] sm:text-xs text-slate-400 font-semibold uppercase tracking-wider">Peran Crew</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $crew->peran ?? 'Team Event' }}</span>
            </div>
        </div>
    </div>

    <!-- DAFTAR PENUGASAN JOBDESK EVENT -->
    <div class="space-y-3 sm:space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-1">
            <h2 class="font-serif-title text-lg sm:text-xl md:text-2xl font-bold text-black tracking-tight">
                Jadwal & Jobdesk Penugasan
            </h2>
            @if($jobdesks && $jobdesks->count() > 0)
                <span class="text-[11px] text-slate-500 sm:hidden">← Geser tabel ke samping →</span>
            @endif
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-8 shadow-sm border border-slate-100 overflow-x-auto">
            @if($jobdesks && $jobdesks->count() > 0)
                <table class="w-full text-left border-collapse min-w-[650px]">
                    <thead>
                        <tr class="font-serif-title text-sm md:text-base font-bold text-black border-b border-slate-200 pb-3">
                            <th class="py-3 px-3 w-12 text-center whitespace-nowrap">No</th>
                            <th class="py-3 px-3 whitespace-nowrap">Nama Event / Pengantin</th>
                            <th class="py-3 px-3 whitespace-nowrap">Tanggal Acara</th>
                            <th class="py-3 px-3 whitespace-nowrap">Lokasi</th>
                            <th class="py-3 px-3 whitespace-nowrap">Tugas / Jobdesk</th>
                        </tr>
                    </thead>
                    <tbody class="font-sans text-xs md:text-sm text-black divide-y divide-slate-100">
                        @foreach($jobdesks as $index => $jd)
                        @php
                            $pemesanan = $jd->pemesanan;
                            $klien = $pemesanan->klien ?? null;
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 sm:py-4 px-3 text-center font-semibold text-slate-600 whitespace-nowrap">{{ $index + 1 }}</td>
                            <td class="py-3.5 sm:py-4 px-3 font-serif-title font-bold text-black whitespace-nowrap">
                                {{ $klien ? $klien->nama_pria . ' & ' . $klien->nama_wanita : 'Event #' . $jd->id_pemesanan }}
                            </td>
                            <td class="py-3.5 sm:py-4 px-3 font-medium text-slate-700 whitespace-nowrap">
                                {{ !empty($pemesanan->tgl_acara) ? \Carbon\Carbon::parse($pemesanan->tgl_acara)->format('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 sm:py-4 px-3 text-slate-600">
                                {{ $pemesanan->lokasi_acara ?? '-' }}
                            </td>
                            <td class="py-3.5 sm:py-4 px-3 whitespace-nowrap">
                                <span class="bg-slate-100 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#1e314b] inline-block border border-slate-200">
                                    {{ $jd->jobdesk ?? 'Pendamping Acara' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="py-10 sm:py-12 text-center space-y-2">
                    <p class="font-serif-title text-sm sm:text-base font-semibold text-slate-700">
                        Belum Ada Penugasan Acara
                    </p>
                    <p class="text-xs text-slate-400">
                        Anda belum ditugaskan ke event manapun oleh admin. Silakan cek kembali nanti.
                    </p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection