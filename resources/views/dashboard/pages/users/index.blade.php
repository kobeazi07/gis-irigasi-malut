@extends('dashboard-static.layout')

@section('title', 'Manajemen User')

@section('content')
    @include('dashboard.pages.users.style')
    <div class="dasher:grid dasher:gap-5">

        <x-dasher.breadcrumb :items="[['label' => 'Manajemen User']]" />

        <header class="dasher:flex dasher:flex-wrap dasher:items-center dasher:justify-between dasher:gap-4">
            <div>
                <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">
                    Manajemen User
                </h1>
                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                    Kelola akun administrator dan surveyor.
                </p>
            </div>

            <x-dasher.button variant="primary" :href="route('TambahUser')">
                <svg class="dasher:size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M8 3v10M3 8h10" />
                </svg>
                Tambah User
            </x-dasher.button>
        </header>

        @if (session('success'))
            <x-dasher.card>
                <p class="dasher:text-sm dasher:text-green-700">
                    {{ session('success') }}
                </p>
            </x-dasher.card>
        @endif

        @if (session('error'))
            <x-dasher.card>
                <p class="dasher:text-sm dasher:text-red-600">
                    {{ session('error') }}
                </p>
            </x-dasher.card>
        @endif

        @if ($users->count() > 0)

            <x-dasher.table caption="Daftar User" variant="survey">

                <x-slot:head>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Username</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </x-slot:head>

                @foreach ($users as $user)
                    <tr>
                        <td class="dasher:tabular-nums">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <span class="dasher:font-semibold dasher:text-heading">
                                {{ $user->name }}
                            </span>
                        </td>

                        <td>{{ $user->username }}</td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <x-dasher.badge :tone="$user->role === 'admin' ? 'success' : 'primary'">
                                {{ ucfirst($user->role) }}
                            </x-dasher.badge>
                        </td>

                        <td>
                            <div class="dasher:flex dasher:items-center dasher:justify-center dasher:gap-2"
                                style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                {{-- Edit --}}
                                <a href="{{ route('EditUser', $user->id) }}" class="btn btn-sm btn-outline-warning"
                                    title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                    </svg>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('HapusUser', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" viewBox="0 0 16 16">
                                            <path
                                                d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach

            </x-dasher.table>
        @else
            <x-dasher.card>
                <div class="dasher:py-6 dasher:text-center">
                    <p class="dasher:font-semibold dasher:text-heading">
                        Belum ada user.
                    </p>
                    <p class="dasher:mt-1 dasher:text-muted">
                        Silakan tambahkan akun admin atau surveyor.
                    </p>
                </div>
            </x-dasher.card>

        @endif

    </div>

@endsection
