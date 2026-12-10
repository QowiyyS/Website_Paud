@php
    $normalizeTable = static function (?string $value): array {
        $empty = [
            'version' => 1,
            'headers' => [],
            'rows' => [],
            'ratingIndex' => null,
            'ratingOptions' => [],
            'note' => '',
        ];
        $text = trim((string) $value);
        if ($text === '' || $text === '-') {
            return $empty;
        }

        $decoded = json_decode($text, true);
        if (is_array($decoded) && ($decoded['version'] ?? null) === 1) {
            $ratingOptions = array_values(array_filter(
                array_map(fn ($o) => trim((string) $o), $decoded['ratingOptions'] ?? []),
                fn ($o) => $o !== ''
            ));
            $ratingIndex = isset($decoded['ratingIndex']) && is_numeric($decoded['ratingIndex'])
                ? (int) $decoded['ratingIndex']
                : null;
            if ($ratingIndex !== null && empty($ratingOptions)) {
                $ratingIndex = null;
            }

            return [
                'version' => 1,
                'headers' => array_values(array_map('strval', $decoded['headers'] ?? [])),
                'rows' => array_values(array_map(
                    fn ($row) => is_array($row) ? array_values(array_map('strval', $row)) : [],
                    $decoded['rows'] ?? []
                )),
                'ratingIndex' => $ratingIndex,
                'ratingOptions' => $ratingOptions,
                'note' => trim((string) ($decoded['note'] ?? '')),
            ];
        }

        // Fallback format lama berpemisah pipa (|) — bersihkan kolom "No." dan "Aksi" jika terbawa
        $lines = preg_split('/\r?\n/', $text);
        $rawHeaders = array_map('trim', explode('|', array_shift($lines) ?: ''));
        $note = '';
        $rawRows = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_starts_with($line, 'Catatan:')) {
                $note = trim(substr($line, 8));
                continue;
            }
            $rawRows[] = array_map('trim', explode('|', $line));
        }

        $startIdx = 0;
        $endIdx = count($rawHeaders);
        if (isset($rawHeaders[0]) && preg_match('/^no\.?$/i', $rawHeaders[0])) {
            $startIdx = 1;
        }
        if ($endIdx > $startIdx && isset($rawHeaders[$endIdx - 1]) && preg_match('/^aksi$/i', $rawHeaders[$endIdx - 1])) {
            $endIdx--;
        }

        $headers = array_values(array_slice($rawHeaders, $startIdx, max(0, $endIdx - $startIdx)));
        $colCount = count($headers);
        $rows = array_map(function ($r) use ($startIdx, $colCount) {
            $sliced = array_values(array_slice($r, $startIdx, $colCount));
            while (count($sliced) < $colCount) {
                $sliced[] = '';
            }
            return $sliced;
        }, $rawRows);

        return [
            'version' => 1,
            'headers' => $headers,
            'rows' => $rows,
            'ratingIndex' => null,
            'ratingOptions' => [],
            'note' => $note,
        ];
    };

    $table = $bagian->jenis_bagian === 'tabel' ? $normalizeTable($bagian->isi_narasi) : null;
    $hasRating = $table && !is_null($table['ratingIndex']) && !empty($table['ratingOptions']);
    $hasPhotos = !empty($bagian->lokasi_file) || ($bagian->dokumentasi && $bagian->dokumentasi->isNotEmpty());
    $narasiText = trim((string) $bagian->isi_narasi);
    $hasNarasi = $narasiText !== '' && $narasiText !== '-';
    $labelHuruf = $huruf ?? null;
    $isSubItem = !empty($isSubItem);
    $subNomor = $nomor ?? null;
@endphp

@if($isSubItem)
<div class="rapor-content-block">
    <h3 class="mb-2 text-xs font-black text-slate-800" style="text-transform: capitalize;">
        @if($subNomor){{ $subNomor }}. @endif{{ $bagian->judul_bagian }}
    </h3>
@else
<section class="mt-8 rapor-content-block">
    <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
        @if($labelHuruf){{ $labelHuruf }}. @endif{{ $bagian->judul_bagian }}
    </h2>
@endif

    @if($bagian->jenis_bagian === 'tabel' && $table && !empty($table['headers']))
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-black text-xs">
                <thead class="font-bold">
                    <tr class="bg-white">
                        <th @if($hasRating) rowspan="2" @endif class="border border-black bg-white p-2 w-12">No.</th>
                        @foreach($table['headers'] as $column => $header)
                            @if($hasRating && $column === $table['ratingIndex'])
                                <th colspan="{{ count($table['ratingOptions']) }}" class="border border-black bg-white p-2 text-center">{{ $header }}</th>
                            @else
                                <th @if($hasRating) rowspan="2" @endif class="border border-black bg-white p-2 text-left">{{ $header }}</th>
                            @endif
                        @endforeach
                    </tr>
                    @if($hasRating)
                        <tr class="bg-white">
                            @foreach($table['ratingOptions'] as $option)
                                <th class="border border-black bg-white p-2 text-center">{{ $option }}</th>
                            @endforeach
                        </tr>
                    @endif
                </thead>
                <tbody>
                    @foreach($table['rows'] as $row)
                        <tr>
                            <td class="border border-black p-2 text-center">{{ $loop->iteration }}</td>
                            @foreach($table['headers'] as $column => $header)
                                @if($hasRating && $column === $table['ratingIndex'])
                                    @foreach($table['ratingOptions'] as $option)
                                        <td class="border border-black p-2 text-center">{{ ($row[$column] ?? '') === $option ? '✓' : '' }}</td>
                                    @endforeach
                                @else
                                    <td class="border border-black p-2">{{ $row[$column] ?? '' }}</td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(!empty($table['note']))
            <p class="mt-2 text-[10px] text-slate-700">{{ $table['note'] }}</p>
        @endif
    @elseif($bagian->jenis_bagian === 'dokumentasi' || $hasPhotos)
        <article class="border border-black p-4">
            @if($hasNarasi)
                <div class="whitespace-pre-line text-xs leading-6 text-slate-800">{{ $bagian->isi_narasi }}</div>
            @endif
            @if($hasPhotos)
                <div class="{{ $hasNarasi ? 'mt-4 border-t border-black pt-3' : '' }} flex flex-wrap justify-center gap-4">
                    @if($bagian->lokasi_file)
                        <figure class="min-w-0 text-center" style="width: 190px; max-width: 45%;">
                            <img src="{{ asset('storage/' . $bagian->lokasi_file) }}" alt="Dokumentasi {{ $bagian->judul_bagian }}" class="w-full rounded-lg object-cover object-center" style="aspect-ratio: 4 / 5;">
                            @if($bagian->caption)
                                <figcaption class="mt-1.5 text-[11px] italic leading-5 text-slate-600 text-center">{{ $bagian->caption }}</figcaption>
                            @endif
                        </figure>
                    @endif
                    @foreach($bagian->dokumentasi as $dokumentasi)
                        <figure class="min-w-0 text-center" style="width: 190px; max-width: 45%;">
                            <img src="{{ asset('storage/' . $dokumentasi->lokasi_file) }}" alt="Dokumentasi {{ $bagian->judul_bagian }}" class="w-full rounded-lg object-cover object-center" style="aspect-ratio: 4 / 5;">
                            @if($dokumentasi->caption)
                                <figcaption class="mt-1.5 text-[11px] italic leading-5 text-slate-600 text-center">{{ $dokumentasi->caption }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @endif
        </article>
    @else
        <div class="whitespace-pre-line border border-black p-4 text-xs leading-6 text-slate-800">{{ $bagian->isi_narasi ?: ' ' }}</div>
    @endif
@if($isSubItem)
</div>
@else
</section>
@endif
