<x-dasher.dialog id="survey-photo-dialog" title="Ambil foto" class="survey-photo-dialog">
    <div class="dasher:grid dasher:gap-3 dasher:px-4 dasher:pb-4">
        <div class="dasher:rounded-control dasher:bg-subtle dasher:px-3 dasher:py-2">
            <p class="dasher:text-dashboard-label dasher:font-semibold dasher:text-heading" data-survey-photo-building></p>
            <p class="dasher:text-dashboard-small dasher:text-muted" data-survey-photo-id></p>
        </div>

        <input type="file" accept="image/*" capture="environment" aria-label="Buka kamera" data-survey-camera-input hidden>
        <input type="file" accept="image/*" aria-label="Pilih foto" data-survey-photo-input hidden>
        <p class="dasher:text-dashboard-small dasher:text-danger-text" role="alert" data-survey-photo-error hidden>Pilih file gambar yang dapat dibuka.</p>

        <div class="dasher:grid dasher:gap-2" data-survey-photo-choices>
            <x-dasher.button variant="primary" data-survey-open-camera>Buka kamera</x-dasher.button>
            <x-dasher.button variant="outline" data-survey-pick-photo>Pilih foto</x-dasher.button>
        </div>

        <div class="dasher:grid dasher:gap-3" data-survey-photo-preview hidden>
            <img alt="Pratinjau foto survei" class="dasher:aspect-[4/3] dasher:w-full dasher:rounded-control dasher:bg-subtle dasher:object-contain" data-survey-photo-image>
            <x-dasher.button variant="primary" data-survey-use-photo disabled>Gunakan foto</x-dasher.button>
            <x-dasher.button variant="outline" data-survey-change-photo>Ganti foto</x-dasher.button>
        </div>
    </div>
</x-dasher.dialog>
