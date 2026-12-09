@props(['id', 'title' => 'Notifications', 'tabs' => ['all' => 'All', 'following' => 'Following', 'archive' => 'Archive']])

<x-dasher.dialog :id="$id" :title="$title" data-dasher-notifications {{ $attributes->class('dasher:md:w-[25rem]') }}>
    @isset($actions)
        <x-slot:actions>{{ $actions }}</x-slot:actions>
    @endisset

    <x-dasher.tabs :id="$id.'-tabs'" :tabs="$tabs" :label="$title" panel-class="dasher:max-h-[55dvh] dasher:overflow-y-auto">
        @foreach ($tabs as $key => $tab)
            @php($panel = 'panel'.ucfirst($key))
            <x-slot :name="$panel">{{ ${$panel} ?? '' }}</x-slot>
        @endforeach
    </x-dasher.tabs>

    @isset($footer)
        <footer class="dasher:border-t dasher:border-divider dasher:px-5 dasher:py-3 dasher:text-center dasher:text-dashboard-label">
            {{ $footer }}
        </footer>
    @endisset
</x-dasher.dialog>
