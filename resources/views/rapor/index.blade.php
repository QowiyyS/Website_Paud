@extends('layouts.panel')

@section('title', 'Laporan Perkembangan | KB-TK Haqqul Yaqin')
@section('page-title', 'Laporan Perkembangan')
@section('page-subtitle', $user->isAdmin() ? 'Kelola, periksa, dan sahkan dokumen rapor perkembangan anak didik' : 'Susun, ubah, dan ajukan laporan perkembangan anak didik')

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

    <!-- HEADER & TOOLBAR -->
    <div class="rounded-3xl border border-orange-200/80 bg-white p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">
                    {{ $user->isAdmin() ? 'Arsip & Pengesahan' : 'Administrasi Pendidik' }}
                </p>
                <h2 class="mt-0.5 text-lg sm:text-xl font-black text-blue-950">
                    {{ $user->isAdmin() ? 'Pengesahan & Daftar Rapor' : 'Catatan Perkembangan Anak' }}
                </h2>
                <p class="mt-0.5 max-w-xl text-xs text-slate-500">
                    {{ $user->isAdmin()
                        ? 'Periksa narasi perkembangan anak lalu sahkan agar wali murid dapat melihat dan mencetak rapor.'
                        : 'Susun rapor sesuai perkembangan anak, simpan sebagai draf, atau ajukan ke Kepala Sekolah.' }}
                </p>
            </div>
            <a href="{{ route('rapor.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-orange-500 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                Buat Rapor Baru
            </a>
        </div>

        <form action="{{ route('rapor.index') }}" method="GET" class="mt-5 flex flex-wrap items-center gap-2.5 border-t border-orange-100 pt-4">
            <select name="periode" onchange="this.form.submit()" class="rounded-xl border border-orange-200 bg-[#FFF8ED]/50 px-3.5 py-2 text-xs font-semibold text-blue-950 focus:border-orange-400 focus:outline-none">
                <option value="">Semua triwulan</option>
                @foreach($periodes as $p)
                    <option value="{{ $p->id_periode }}" {{ $periodeId == $p->id_periode ? 'selected' : '' }}>
                        {{ $p->nama_periode }} ({{ $p->tahun_ajaran }})
                    </option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="rounded-xl border border-orange-200 bg-[#FFF8ED]/50 px-3.5 py-2 text-xs font-semibold text-blue-950 focus:border-orange-400 focus:outline-none">
                <option value="">Semua status</option>
                <option value="draf" {{ $status == 'draf' ? 'selected' : '' }}>Draf</option>
                <option value="diajukan" {{ $status == 'diajukan' ? 'selected' : '' }}>Menunggu kepsek</option>
                <option value="perlu_revisi" {{ $status == 'perlu_revisi' ? 'selected' : '' }}>Perlu revisi</option>
                <option value="diterbitkan" {{ $status == 'diterbitkan' ? 'selected' : '' }}>Diterbitkan</option>
            </select>
            @if($periodeId || $status)
                <a href="{{ route('rapor.index') }}" class="rounded-xl px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 transition">Reset Filter</a>
            @endif
            @php
                $adaBelumDibuka = $rapors->getCollection()->contains(function ($item) use ($user) {
                    return $user->isAdmin() ? $item->isBelumDibukaAdmin() : $item->isBelumDibukaGuru();
                });
            @endphp
            @if($adaBelumDibuka)
                <span class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 text-[11px] font-semibold {{ $user->isAdmin() ? 'bg-blue-50/80 text-blue-900 ring-1 ring-blue-200' : 'bg-amber-50/90 text-amber-900 ring-1 ring-amber-200' }}">
                    <span class="h-2.5 w-2.5 rounded-sm {{ $user->isAdmin() ? 'bg-blue-500/80' : 'bg-amber-500/80' }}"></span>
                    {{ $user->isAdmin() ? 'Baris tersorot menandakan ajuan baru yang belum dibuka' : 'Baris tersorot menandakan catatan revisi baru yang belum dibuka' }}
                </span>
            @endif
            <span class="ml-auto rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-orange-200">
                {{ $rapors->total() }} dokumen
            </span>
        </form>
    </div>

    <!-- TABEL DAFTAR RAPOR -->
    <div class="mt-5 overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-orange-100 bg-[#FFF8ED]/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Siswa</th>
                        <th class="px-4 py-3.5">Periode</th>
                        <th class="px-4 py-3.5">Pendidik</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-100/60">
                    @forelse($rapors as $r)
                        @php
                            $belumDibuka = $user->isAdmin() ? $r->isBelumDibukaAdmin() : $r->isBelumDibukaGuru();
                            $rowHighlight = '';
                            if ($belumDibuka) {
                                $rowHighlight = $user->isAdmin()
                                    ? 'bg-blue-50/75 hover:bg-blue-100/60 border-l-4 border-l-blue-600'
                                    : 'bg-amber-50/85 hover:bg-amber-100/60 border-l-4 border-l-amber-500';
                            } else {
                                $rowHighlight = 'hover:bg-orange-50/40';
                            }

                            $dibuatAt = $r->dibuat_pada
                                ? \Carbon\Carbon::parse($r->dibuat_pada)->locale('id')
                                : null;

                            $statusTimestamp = match ($r->status_rapor) {
                                'diterbitkan' => $r->diterbitkan_pada ?: $r->dibuat_pada,
                                'perlu_revisi' => $r->revisi_pada ?: $r->dibuat_pada,
                                'diajukan' => $r->diajukan_pada ?: $r->dibuat_pada,
                                default => $r->dibuat_pada,
                            };

                            $statusAt = $statusTimestamp
                                ? \Carbon\Carbon::parse($statusTimestamp)->locale('id')
                                : null;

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
                        <tr class="transition {{ $rowHighlight }}">
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-bold text-blue-950">{{ $r->anak->nama_anak }}</p>
                                    @if($belumDibuka)
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-black uppercase tracking-wide text-white {{ $user->isAdmin() ? 'bg-blue-600' : 'bg-amber-500' }}">
                                            {{ $user->isAdmin() ? 'Belum Dibuka' : 'Revisi Baru' }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    <span class="font-mono">{{ $r->anak->nis }}</span> ·
                                    <span class="font-semibold {{ str_starts_with(strtoupper($r->anak->kelompok ?? ''), 'KB') ? 'text-emerald-700' : 'text-blue-900' }}">{{ $r->anak->kelompok }}</span>
                                </p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <p class="font-bold text-blue-950">{{ $r->periode->nama_periode }}</p>
                                <span class="text-slate-400">{{ $r->periode->tahun_ajaran }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <p class="font-semibold text-slate-800">{{ $r->pembuat->nama_lengkap ?? '-' }}</p>
                                <span class="block text-[11px] text-slate-400">{{ $dibuatAt ? $dibuatAt->translatedFormat('j M Y, H:i') : '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                @if($r->status_rapor === 'diterbitkan')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Diterbitkan
                                    </span>
                                @elseif($r->status_rapor === 'diajukan')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-800 ring-1 ring-blue-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                        Menunggu
                                    </span>
                                @elseif($r->status_rapor === 'perlu_revisi')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 ring-1 ring-amber-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Revisi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                        Draf
                                    </span>
                                @endif
                                <span class="mt-1 block text-[11px] text-slate-400" title="{{ $statusAt ? $statusAt->translatedFormat('l, j F Y H:i') . ' WIB' : '' }}">
                                    {{ $waktuRelatif }}
                                </span>
                                @if($r->status_rapor === 'perlu_revisi' && $r->catatan_revisi)
                                    <p class="mt-1 max-w-xs truncate text-[11px] font-medium text-amber-900" title="{{ $r->catatan_revisi }}">
                                        Catatan ({{ $r->bagian_revisi ?: 'Umum' }}): {{ \Illuminate\Support\Str::limit($r->catatan_revisi, 55) }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('rapor.edit', $r->id_rapor) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-900 hover:bg-blue-100 transition">Ubah</a>
                                    <a href="{{ route('rapor.show', $r->id_rapor) }}" class="rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700 hover:bg-orange-100 transition">Lihat</a>
                                    @if($user->isAdmin() || $r->status_rapor !== 'diterbitkan')
                                        <form action="{{ route('rapor.destroy', $r->id_rapor) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus rapor {{ addslashes($r->anak->nama_anak) }} ({{ addslashes($r->periode->nama_periode) }})? Data akan terhapus permanen dari database.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-bold text-red-700 hover:bg-red-100 transition cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-400">Belum ada dokumen rapor yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rapors->hasPages())
            <div class="border-t border-orange-100 px-5 py-3.5">{{ $rapors->links() }}</div>
        @endif
    </div>

@endsection
