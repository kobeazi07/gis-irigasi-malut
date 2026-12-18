const SURVEY_DB_NAME = 'webgis-irigasi-malut';
const SURVEY_DB_VERSION = 1;
const SURVEY_STORE_NAME = 'drafts';

const SURVEY_SYNC_DELAY = 500;

// ======================================================
// INDEXEDDB
// ======================================================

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
        const transaction = db.transaction(
            SURVEY_STORE_NAME,
            'readwrite'
        );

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
        const transaction = db.transaction(
            SURVEY_STORE_NAME,
            'readonly'
        );

        const request = transaction
            .objectStore(SURVEY_STORE_NAME)
            .get(key);

        request.onsuccess = () => resolve(request.result ?? null);
        request.onerror = () => reject(request.error);

        transaction.oncomplete = () => db.close();
        transaction.onerror = () => db.close();
    });
}

async function deleteSurveyDraft(key) {
    const db = await openSurveyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(
            SURVEY_STORE_NAME,
            'readwrite'
        );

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

async function getAllSurveyDrafts() {
    const db = await openSurveyDatabase();

    return new Promise((resolve, reject) => {
        const transaction = db.transaction(
            SURVEY_STORE_NAME,
            'readonly'
        );

        const request = transaction
            .objectStore(SURVEY_STORE_NAME)
            .getAll();

        request.onsuccess = () => resolve(request.result ?? []);
        request.onerror = () => reject(request.error);

        transaction.oncomplete = () => db.close();
        transaction.onerror = () => db.close();
    });
}

// ======================================================
// GLOBAL OFFLINE SURVEY SYNCHRONIZATION
// ======================================================

// ======================================================
// GLOBAL SURVEY SYNC
// ======================================================

let globalSurveySyncRunning = false;

async function syncPendingSurveysGlobal() {
    if (!navigator.onLine || globalSurveySyncRunning) return;

    globalSurveySyncRunning = true;

    try {
        const userId = document
            .querySelector('meta[name="survey-user-id"]')
            ?.content;

        const storeUrl = document
            .querySelector('meta[name="survey-store-url"]')
            ?.content;

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.content;

        if (!userId || !storeUrl || !csrfToken) return;

        const drafts = await getAllSurveyDrafts();

        const pendingDrafts = drafts
            .filter(draft => String(draft.userId) === String(userId))
            .filter(draft => draft.pending === true)
            .sort((a, b) => a.updatedAt - b.updatedAt);

        for (const draft of pendingDrafts) {
            if (!navigator.onLine) break;

            const formData = new FormData();

            // Masukkan data form.
            for (const [name, value] of Object.entries(draft.data ?? {})) {
                if (Array.isArray(value)) {
                    value.forEach(item => formData.append(name, item));
                } else {
                    formData.append(name, value ?? '');
                }
            }

            // Masukkan UUID.
            formData.set('client_uuid', draft.clientUuid);

            // Masukkan foto dari IndexedDB.
            for (const [name, file] of Object.entries(draft.photos ?? {})) {
                if (file) {
                    formData.append(
                        name,
                        file,
                        file.name || `${name}.jpg`
                    );
                }
            }

            try {
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                const result = await response.json();

                if (!response.ok || result.status !== true) {
                    throw new Error(
                        result.message || 'Gagal menyimpan survei.'
                    );
                }

                // Hapus hanya jika server menyatakan berhasil.
                await deleteSurveyDraft(draft.key);

                console.log(
                    '[GLOBAL SURVEY SYNC] Berhasil:',
                    draft.clientUuid
                );

            } catch (error) {
                console.error(
                    '[GLOBAL SURVEY SYNC] Gagal:',
                    draft.clientUuid,
                    error
                );

                // Draft tetap ada di IndexedDB.
                break;
            }
        }

    } catch (error) {
        console.error('[GLOBAL SURVEY SYNC]', error);
    } finally {
        globalSurveySyncRunning = false;
    }
}

// ======================================================
// JALANKAN SINKRONISASI DI SETIAP HALAMAN
// ======================================================

// Saat halaman selesai dimuat.
if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        syncPendingSurveysGlobal,
        { once: true }
    );
} else {
    syncPendingSurveysGlobal();
}

// Saat koneksi internet kembali.
window.addEventListener('online', () => {
    syncPendingSurveysGlobal();
});

// Saat halaman dibuka kembali atau di-refresh.
window.addEventListener('pageshow', () => {
    syncPendingSurveysGlobal();
});

// async function getLatestSurveyDraft(userId) {
//     const drafts = await getAllSurveyDrafts();

//     return drafts
//         .filter(draft => draft.userId === userId)
//         .filter(draft => !draft.synced)
//         .sort((a, b) => b.updatedAt - a.updatedAt)[0] ?? null;
// }
async function getLatestSurveyDraft(userId) {
    const drafts = await getAllSurveyDrafts();

    return drafts
        .filter(draft => String(draft.userId) === String(userId))
        .filter(draft => !draft.synced)
        .filter(draft => draft.pending !== true)
        .sort((a, b) => b.updatedAt - a.updatedAt)[0] ?? null;
}



// ======================================================
// DATATABLE
// ======================================================

async function enhanceTable(section) {
    const { default: DataTable } = await import('datatables.net');

    const search = section.querySelector('[data-survey-search]');
    const pageLength = section.querySelector('[data-survey-page-length]');

    const table = new DataTable(section.querySelector('table'), {
        autoWidth: false,
        order: [],
        pageLength: Number(pageLength.value),
        search: {
            search: search.value,
        },
        layout: {
            topStart: null,
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: {
                paging: {
                    type: 'simple_numbers',
                },
            },
        },
        columnDefs: [
            {
                targets: 0,
                orderable: false,
                searchable: false,
            },
        ],
        language: {
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ entri',
            infoEmpty: 'Menampilkan 0 entri',
            infoFiltered: '(dari _MAX_ entri)',
            zeroRecords: 'Survei tidak ditemukan',
            emptyTable: 'Belum ada data survei',
            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya',
            },
            aria: {
                orderable: 'Urutkan kolom ini',
                orderableReverse: 'Balik urutan kolom ini',
                paginate: {
                    previous: 'Halaman sebelumnya',
                    next: 'Halaman berikutnya',
                    number: 'Halaman ',
                },
            },
        },
    });

    search.addEventListener('input', () => {
        table.search(search.value).draw();
    });

    pageLength.addEventListener('change', () => {
        table.page.len(Number(pageLength.value)).draw();
    });
}

// ======================================================
// DIALOG FOTO
// ======================================================

function setUpPhotoDialog(list) {
    const dialog = document.getElementById('survey-photo-dialog');

    if (!dialog) return;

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
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = undefined;
        selectedPhoto = undefined;

        image.removeAttribute('src');
        use.disabled = true;
    }

    function togglePreview(isPreview) {
        const label = isPreview ? 'Pratinjau foto' : 'Ambil foto';

        title.textContent = label;

        closeButton.setAttribute(
            'aria-label',
            `Tutup ${label.toLowerCase()}`
        );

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

    list.addEventListener('click', event => {
        const button = event.target.closest('[data-survey-photo]');

        if (!button || dialog.open) return;

        clearPreview();

        trigger = button;

        const {
            objectId: id,
            building: name,
        } = button.dataset;

        building.textContent = name;
        objectId.textContent = `Object ID ${id}`;

        error.hidden = true;

        togglePreview(false);

        dialog.showModal();

        const savedPhoto = photos.get(id);

        if (savedPhoto) {
            showPhoto(savedPhoto);
        }
    });

    dialog.querySelector('[data-survey-open-camera]')
        .addEventListener('click', () => camera.click());

    dialog.querySelector('[data-survey-pick-photo]')
        .addEventListener('click', () => picker.click());

    dialog.querySelector('[data-survey-change-photo]')
        .addEventListener('click', () => {
            clearPreview();
            error.hidden = true;
            togglePreview(false);

            dialog.querySelector('[data-survey-open-camera]').focus();
        });

    for (const input of [camera, picker]) {
        input.addEventListener('change', () => {
            const [file] = input.files;

            input.value = '';

            if (file && dialog.open) {
                showPhoto(file);
            }
        });
    }

    use.addEventListener('click', () => {
        if (!selectedPhoto || !trigger) return;

        const {
            objectId: id,
            building: name,
        } = trigger.dataset;

        photos.set(id, selectedPhoto);

        trigger.setAttribute(
            'aria-label',
            `Lihat foto untuk ${name} (Object ID ${id})`
        );

        status.textContent =
            `Foto dipilih untuk ${name} (Object ID ${id}).`;

        dialog.close();
    });

    dialog.addEventListener('close', () => {
        if (dialog.open) return;

        clearPreview();

        trigger?.focus();
        trigger = undefined;
    });
}

// ======================================================
// GPS
// ======================================================

function setUpLocation(fields) {
    const button = fields.querySelector('[data-survey-gps]');

    if (!button) return;

    const label = button.querySelector('[data-survey-gps-label]');
    const error = fields.querySelector('[data-survey-gps-error]');
    const status = fields.querySelector('[data-survey-gps-status]');

    const latitude = fields.elements.lintang;
    const longitude = fields.elements.bujur;

    let coordinateEdits = 0;

    for (const field of [latitude, longitude]) {
        field.addEventListener('input', () => {
            coordinateEdits++;
        });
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

        navigator.geolocation.getCurrentPosition(
            ({ coords }) => {
                if (coordinateEdits === editsAtStart) {
                    latitude.value = coords.latitude.toFixed(6);
                    longitude.value = coords.longitude.toFixed(6);

                    latitude.dispatchEvent(
                        new Event('input', { bubbles: true })
                    );

                    longitude.dispatchEvent(
                        new Event('input', { bubbles: true })
                    );

                    status.textContent = 'Koordinat GPS terisi.';
                } else {
                    status.textContent =
                        'Koordinat yang Anda masukkan tetap digunakan.';
                }

                button.disabled = false;
                label.textContent = 'Ambil lokasi GPS';
            },
            showLocationError,
            {
                timeout: 10000,
                enableHighAccuracy: true,
            }
        );
    });

    button.disabled = false;
}

// ======================================================
// FORM SURVEI + OFFLINE SYNC
// ======================================================

// async function setUpSurveyForm(fields) {
//     const submit = fields.querySelector('[data-survey-submit]');
//     const uuidInput = fields.querySelector('[data-survey-client-uuid]');
//     const status = fields.querySelector('[data-survey-sync-status]');

//     // Popup notifikasi ketika survei berhasil disimpan secara offline.
// const offlinePopup = document.querySelector(
//     '[data-survey-offline-popup]'
// );

// const offlinePopupButton = document.querySelector(
//     '[data-survey-offline-popup-close]'
// );  

//     function showOfflinePopup() {
//         if (offlinePopup && !offlinePopup.open) {
//             offlinePopup.showModal();
//         }
//     }

//    offlinePopupButton?.addEventListener('click', () => {
//     if (offlinePopup?.open) {
//         offlinePopup.close();
//     }

//     window.location.reload();
// });

//     const userId = fields.dataset.surveyUser;
//     const buildingType = fields.elements.tipe_bangunan;

//     const fileInputs = Array.from(
//         fields.querySelectorAll('input[type="file"][name]')
//     );

//     setUpLocation(fields);

//     // Nonaktifkan validasi bawaan agar foto yang tersimpan
//     // di IndexedDB tetap dapat digunakan setelah halaman dimuat ulang.
//     fields.noValidate = true;

//     let saveTimer;
//     let restoring = true;
//     let submitting = false;
//     let syncing = false;

//     let savedPhotos = {};

//     function showStatus(message) {
//         if (status) {
//             status.textContent = message;
//         }
//     }

//     function getDraftKey() {
//         return `${userId}:${uuidInput.value}`;
//     }

//     // Ambil seluruh input teks/select/textarea.
//     function collectFormData() {
//         const data = {};

//         for (const element of Array.from(fields.elements)) {
//             if (!element.name) continue;

//             if (
//                 element.type === 'file' ||
//                 element.type === 'submit' ||
//                 element.type === 'button' ||
//                 element.type === 'reset'
//             ) {
//                 continue;
//             }

//             if (
//                 element.type === 'checkbox' ||
//                 element.type === 'radio'
//             ) {
//                 if (!element.checked) continue;
//             }

//             if (element.name in data) {
//                 if (!Array.isArray(data[element.name])) {
//                     data[element.name] = [data[element.name]];
//                 }

//                 data[element.name].push(element.value);
//             } else {
//                 data[element.name] = element.value;
//             }
//         }

//         return data;
//     }

//     // Pulihkan data form.
//     function restoreFormData(data = {}) {
//         for (const [name, value] of Object.entries(data)) {
//             const element = fields.elements.namedItem(name);

//             if (!element) continue;

//             if (element instanceof RadioNodeList) {
//                 for (const radio of Array.from(element)) {
//                     radio.checked = radio.value === value;
//                 }

//                 continue;
//             }

//             if (element.type === 'checkbox') {
//                 element.checked = value === 'on' || value === true;
//                 continue;
//             }

//             if (element.type === 'radio') {
//                 element.checked = element.value === value;
//                 continue;
//             }

//             element.value = value ?? '';
//         }
//     }

//     // Ambil foto dari input atau pertahankan foto lama.
//     function collectPhotos() {
//         const photos = { ...savedPhotos };

//         for (const input of fileInputs) {
//             const file = input.files?.[0];

//             if (file) {
//                 photos[input.name] = file;
//             }
//         }

//         return photos;
//     }

//     async function saveCurrentDraft(pending = false) {
//         if (restoring) return;

//         const clientUuid = uuidInput.value;
//         const key = getDraftKey();

//         // Pertahankan status antrean jika draft sebelumnya sudah offline.
//         const previousDraft = await getSurveyDraft(key);

//         const draft = {
//             key,
//             userId,
//             clientUuid,
//             data: collectFormData(),
//             photos: collectPhotos(),
//             updatedAt: Date.now(),
//             synced: false,
//             pending: pending || previousDraft?.pending === true,
//         };

//         await saveSurveyDraft(draft);

//         savedPhotos = draft.photos;

//         return draft;
//     }

//     function scheduleSave() {
//         if (restoring || submitting) return;

//         showStatus('Menyimpan draft...');

//         clearTimeout(saveTimer);

//         saveTimer = setTimeout(async () => {
//             try {
//                 await saveCurrentDraft();
//                 showStatus('Draft tersimpan di perangkat.');
//             } catch (error) {
//                 console.error('Gagal menyimpan draft:', error);

//                 showStatus(
//                     'Draft gagal disimpan. Periksa penyimpanan perangkat.'
//                 );
//             }
//         }, SURVEY_SYNC_DELAY);
//     }

//     // Validasi form, termasuk foto yang sudah tersimpan offline.
//     function validateSurveyForm(draftPhotos = {}) {
//         if (!buildingType.value.trim()) {
//             buildingType.setCustomValidity('Isi tipe bangunan.');
//             buildingType.reportValidity();
//             return false;
//         }

//         buildingType.setCustomValidity('');

//         for (const element of Array.from(fields.elements)) {
//             if (
//                 !element.willValidate ||
//                 element.type === 'file'
//             ) {
//                 continue;
//             }

//             if (!element.checkValidity()) {
//                 element.reportValidity();
//                 return false;
//             }
//         }

//         for (const input of fileInputs) {
//             if (!input.required) continue;

//             const hasNewFile = Boolean(input.files?.[0]);
//             const hasSavedFile = Boolean(draftPhotos[input.name]);

//             if (!hasNewFile && !hasSavedFile) {
//                 showStatus(`Foto ${input.name} belum dipilih.`);
//                 input.focus();
//                 return false;
//             }
//         }

//         return true;
//     }

//     // Bentuk FormData untuk dikirim ke Laravel.
//     function buildSubmissionData(draft) {
//         const formData = new FormData(fields);

//         // Hilangkan file kosong dari form.
//         for (const input of fileInputs) {
//             formData.delete(input.name);

//             const file = draft.photos?.[input.name];

//             if (file) {
//                 formData.append(
//                     input.name,
//                     file,
//                     file.name || `${input.name}.jpg`
//                 );
//             }
//         }

//         // Pastikan UUID tetap sama.
//         formData.set('client_uuid', draft.clientUuid);

//         return formData;
//     }

//     // Kirim satu survei ke Laravel.
//     async function syncOneDraft(draft) {
//         const formData = buildSubmissionData(draft);

//         console.log('[SURVEY SYNC] URL:', fields.action);
//         console.log('[SURVEY SYNC] Online:', navigator.onLine);
//         console.log('[SURVEY SYNC] UUID:', draft.clientUuid);
//         console.log('[SURVEY SYNC] Photos:', draft.photos);

//         try {
//             const response = await fetch(fields.action, {
//                 method: 'POST',
//                 body: formData,
//                 credentials: 'same-origin',
//                 headers: {
//                     Accept: 'application/json',
//                     'X-Requested-With': 'XMLHttpRequest',
//                 },
//             });

//             console.log('[SURVEY SYNC] HTTP Status:', response.status);
//             console.log('[SURVEY SYNC] Response URL:', response.url);

//             let result;

//             try {
//                 result = await response.json();
//             } catch {
//                 throw new Error('Respons server bukan JSON yang valid.');
//             }

//             console.log('[SURVEY SYNC] Response:', result);

//             if (!response.ok || result.status !== true) {
//                 throw new Error(
//                     result.message || `HTTP Error ${response.status}`
//                 );
//             }

//             // Hapus draft hanya jika server mengonfirmasi berhasil.
//             await deleteSurveyDraft(draft.key);

//             console.log('[SURVEY SYNC] Berhasil:', draft.clientUuid);

//             return result;

//         } catch (error) {
//             console.error('[SURVEY SYNC] Fetch Error:', error);
//             console.error('[SURVEY SYNC] Error Name:', error.name);
//             console.error('[SURVEY SYNC] Error Message:', error.message);

//             throw error;
//         }
//     }

//     // Sinkronisasi antrean survei milik akun yang sedang login.
//     async function syncPendingSurveys() {
//         // Cegah proses sinkronisasi berjalan bersamaan.
//         if (!navigator.onLine || submitting || syncing) return;

//         syncing = true;

//         try {
//             const drafts = await getAllSurveyDrafts();

//             const pendingDrafts = drafts
//                 .filter(draft => draft.userId === userId)
//                 .filter(draft => draft.pending === true)
//                 .sort((a, b) => a.updatedAt - b.updatedAt);

//             if (!pendingDrafts.length) return;

//             showStatus(
//                 `Menyinkronkan ${pendingDrafts.length} survei...`
//             );

//             for (const draft of pendingDrafts) {
//                 if (!navigator.onLine) {
//                     showStatus(
//                         'Koneksi terputus. Survei tetap tersimpan di perangkat dan menunggu sinkronisasi.'
//                     );
//                     return;
//                 }

//                 try {
//                     // Draft hanya dihapus oleh syncOneDraft setelah
//                     // Laravel mengonfirmasi status sukses.
//                     await syncOneDraft(draft);

//                     showStatus('Survei berhasil disinkronkan ke server.');
//                 } catch (error) {
//                     console.error('Sinkronisasi survei gagal:', error);

//                     showStatus(
//                         `Sinkronisasi gagal: ${error.message}. Data tetap tersimpan di perangkat.`
//                     );

//                     return;
//                 }
//             }

//             showStatus(
//                 'Semua survei offline berhasil disinkronkan ke server.'
//             );
//         } catch (error) {
//             console.error('Gagal membaca antrean survei:', error);

//             showStatus(
//                 'Gagal memproses antrean survei. Data tetap tersimpan di perangkat.'
//             );
//         } finally {
//             syncing = false;
//         }
//     }

//     // ==================================================
//     // RESTORE DRAFT
//     // ==================================================

//     try {
//         const previousDraft = await getLatestSurveyDraft(userId);

//         if (previousDraft) {
//             uuidInput.value = previousDraft.clientUuid;

//             restoreFormData(previousDraft.data);

//             savedPhotos = previousDraft.photos ?? {};

//             if (previousDraft.pending) {
//                 showStatus(
//                     'Survei offline dipulihkan. Menunggu sinkronisasi.'
//                 );
//             } else {
//                 showStatus(
//                     'Draft sebelumnya berhasil dipulihkan.'
//                 );
//             }
//         } else {
//             showStatus('Draft belum disimpan.');
//         }
//     } catch (error) {
//         console.error('Gagal memulihkan draft:', error);

//         showStatus(
//             'Penyimpanan lokal tidak dapat diakses.'
//         );
//     }

//     restoring = false;
//     submit.disabled = false;

//     // ==================================================
//     // AUTOSAVE
//     // ==================================================

//     fields.addEventListener('input', scheduleSave);
//     fields.addEventListener('change', scheduleSave);

//     buildingType.addEventListener('input', () => {
//         buildingType.setCustomValidity('');
//     });

//     // ==================================================
//     // SUBMIT
//     // ==================================================

//     fields.addEventListener('submit', async event => {
//         event.preventDefault();

//         if (submitting || syncing || submit.disabled) return;

//         clearTimeout(saveTimer);

//         submitting = true;
//         submit.disabled = true;

//         try {
//             // 1. Simpan data dan foto ke IndexedDB terlebih dahulu.
//             const draft = await saveCurrentDraft(false);

//             if (!draft) {
//                 throw new Error('Draft survei tidak berhasil dibuat.');
//             }

//             // 2. Validasi form dan foto.
//             if (!validateSurveyForm(draft.photos)) {
//                 return;
//             }

//             // 3. Jika offline, tandai sebagai antrean dan hentikan proses.
//             if (!navigator.onLine) {
//                 draft.pending = true;
//                 draft.updatedAt = Date.now();

//                 await saveSurveyDraft(draft);

//                 showStatus(
//                     'Survei dan foto berhasil disimpan offline. Menunggu sinkronisasi ketika internet tersedia.'
//                 );

//                 showOfflinePopup();

//                 return;
//             }

//             // 4. Jika online, kirim ke Laravel.
//             showStatus('Mengirim survei ke server...');

//             try {
//                 const result = await syncOneDraft(draft);

//                 showStatus(
//                     result.message || 'Survei berhasil disimpan ke server.'
//                 );

//                 // Arahkan ke halaman daftar survei setelah server sukses.
//                 window.location.assign(
//                     new URL('/survey', window.location.origin).toString()
//                 );

//                 return;
//             } catch (error) {
//                 console.error('Pengiriman survei gagal:', error);

//                 // Jika koneksi terputus saat fetch, simpan sebagai antrean.
//                 if (!navigator.onLine || error instanceof TypeError) {
//                     draft.pending = true;
//                     draft.updatedAt = Date.now();

//                     await saveSurveyDraft(draft);

//                     showStatus(
//                         'Koneksi terputus. Survei dan foto berhasil disimpan offline. Menunggu sinkronisasi.'
//                     );

//                     showOfflinePopup();
//                 } else {
//                     showStatus(
//                         `Survei belum berhasil dikirim: ${error.message}. Data tetap tersimpan sebagai draft.`
//                     );
//                 }
//             }
//         } catch (error) {
//             console.error('Proses submit survei gagal:', error);

//             showStatus(
//                 'Gagal menyimpan survei ke perangkat. Survei belum dikirim.'
//             );
//         } finally {
//             submitting = false;
//             submit.disabled = false;
//         }
//     });

//     // ==================================================
//     // ONLINE / OFFLINE
//     // ==================================================

//     window.addEventListener('online', () => {
//         showStatus(
//             'Koneksi internet kembali. Memulai sinkronisasi...'
//         );

//         syncPendingSurveys();
//     });

//     window.addEventListener('offline', () => {
//         showStatus(
//             'Koneksi internet terputus. Draft tetap tersimpan di perangkat.'
//         );
//     });

//     window.addEventListener('pageshow', () => {
//         if (!submitting) {
//             submit.disabled = false;
//         }
//     });

//     // Coba sinkronisasi antrean ketika halaman dibuka.
//     if (navigator.onLine) {
//         syncPendingSurveys();
//     }   
// }

async function setUpSurveyForm(fields) {
    const submit = fields.querySelector('[data-survey-submit]');
    const uuidInput = fields.querySelector('[data-survey-client-uuid]');
    const status = fields.querySelector('[data-survey-sync-status]');

    // Popup notifikasi ketika survei berhasil disimpan secara offline.
 const offlinePopup = document.querySelector(
    '[data-survey-offline-popup]'
);

const offlinePopupButton = offlinePopup?.querySelector(
    '[data-survey-offline-popup-close]'
);


function showOfflinePopup() {
    if (offlinePopup && !offlinePopup.open) {
        offlinePopup.showModal();
    }
}

// offlinePopupButton?.addEventListener('click', () => {
//     if (offlinePopup?.open) {
//         offlinePopup.close();
//     }

//     window.location.assign(
//         fields.dataset.surveyIndexUrl
//     );
//     window.location.reload();
// });
offlinePopupButton?.addEventListener('click', () => {
    if (offlinePopup?.open) {
        offlinePopup.close();
    }

    // Tandai agar form berikutnya dibuka dalam keadaan kosong.
    sessionStorage.setItem('survey_create_new_form', 'true');

    // Arahkan ke halaman daftar survei.
    window.location.assign(fields.dataset.surveyIndexUrl);
});

    function showOfflinePopup() {
        if (offlinePopup && !offlinePopup.open) {
            offlinePopup.showModal();
        }
    }

//    offlinePopupButton?.addEventListener('click', () => {
//     if (offlinePopup?.open) {
//         offlinePopup.close();
//     }

//     window.location.reload();
// });

    const userId = fields.dataset.surveyUser;
    const buildingType = fields.elements.tipe_bangunan;

    const fileInputs = Array.from(
        fields.querySelectorAll('input[type="file"][name]')
    );

    setUpLocation(fields);

    // Nonaktifkan validasi bawaan agar foto yang tersimpan
    // di IndexedDB tetap dapat digunakan setelah halaman dimuat ulang.
    fields.noValidate = true;

    let saveTimer;
    let restoring = true;
    let submitting = false;
    let syncing = false;

    let savedPhotos = {};

    function showStatus(message) {
        if (status) {
            status.textContent = message;
        }
    }

    function getDraftKey() {
        return `${userId}:${uuidInput.value}`;
    }

    // Ambil seluruh input teks/select/textarea.
    function collectFormData() {
        const data = {};

        for (const element of Array.from(fields.elements)) {
            if (!element.name) continue;

            if (
                element.type === 'file' ||
                element.type === 'submit' ||
                element.type === 'button' ||
                element.type === 'reset'
            ) {
                continue;
            }

            if (
                element.type === 'checkbox' ||
                element.type === 'radio'
            ) {
                if (!element.checked) continue;
            }

            if (element.name in data) {
                if (!Array.isArray(data[element.name])) {
                    data[element.name] = [data[element.name]];
                }

                data[element.name].push(element.value);
            } else {
                data[element.name] = element.value;
            }
        }

        return data;
    }

    // Pulihkan data form.
    function restoreFormData(data = {}) {
        for (const [name, value] of Object.entries(data)) {
            const element = fields.elements.namedItem(name);

            if (!element) continue;

            if (element instanceof RadioNodeList) {
                for (const radio of Array.from(element)) {
                    radio.checked = radio.value === value;
                }

                continue;
            }

            if (element.type === 'checkbox') {
                element.checked = value === 'on' || value === true;
                continue;
            }

            if (element.type === 'radio') {
                element.checked = element.value === value;
                continue;
            }

            element.value = value ?? '';
        }
    }

    // Ambil foto dari input atau pertahankan foto lama.
    function collectPhotos() {
        const photos = { ...savedPhotos };

        for (const input of fileInputs) {
            const file = input.files?.[0];

            if (file) {
                photos[input.name] = file;
            }
        }

        return photos;
    }

    async function saveCurrentDraft(pending = false) {
        if (restoring) return;

        const clientUuid = uuidInput.value;
        const key = getDraftKey();

        // Pertahankan status antrean jika draft sebelumnya sudah offline.
        const previousDraft = await getSurveyDraft(key);

        const draft = {
            key,
            userId,
            clientUuid,
            data: collectFormData(),
            photos: collectPhotos(),
            updatedAt: Date.now(),
            synced: false,
            pending: pending || previousDraft?.pending === true,
        };

        await saveSurveyDraft(draft);

        savedPhotos = draft.photos;

        return draft;
    }

    function scheduleSave() {
        if (restoring || submitting) return;

        showStatus('Menyimpan draft...');

        clearTimeout(saveTimer);

        saveTimer = setTimeout(async () => {
            try {
                await saveCurrentDraft();
                showStatus('Draft tersimpan di perangkat.');
            } catch (error) {
                console.error('Gagal menyimpan draft:', error);

                showStatus(
                    'Draft gagal disimpan. Periksa penyimpanan perangkat.'
                );
            }
        }, SURVEY_SYNC_DELAY);
    }

    // Validasi form, termasuk foto yang sudah tersimpan offline.
    function validateSurveyForm(draftPhotos = {}) {
        if (!buildingType.value.trim()) {
            buildingType.setCustomValidity('Isi tipe bangunan.');
            buildingType.reportValidity();
            return false;
        }

        buildingType.setCustomValidity('');

        for (const element of Array.from(fields.elements)) {
            if (
                !element.willValidate ||
                element.type === 'file'
            ) {
                continue;
            }

            if (!element.checkValidity()) {
                element.reportValidity();
                return false;
            }
        }

        for (const input of fileInputs) {
            if (!input.required) continue;

            const hasNewFile = Boolean(input.files?.[0]);
            const hasSavedFile = Boolean(draftPhotos[input.name]);

            if (!hasNewFile && !hasSavedFile) {
                showStatus(`Foto ${input.name} belum dipilih.`);
                input.focus();
                return false;
            }
        }

        return true;
    }

    // Bentuk FormData untuk dikirim ke Laravel.
    function buildSubmissionData(draft) {
        const formData = new FormData(fields);

        // Hilangkan file kosong dari form.
        for (const input of fileInputs) {
            formData.delete(input.name);

            const file = draft.photos?.[input.name];

            if (file) {
                formData.append(
                    input.name,
                    file,
                    file.name || `${input.name}.jpg`
                );
            }
        }

        // Pastikan UUID tetap sama.
        formData.set('client_uuid', draft.clientUuid);

        return formData;
    }

    // Kirim satu survei ke Laravel.
    async function syncOneDraft(draft) {
        const formData = buildSubmissionData(draft);

        console.log('[SURVEY SYNC] URL:', fields.action);
        console.log('[SURVEY SYNC] Online:', navigator.onLine);
        console.log('[SURVEY SYNC] UUID:', draft.clientUuid);
        console.log('[SURVEY SYNC] Photos:', draft.photos);

        try {
            const response = await fetch(fields.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            console.log('[SURVEY SYNC] HTTP Status:', response.status);
            console.log('[SURVEY SYNC] Response URL:', response.url);

            let result;

            try {
                result = await response.json();
            } catch {
                throw new Error('Respons server bukan JSON yang valid.');
            }

            console.log('[SURVEY SYNC] Response:', result);

            if (!response.ok || result.status !== true) {
                throw new Error(
                    result.message || `HTTP Error ${response.status}`
                );
            }

            // Hapus draft hanya jika server mengonfirmasi berhasil.
            await deleteSurveyDraft(draft.key);

            console.log('[SURVEY SYNC] Berhasil:', draft.clientUuid);

            return result;

        } catch (error) {
            console.error('[SURVEY SYNC] Fetch Error:', error);
            console.error('[SURVEY SYNC] Error Name:', error.name);
            console.error('[SURVEY SYNC] Error Message:', error.message);

            throw error;
        }
    }

    // Sinkronisasi antrean survei milik akun yang sedang login.
    async function syncPendingSurveys() {
        // Cegah proses sinkronisasi berjalan bersamaan.
        if (!navigator.onLine || submitting || syncing) return;

        syncing = true;

        try {
            const drafts = await getAllSurveyDrafts();

            const pendingDrafts = drafts
                .filter(draft => draft.userId === userId)
                .filter(draft => draft.pending === true)
                .sort((a, b) => a.updatedAt - b.updatedAt);

            if (!pendingDrafts.length) return;

            showStatus(
                `Menyinkronkan ${pendingDrafts.length} survei...`
            );

            for (const draft of pendingDrafts) {
                if (!navigator.onLine) {
                    showStatus(
                        'Koneksi terputus. Survei tetap tersimpan di perangkat dan menunggu sinkronisasi.'
                    );
                    return;
                }

                try {
                    // Draft hanya dihapus oleh syncOneDraft setelah
                    // Laravel mengonfirmasi status sukses.
                    await syncOneDraft(draft);

                    showStatus('Survei berhasil disinkronkan ke server.');
                } catch (error) {
                    console.error('Sinkronisasi survei gagal:', error);

                    showStatus(
                        `Sinkronisasi gagal: ${error.message}. Data tetap tersimpan di perangkat.`
                    );

                    return;
                }
            }

            showStatus(
                'Semua survei offline berhasil disinkronkan ke server.'
            );
        } catch (error) {
            console.error('Gagal membaca antrean survei:', error);

            showStatus(
                'Gagal memproses antrean survei. Data tetap tersimpan di perangkat.'
            );
        } finally {
            syncing = false;
        }
    }

    // ==================================================
    // RESTORE DRAFT
    // ==================================================

    // try {
    //     const previousDraft = await getLatestSurveyDraft(userId);

    //     if (previousDraft) {
    //         uuidInput.value = previousDraft.clientUuid;

    //         restoreFormData(previousDraft.data);

    //         savedPhotos = previousDraft.photos ?? {};

    //         if (previousDraft.pending) {
    //             showStatus(
    //                 'Survei offline dipulihkan. Menunggu sinkronisasi.'
    //             );
    //         } else {
    //             showStatus(
    //                 'Draft sebelumnya berhasil dipulihkan.'
    //             );
    //         }
    //     } else {
    //         showStatus('Draft belum disimpan.');
    //     }
    // } catch (error) {
    //     console.error('Gagal memulihkan draft:', error);

    //     showStatus(
    //         'Penyimpanan lokal tidak dapat diakses.'
    //     );
    // }
    

    // restoring = false;
    // submit.disabled = false;

    // ==================================================
// RESTORE DRAFT
// ==================================================

// const createNewForm = sessionStorage.getItem(
//     'survey_create_new_form'
// );

// if (createNewForm === 'true') {
//     sessionStorage.removeItem('survey_create_new_form');

//     // Form baru tanpa mengambil draft sebelumnya.
//     fields.reset();

//     // UUID baru untuk survei berikutnya.
//     uuidInput.value = crypto.randomUUID();

//     // Bersihkan foto dari memori form.
//     savedPhotos = {};

//     showStatus('Form survei baru siap diisi.');

// } else {
//     try {
//         const previousDraft = await getLatestSurveyDraft(userId);

//         if (previousDraft) {
//             uuidInput.value = previousDraft.clientUuid;
//             restoreFormData(previousDraft.data);
//             savedPhotos = previousDraft.photos ?? {};

//             showStatus('Draft sebelumnya berhasil dipulihkan.');
//         } else {
//             showStatus('Form survei baru siap diisi.');
//         }

//     } catch (error) {
//         console.error('Gagal memulihkan draft:', error);
//         showStatus('Penyimpanan lokal tidak dapat diakses.');
//     }
// }

// restoring = false;
// submit.disabled = false;
// ==================================================
// RESTORE DRAFT
// ==================================================

const createNewForm = sessionStorage.getItem(
    'survey_create_new_form'
);

if (createNewForm === 'true') {
    sessionStorage.removeItem('survey_create_new_form');

    // Kosongkan seluruh input tanpa menghapus data IndexedDB.
    for (const element of Array.from(fields.elements)) {
        if (
            element.type === 'hidden' ||
            element.type === 'submit' ||
            element.type === 'button' ||
            element.type === 'reset'
        ) {
            continue;
        }

        if (
            element.type === 'radio' ||
            element.type === 'checkbox'
        ) {
            element.checked = false;
        } else if (element.type === 'file') {
            element.value = '';
        } else if (element.tagName === 'SELECT') {
            element.selectedIndex = 0;
        } else {
            element.value = '';
        }

        element.setCustomValidity?.('');
    }

    // Buat UUID baru.
    uuidInput.value = crypto.randomUUID();

    // Bersihkan foto yang tersimpan di memori form.
    savedPhotos = {};

    showStatus('Form survei baru siap diisi.');

} else {
    try {
        const previousDraft = await getLatestSurveyDraft(userId);

        if (previousDraft) {
            uuidInput.value = previousDraft.clientUuid;

            restoreFormData(previousDraft.data);

            savedPhotos = previousDraft.photos ?? {};

            showStatus('Draft sebelumnya berhasil dipulihkan.');
        } else {
            showStatus('Form survei baru siap diisi.');
        }

    } catch (error) {
        console.error('Gagal memulihkan draft:', error);

        showStatus('Penyimpanan lokal tidak dapat diakses.');
    }
}

restoring = false;
submit.disabled = false;
    // ==================================================
    // AUTOSAVE
    // ==================================================

    fields.addEventListener('input', scheduleSave);
    fields.addEventListener('change', scheduleSave);

    buildingType.addEventListener('input', () => {
        buildingType.setCustomValidity('');
    });

    // ==================================================
    // SUBMIT
    // ==================================================

    fields.addEventListener('submit', async event => {
        event.preventDefault();

        if (submitting || syncing || submit.disabled) return;

        clearTimeout(saveTimer);

        submitting = true;
        submit.disabled = true;

        try {
            // 1. Simpan data dan foto ke IndexedDB terlebih dahulu.
            const draft = await saveCurrentDraft(false);

            if (!draft) {
                throw new Error('Draft survei tidak berhasil dibuat.');
            }

            // 2. Validasi form dan foto.
            if (!validateSurveyForm(draft.photos)) {
                return;
            }

            // 3. Jika offline, tandai sebagai antrean dan hentikan proses.
            if (!navigator.onLine) {
                draft.pending = true;
                draft.updatedAt = Date.now();

                await saveSurveyDraft(draft);

                showStatus(
                    'Survei dan foto berhasil disimpan offline. Menunggu sinkronisasi ketika internet tersedia.'
                );

                showOfflinePopup();

                return;
            }

            // 4. Jika online, kirim ke Laravel.
            showStatus('Mengirim survei ke server...');

            try {
                const result = await syncOneDraft(draft);

                showStatus(
                    result.message || 'Survei berhasil disimpan ke server.'
                );

                // Arahkan ke halaman daftar survei setelah server sukses.
                window.location.assign(
                    new URL('/survey', window.location.origin).toString()
                );

                return;
            } catch (error) {
                console.error('Pengiriman survei gagal:', error);

                // Jika koneksi terputus saat fetch, simpan sebagai antrean.
                if (!navigator.onLine || error instanceof TypeError) {
                    draft.pending = true;
                    draft.updatedAt = Date.now();

                    await saveSurveyDraft(draft);

                    showStatus(
                        'Koneksi terputus. Survei dan foto berhasil disimpan offline. Menunggu sinkronisasi.'
                    );

                    showOfflinePopup();
                } else {
                    showStatus(
                        `Survei belum berhasil dikirim: ${error.message}. Data tetap tersimpan sebagai draft.`
                    );
                }
            }
        } catch (error) {
            console.error('Proses submit survei gagal:', error);

            showStatus(
                'Gagal menyimpan survei ke perangkat. Survei belum dikirim.'
            );
        } finally {
            submitting = false;
            submit.disabled = false;
        }
    });

    // ==================================================
    // ONLINE / OFFLINE
    // ==================================================

    // window.addEventListener('online', () => {
    //     showStatus(
    //         'Koneksi internet kembali. Memulai sinkronisasi...'
    //     );

    //     syncPendingSurveys();
    // });

    window.addEventListener('offline', () => {
        showStatus(
            'Koneksi internet terputus. Draft tetap tersimpan di perangkat.'
        );
    });

    window.addEventListener('pageshow', () => {
        if (!submitting) {
            submit.disabled = false;
        }
    });

    // Coba sinkronisasi antrean ketika halaman dibuka.
    // if (navigator.onLine) {
    //     syncPendingSurveys();
    // }
}
// ======================================================
// GLOBAL SYNC LISTENER
// ======================================================

document.addEventListener('DOMContentLoaded', () => {
    if (navigator.onLine) {
        syncPendingSurveysGlobal();
    }
});

// Ketika koneksi internet kembali.
window.addEventListener('online', () => {
    console.log('[GLOBAL SURVEY SYNC] Internet kembali.');

    syncPendingSurveysGlobal();
});

// Ketika halaman kembali dibuka dari cache browser.
window.addEventListener('pageshow', () => {
    if (navigator.onLine) {
        syncPendingSurveysGlobal();
    }
});
// ======================================================
// INISIALISASI HALAMAN
// ======================================================

const surveyList = document.querySelector('[data-survey-index]');

if (surveyList) {
    const draftTersimpan = surveyList.dataset.surveyDraftTersimpan;

    if (draftTersimpan) {
        deleteSurveyDraft(draftTersimpan).catch(error => {
            console.error(
                'Gagal menghapus draft survei:',
                error
            );
        });
    }

    const table = surveyList.querySelector('[data-survey-table]');

    if (table) {
        enhanceTable(table);
    }
}

const surveyForm = document.querySelector('[data-survey-form]');

if (surveyForm) {
    const submit = surveyForm.querySelector('[data-survey-submit]');
    const status = surveyForm.querySelector('[data-survey-sync-status]');

    setUpSurveyForm(surveyForm).catch(error => {
        console.error('[Survey] Gagal inisialisasi form:', error);

        if (status) {
            status.textContent =
                'Form survei gagal diinisialisasi. Periksa Console browser.';
        }

        if (submit) {
            submit.disabled = false;
        }
    });
}

document
    .querySelector('[data-survey-confirmation-title]')
    ?.focus();