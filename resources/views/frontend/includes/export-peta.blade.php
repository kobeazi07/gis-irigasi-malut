<div id="export-peta-panel" class="fixed inset-y-0 right-0 z-[9998] hidden w-full max-w-md bg-white shadow-2xl">

    <!-- Header -->
    <div class="flex items-center justify-between bg-slate-900 px-5 py-4 text-white">
        <h3 class="font-bold">UNDUH PETA</h3>

        <button type="button" id="close-export-peta">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>


    <div class="h-[calc(100%-65px)] overflow-y-auto p-5 text-black">

        <!-- Judul -->
        <label class="mb-2 block text-sm font-semibold text-black">
            Judul Peta
        </label>

        <input type="text" id="export-map-title" value="Peta Interaktif Daerah Irigasi"
            class="mb-5 w-full rounded-lg border border-gray-300 bg-white p-3 text-black">

        <!-- Orientasi -->
        <label class="mb-2 block text-sm font-semibold text-black">
            Orientasi
        </label>

        <select id="export-orientation" class="mb-5 w-full rounded-lg border border-gray-300 bg-white p-3 text-black">
            <option value="landscape">Landscape</option>
            <option value="portrait">Portrait</option>
        </select>

        <!-- Ukuran Kertas -->
        <label class="mb-2 block text-sm font-semibold text-black">
            Ukuran Kertas
        </label>

        <select id="export-paper-size" class="mb-5 w-full rounded-lg border border-gray-300 bg-white p-3 text-black">
            <option value="a1">A1</option>
            <option value="a2" selected>A2</option>
            <option value="a3">A3</option>
            <option value="a4">A4</option>
            <option value="a5">A5</option>
        </select>

        <!-- Resolusi -->
        <label class="mb-2 block text-sm font-semibold text-black">
            Resolusi
        </label>

        <select id="export-resolution" class="mb-5 w-full rounded-lg border border-gray-300 bg-white p-3 text-black">
            <option value="low">Rendah</option>
            <option value="medium" selected>Sedang</option>
            <option value="high">Tinggi</option>
        </select>

        <!-- Area Peta -->
        <label class="mb-2 block text-sm font-semibold text-black">
            Area Peta
        </label>

        <p class="mb-5 text-xs text-gray-600">
            Gunakan tampilan peta yang sedang aktif sebagai area export.
        </p>

        <!-- Tombol -->
        <button type="button" id="btn-preview-export"
            class="mb-3 w-full rounded-lg bg-slate-800 p-3 font-semibold text-white hover:bg-slate-900">
            <i class="bi bi-eye"></i>
            Preview PDF
        </button>

        <button type="button" id="btn-download-export"
            class="w-full rounded-lg bg-green-800 p-3 font-semibold text-white hover:bg-green-900">
            <i class="bi bi-file-earmark-pdf"></i>
            Unduh PDF
        </button>

    </div>

</div>
