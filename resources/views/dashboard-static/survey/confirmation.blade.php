<div class="dasher:grid dasher:gap-5">
    <x-dasher.breadcrumb :items="[
        ['label' => 'Survei', 'href' => route('survey.index')],
        ['label' => 'Survei terkirim'],
    ]" />

    <x-dasher.card>
        <div class="dasher:grid dasher:justify-items-start dasher:gap-3">
            <h1 class="dasher:text-2xl dasher:font-bold dasher:text-heading" tabindex="-1" data-survey-confirmation-title>Survei berhasil dikirim</h1>
            <x-dasher.badge tone="success">Terkirim</x-dasher.badge>
            <dl class="dasher:w-full dasher:border-t dasher:border-divider dasher:pt-3">
                <dt class="dasher:text-dashboard-label dasher:text-muted">ID Survei</dt>
                <dd class="dasher:mt-1 dasher:text-lg dasher:font-bold dasher:tabular-nums">{{ $idSurvei }}</dd>
            </dl>
            <x-dasher.button variant="primary" :href="route('survey.index')">Kembali ke daftar</x-dasher.button>
        </div>
    </x-dasher.card>
</div>
