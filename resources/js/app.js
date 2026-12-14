import { setUpFormGeolocation } from './form-geolocation.js';

const formulirLaporan = document.querySelector('[data-pelaporan-kerusakan]');
const salinNomor = document.querySelector('[data-salin-nomor]');

if (salinNomor) {
    const nomorPelaporan = document.querySelector('[data-nomor-pelaporan]');
    const statusSalin = document.querySelector('[data-status-salin]');

    salinNomor.hidden = false;
    salinNomor.addEventListener('click', async () => {
        try {
            if (navigator.clipboard) {
                await navigator.clipboard.writeText(nomorPelaporan.textContent.trim());
                statusSalin.textContent = 'Nomor pelaporan disalin.';
                return;
            }
        } catch {
            // Select the number for copying when clipboard access is denied.
        }

        const pilihan = window.getSelection();
        pilihan?.selectAllChildren(nomorPelaporan);
        if (pilihan && document.execCommand?.('copy')) {
            pilihan.removeAllRanges();
            statusSalin.textContent = 'Nomor pelaporan disalin.';
        } else {
            statusSalin.textContent = 'Salin nomor pelaporan dari teks di atas.';
        }
    });
}

if (formulirLaporan) {
    setUpFormGeolocation(formulirLaporan);

    const detailSaluran = formulirLaporan.querySelector('[data-detail-saluran]');
    const panjangKerusakan = formulirLaporan.querySelector('[data-panjang-kerusakan]');
    const perbaruiDetailSaluran = () => {
        const saluran = formulirLaporan.elements.jenis_kerusakan.value === 'saluran';
        detailSaluran.hidden = !saluran;
        panjangKerusakan.required = saluran;
        for (const fieldset of detailSaluran.querySelectorAll('fieldset')) {
            fieldset.disabled = !saluran;
        }
    };

    for (const jenis of formulirLaporan.elements.jenis_kerusakan) {
        jenis.addEventListener('change', perbaruiDetailSaluran);
    }
    perbaruiDetailSaluran();

    if (typeof DataTransfer === 'function') {
        siapkanFotoLaporan(formulirLaporan);
    }
}

function siapkanFotoLaporan(formulir) {
    const galeri = formulir.querySelector('[data-foto-galeri]');
    const kamera = formulir.querySelector('[data-foto-kamera]');
    const ambilFoto = formulir.querySelector('[data-ambil-foto]');
    const statusFoto = formulir.querySelector('[data-status-foto]');
    const daftarFoto = formulir.querySelector('[data-daftar-foto]');
    const foto = Array.from(galeri.files);

    function tampilkanFoto() {
        const berkas = new DataTransfer();
        daftarFoto.replaceChildren();

        for (const [indeks, file] of foto.entries()) {
            berkas.items.add(file);

            const item = document.createElement('li');
            item.className = 'flex min-w-0 items-center justify-between gap-3';

            const nama = document.createElement('span');
            nama.className = 'min-w-0 flex-1 truncate';
            nama.textContent = `${indeks + 1}. ${file.name}`;
            nama.title = file.name;

            const hapus = document.createElement('button');
            hapus.type = 'button';
            hapus.className = 'static-button-text shrink-0';
            hapus.textContent = 'Hapus';
            hapus.setAttribute('aria-label', `Hapus foto ${indeks + 1}, ${file.name}`);
            hapus.addEventListener('click', () => {
                foto.splice(indeks, 1);
                statusFoto.textContent = '';
                tampilkanFoto();
                (daftarFoto.querySelectorAll('button')[indeks] ?? galeri).focus();
            });

            item.append(nama, hapus);
            daftarFoto.append(item);
        }

        galeri.files = berkas.files;
    }

    function tambahFoto(berkas) {
        if (foto.length + berkas.length > 5) {
            statusFoto.textContent = 'Maksimal 5 foto. Hapus salah satu foto atau pilih lebih sedikit.';
        } else if (berkas.some((file) => file.size > 10 * 1024 * 1024)) {
            statusFoto.textContent = 'Ukuran setiap foto maksimal 10 MB. Pilih ulang foto yang sesuai.';
        } else {
            foto.push(...berkas);
            statusFoto.textContent = '';
        }

        tampilkanFoto();
    }

    galeri.addEventListener('change', () => tambahFoto(Array.from(galeri.files)));
    kamera.addEventListener('change', () => {
        tambahFoto(Array.from(kamera.files));
        kamera.value = '';
    });

    ambilFoto.hidden = false;
    ambilFoto.addEventListener('click', () => {
        if (foto.length >= 5) {
            statusFoto.textContent = 'Hapus salah satu foto sebelum mengambil foto baru.';
            return;
        }

        kamera.click();
    });
}
