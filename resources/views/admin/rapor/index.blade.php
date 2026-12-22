@extends('layouts.panel')

@section('title', 'Pengesahan Rapor | KB-TK Haqqul Yaqin')
@section('page-title', 'Pemeriksaan & Pengesahan Rapor')
@section('page-subtitle', 'Verifikasi dan penerbitan laporan perkembangan oleh Kepala Sekolah')

@section('panel-content')

    @if(session('success'))
        <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm">
            <svg aria-hidden="true" width="18" height="18" style="width: 18px; height: 18px; min-width: 18px;" class="shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-sm">{{ session('error') }}</div>
    @endif

    <!-- HEADER & FILTER STATUS -->
    <div class="rounded-3xl border border-orange-200/80 bg-white p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Ruang Pengesahan Pimpinan</p>
                <h2 class="mt-0.5 text-lg sm:text-xl font-black text-blue-950">Pengesahan Laporan Perkembangan</h2>
                <p class="mt-0.5 text-xs text-slate-500">Periksa rapor yang diajukan guru sebelum disetujui dan diterbitkan ke portal wali murid.</p>
            </div>
            <a href="{{ route('rapor.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-orange-200 bg-orange-50 px-4 py-2 text-xs font-bold text-orange-700 hover:bg-orange-100 transition">
                Lihat Format Laporan Perkembangan →
            </a>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-orange-100 pt-4">
            <a href="{{ route('admin.rapor.index') }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ !request('status') ? 'bg-blue-950 text-white shadow-sm' : 'bg-[#FFF8ED] text-slate-700 ring-1 ring-orange-200 hover:bg-orange-100' }}">
                Semua ({{ $totalSemua ?? $raporList->count() }})
            </a>
            <a href="{{ route('admin.rapor.index', ['status' => 'diajukan']) }}"
               class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition {{ request('status') == 'diajukan' ? 'bg-orange-500 text-white shadow-sm' : 'bg-white text-orange-700 ring-1 ring-orange-200 hover:bg-orange-50' }}">
                <span>Menunggu Persetujuan</span>
                @if(($jumlahBelumDibuka ?? 0) > 0)
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] font-black {{ request('status') == 'diajukan' ? 'bg-white text-orange-600' : 'bg-orange-500 text-white' }}">
                        {{ $jumlahBelumDibuka }} baru
                    </span>
                @endif
            </a>
            <a href="{{ route('admin.rapor.index', ['status' => 'perlu_revisi']) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ request('status') == 'perlu_revisi' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-amber-700 ring-1 ring-amber-200 hover:bg-amber-50' }}">
                Perlu Revisi Guru
            </a>
            <a href="{{ route('admin.rapor.index', ['status' => 'disetujui']) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ request('status') == 'disetujui' ? 'bg-blue-900 text-white shadow-sm' : 'bg-white text-blue-900 ring-1 ring-blue-200 hover:bg-blue-50' }}">
                Siap Terbit (Disetujui)
            </a>
            <a href="{{ route('admin.rapor.index', ['status' => 'diterbitkan']) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ request('status') == 'diterbitkan' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-50' }}">
                Diterbitkan ke Wali
            </a>
            @if(($jumlahBelumDibuka ?? 0) > 0)
                <span class="ml-auto inline-flex items-center gap-2 rounded-xl bg-blue-50/80 px-3 py-1.5 text-[11px] font-semibold text-blue-900 ring-1 ring-blue-200">
                    <span class="h-2.5 w-2.5 rounded-sm bg-blue-500/70"></span>
                    Baris tersorot menandakan ajuan baru yang belum dibuka
                </span>
            @endif
        </div>
    </div>

    <!-- TABEL DATA RAPOR -->
    <div class="mt-5 overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-orange-100 bg-[#FFF8ED]/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nama Siswa</th>
                        <th class="px-4 py-3.5">Kelompok</th>
                        <th class="px-4 py-3.5">Periode / T.A.</th>
                        <th class="px-4 py-3.5">Penyusun (Guru)</th>
                        <th class="px-4 py-3.5">Status Rapor</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-100/60">
                    @forelse($raporList as $r)
                        @php
                            $belumDibuka = $r->isBelumDibukaAdmin();
                            $statusTs = match ($r->status_rapor) {
                                'diterbitkan' => $r->diterbitkan_pada ?: $r->dibuat_pada,
                                'disetujui' => $r->disetujui_pada ?: $r->dibuat_pada,
                                'perlu_revisi' => $r->revisi_pada ?: $r->dibuat_pada,
                                'diajukan' => $r->diajukan_pada ?: $r->dibuat_pada,
                                default => $r->dibuat_pada,
                            };
                            $statusAt = $statusTs ? \Carbon\Carbon::parse($statusTs)->locale('id') : null;
                            $waktuRelatif = '-';
                            if ($statusAt) {
                                $diffDetik = $statusAt->diffInSeconds(now(), false);
                                if ($diffDetik < 60 && $diffDetik >= 0) {
                                    $waktuRelatif = 'Baru saja';
                                } elseif ($statusAt->isToday()) {
                                    $waktuRelatif = $statusAt->diffForHumans();
                                } elseif ($statusAt->isYesterday()) {
                                    $waktuRelatif = 'Kemarin, ' . $statusAt->format('H:i');
                                } elseif ($statusAt->diffInDays(now()) < 7) {
                                    $waktuRelatif = $statusAt->diffForHumans();
                                } else {
                                    $waktuRelatif = $statusAt->translatedFormat('j M Y');
                                }
                            }
                        @endphp
                        <tr class="transition {{ $belumDibuka ? 'bg-blue-50/75 hover:bg-blue-100/60 border-l-4 border-l-blue-600' : 'hover:bg-orange-50/40' }}">
                            <td class="px-5 py-3.5 font-bold text-blue-950">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span>{{ $r->anak->nama_anak ?? '-' }}</span>
                                    @if($belumDibuka)
                                        <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[10px] font-black uppercase tracking-wide text-white">
                                            Belum Dibuka
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase {{ str_starts_with(strtoupper($r->anak->kelompok ?? ''), 'KB') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-blue-50 text-blue-900 ring-1 ring-blue-200' }}">
                                    {{ $r->anak->kelompok ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <strong class="text-blue-950">{{ $r->periode->nama_periode ?? '-' }}</strong>
                                <span class="block text-slate-400">{{ $r->periode->tahun_ajaran ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-700">{{ $r->pembuat->nama_lengkap ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                @php
                                    $badge = match($r->status_rapor) {
                                        'draf' => 'bg-slate-100 text-slate-600',
                                        'diajukan' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200 font-bold',
                                        'perlu_revisi' => 'bg-red-50 text-red-700 ring-1 ring-red-200 font-bold',
                                        'disetujui' => 'bg-blue-50 text-blue-900 ring-1 ring-blue-200 font-bold',
                                        'diterbitkan' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 font-bold',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] uppercase {{ $badge }}">
                                    {{ str_replace('_', ' ', $r->status_rapor) }}
                                </span>
                                <span class="mt-1 block text-[11px] text-slate-400" title="{{ $statusAt ? $statusAt->translatedFormat('l, j F Y H:i') . ' WIB' : '' }}">
                                    {{ $waktuRelatif }}
                                </span>
                                @if($r->status_rapor === 'perlu_revisi' && $r->catatan_revisi)
                                    <p class="mt-1 max-w-xs truncate text-[11px] text-red-700" title="{{ $r->catatan_revisi }}">
                                        Catatan ({{ $r->bagian_revisi ?: 'Umum' }}): {{ \Illuminate\Support\Str::limit($r->catatan_revisi, 55) }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex justify-end gap-1.5">
                                    <a href="{{ route('admin.rapor.show', $r->id_rapor) }}" class="rounded-lg bg-blue-950 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-blue-900 transition">
                                        Periksa &amp; Sahkan
                                    </a>
                                    <form action="{{ route('admin.rapor.destroy', $r->id_rapor) }}" method="POST" onsubmit="return confirm('Hapus rapor {{ addslashes($r->anak->nama_anak ?? '-') }}? Isi rapor dan riwayat terkait ikut dihapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700 hover:bg-red-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">Belum ada data rapor dalam sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
