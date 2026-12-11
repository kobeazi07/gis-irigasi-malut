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
            { targets: section.querySelector('[data-survey-actions]') ? [0, -1] : 0, orderable: false, searchable: false },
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

function setUpSignature(canvas, clearButton) {
    const context = canvas.getContext('2d');
    const error = document.getElementById('survey-signature-error');
    const cursor = canvas.parentElement.querySelector('[data-survey-signature-cursor]');
    const status = document.querySelector('[data-survey-signature-status]');
    const keyboardPoint = { x: canvas.width * 0.2, y: canvas.height * 0.5 };
    const directions = { ArrowLeft: [-6, 0], ArrowRight: [6, 0], ArrowUp: [0, -6], ArrowDown: [0, 6] };
    let activePointer;
    let signed = false;

    function drawSegment(from, to) {
        context.beginPath();
        context.moveTo(from.x, from.y);
        context.lineTo(to.x, to.y);
        context.stroke();
        signed = true;
        clearButton.disabled = false;
        canvas.removeAttribute('aria-invalid');
        error.hidden = true;
    }

    context.strokeStyle = getComputedStyle(canvas).getPropertyValue('--dasher-primary').trim();
    context.lineWidth = 2.5;
    context.lineCap = 'round';

    function point(event) {
        const rect = canvas.getBoundingClientRect();
        return {
            x: (event.clientX - rect.left) * canvas.width / rect.width,
            y: (event.clientY - rect.top) * canvas.height / rect.height,
        };
    }

    canvas.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || activePointer) return;

        canvas.setPointerCapture(event.pointerId);
        activePointer = { id: event.pointerId, ...point(event) };
    });

    canvas.addEventListener('pointermove', (event) => {
        if (activePointer?.id !== event.pointerId) return;

        const { x, y } = point(event);
        if (Math.hypot(x - activePointer.x, y - activePointer.y) < 1) return;

        drawSegment(activePointer, { x, y });
        activePointer = { id: event.pointerId, x, y };
    });

    canvas.addEventListener('lostpointercapture', (event) => {
        if (activePointer?.id === event.pointerId) activePointer = undefined;
    });

    canvas.addEventListener('keydown', (event) => {
        if (event.key === ' ') {
            event.preventDefault();
            if (!event.repeat) {
                const isDrawing = cursor.toggleAttribute('data-drawing');
                status.textContent = isDrawing ? 'Penanda menggambar.' : 'Penanda siap dipindahkan.';
            }
            return;
        }
        if (!Object.hasOwn(directions, event.key)) return;

        event.preventDefault();
        const [horizontal, vertical] = directions[event.key];
        const next = {
            x: Math.max(0, Math.min(canvas.width, keyboardPoint.x + horizontal)),
            y: Math.max(0, Math.min(canvas.height, keyboardPoint.y + vertical)),
        };
        if (cursor.hasAttribute('data-drawing') && (next.x !== keyboardPoint.x || next.y !== keyboardPoint.y)) {
            drawSegment(keyboardPoint, next);
        }
        Object.assign(keyboardPoint, next);
        cursor.style.left = `${next.x / canvas.width * 100}%`;
        cursor.style.top = `${next.y / canvas.height * 100}%`;
    });

    canvas.addEventListener('blur', () => { cursor.removeAttribute('data-drawing'); });
    clearButton.addEventListener('click', () => {
        context.clearRect(0, 0, canvas.width, canvas.height);
        signed = false;
        clearButton.disabled = true;
        canvas.focus();
    });

    return () => {
        if (signed) return true;

        error.hidden = false;
        canvas.setAttribute('aria-invalid', 'true');
        canvas.focus();
        return false;
    };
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

function setUpSurveyForm(fields) {
    const canvas = fields.querySelector('[data-survey-signature]');
    const submit = fields.querySelector('[data-survey-submit]');
    const signatureError = fields.querySelector('#survey-signature-error');
    const verifySignature = setUpSignature(
        canvas,
        fields.querySelector('[data-survey-signature-clear]'),
    );

    setUpLocation(fields);

    const buildingType = fields.elements.tipe_bangunan;
    buildingType.addEventListener('input', () => buildingType.setCustomValidity(''));

    fields.addEventListener('submit', (event) => {
        event.preventDefault();
        if (submit.disabled) return;

        if (!buildingType.value.trim()) {
            buildingType.setCustomValidity('Isi tipe bangunan.');
            buildingType.reportValidity();
            return;
        }
        if (!verifySignature()) return;

        submit.disabled = true;
        canvas.toBlob((signature) => {
            if (!signature) {
                signatureError.textContent = 'Tanda tangan gagal disiapkan. Gambar ulang tanda tangan.';
                signatureError.hidden = false;
                canvas.focus();
                submit.disabled = false;
                return;
            }

            fields.addEventListener('formdata', ({ formData }) => {
                formData.set('tanda_tangan', signature, 'tanda-tangan.png');
            }, { once: true });
            fields.submit();
        }, 'image/png');
    });

    submit.disabled = false;
    window.addEventListener('pageshow', () => { submit.disabled = false; });
}

const surveyList = document.querySelector('[data-survey-index]');
if (surveyList) {
    if (surveyList.querySelector('#survey-photo-dialog')) setUpPhotoDialog(surveyList);
    const table = surveyList.querySelector('[data-survey-table]');
    if (table) enhanceTable(table);
}

const surveyForm = document.querySelector('[data-survey-form]');
if (surveyForm) setUpSurveyForm(surveyForm);
document.querySelector('[data-survey-confirmation-title]')?.focus();
