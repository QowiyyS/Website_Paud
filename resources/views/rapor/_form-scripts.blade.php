<script>
(() => {
    const form = document.getElementById('rapor-form');
    const container = document.getElementById('rapor-sections-container');
    if (!form || !container) return;

    const AGAMA_LEVELS = ['Mumtaz', 'Jayyid Jiddan', 'Jayyid', 'Maqbul'];
    let agamaRowId = Math.max(
        0,
        ...[...container.querySelectorAll('input[name^="agama["]')].map(el => {
            const m = el.name.match(/^agama\[(\d+)\]/);
            return m ? Number(m[1]) : 0;
        })
    );
    let karakterRowId = Math.max(
        0,
        ...[...container.querySelectorAll('input[name^="karakter["]')].map(el => {
            const m = el.name.match(/^karakter\[(\d+)\]/);
            return m ? Number(m[1]) : 0;
        })
    );
    let tumbuhRowId = Math.max(
        0,
        ...[...container.querySelectorAll('input[name^="tumbuh_kembang["]')].map(el => {
            const m = el.name.match(/^tumbuh_kembang\[(\d+)\]/);
            return m ? Number(m[1]) : 0;
        })
    );
    let customCounter = 0;
    let tableUidCounter = 0;

    const escapeHtml = value => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

    const newSectionKey = () => {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return `new:${window.crypto.randomUUID()}`;
        }
        // RFC4122 v4 fallback
        const hex = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
            const r = (Math.random() * 16) | 0;
            const v = c === 'x' ? r : (r & 0x3) | 0x8;
            return v.toString(16);
        });
        return `new:${hex}`;
    };

    const getSections = () => [...container.querySelectorAll(':scope > [data-rapor-section][data-section-key][data-section-type]')];

    const getLingkupItems = () => {
        const list = container.querySelector('#lingkup-aspek-list');
        return list ? [...list.querySelectorAll(':scope > [data-lingkup-item][data-section-key]')] : [];
    };

    const refreshSections = () => {
        const sections = getSections();
        const lingkupItems = getLingkupItems();
        const emptyMsg = container.querySelector('#lingkup-aspek-kosong');

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', lingkupItems.length > 0);
        }

        // Penomoran sub-aspek 1., 2., 3. di dalam Lingkup Perkembangan
        lingkupItems.forEach((item, idx) => {
            const numEl = item.querySelector('[data-lingkup-number]');
            if (numEl) numEl.textContent = `${idx + 1}.`;
            const upBtn = item.querySelector('[data-move-lingkup="up"]');
            const downBtn = item.querySelector('[data-move-lingkup="down"]');
            if (upBtn) upBtn.disabled = idx === 0;
            if (downBtn) downBtn.disabled = idx === lingkupItems.length - 1;
        });

        // Penomoran huruf A., B., C. hanya untuk section utama
        sections.forEach((section, index) => {
            const letter = String.fromCharCode(65 + index);
            const heading = section.querySelector('[data-section-heading]');
            if (heading) {
                if (section.dataset.raporSection === 'custom') {
                    heading.textContent = `${letter}.`;
                } else {
                    const cleanText = heading.textContent.replace(/^[A-Z]\.\s*/, '').trim();
                    heading.textContent = `${letter}. ${cleanText}`;
                }
            }

            const upBtn = section.querySelector(':scope > div [data-move="up"]');
            const downBtn = section.querySelector(':scope > div [data-move="down"]');
            if (upBtn) upBtn.disabled = index === 0;
            if (downBtn) downBtn.disabled = index === sections.length - 1;
        });

        // Bangun daftar urutan global (termasuk sub-aspek lingkup tepat setelah section lingkup)
        const flatPayload = [];
        sections.forEach(section => {
            flatPayload.push(section);
            if (section.dataset.raporSection === 'lingkup') {
                lingkupItems.forEach(item => flatPayload.push(item));
            }
        });

        // Sinkronkan posisi & hidden input sections[] langsung ke <form>
        form.querySelectorAll('input[data-global-section]').forEach(el => el.remove());
        flatPayload.forEach((el, index) => {
            const posInput = el.querySelector('input[name^="posisi["]');
            if (posInput) posInput.value = String(index + 1);

            const pairs = [
                ['key', el.dataset.sectionKey],
                ['type', el.dataset.sectionType],
                ['input_key', el.dataset.inputKey || el.dataset.sectionKey],
                ['position', String(index + 1)],
            ];
            pairs.forEach(([field, val]) => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = `sections[${index}][${field}]`;
                hidden.value = val;
                hidden.dataset.globalSection = '1';
                form.appendChild(hidden);
            });
        });
    };

    // ==================== TABEL STANDAR (AGAMA, KARAKTER, TUMBUH) ====================
    const renumberTbody = tbody => {
        if (!tbody) return;
        [...tbody.children].forEach((tr, idx) => {
            if (tr.firstElementChild) tr.firstElementChild.textContent = String(idx + 1);
        });
    };

    const createAgamaRowHtml = (group, displayNo) => {
        const idx = ++agamaRowId;
        return `<tr>
            <td class="border border-black p-2 text-center">${displayNo}</td>
            <td class="border border-black p-2">
                <input type="hidden" name="agama[${idx}][kelompok]" value="${escapeHtml(group)}">
                <input required name="agama[${idx}][item]" value="" class="w-full rounded border border-orange-200 px-2 py-1 text-xs">
            </td>
            ${AGAMA_LEVELS.map(lvl => `<td class="border border-black p-2 text-center"><input type="radio" name="agama[${idx}][nilai]" value="${lvl}" class="h-4 w-4 accent-orange-500"></td>`).join('')}
            <td class="border border-black p-2 text-center">
                <button type="button" class="hapus-agama-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-red-700 cursor-pointer">Hapus</button>
            </td>
        </tr>`;
    };

    const createSimpleTableRowHtml = (type, displayNo) => {
        const isKarakter = type === 'karakter';
        const idx = isKarakter ? ++karakterRowId : ++tumbuhRowId;
        const name = isKarakter ? 'karakter' : 'tumbuh_kembang';
        const values = isKarakter ? ['MM', 'C', 'M'] : ['Baik', 'Cukup', 'Kurang'];
        return `<tr>
            <td class="border border-black p-2 text-center">${displayNo}</td>
            <td class="border border-black p-2">
                <input name="${name}[${idx}][item]" value="" required class="w-full rounded border border-orange-200 p-2 text-xs">
            </td>
            ${values.map(v => `<td class="border border-black p-2 text-center"><input type="radio" name="${name}[${idx}][nilai]" value="${v}" class="h-4 w-4 accent-orange-500"></td>`).join('')}
            <td class="border border-black p-2 text-center">
                <button type="button" class="hapus-table-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-red-700 cursor-pointer">Hapus</button>
            </td>
        </tr>`;
    };

    // ==================== BUILDER TABEL CUSTOM (CREATE & EDIT) ====================
    const parseTableData = rawValue => {
        const text = String(rawValue || '').trim();
        if (!text || text === '-') return null;

        try {
            const parsed = JSON.parse(text);
            if (parsed && parsed.version === 1 && Array.isArray(parsed.headers)) {
                return {
                    headers: parsed.headers.map(h => String(h ?? '')),
                    rows: Array.isArray(parsed.rows) ? parsed.rows.map(r => Array.isArray(r) ? r.map(c => String(c ?? '')) : []) : [],
                    ratingIndex: Number.isInteger(parsed.ratingIndex) ? parsed.ratingIndex : null,
                    ratingOptions: Array.isArray(parsed.ratingOptions) ? parsed.ratingOptions.map(o => String(o ?? '')) : [],
                    note: String(parsed.note ?? ''),
                };
            }
        } catch (_) {}

        // Fallback untuk format lama berpemisah pipa (|)
        const lines = text.split(/\r?\n/).map(l => l.trim()).filter(Boolean);
        if (!lines.length) return null;

        const rawHeaders = lines.shift().split('|').map(s => s.trim());
        let note = '';
        const rawRows = [];
        lines.forEach(line => {
            if (line.startsWith('Catatan:')) {
                note = line.replace(/^Catatan:\s*/, '').trim();
            } else {
                rawRows.push(line.split('|').map(s => s.trim()));
            }
        });

        // Bersihkan kolom "No." di awal dan "Aksi" di akhir jika terbawa dari format lama
        let startIdx = 0;
        let endIdx = rawHeaders.length;
        if (rawHeaders[0] && /^no\.?$/i.test(rawHeaders[0])) startIdx = 1;
        if (rawHeaders[endIdx - 1] && /^aksi$/i.test(rawHeaders[endIdx - 1])) endIdx -= 1;

        const cleanHeaders = rawHeaders.slice(startIdx, endIdx).filter((_, i, arr) => i < arr.length);
        const cleanRows = rawRows.map(r => {
            const sliced = r.slice(startIdx, endIdx);
            while (sliced.length < cleanHeaders.length) sliced.push('');
            return sliced;
        });

        if (!cleanHeaders.length) return null;
        return {
            headers: cleanHeaders,
            rows: cleanRows,
            ratingIndex: null,
            ratingOptions: [],
            note,
        };
    };

    const getOrCreateTableState = box => {
        if (box._tableState) return box._tableState;
        const uid = ++tableUidCounter;
        const output = box.querySelector('[data-table-value]');
        const parsed = parseTableData(output?.value);

        if (parsed && parsed.headers.length > 0) {
            box._tableState = {
                uid,
                headers: parsed.headers,
                rows: parsed.rows.length ? parsed.rows : [Array(parsed.headers.length).fill('')],
                ratingIndex: parsed.ratingIndex,
                ratingOptions: parsed.ratingOptions.length ? parsed.ratingOptions : ['Baik', 'Cukup', 'Kurang'],
                note: parsed.note || '',
            };
        } else {
            const rowsCount = Math.max(1, Number(box.querySelector('[data-table-rows]')?.value) || 3);
            const colsCount = Math.max(1, Number(box.querySelector('[data-table-cols]')?.value) || 2);
            box._tableState = {
                uid,
                headers: Array.from({ length: colsCount }, (_, c) => c === colsCount - 1 && colsCount > 1 ? 'Penilaian' : `Kolom ${c + 1}`),
                rows: Array.from({ length: rowsCount }, () => Array(colsCount).fill('')),
                ratingIndex: colsCount > 1 ? colsCount - 1 : null,
                ratingOptions: ['Baik', 'Cukup', 'Kurang'],
                note: '',
            };
        }
        return box._tableState;
    };

    const syncTableOutput = box => {
        const state = box._tableState;
        const output = box.querySelector('[data-table-value]');
        if (!state || !output) return;
        output.value = JSON.stringify({
            version: 1,
            headers: state.headers,
            rows: state.rows,
            ratingIndex: state.ratingIndex,
            ratingOptions: state.ratingIndex !== null ? state.ratingOptions : [],
            note: state.note.trim(),
        });
    };

    const renderTableBuilder = box => {
        const state = getOrCreateTableState(box);
        const settingsEl = box.querySelector('[data-table-settings]');
        const gridEl = box.querySelector('[data-table-grid]');
        const noteEl = box.querySelector('[data-table-note]');
        const addRowBtn = box.querySelector('[data-custom-add-row]');
        const rowsInput = box.querySelector('[data-table-rows]');
        const colsInput = box.querySelector('[data-table-cols]');

        if (rowsInput) rowsInput.value = String(state.rows.length);
        if (colsInput) colsInput.value = String(state.headers.length);
        if (addRowBtn) addRowBtn.classList.remove('hidden');
        if (noteEl) {
            noteEl.classList.remove('hidden');
            noteEl.value = state.note;
        }

        // Render pengaturan tipe kolom (Teks vs Penilaian/Checklist)
        settingsEl.innerHTML = state.headers.map((header, colIdx) => {
            const isRating = state.ratingIndex === colIdx;
            return `<div class="rounded-xl border border-orange-200 bg-orange-50/50 p-2.5">
                <label class="block text-[11px] font-black text-slate-700">Kolom ${colIdx + 1}
                    <select data-column-type="${colIdx}" class="mt-1 w-full rounded-lg border border-orange-200 bg-white p-1.5 text-xs font-semibold">
                        <option value="text" ${!isRating ? 'selected' : ''}>Teks</option>
                        <option value="rating" ${isRating ? 'selected' : ''}>Penilaian / Checklist</option>
                    </select>
                </label>
                <div class="${isRating ? '' : 'hidden'} mt-1.5">
                    <label class="block text-[10px] font-bold text-slate-500">Pilihan nilai (pisahkan koma):</label>
                    <input data-rating-options-input value="${escapeHtml(state.ratingOptions.join(', '))}" placeholder="Contoh: Baik, Cukup, Kurang" class="mt-0.5 w-full rounded-lg border border-orange-200 bg-white p-1.5 text-xs">
                </div>
            </div>`;
        }).join('');

        // Render tabel interaktif
        const hasRating = state.ratingIndex !== null && state.ratingOptions.length > 0;
        const rowspanAttr = hasRating ? 'rowspan="2"' : '';

        let thead = `<tr>
            <th ${rowspanAttr} class="border border-black bg-white p-2 w-12">No.</th>`;

        state.headers.forEach((header, colIdx) => {
            if (hasRating && colIdx === state.ratingIndex) {
                thead += `<th colspan="${state.ratingOptions.length}" class="border border-black bg-white p-2">
                    <input data-col-header="${colIdx}" value="${escapeHtml(header)}" class="w-full rounded border border-orange-200 p-1 text-center text-xs font-bold">
                </th>`;
            } else {
                thead += `<th ${rowspanAttr} class="border border-black bg-white p-2">
                    <input data-col-header="${colIdx}" value="${escapeHtml(header)}" class="w-full min-w-[120px] rounded border border-orange-200 p-1 text-xs font-bold">
                </th>`;
            }
        });
        thead += `<th ${rowspanAttr} class="border border-black bg-white p-2 w-20">Aksi</th></tr>`;

        if (hasRating) {
            thead += `<tr>${state.ratingOptions.map((opt, optIdx) => `
                <th class="border border-black bg-white p-1.5">
                    <div class="flex items-center justify-center gap-1">
                        <input data-rating-label="${optIdx}" value="${escapeHtml(opt)}" class="w-full min-w-[60px] rounded border border-orange-200 p-1 text-center text-xs font-bold">
                        ${optIdx === state.ratingOptions.length - 1 ? '<button type="button" data-rating-add title="Tambah pilihan" class="rounded bg-orange-500 px-1.5 py-0.5 text-xs font-bold text-white hover:bg-orange-600 cursor-pointer">+</button>' : ''}
                        ${state.ratingOptions.length > 1 ? `<button type="button" data-rating-remove="${optIdx}" title="Hapus pilihan" class="rounded bg-red-600 px-1.5 py-0.5 text-xs font-bold text-white hover:bg-red-700 cursor-pointer">−</button>` : ''}
                    </div>
                </th>`).join('')}</tr>`;
        }

        const tbody = state.rows.map((row, rowIdx) => {
            let cells = `<td class="border border-black p-2 text-center">${rowIdx + 1}</td>`;
            state.headers.forEach((_, colIdx) => {
                const cellVal = row[colIdx] ?? '';
                if (hasRating && colIdx === state.ratingIndex) {
                    const radioName = `table_rating_${state.uid}_r_${rowIdx}`;
                    cells += state.ratingOptions.map(opt => `
                        <td class="border border-black p-2 text-center">
                            <input type="radio" name="${radioName}" data-cell-radio="${rowIdx}:${colIdx}" value="${escapeHtml(opt)}" ${cellVal === opt ? 'checked' : ''} class="h-4 w-4 accent-orange-500">
                        </td>`).join('');
                } else {
                    cells += `<td class="border border-black p-1.5">
                        <input data-cell-text="${rowIdx}:${colIdx}" value="${escapeHtml(cellVal)}" placeholder="Isi baris" class="w-full min-w-[120px] rounded border border-orange-200 p-1.5 text-xs">
                    </td>`;
                }
            });
            cells += `<td class="border border-black p-1.5 text-center">
                <button type="button" data-custom-delete-row="${rowIdx}" class="rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-red-700 cursor-pointer">Hapus</button>
            </td>`;
            return `<tr>${cells}</tr>`;
        }).join('');

        gridEl.innerHTML = `<table class="w-full border-collapse border border-black text-xs"><thead>${thead}</thead><tbody>${tbody}</tbody></table>`;
        box.dataset.tableInitialized = '1';
        syncTableOutput(box);
    };

    const bindTableEvents = box => {
        if (box.dataset.tableBound === '1') return;
        box.dataset.tableBound = '1';

        box.addEventListener('click', e => {
            const buildBtn = e.target.closest('[data-build-table]');
            if (buildBtn) {
                const rowsCount = Math.min(20, Math.max(1, Number(box.querySelector('[data-table-rows]')?.value) || 3));
                const colsCount = Math.min(10, Math.max(1, Number(box.querySelector('[data-table-cols]')?.value) || 2));
                const prev = box._tableState;
                const uid = prev ? prev.uid : ++tableUidCounter;

                const headers = Array.from({ length: colsCount }, (_, c) => prev?.headers?.[c] || (c === colsCount - 1 && colsCount > 1 ? 'Penilaian' : `Kolom ${c + 1}`));
                const rows = Array.from({ length: rowsCount }, (_, r) =>
                    Array.from({ length: colsCount }, (_, c) => prev?.rows?.[r]?.[c] || '')
                );
                let ratingIndex = prev ? prev.ratingIndex : (colsCount > 1 ? colsCount - 1 : null);
                if (ratingIndex !== null && ratingIndex >= colsCount) ratingIndex = null;

                box._tableState = {
                    uid,
                    headers,
                    rows,
                    ratingIndex,
                    ratingOptions: prev?.ratingOptions?.length ? prev.ratingOptions : ['Baik', 'Cukup', 'Kurang'],
                    note: prev?.note || '',
                };
                renderTableBuilder(box);
                return;
            }

            const addRowBtn = e.target.closest('[data-custom-add-row]');
            if (addRowBtn) {
                const state = getOrCreateTableState(box);
                state.rows.push(Array(state.headers.length).fill(''));
                renderTableBuilder(box);
                return;
            }

            const delRowBtn = e.target.closest('[data-custom-delete-row]');
            if (delRowBtn) {
                const state = getOrCreateTableState(box);
                const idx = Number(delRowBtn.dataset.customDeleteRow);
                if (state.rows.length > 1) {
                    state.rows.splice(idx, 1);
                } else {
                    state.rows[0] = Array(state.headers.length).fill('');
                }
                renderTableBuilder(box);
                return;
            }

            if (e.target.closest('[data-rating-add]')) {
                const state = getOrCreateTableState(box);
                state.ratingOptions.push('Nilai Baru');
                renderTableBuilder(box);
                return;
            }

            const remOptBtn = e.target.closest('[data-rating-remove]');
            if (remOptBtn) {
                const state = getOrCreateTableState(box);
                const optIdx = Number(remOptBtn.dataset.ratingRemove);
                if (state.ratingOptions.length > 1) {
                    const removed = state.ratingOptions[optIdx];
                    state.ratingOptions.splice(optIdx, 1);
                    if (state.ratingIndex !== null) {
                        state.rows.forEach(row => {
                            if (row[state.ratingIndex] === removed) row[state.ratingIndex] = '';
                        });
                    }
                    renderTableBuilder(box);
                }
            }
        });

        box.addEventListener('change', e => {
            const colTypeSelect = e.target.closest('[data-column-type]');
            if (colTypeSelect) {
                const state = getOrCreateTableState(box);
                const colIdx = Number(colTypeSelect.dataset.columnType);
                if (colTypeSelect.value === 'rating') {
                    state.ratingIndex = colIdx;
                    if (!state.ratingOptions.length) state.ratingOptions = ['Baik', 'Cukup', 'Kurang'];
                } else if (state.ratingIndex === colIdx) {
                    state.ratingIndex = null;
                }
                renderTableBuilder(box);
                return;
            }

            const optInput = e.target.closest('[data-rating-options-input]');
            if (optInput) {
                const state = getOrCreateTableState(box);
                const parsed = optInput.value.split(',').map(s => s.trim()).filter(Boolean);
                state.ratingOptions = parsed.length ? parsed : ['Baik', 'Cukup', 'Kurang'];
                renderTableBuilder(box);
                return;
            }

            const radio = e.target.closest('[data-cell-radio]');
            if (radio) {
                const state = getOrCreateTableState(box);
                const [r, c] = radio.dataset.cellRadio.split(':').map(Number);
                if (state.rows[r]) state.rows[r][c] = radio.value;
                syncTableOutput(box);
            }
        });

        box.addEventListener('input', e => {
            const state = box._tableState;
            if (!state) return;

            const headerInput = e.target.closest('[data-col-header]');
            if (headerInput) {
                state.headers[Number(headerInput.dataset.colHeader)] = headerInput.value;
                syncTableOutput(box);
                return;
            }

            const labelInput = e.target.closest('[data-rating-label]');
            if (labelInput) {
                const optIdx = Number(labelInput.dataset.ratingLabel);
                const oldVal = state.ratingOptions[optIdx];
                const newVal = labelInput.value;
                state.ratingOptions[optIdx] = newVal;
                if (state.ratingIndex !== null) {
                    state.rows.forEach((row, rIdx) => {
                        if (row[state.ratingIndex] === oldVal) row[state.ratingIndex] = newVal;
                        const radios = box.querySelectorAll(`input[name="table_rating_${state.uid}_r_${rIdx}"]`);
                        if (radios[optIdx]) radios[optIdx].value = newVal;
                    });
                }
                const optInput = box.querySelector('[data-rating-options-input]');
                if (optInput) optInput.value = state.ratingOptions.join(', ');
                syncTableOutput(box);
                return;
            }

            const cellInput = e.target.closest('[data-cell-text]');
            if (cellInput) {
                const [r, c] = cellInput.dataset.cellText.split(':').map(Number);
                if (state.rows[r]) state.rows[r][c] = cellInput.value;
                syncTableOutput(box);
                return;
            }

            if (e.target.matches('[data-table-note]')) {
                state.note = e.target.value;
                syncTableOutput(box);
            }
        });
    };

    // ==================== TAMBAH POIN PENILAIAN CUSTOM / SUB-ASPEK LINGKUP ====================
    const createCustomCardElement = (isLingkupItem = false) => {
        const idx = `n${++customCounter}`;
        const sectionKey = newSectionKey();
        const wrapper = document.createElement('div');
        const attrs = isLingkupItem
            ? `data-lingkup-item="1" data-section-key="${sectionKey}" data-section-type="lingkup_item" data-input-key="${idx}" class="rounded-2xl border border-orange-200/80 bg-orange-50/20 p-4"`
            : `data-rapor-section="custom" data-section-key="${sectionKey}" data-section-type="tambahan" data-input-key="${idx}" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80"`;
        const badgeHtml = isLingkupItem
            ? `<span data-lingkup-number class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-orange-100 px-2 text-xs font-black text-orange-800">1.</span>`
            : `<h2 data-section-heading class="flex h-8 items-center text-base sm:text-lg font-black text-blue-950"></h2>`;
        const removeAttr = isLingkupItem ? 'data-remove-lingkup-item' : 'data-remove-custom';
        const moveUpAttr = isLingkupItem ? 'data-move-lingkup="up"' : 'data-move="up"';
        const moveDownAttr = isLingkupItem ? 'data-move-lingkup="down"' : 'data-move="down"';
        const judulPlaceholder = isLingkupItem ? 'Judul aspek perkembangan' : 'Judul poin penilaian';
        const narasiPlaceholder = isLingkupItem ? 'Uraian perkembangan anak pada aspek ini...' : 'Uraian poin penilaian';

        wrapper.innerHTML = `<article ${attrs}>
            <input type="hidden" name="posisi[${idx}]" value="">
            <div class="flex flex-wrap items-center gap-2">
                ${badgeHtml}
                <input required name="judul[${idx}]" placeholder="${judulPlaceholder}" class="h-9 min-w-[180px] flex-1 rounded-xl border border-orange-200 bg-white px-3 text-xs sm:text-sm font-bold text-blue-950">
                <select name="tipe[${idx}]" data-custom-type class="h-9 rounded-xl border border-orange-200 bg-white px-3 text-xs font-bold">
                    <option value="narasi">Uraian saja</option>
                    <option value="dokumentasi">Uraian + Dokumentasi</option>
                    <option value="tabel">Tabel Penilaian</option>
                </select>
                <button type="button" ${removeAttr} class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus</button>
                <span data-section-arrows class="inline-flex items-center gap-1">
                    <button type="button" ${moveUpAttr} aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                    <button type="button" ${moveDownAttr} aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                </span>
            </div>
            <textarea required name="narasi[${idx}]" rows="4" placeholder="${narasiPlaceholder}" class="mt-3 w-full rounded-xl border border-orange-200 bg-white p-3 text-xs sm:text-sm" data-custom-narrative></textarea>
            <div data-custom-extra class="mt-3 hidden">
                <div data-photo-box class="rounded-xl border border-orange-200 bg-orange-50/50 p-3.5">
                    <p class="text-xs font-bold text-orange-800">Dokumentasi foto (Rasio 4:5 Portrait)</p>
                    <p class="mt-0.5 text-[11px] text-slate-600">Maksimal 10 MB per foto. Klik <strong>Atur Crop 4:5</strong> untuk memilih bagian foto yang ditampilkan.</p>
                    <div data-photo-list class="mt-3 space-y-2">
                        <div data-photo-row class="flex flex-wrap min-h-9 items-center gap-2 rounded-xl">
                            <input type="file" name="foto[${idx}][]" accept="image/jpeg,image/png,image/webp" data-photo-input class="h-9 min-w-[160px] flex-1 rounded-xl border border-orange-200 bg-white px-2 py-1.5 text-xs">
                            <button type="button" data-photo-add class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-500 text-base font-black text-white hover:bg-orange-600 cursor-pointer">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <div data-custom-table class="mt-3 hidden">
                <div class="flex flex-wrap items-end gap-2">
                    <label class="text-xs font-bold text-slate-700">Baris
                        <input type="number" min="1" max="20" value="3" data-table-rows class="mt-1 block w-20 rounded-lg border border-orange-200 bg-white p-1.5 text-xs">
                    </label>
                    <label class="text-xs font-bold text-slate-700">Kolom
                        <input type="number" min="1" max="10" value="2" data-table-cols class="mt-1 block w-20 rounded-lg border border-orange-200 bg-white p-1.5 text-xs">
                    </label>
                    <button type="button" data-build-table class="inline-flex h-8 items-center rounded-lg bg-orange-500 px-3 text-xs font-bold text-white hover:bg-orange-600 cursor-pointer">Buat / Atur Ulang Tabel</button>
                    <button type="button" data-custom-add-row class="hidden inline-flex h-8 items-center rounded-lg border border-orange-300 bg-orange-50 px-3 text-xs font-bold text-orange-700 hover:bg-orange-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div data-table-settings class="mt-3 grid gap-2 sm:grid-cols-2"></div>
                <div data-table-grid class="mt-3 overflow-x-auto"></div>
                <textarea data-table-note rows="2" placeholder="Keterangan tabel (opsional, misal: Baik · Cukup · Kurang)" class="mt-3 hidden w-full rounded-xl border border-orange-200 bg-white p-2.5 text-xs"></textarea>
                <textarea name="tabel[${idx}]" data-table-value class="hidden"></textarea>
            </div>
        </article>`;
        return wrapper.firstElementChild;
    };

    const toggleCustomModel = card => {
        const select = card.querySelector('[data-custom-type]');
        if (!select) return;
        const val = select.value;
        const narrative = card.querySelector('[data-custom-narrative]');
        const extra = card.querySelector('[data-custom-extra]');
        const tableBox = card.querySelector('[data-custom-table]');

        if (narrative) {
            narrative.classList.toggle('hidden', val === 'tabel');
            narrative.required = val !== 'tabel';
        }
        if (extra) extra.classList.toggle('hidden', val !== 'dokumentasi');
        if (tableBox) {
            tableBox.classList.toggle('hidden', val !== 'tabel');
            if (val === 'tabel') {
                bindTableEvents(tableBox);
                if (tableBox.dataset.tableInitialized !== '1') {
                    renderTableBuilder(tableBox);
                }
            }
        }
    };

    // ==================== FOTO MULTI-UPLOAD & CROPPER 4:5 ====================
    const cropModal = document.getElementById('photo-cropper-modal');
    const cropViewport = document.getElementById('cropper-viewport');
    const cropImg = document.getElementById('cropper-image');
    const cropZoom = document.getElementById('cropper-zoom');
    const cropZoomLabel = document.getElementById('cropper-zoom-label');

    let cropState = null;

    const clampCrop = () => {
        if (!cropState) return;
        const { vw, vh, nw, nh, baseScale, zoom } = cropState;
        const scale = baseScale * zoom;
        const imgW = nw * scale;
        const imgH = nh * scale;
        const minX = Math.min(0, vw - imgW);
        const minY = Math.min(0, vh - imgH);
        cropState.offsetX = Math.max(minX, Math.min(0, cropState.offsetX));
        cropState.offsetY = Math.max(minY, Math.min(0, cropState.offsetY));
    };

    const renderCropTransform = () => {
        if (!cropState || !cropImg) return;
        clampCrop();
        const scale = cropState.baseScale * cropState.zoom;
        cropImg.style.width = `${cropState.nw * scale}px`;
        cropImg.style.height = `${cropState.nh * scale}px`;
        cropImg.style.transform = `translate3d(${cropState.offsetX}px, ${cropState.offsetY}px, 0)`;
        if (cropZoom) cropZoom.value = String(cropState.zoom);
        if (cropZoomLabel) cropZoomLabel.textContent = `${Math.round(cropState.zoom * 100)}%`;
    };

    const resetCropPosition = () => {
        if (!cropState) return;
        cropState.zoom = 1;
        const scale = cropState.baseScale;
        cropState.offsetX = (cropState.vw - cropState.nw * scale) / 2;
        cropState.offsetY = (cropState.vh - cropState.nh * scale) / 2;
        renderCropTransform();
    };

    const closeCropModal = () => {
        if (!cropModal) return;
        cropModal.classList.add('hidden');
        cropModal.classList.remove('flex');
        if (cropState?.tempUrl) {
            URL.revokeObjectURL(cropState.tempUrl);
        }
        cropState = null;
    };

    const openCropModal = ({ src, tempUrl = null, fileName = 'foto.jpg', onApply }) => {
        if (!cropModal || !cropViewport || !cropImg) return;
        cropModal.classList.remove('hidden');
        cropModal.classList.add('flex');

        const initImage = () => {
            const rect = cropViewport.getBoundingClientRect();
            const vw = rect.width || 280;
            const vh = rect.height || 350;
            const nw = cropImg.naturalWidth || 1;
            const nh = cropImg.naturalHeight || 1;
            const baseScale = Math.max(vw / nw, vh / nh);
            cropState = {
                vw,
                vh,
                nw,
                nh,
                baseScale,
                zoom: 1,
                offsetX: (vw - nw * baseScale) / 2,
                offsetY: (vh - nh * baseScale) / 2,
                dragging: false,
                startX: 0,
                startY: 0,
                startOffsetX: 0,
                startOffsetY: 0,
                tempUrl,
                fileName,
                onApply,
            };
            renderCropTransform();
        };

        cropImg.onload = initImage;
        cropImg.removeAttribute('src');
        cropImg.src = src;
        if (cropImg.complete && cropImg.naturalWidth > 0) {
            initImage();
        }
    };

    if (cropViewport) {
        cropViewport.addEventListener('pointerdown', e => {
            if (!cropState) return;
            cropState.dragging = true;
            cropState.startX = e.clientX;
            cropState.startY = e.clientY;
            cropState.startOffsetX = cropState.offsetX;
            cropState.startOffsetY = cropState.offsetY;
            cropViewport.setPointerCapture?.(e.pointerId);
        });
        cropViewport.addEventListener('pointermove', e => {
            if (!cropState || !cropState.dragging) return;
            cropState.offsetX = cropState.startOffsetX + (e.clientX - cropState.startX);
            cropState.offsetY = cropState.startOffsetY + (e.clientY - cropState.startY);
            renderCropTransform();
        });
        const stopDrag = () => {
            if (cropState) cropState.dragging = false;
        };
        cropViewport.addEventListener('pointerup', stopDrag);
        cropViewport.addEventListener('pointercancel', stopDrag);
    }

    if (cropZoom) {
        cropZoom.addEventListener('input', () => {
            if (!cropState) return;
            const prevScale = cropState.baseScale * cropState.zoom;
            const newZoom = Number(cropZoom.value) || 1;
            const newScale = cropState.baseScale * newZoom;
            // Jaga titik tengah viewport tetap stabil saat zoom
            const centerX = (cropState.vw / 2 - cropState.offsetX) / prevScale;
            const centerY = (cropState.vh / 2 - cropState.offsetY) / prevScale;
            cropState.zoom = newZoom;
            cropState.offsetX = cropState.vw / 2 - centerX * newScale;
            cropState.offsetY = cropState.vh / 2 - centerY * newScale;
            renderCropTransform();
        });
    }

    if (cropModal) {
        cropModal.addEventListener('click', e => {
            if (e.target === cropModal || e.target.closest('[data-crop-close]')) {
                closeCropModal();
                return;
            }
            if (e.target.closest('[data-crop-reset]')) {
                resetCropPosition();
                return;
            }
            if (e.target.closest('[data-crop-apply]') && cropState) {
                const { vw, vh, baseScale, zoom, offsetX, offsetY, fileName, onApply } = cropState;
                const scale = baseScale * zoom;
                const sx = Math.max(0, -offsetX / scale);
                const sy = Math.max(0, -offsetY / scale);
                const sw = vw / scale;
                const sh = vh / scale;

                const canvas = document.createElement('canvas');
                canvas.width = 800;
                canvas.height = 1000;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(cropImg, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);

                const cleanBase = String(fileName || 'foto').replace(/\.[^.]+$/, '');
                canvas.toBlob(blob => {
                    if (!blob) return;
                    const croppedFile = new File([blob], `${cleanBase}_4x5.jpg`, { type: 'image/jpeg' });
                    onApply(croppedFile);
                    closeCropModal();
                }, 'image/jpeg', 0.92);
            }
        });
    }

    const refreshPhotoRows = box => {
        const rows = [...box.querySelectorAll('[data-photo-row]')];
        rows.forEach((row, index) => {
            const input = row.querySelector('[data-photo-input]');
            const addBtn = row.querySelector('[data-photo-add]');
            const oldCaption = row.querySelector('[data-photo-caption]')?.value || '';
            const match = input.name.match(/foto\[([^\]]+)\]/);
            row.querySelector('[data-photo-caption]')?.remove();
            row.querySelector('[data-photo-preview-wrap]')?.remove();

            if (input.files && input.files.length && match) {
                const file = input.files[0];
                if (!row._previewUrl) {
                    row._previewUrl = URL.createObjectURL(file);
                }

                const previewWrap = document.createElement('div');
                previewWrap.dataset.photoPreviewWrap = '1';
                previewWrap.className = 'flex items-center gap-2 shrink-0';
                previewWrap.innerHTML = `<img src="${row._previewUrl}" alt="Preview 4:5" class="rounded-lg object-cover border border-orange-300 bg-white" style="width: 44px; height: 55px; aspect-ratio: 4 / 5;">
                    <button type="button" data-crop-new class="inline-flex h-8 items-center rounded-lg bg-blue-600 px-2.5 text-[11px] font-bold text-white hover:bg-blue-700 cursor-pointer">Atur Crop 4:5</button>`;
                row.insertBefore(previewWrap, addBtn);

                const captionField = document.createElement('input');
                captionField.name = `caption_foto[${match[1]}][${index}]`;
                captionField.placeholder = 'Caption foto (opsional)';
                captionField.dataset.photoCaption = '1';
                captionField.value = oldCaption;
                captionField.className = 'h-9 min-w-[140px] flex-1 rounded-xl border border-orange-200 bg-white px-3 text-xs';
                row.insertBefore(captionField, addBtn);
            }
            addBtn.classList.toggle('hidden', index !== rows.length - 1);
        });
    };

    // ==================== EVENT DELEGATION ====================
    form.addEventListener('click', e => {
        // Geser atas / bawah
        const moveBtn = e.target.closest('[data-move]');
        if (moveBtn) {
            e.preventDefault();
            const section = moveBtn.closest('[data-rapor-section]');
            const sections = getSections();
            const index = sections.indexOf(section);
            const target = sections[moveBtn.dataset.move === 'up' ? index - 1 : index + 1];
            if (section && target) {
                container.insertBefore(section, moveBtn.dataset.move === 'up' ? target : target.nextSibling);
                refreshSections();
                section.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
            return;
        }

        // Geser sub-aspek di dalam Lingkup Perkembangan
        const moveLingkupBtn = e.target.closest('[data-move-lingkup]');
        if (moveLingkupBtn) {
            e.preventDefault();
            const list = container.querySelector('#lingkup-aspek-list');
            const item = moveLingkupBtn.closest('[data-lingkup-item]');
            const items = getLingkupItems();
            const index = items.indexOf(item);
            const target = items[moveLingkupBtn.dataset.moveLingkup === 'up' ? index - 1 : index + 1];
            if (list && item && target) {
                list.insertBefore(item, moveLingkupBtn.dataset.moveLingkup === 'up' ? target : target.nextSibling);
                refreshSections();
                item.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
            return;
        }

        // Hapus sub-aspek di dalam Lingkup Perkembangan
        if (e.target.closest('[data-remove-lingkup-item]')) {
            e.preventDefault();
            e.target.closest('[data-lingkup-item]')?.remove();
            refreshSections();
            return;
        }

        // Hapus bagian standar atau custom utama
        if (e.target.closest('[data-remove-section]') || e.target.closest('[data-remove-custom]')) {
            e.preventDefault();
            const section = e.target.closest('[data-rapor-section]');
            if (section) {
                section.remove();
                refreshSections();
            }
            return;
        }

        // Tambah aspek sebagai sub-poin 1, 2, 3 di dalam Lingkup Perkembangan
        if (e.target.closest('[data-add-lingkup-item]')) {
            e.preventDefault();
            const list = container.querySelector('#lingkup-aspek-list');
            if (list) {
                const card = createCustomCardElement(true);
                list.appendChild(card);
                refreshSections();
                card.querySelector('input[name^="judul["]')?.focus();
            }
            return;
        }

        // Tambah Poin Penilaian baru sebagai bagian utama (B., C., dst)
        if (e.target.closest('[data-add-custom]')) {
            e.preventDefault();
            const card = createCustomCardElement(false);
            container.appendChild(card);
            refreshSections();
            card.querySelector('input[name^="judul["]')?.focus();
            return;
        }

        // Tambah baris Agama
        const addAgamaBtn = e.target.closest('[data-agama-add]');
        if (addAgamaBtn) {
            e.preventDefault();
            const table = document.getElementById(addAgamaBtn.dataset.agamaAdd);
            const groupEl = addAgamaBtn.closest('[data-agama-group]');
            const tbody = table?.querySelector('tbody');
            if (tbody && groupEl) {
                tbody.insertAdjacentHTML('beforeend', createAgamaRowHtml(groupEl.dataset.agamaGroup, tbody.children.length + 1));
            }
            return;
        }

        // Hapus baris Agama
        if (e.target.closest('.hapus-agama-row')) {
            e.preventDefault();
            const tr = e.target.closest('tr');
            const tbody = tr?.closest('tbody');
            if (tr) tr.remove();
            renumberTbody(tbody);
            return;
        }

        // Tambah baris Karakter / Tumbuh Kembang
        const addSimpleBtn = e.target.closest('[data-table-add]');
        if (addSimpleBtn) {
            e.preventDefault();
            const type = addSimpleBtn.dataset.tableAdd;
            const tbody = document.getElementById(type === 'karakter' ? 'karakter-rows' : 'tumbuh-rows');
            if (tbody) {
                tbody.insertAdjacentHTML('beforeend', createSimpleTableRowHtml(type, tbody.children.length + 1));
            }
            return;
        }

        // Hapus baris Karakter / Tumbuh Kembang
        if (e.target.closest('.hapus-table-row')) {
            e.preventDefault();
            const tr = e.target.closest('tr');
            const tbody = tr?.closest('tbody');
            if (tr) tr.remove();
            renumberTbody(tbody);
            return;
        }

        // Atur crop 4:5 pada foto baru yang baru dipilih
        const cropNewBtn = e.target.closest('[data-crop-new]');
        if (cropNewBtn) {
            e.preventDefault();
            const row = cropNewBtn.closest('[data-photo-row]');
            const input = row?.querySelector('[data-photo-input]');
            const sourceFile = row?._originalPhotoFile || input?.files?.[0];
            if (!row || !input || !sourceFile) return;

            const tempUrl = URL.createObjectURL(sourceFile);
            openCropModal({
                src: tempUrl,
                tempUrl,
                fileName: sourceFile.name,
                onApply: croppedFile => {
                    const dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    input.files = dt.files;
                    if (row._previewUrl) URL.revokeObjectURL(row._previewUrl);
                    row._previewUrl = URL.createObjectURL(croppedFile);
                    refreshPhotoRows(row.closest('[data-photo-box]'));
                },
            });
            return;
        }

        // Atur crop 4:5 pada foto lama di mode edit
        const cropExistingBtn = e.target.closest('[data-crop-existing]');
        if (cropExistingBtn) {
            e.preventDefault();
            const card = cropExistingBtn.closest('[data-existing-photo-card]');
            const img = card?.querySelector('[data-existing-photo-img]');
            const hiddenInput = card?.querySelector('[data-existing-crop-input]');
            if (!card || !img || !hiddenInput) return;

            const originalSrc = img.dataset.originalSrc || img.src;
            openCropModal({
                src: originalSrc,
                fileName: 'dokumentasi_rapor.jpg',
                onApply: croppedFile => {
                    const dt = new DataTransfer();
                    dt.items.add(croppedFile);
                    hiddenInput.files = dt.files;
                    if (card._previewUrl) URL.revokeObjectURL(card._previewUrl);
                    card._previewUrl = URL.createObjectURL(croppedFile);
                    img.src = card._previewUrl;
                },
            });
            return;
        }

        // Tambah slot upload foto
        const addPhotoBtn = e.target.closest('[data-photo-add]');
        if (addPhotoBtn) {
            e.preventDefault();
            const box = addPhotoBtn.closest('[data-photo-box]');
            const list = box?.querySelector('[data-photo-list]');
            const first = list?.querySelector('[data-photo-row]');
            if (list && first) {
                const clone = first.cloneNode(true);
                const fileInput = clone.querySelector('[data-photo-input]');
                if (fileInput) fileInput.value = '';
                clone.querySelector('[data-photo-caption]')?.remove();
                clone.querySelector('[data-photo-preview-wrap]')?.remove();
                delete clone._originalPhotoFile;
                delete clone._previewUrl;
                list.appendChild(clone);
                refreshPhotoRows(box);
            }
        }
    });

    form.addEventListener('change', e => {
        const typeSelect = e.target.closest('[data-custom-type]');
        if (typeSelect) {
            toggleCustomModel(typeSelect.closest('[data-lingkup-item], [data-rapor-section]'));
            return;
        }

        const photoInput = e.target.closest('[data-photo-input]');
        if (photoInput) {
            const row = photoInput.closest('[data-photo-row]');
            if (row) {
                if (row._previewUrl) {
                    URL.revokeObjectURL(row._previewUrl);
                    delete row._previewUrl;
                }
                if (photoInput.files && photoInput.files[0]) {
                    row._originalPhotoFile = photoInput.files[0];
                    row._previewUrl = URL.createObjectURL(photoInput.files[0]);
                } else {
                    delete row._originalPhotoFile;
                }
            }
            refreshPhotoRows(photoInput.closest('[data-photo-box]'));
        }
    });

    // Pastikan semua data tersinkron dan cegah double-submit
    let isSubmitting = false;
    form.addEventListener('submit', e => {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }
        isSubmitting = true;

        container.querySelectorAll('[data-custom-table]').forEach(box => {
            if (box._tableState) syncTableOutput(box);
        });
        refreshSections();

        // Simpan nilai aksi dari tombol yang diklik sebelum tombol di-disable
        const submitter = e.submitter;
        if (submitter && submitter.name) {
            let hiddenAksi = form.querySelector('input[data-submit-aksi]');
            if (!hiddenAksi) {
                hiddenAksi = document.createElement('input');
                hiddenAksi.type = 'hidden';
                hiddenAksi.dataset.submitAksi = '1';
                form.appendChild(hiddenAksi);
            }
            hiddenAksi.name = submitter.name;
            hiddenAksi.value = submitter.value;
        }

        form.querySelectorAll('button[type="submit"]').forEach(btn => {
            btn.disabled = true;
            btn.classList.add('opacity-60', 'cursor-not-allowed');
            if (btn === submitter) {
                btn.textContent = 'Menyimpan...';
            }
        });
    });

    // Inisialisasi awal untuk semua kartu custom & sub-aspek lingkup yang sudah ada (mode edit)
    container.querySelectorAll('[data-rapor-section="custom"], [data-lingkup-item="1"]').forEach(card => {
        toggleCustomModel(card);
    });
    refreshSections();
})();
</script>
