<div class="dasher:grid dasher:gap-5" data-survey-confirmation hidden>
    <x-dasher.breadcrumb :items="[
        ['label' => 'Survei', 'href' => route('dashboard-static.survey.index')],
        ['label' => 'Survei terkirim'],
    ]" />

    <x-dasher.card>
        <div class="dasher:grid dasher:justify-items-start dasher:gap-3">
            <h1 class="dasher:text-2xl dasher:font-bold dasher:text-heading" tabindex="-1" data-survey-confirmation-title>Survei berhasil dikirim</h1>
            <x-dasher.badge tone="success">Terkirim</x-dasher.badge>
            <p class="dasher:text-dashboard-label dasher:text-muted">Contoh konfirmasi setelah pengiriman.</p>
            <dl class="dasher:w-full dasher:border-t dasher:border-divider dasher:pt-3">
                <dt class="dasher:text-dashboard-label dasher:text-muted">Object ID contoh</dt>
                <dd class="dasher:mt-1 dasher:text-lg dasher:font-bold dasher:tabular-nums">105</dd>
            </dl>
            <x-dasher.button variant="primary" :href="route('dashboard-static.survey.index')">Kembali ke daftar</x-dasher.button>
        </div>
    </x-dasher.card>
</div>
