@extends('layouts.backend.main')

@section('title', 'Profil Saya')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Profil Administrator</h1>
            <p>Kelola nama dan foto profil akun.</p>
        </div>
    </div>

    @include('layouts.notifikasi')

    <div class="admin-card admin-form-card">
        <div class="card border-0">
            <div class="card-body p-4">
                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" data-submit-loading>
                    @csrf
                    @method('PATCH')

                    <div class="d-flex align-items-center gap-4 mb-4">
                        @if (Auth::user()->profile_photo)
                            <img id="profile-preview" class="profile-photo-preview" src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="{{ Auth::user()->name }}">
                        @else
                            <span id="profile-preview" class="account-avatar profile-photo-preview">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <strong class="d-block mb-1">{{ Auth::user()->name }}</strong>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Administrator</label>
                        <input id="name" type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                            class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="profile_photo" class="form-label">Foto Profil</label>
                        <input id="profile_photo" type="file" name="profile_photo"
                            class="form-control @error('profile_photo') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp" data-preview-target="#profile-preview">
                        @error('profile_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    </div>

                    <button type="submit" class="btn btn-admin-primary">
                        <i class="fas fa-save me-2"></i>Simpan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
