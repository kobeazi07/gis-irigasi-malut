
import { getVisibleLayers } from './layer-manager.js';
import { captureMap } from './map-capture.js';
import { generateLegend } from './legend-generator.js';

export function initExportManager(view, layerObjects) {

    const previewButton = document.getElementById('btn-preview-export');
    const downloadButton = document.getElementById('btn-download-export');

    async function processExport(action) {

        try {
            const activeLayers = getVisibleLayers(layerObjects);

            if (activeLayers.length === 0) {
                alert('Pilih minimal satu layer sebelum export.');
                return;
            }

            const title = document.getElementById('export-map-title').value;
            const orientation = document.getElementById('export-orientation').value;
            const paperSize = document.getElementById('export-paper-size').value;
            const resolution = document.getElementById('export-resolution').value;

            if (!title.trim()) {
                alert('Masukkan judul peta.');
                return;
            }

            // Tunggu peta selesai diperbarui
            await view.when();

            if (view.updating) {
                await new Promise(resolve => {
                    const handle = view.watch('updating', value => {
                        if (!value) {
                            handle.remove();
                            resolve();
                        }
                    });
                });
            }

            // Ambil screenshot peta sesuai layer yang terlihat
            const mapImage = await captureMap(view, resolution);

            // Buat legenda berdasarkan layer aktif
            const layers = generateLegend(activeLayers);

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;

            if (!csrfToken) {
                throw new Error('CSRF token tidak ditemukan.');
            }

            const response = await fetch('/export-peta/pdf', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/pdf',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    title,
                    orientation,
                    paper_size: paperSize,
                    map_image: mapImage,
                    layers,
                    action
                })
            });

            if (!response.ok) {
                const error = await response.text();
                throw new Error(error || 'Gagal membuat PDF.');
            }

            const blob = await response.blob();
            const url = URL.createObjectURL(blob);

            if (action === 'preview') {
                window.open(url, '_blank');
            } else {
                const link = document.createElement('a');
                link.href = url;
                link.download = `peta-irigasi-${Date.now()}.pdf`;
                document.body.appendChild(link);
                link.click();
                link.remove();
            }

            setTimeout(() => URL.revokeObjectURL(url), 60000);

        } catch (error) {
            console.error('Export PDF gagal:', error);
            alert('Export PDF gagal. Periksa Console untuk detail error.');
        }
    }

    previewButton?.addEventListener('click', async function () {
        this.disabled = true;
        this.textContent = 'Memproses Preview...';

        try {
            await processExport('preview');
        } finally {
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-eye"></i> Preview PDF';
        }
    });

    downloadButton?.addEventListener('click', async function () {
        this.disabled = true;
        this.textContent = 'Membuat PDF...';

        try {
            await processExport('download');
        } finally {
            this.disabled = false;
            this.innerHTML = '<i class="bi bi-file-earmark-pdf"></i> Unduh PDF';
        }
    });
}
