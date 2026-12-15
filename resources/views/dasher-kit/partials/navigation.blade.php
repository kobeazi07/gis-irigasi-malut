@php
    $pageNumber = max(1, min(4, request()->integer('page', 1)));
    $paginationUrl = fn(int $page) => route('HalamanDashboard', ['page' => $page]) . '#navigation';
    $pages = collect(range(1, 4))->mapWithKeys(fn(int $page) => [$page => $paginationUrl($page)])->all();
    $tabs = ['home' => 'Home', 'profile' => 'Profile', 'contact' => 'Contact'];
    $avatar = asset('assets/dasher-kit/avatar.png');
    $profileLinks = [
        ['label' => 'My Profile', 'href' => '#dasher-kit-profile'],
        ['label' => 'Settings', 'href' => '#form-controls'],
        ['label' => 'Notifications', 'href' => '#dasher-kit-notifications-example'],
    ];
    $sidebarLinks = [
        [
            'label' => 'Ecommerce',
            'href' => '#dashboard',
            'path' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        ],
        ['label' => 'Pages', 'href' => '#foundations', 'path' => 'M6 3h8l4 4v14H6zM14 3v5h4'],
        ['label' => 'Menu Level', 'href' => '#navigation', 'path' => 'M4 6h16M4 12h11M4 18h7'],
    ];
@endphp

<div class="dasher:grid dasher:gap-4">
    <article class="dasher-specimen" data-dasher-specimen="6320">
        <h3 class="dasher-specimen-title">Top bar</h3>
        <x-dasher.top-bar class="dasher:rounded-control dasher:border dasher:border-divider">
            <x-slot:start>
                <x-dasher.button href="#dasher-kit-sidebar-sample" icon-only aria-label="Sidebar sample">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" class="dasher:size-5">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                </x-dasher.button>
            </x-slot:start>
            <x-dasher.button variant="outline" type="button" aria-label="Open search" aria-controls="dasher-kit-search"
                aria-expanded="false" data-dasher-dialog-trigger data-dasher-search-shortcut class="dasher:min-w-0">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                    stroke-linecap="round" class="dasher:size-4 dasher:shrink-0">
                    <circle cx="10.5" cy="10.5" r="5.5" />
                    <path d="m15 15 4 4" />
                </svg>
                <span class="dasher:hidden dasher:sm:inline">Search</span>
                <kbd
                    class="dasher:hidden dasher:rounded-badge dasher:bg-subtle dasher:px-1 dasher:text-kit-small dasher:md:inline">Ctrl
                    K</kbd>
            </x-dasher.button>
            <x-slot:actions>
                <x-dasher.dropdown variant="theme" label="Theme options">
                    <x-slot:trigger>
                        <span class="dasher:grid dasher:size-9 dasher:place-items-center">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" class="dasher:size-4">
                                <circle cx="12" cy="12" r="4" />
                                <path
                                    d="M12 2v2m0 16v2M2 12h2m16 0h2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4m0-14.2-1.4 1.4M6.3 17.7l-1.4 1.4" />
                            </svg>
                        </span>
                    </x-slot:trigger>
                </x-dasher.dropdown>
                <x-dasher.button icon-only aria-label="Open notifications" aria-controls="dasher-kit-notifications"
                    aria-expanded="false" data-dasher-dialog-trigger>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" class="dasher:size-5">
                        <path d="M6 9a6 6 0 1 1 12 0c0 6 2.5 6 2.5 8H3.5C3.5 15 6 15 6 9m4 11a2 2 0 0 0 4 0" />
                    </svg>
                </x-dasher.button>
                <x-dasher.dropdown name="John Carter" handle="@johncarter" :$avatar :items="$profileLinks">
                    <x-slot:trigger>
                        <x-dasher.avatar size="sm" :src="$avatar" name="John Carter profile" />
                    </x-slot:trigger>
                </x-dasher.dropdown>
            </x-slot:actions>
        </x-dasher.top-bar>
    </article>
    <div class="dasher-specimen-grid">
        <article class="dasher-specimen" data-dasher-specimen="6184">
            <h3 class="dasher-specimen-title">Breadcrumb</h3>
            <x-dasher.breadcrumb :items="[
                ['label' => 'Dasher', 'href' => '#foundations'],
                ['label' => 'Components', 'href' => '#dashboard'],
                ['label' => 'Navigation'],
            ]" />
        </article>
        <article class="dasher-specimen" data-dasher-specimen="6192">
            <h3 class="dasher-specimen-title">Pagination</h3>
            <x-dasher.pagination :$pages :current="$pageNumber" :previous="$pageNumber > 1 ? $paginationUrl($pageNumber - 1) : null" :next="$pageNumber < 4 ? $paginationUrl($pageNumber + 1) : null" />
        </article>
        @foreach ([6209 => 'pills', 6219 => 'line', 6229 => 'bordered'] as $id => $variant)
            <article class="dasher-specimen" data-dasher-specimen="{{ $id }}">
                <h3 class="dasher-specimen-title">Tabs · {{ ucfirst($variant) }}</h3>
                <x-dasher.tabs :id="'kit-tabs-' . $id" :$tabs :$variant :label="ucfirst($variant) . ' tabs'"
                    panel-class="dasher:py-3 dasher:text-dashboard-label">
                    <x-slot:panelHome>Home content</x-slot:panelHome>
                    <x-slot:panelProfile>Profile content</x-slot:panelProfile>
                    <x-slot:panelContact>Contact content</x-slot:panelContact>
                </x-dasher.tabs>
            </article>
        @endforeach
        <article id="dasher-kit-profile" class="dasher-specimen dasher:scroll-mt-20" data-dasher-specimen="6240">
            <h3 class="dasher-specimen-title">Dropdown · Profile</h3>
            <x-dasher.dropdown name="John Carter" handle="@johncarter" :$avatar :items="$profileLinks" open preview />
        </article>
        <article class="dasher-specimen" data-dasher-specimen="6295">
            <h3 class="dasher-specimen-title">Dropdown · Theme</h3>
            <x-dasher.dropdown variant="theme" open preview />
        </article>
        <article id="dasher-kit-sidebar-sample" class="dasher-specimen dasher:scroll-mt-20" data-dasher-specimen="6364">
            <h3 class="dasher-specimen-title">Sidebar</h3>
            <x-dasher.sidebar>
                <x-slot:brand>
                    <a href="#foundations"
                        class="dasher:mb-3 dasher:flex dasher:items-center dasher:gap-2 dasher:p-2 dasher:text-lg dasher:font-bold">
                        <img src="{{ asset('assets/dasher-kit/logo.png') }}" width="28" height="28"
                            alt=""> Dasher
                    </a>
                </x-slot:brand>
                <x-slot:navigation>
                    <ul class="dasher:space-y-1">
                        @foreach ($sidebarLinks as $item)
                            <li>
                                <x-dasher.nav-item :label="$item['label']" :href="$item['href']" :active="$loop->first">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                        class="dasher:size-5 dasher:shrink-0">
                                        <path d="{{ $item['path'] }}" />
                                    </svg>
                                </x-dasher.nav-item>
                            </li>
                        @endforeach
                        <li><x-dasher.nav-item label="Disabled" /></li>
                    </ul>
                </x-slot:navigation>
            </x-dasher.sidebar>
        </article>
        <article class="dasher-specimen" data-dasher-specimen="6417">
            <h3 class="dasher-specimen-title">Search modal</h3>
            <x-dasher.button type="button" variant="outline" aria-controls="dasher-kit-search"
                aria-expanded="false" data-dasher-dialog-trigger>Open search</x-dasher.button>
            <x-dasher.search-modal id="dasher-kit-search" label="Search catalog">
                <ul class="dasher:grid dasher:gap-1">
                    @foreach (['Foundations', 'Dashboard', 'Navigation', 'Actions', 'Form controls'] as $result)
                        @php($anchor = strtolower(str_replace(' ', '-', $result)))
                        <li data-dasher-search-result>
                            <a href="#{{ $anchor }}"
                                class="dasher:block dasher:rounded-control dasher:px-3 dasher:py-2 dasher:text-primary-text dasher:hover:bg-subtle">{{ $result }}</a>
                        </li>
                    @endforeach
                </ul>
                <p hidden data-dasher-search-empty class="dasher:px-3 dasher:py-2 dasher:text-muted"
                    aria-live="polite">No matching sections</p>
            </x-dasher.search-modal>
        </article>
        <article class="dasher-specimen" data-dasher-specimen="6423">
            <h3 class="dasher-specimen-title">Notification item</h3>
            <ul>
                <x-dasher.notification-item message="New message from John Doe" time="2 minutes ago" :$avatar
                    unread />
            </ul>
        </article>
        <article id="dasher-kit-notifications-example" class="dasher-specimen dasher:scroll-mt-20"
            data-dasher-specimen="6433">
            <h3 class="dasher-specimen-title">Notifications panel</h3>
            <x-dasher.button type="button" variant="outline" aria-controls="dasher-kit-notifications"
                aria-expanded="false" data-dasher-dialog-trigger>Open notifications</x-dasher.button>
            <x-dasher.notifications-panel id="dasher-kit-notifications">
                <x-slot:actions>
                    <x-dasher.button icon-only aria-label="Mark all as read" data-dasher-read-all>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" class="dasher:size-5">
                            <path d="m3 12 5 5L19 6m-7 11 9-9" />
                        </svg>
                    </x-dasher.button>
                </x-slot:actions>
                <x-slot:panelAll>
                    <ul>
                        <x-dasher.notification-item message="New message from John Doe" time="2 minutes ago" unread />
                        <x-dasher.notification-item message="Your password will expire soon" time="2 minutes ago"
                            unread />
                        <x-dasher.notification-item message="Alice uploaded a new profile picture"
                            time="3 minutes ago" :$avatar />
                    </ul>
                </x-slot:panelAll>
                <x-slot:panelFollowing>
                    <ul><x-dasher.notification-item message="Alice uploaded a new profile picture"
                            time="3 minutes ago" :$avatar /></ul>
                </x-slot:panelFollowing>
                <x-slot:panelArchive>
                    <p class="dasher:p-5 dasher:text-muted">No archived notifications.</p>
                </x-slot:panelArchive>
                <x-slot:footer>
                    <x-dasher.button data-dasher-select-tab="dasher-kit-notifications-tabs-tab-all">View
                        All</x-dasher.button>
                </x-slot:footer>
            </x-dasher.notifications-panel>
        </article>
    </div>
</div>
