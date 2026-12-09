@props(['title'])

<section {{ $attributes->class(['dasher:min-w-0 dasher:rounded-section dasher:p-7 dasher:text-heading dasher:[background:linear-gradient(140deg,var(--dasher-kit-color-danger-lighter),var(--dasher-kit-color-primary-lighter))]']) }}>
    <h3 class="dasher:text-2xl dasher:font-bold">{{ $title }}</h3>
    <p class="dasher:mt-1.5 dasher:max-w-[28rem] dasher:text-dashboard-label">{{ $slot }}</p>
    @isset($action)
        <div class="dasher:mt-4">{{ $action }}</div>
    @endisset
</section>
