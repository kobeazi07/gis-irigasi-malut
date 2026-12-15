@extends('dashboard-static.layout')

@section('title', 'Edit User')

@section('content')
    @include('dashboard.pages.users.style')

    <div class="users-page dasher:grid dasher:gap-5">

        <x-dasher.breadcrumb :items="[['label' => 'Manajemen User', 'url' => route('HalamanAdminUsers')], ['label' => 'Edit User']]" />

        <header>
            <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading">
                Edit User
            </h1>

            <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                Perbarui informasi akun pengguna.
            </p>
        </header>

        <x-dasher.card>
            <form action="{{ route('UpdateUser', $user->id) }}" method="POST" class="users-form">

                @csrf
                @method('PUT')

                <div class="users-form-grid">

                    {{-- Nama --}}
                    <div class="users-field">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama lengkap" required>
                        @error('name')
                            <span class="users-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Username --}}
                    <div class="users-field">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}"
                            placeholder="Masukkan username" required>
                        @error('username')
                            <span class="users-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="users-field">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan email" required>
                        @error('email')
                            <span class="users-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="users-field">
                        <label for="role">Role</label>
                        <select name="role" id="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>
                                Admin
                            </option>
                            <option value="surveyor" @selected(old('role', $user->role) === 'surveyor')>
                                Surveyor
                            </option>
                        </select>
                        @error('role')
                            <span class="users-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="users-field">
                        <label for="password">
                            Password Baru
                            <span style="font-weight: 400; color: #64748b;">
                                (Opsional)
                            </span>
                        </label>

                        <input type="password" name="password" id="password"
                            placeholder="Kosongkan jika tidak ingin mengubah password" autocomplete="new-password">

                        <small style="color: #64748b; font-size: 12px;">
                            Isi hanya jika ingin mengganti password pengguna.
                        </small>

                        @error('password')
                            <span class="users-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div class="users-form-actions">

                    <a href="{{ route('HalamanAdminUsers') }}" class="users-btn users-btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        Batal
                    </a>

                    <button type="submit" class="users-btn users-btn-primary">
                        <i class="bi bi-check-lg"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </x-dasher.card>

    </div>
@endsection
