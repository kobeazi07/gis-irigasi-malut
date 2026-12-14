export function setUpFormGeolocation(form) {
    const button = form.querySelector('[data-form-gps]');
    const label = button.querySelector('[data-form-gps-label]');
    const error = form.querySelector('[data-form-gps-error]');
    const status = form.querySelector('[data-form-gps-status]');
    const latitude = form.elements.lintang;
    const longitude = form.elements.bujur;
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
        status.textContent = '';
        if (!window.isSecureContext || !navigator.geolocation) {
            showLocationError();
            return;
        }

        const editsAtStart = coordinateEdits;
        button.disabled = true;
        error.hidden = true;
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
