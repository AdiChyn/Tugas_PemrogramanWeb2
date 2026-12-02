@props([
    'title' => 'Data',
    'rows' => [],
    'excelRoute' => '#',
    'pdfRoute' => '#',
])

<button type="button" onclick="openExportModal()"
    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-5 rounded-lg transition duration-150 shadow-sm hover:shadow-md inline-flex items-center gap-2 w-fit">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
    </svg>
    Export
</button>

<div id="exportModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeExportModal()"></div>

    <div class="relative mx-auto mt-10 mb-10 w-full max-w-lg px-4">
        <div class="bg-white rounded-xl shadow-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Export {{ $title }}</h3>
                <button type="button" onclick="closeExportModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="exportForm" method="POST" action="{{ $excelRoute }}">
                @csrf
                <div class="px-6 py-4">
                    <div class="relative mb-3">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input type="text" id="exportSearch" onkeyup="filterExportRows()" placeholder="Cari data yang ingin diexport..."
                            class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="flex items-center gap-3 mb-2">
                        <button type="button" onclick="toggleAllExport(true)" class="text-xs font-medium text-blue-600 hover:text-blue-700">Pilih Semua</button>
                        <button type="button" onclick="toggleAllExport(false)" class="text-xs font-medium text-blue-600 hover:text-blue-700">Kosongkan</button>
                        <span id="exportCount" class="text-xs text-gray-500 ml-auto"></span>
                    </div>

                    <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-lg divide-y divide-gray-100">
                        @forelse($rows as $row)
                            <label class="export-row flex items-center gap-3 px-3 py-2 hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="ids[]" value="{{ $row['id'] }}" checked
                                    class="export-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" onchange="updateExportCount()">
                                <span class="text-sm text-gray-700">{{ $row['label'] }}</span>
                            </label>
                        @empty
                            <div class="px-3 py-6 text-center text-sm text-gray-500">Tidak ada data untuk di-export</div>
                        @endforelse
                    </div>

                    <p class="text-xs text-gray-400 mt-2">Centang data yang ingin diexport. Data yang tidak dicentang tidak akan ikut.</p>
                </div>

                <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <button type="button" onclick="closeExportModal()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</button>
                    <button type="submit" formaction="{{ $excelRoute }}"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg text-sm inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Excel
                    </button>
                    <button type="submit" formaction="{{ $pdfRoute }}"
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg text-sm inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openExportModal() {
    document.getElementById('exportModal').classList.remove('hidden');
    updateExportCount();
}

function closeExportModal() {
    document.getElementById('exportModal').classList.add('hidden');
}

function toggleAllExport(state) {
    document.querySelectorAll('#exportModal .export-row').forEach(row => {
        if (row.style.display === 'none') {
            return;
        }

        const checkbox = row.querySelector('.export-checkbox');

        if (checkbox) {
            checkbox.checked = state;
        }
    });

    updateExportCount();
}

function updateExportCount() {
    const checkboxes = Array.from(document.querySelectorAll('#exportModal .export-checkbox')).filter(cb => !cb.disabled);
    const checked = checkboxes.filter(cb => cb.checked).length;
    const counter = document.getElementById('exportCount');

    if (counter) {
        counter.textContent = checked + ' / ' + checkboxes.length + ' dipilih';
    }
}

function filterExportRows() {
    const term = document.getElementById('exportSearch').value.toLowerCase();

    document.querySelectorAll('#exportModal .export-row').forEach(row => {
        const match = row.textContent.toLowerCase().includes(term);
        row.style.display = match ? '' : 'none';

        const checkbox = row.querySelector('.export-checkbox');

        if (checkbox) {
            checkbox.disabled = !match;
        }
    });

    updateExportCount();
}

document.getElementById('exportForm')?.addEventListener('submit', function (event) {
    const selected = Array.from(document.querySelectorAll('#exportModal .export-checkbox'))
        .filter(cb => !cb.disabled && cb.checked);

    if (selected.length === 0) {
        event.preventDefault();
        alert('Pilih minimal satu data untuk diexport.');
    }
});
</script>
