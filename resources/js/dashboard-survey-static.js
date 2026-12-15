const SURVEY_DB_NAME = 'webgis-irigasi-malut';
const SURVEY_DB_VERSION = 1;
const SURVEY_STORE_NAME = 'drafts';

function openSurveyDatabase() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(
            SURVEY_DB_NAME,
            SURVEY_DB_VERSION
        );

        request.onupgradeneeded = () => {
            const db = request.result;

            if (!db.objectStoreNames.contains(SURVEY_STORE_NAME)) {
                db.createObjectStore(SURVEY_STORE_NAME, {
                    keyPath: 'key',
                });
            }
        };

        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

async function saveSurveyDraft(draft) {
    const db = await openSurveyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(SURVEY_STORE_NAME, 'readwrite');

        transaction.objectStore(SURVEY_STORE_NAME).put(draft);

        transaction.oncomplete = () => {
            db.close();
            resolve(true);
        };

        transaction.onerror = () => {
            db.close();
            reject(transaction.error);
        };

        transaction.onabort = () => {
            db.close();
            reject(transaction.error);
        };
    });
}

async function getSurveyDraft(key) {
    const db = await openSurveyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(SURVEY_STORE_NAME, 'readonly');
        const request = transaction.objectStore(SURVEY_STORE_NAME).get(key);

        request.onsuccess = () => resolve(request.result ?? null);
        request.onerror = () => reject(request.error);

        transaction.oncomplete = () => db.close();
        transaction.onerror = () => db.close();
    });
}

async function deleteSurveyDraft(key) {
    const db = await openSurveyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(SURVEY_STORE_NAME, 'readwrite');

        transaction.objectStore(SURVEY_STORE_NAME).delete(key);

        transaction.oncomplete = () => {
            db.close();
            resolve(true);
        };

        transaction.onerror = () => {
            db.close();
            reject(transaction.error);
        };

        transaction.onabort = () => {
            db.close();
            reject(transaction.error);
        };
    });
}

async function getLatestSurveyDraft(userId) {
    const db = await openSurveyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(
            SURVEY_STORE_NAME,
            'readonly'
        );

        const request = transaction
            .objectStore(SURVEY_STORE_NAME)
            .getAll();

        request.onsuccess = () => {
            const drafts = request.result
                .filter(draft => draft.userId === userId)
                .sort((a, b) => b.updatedAt - a.updatedAt);

            resolve(drafts[0] ?? null);
        };

        request.onerror = () => reject(request.error);

        transaction.oncomplete = () => db.close();
        transaction.onerror = () => db.close();
    });
}


async function enhanceTable(section) {
    const { default: DataTable } = await import('datatables.net');
    const search = section.querySelector('[data-survey-search]');
    const pageLength = section.querySelector('[data-survey-page-length]');
    const table = new DataTable(section.querySelector('table'), {
        autoWidth: false,
        order: [],
        pageLength: Number(pageLength.value),
        search: { search: search.value },
        layout: {
            topStart: null,
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: { paging: { type: 'simple_numbers' } },
        },
        columnDefs: [
            { targets: 0, orderable: false, searchable: false },
        ],
        language: {
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ entri',
            infoEmpty: 'Menampilkan 0 entri',
            infoFiltered: '(dari _MAX_ entri)',
            zeroRecords: 'Survei tidak ditemukan',
            emptyTable: 'Belum ada data survei',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
            aria: {
                orderable: 'Urutkan kolom ini',
                orderableReverse: 'Balik urutan kolom ini',
                paginate: { previous: 'Halaman sebelumnya', next: 'Halaman berikutnya', number: 'Halaman ' },
            },
        },
    });

    search.addEventListener('input', () => table.search(search.value).draw());
    pageLength.addEventListener('change', () => table.page.len(Number(pageLength.value)).draw());
}

function setUpPhotoDialog(list) {
    const dialog = document.getElementById('survey-photo-dialog');
    const title = document.getElementById('survey-photo-dialog-title');
    const closeButton = dialog.querySelector('button[autofocus]');
    const building = dialog.querySelector('[data-survey-photo-building]');
    const objectId = dialog.querySelector('[data-survey-photo-id]');
    const camera = dialog.querySelector('[data-survey-camera-input]');
    const picker = dialog.querySelector('[data-survey-photo-input]');
    const choices = dialog.querySelector('[data-survey-photo-choices]');
    const preview = dialog.querySelector('[data-survey-photo-preview]');
    const image = dialog.querySelector('[data-survey-photo-image]');
    const error = dialog.querySelector('[data-survey-photo-error]');
    const use = dialog.querySelector('[data-survey-use-photo]');
    const status = list.querySelector('[data-survey-photo-status]');
    const photos = new Map();
    let trigger;
    let selectedPhoto;
    let previewUrl;

    function clearPreview() {
        if (previewUrl) URL.revokeObjectURL(previewUrl);

        previewUrl = undefined;
        selectedPhoto = undefined;
        image.removeAttribute('src');
        use.disabled = true;
    }

    function togglePreview(isPreview) {
        const label = isPreview ? 'Pratinjau foto' : 'Ambil foto';
        title.textContent = label;
        closeButton.setAttribute('aria-label', `Tutup ${label.toLowerCase()}`);
        choices.hidden = isPreview;
        preview.hidden = !isPreview;
    }

    async function showPhoto(file) {
        error.hidden = true;
        if (file.type && !file.type.startsWith('image/')) {
            error.hidden = false;
            return;
        }

        clearPreview();
        const nextUrl = URL.createObjectURL(file);
        previewUrl = nextUrl;
        image.src = nextUrl;
        togglePreview(true);

        try {
            await image.decode();
        } catch {
            if (previewUrl === nextUrl) {
                clearPreview();
                togglePreview(false);
                error.hidden = false;
                closeButton.focus();
            }
            return;
        }

        if (previewUrl === nextUrl && dialog.open) {
            selectedPhoto = file;
            use.disabled = false;
            use.focus();
        }
    }

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-survey-photo]');
        if (!button || dialog.open) return;

        clearPreview();
        trigger = button;
        const { objectId: id, building: name } = button.dataset;
        building.textContent = name;
        objectId.textContent = `Object ID ${id}`;
        error.hidden = true;
        togglePreview(false);
        dialog.showModal();
        const savedPhoto = photos.get(id);
        if (savedPhoto) showPhoto(savedPhoto);
    });

    dialog.querySelector('[data-survey-open-camera]').addEventListener('click', () => camera.click());
    dialog.querySelector('[data-survey-pick-photo]').addEventListener('click', () => picker.click());
    dialog.querySelector('[data-survey-change-photo]').addEventListener('click', () => {
        clearPreview();
        error.hidden = true;
        togglePreview(false);
        dialog.querySelector('[data-survey-open-camera]').focus();
    });

    for (const input of [camera, picker]) {
        input.addEventListener('change', () => {
            const [file] = input.files;
            input.value = '';
            if (file && dialog.open) showPhoto(file);
        });
    }

    use.addEventListener('click', () => {
        if (!selectedPhoto || !trigger) return;

        const { objectId: id, building: name } = trigger.dataset;
        photos.set(id, selectedPhoto);
        trigger.setAttribute('aria-label', `Lihat foto untuk ${name} (Object ID ${id})`);
        status.textContent = `Foto dipilih untuk ${name} (Object ID ${id}).`;
        dialog.close();
    });

    dialog.addEventListener('close', () => {
        if (dialog.open) return;

        clearPreview();
        trigger?.focus();
        trigger = undefined;
    });
}

function setUpLocation(fields) {
    const button = fields.querySelector('[data-survey-gps]');
    const label = button.querySelector('[data-survey-gps-label]');
    const error = fields.querySelector('[data-survey-gps-error]');
    const status = fields.querySelector('[data-survey-gps-status]');
    const latitude = fields.elements.lintang;
    const longitude = fields.elements.bujur;
    let coordinateEdits = 0;

    for (const field of [latitude, longitude]) {
        field.addEventListener('input', () => { coordinateEdits++; });
    }

    function showLocationError() {
        button.disabled = false;
        label.textContent = 'Coba GPS lagi';
        error.hidden = false;
    }

    button.addEventListener('click', () => {
        if (!window.isSecureContext || !navigator.geolocation) {
            showLocationError();
            return;
        }

        const editsAtStart = coordinateEdits;
        button.disabled = true;
        error.hidden = true;
        status.textContent = '';
        label.textContent = 'Mengambil lokasi...';

        navigator.geolocation.getCurrentPosition(({ coords }) => {
            if (coordinateEdits === editsAtStart) {
                latitude.value = coords.latitude.toFixed(6);
                longitude.value = coords.longitude.toFixed(6);

                latitude.dispatchEvent(new Event('input', { bubbles: true }));
                longitude.dispatchEvent(new Event('input', { bubbles: true }));

                status.textContent = 'Koordinat GPS terisi.';
            } else {
                status.textContent = 'Koordinat yang Anda masukkan tetap digunakan.';
            }
            button.disabled = false;
            label.textContent = 'Ambil lokasi GPS';
        }, showLocationError, { timeout: 10000, enableHighAccuracy: true });
    });

    button.disabled = false;
}


async function setUpSurveyForm(fields) {
    const submit = fields.querySelector('[data-survey-submit]');
    const uuidInput = fields.querySelector('[data-survey-client-uuid]');
    const status = fields.querySelector('[data-survey-sync-status]');
    const userId = fields.dataset.surveyUser;

    const buildingType = fields.elements.tipe_bangunan;

    setUpLocation(fields);

    let saveTimer;
    let restoring = true;

    function showStatus(message) {
        status.textContent = message;
    }

    function collectFormData() {
        return {
            jenis_bangunan: fields.elements.jenis_bangunan.value,
            tipe_bangunan: fields.elements.tipe_bangunan.value,
            fungsi_bangunan: fields.elements.fungsi_bangunan.value,
            kondisi_bangunan: fields.elements.kondisi_bangunan.value,
            tanggal_survei: fields.elements.tanggal_survei.value,
            lintang: fields.elements.lintang.value,
            bujur: fields.elements.bujur.value,
        };
    }

    function restoreFormData(data) {
        fields.elements.jenis_bangunan.value = data.jenis_bangunan ?? '';
        fields.elements.tipe_bangunan.value = data.tipe_bangunan ?? '';
        fields.elements.fungsi_bangunan.value = data.fungsi_bangunan ?? '';
        fields.elements.kondisi_bangunan.value = data.kondisi_bangunan ?? '';
        fields.elements.tanggal_survei.value = data.tanggal_survei ?? '';
        fields.elements.lintang.value = data.lintang ?? '';
        fields.elements.bujur.value = data.bujur ?? '';
    }

    async function saveCurrentDraft() {
        if (restoring) return;

        const clientUuid = uuidInput.value;

        const draft = {
            key: `${userId}:${clientUuid}`,
            userId,
            clientUuid,
            data: collectFormData(),
            updatedAt: Date.now(),
            synced: false,
        };

        try {
            await saveSurveyDraft(draft);
            showStatus('Draft tersimpan di perangkat.');
        } catch (error) {
            console.error('Gagal menyimpan draft survei:', error);
            showStatus('Draft gagal disimpan. Periksa penyimpanan perangkat.');
            throw error;
        }
    }

    function scheduleSave() {
        if (restoring) return;

        showStatus('Menyimpan draft...');

        clearTimeout(saveTimer);

        saveTimer = setTimeout(() => {
            saveCurrentDraft();
        }, 500);
    }

    fields.addEventListener('input', scheduleSave);
    fields.addEventListener('change', scheduleSave);

    buildingType.addEventListener('input', () => {
        buildingType.setCustomValidity('');
    });

    // Pulihkan draft terakhir milik akun yang sedang login.
    try {
        const previousDraft = await getLatestSurveyDraft(userId);

        if (previousDraft) {
            uuidInput.value = previousDraft.clientUuid;
            restoreFormData(previousDraft.data);

            showStatus('Draft sebelumnya berhasil dipulihkan.');
        } else {
            showStatus('Draft belum disimpan.');
        }
    } catch (error) {
        console.error('Gagal memulihkan draft:', error);
        showStatus('Penyimpanan lokal tidak dapat diakses.');
    }

    restoring = false;
    submit.disabled = false;

    fields.addEventListener('submit', (event) => {
        event.preventDefault();

        if (submit.disabled) return;

        if (!buildingType.value.trim()) {
            event.preventDefault();
            buildingType.setCustomValidity('Isi tipe bangunan.');
            buildingType.reportValidity();
            return;
        }

        clearTimeout(saveTimer);
        submit.disabled = true;

        // Simpan perubahan terakhir sebelum pengiriman.
        saveCurrentDraft().then(() => {
            fields.submit();
        }).catch(() => {
            submit.disabled = false;
            showStatus('Draft gagal disimpan. Survei belum dikirim.');
        });
    });

    window.addEventListener('pageshow', () => {
        submit.disabled = false;
    });
}

const surveyList = document.querySelector('[data-survey-index]');
if (surveyList) {
    const draftTersimpan = surveyList.dataset.surveyDraftTersimpan;
    if (draftTersimpan) {
        deleteSurveyDraft(draftTersimpan).catch(error => {
            console.error('Gagal menghapus draft survei yang sudah tersimpan:', error);
        });
    }

    const table = surveyList.querySelector('[data-survey-table]');
    if (table) enhanceTable(table);
}

const surveyForm = document.querySelector('[data-survey-form]');
if (surveyForm) setUpSurveyForm(surveyForm);
document.querySelector('[data-survey-confirmation-title]')?.focus();
