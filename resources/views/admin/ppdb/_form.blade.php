@php
    $ppdb = $ppdb ?? null;
    $openDate = $ppdb?->registration_opens_at?->format('Y-m-d');
    $closeDate = $ppdb?->registration_closes_at?->format('Y-m-d');
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Judul Informasi <span class="text-danger">*</span></label>
        <input id="title" name="title" type="text" required maxlength="255"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $ppdb?->title) }}" placeholder="Contoh: Penerimaan Peserta Didik Baru">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="academic_year" class="form-label">Tahun Ajaran / Periode <span class="text-danger">*</span></label>
        <input id="academic_year" name="academic_year" type="text" required maxlength="20"
            class="form-control @error('academic_year') is-invalid @enderror"
            value="{{ old('academic_year', $ppdb?->academic_year) }}" placeholder="Contoh: 2026/2027">
        @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
        <textarea id="description" name="description" rows="4" required maxlength="10000"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Informasi umum PPDB">{{ old('description', $ppdb?->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="registration_opens_at" class="form-label">Tanggal Pembukaan</label>
        <input id="registration_opens_at" name="registration_opens_at" type="date"
            class="form-control @error('registration_opens_at') is-invalid @enderror"
            value="{{ old('registration_opens_at', $openDate) }}">
        @error('registration_opens_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="registration_closes_at" class="form-label">Tanggal Penutupan</label>
        <input id="registration_closes_at" name="registration_closes_at" type="date"
            class="form-control @error('registration_closes_at') is-invalid @enderror"
            value="{{ old('registration_closes_at', $closeDate) }}">
        @error('registration_closes_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="requirements" class="form-label">Persyaratan</label>
        <textarea id="requirements" name="requirements" rows="4" maxlength="10000"
            class="form-control @error('requirements') is-invalid @enderror"
            placeholder="Tuliskan satu persyaratan per baris">{{ old('requirements', $ppdb?->requirements) }}</textarea>
        <small class="text-muted">Setiap baris akan ditampilkan sebagai poin daftar.</small>
        @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="admission_paths" class="form-label">Jalur Penerimaan</label>
        <textarea id="admission_paths" name="admission_paths" rows="3" maxlength="10000"
            class="form-control @error('admission_paths') is-invalid @enderror"
            placeholder="Tuliskan satu jalur per baris">{{ old('admission_paths', $ppdb?->admission_paths) }}</textarea>
        @error('admission_paths')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="procedure" class="form-label">Prosedur Pendaftaran</label>
        <textarea id="procedure" name="procedure" rows="4" maxlength="10000"
            class="form-control @error('procedure') is-invalid @enderror"
            placeholder="Tuliskan satu langkah prosedur per baris">{{ old('procedure', $ppdb?->procedure) }}</textarea>
        @error('procedure')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="registration_url" class="form-label">Link Pendaftaran Online</label>
        <input id="registration_url" name="registration_url" type="url" maxlength="2048"
            class="form-control @error('registration_url') is-invalid @enderror"
            value="{{ old('registration_url', $ppdb?->registration_url) }}" placeholder="https://">
        @error('registration_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="announcement_url" class="form-label">Link Pengumuman</label>
        <input id="announcement_url" name="announcement_url" type="url" maxlength="2048"
            class="form-control @error('announcement_url') is-invalid @enderror"
            value="{{ old('announcement_url', $ppdb?->announcement_url) }}" placeholder="https://">
        @error('announcement_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="contact" class="form-label">Kontak Panitia</label>
        <input id="contact" name="contact" type="text" maxlength="255"
            class="form-control @error('contact') is-invalid @enderror"
            value="{{ old('contact', $ppdb?->contact) }}" placeholder="Nomor telepon, WhatsApp, atau email">
        @error('contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="poster" class="form-label">Poster PPDB</label>
        <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp"
            data-preview-target="#ppdb-poster-preview"
            class="form-control @error('poster') is-invalid @enderror">
        <small class="text-muted">JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small>
        @error('poster')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if ($ppdb?->poster_path)
        <div class="col-12">
            <span class="form-label d-block">Poster saat ini</span>
            <img id="ppdb-poster-preview" class="image-preview" src="{{ asset('storage/' . $ppdb->poster_path) }}" alt="Poster PPDB">
        </div>
    @else
        <div class="col-12">
            <img id="ppdb-poster-preview" class="image-preview d-none" alt="Pratinjau poster PPDB">
        </div>
    @endif
    <div class="col-12">
        <div class="form-check">
            <input id="is_published" name="is_published" type="checkbox" value="1"
                class="form-check-input" @checked(old('is_published', $ppdb?->is_published ?? false))>
            <label for="is_published" class="form-check-label">Publikasikan informasi ke halaman frontend</label>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-admin-primary">
        <i class="fas fa-save me-2"></i>Simpan Informasi
    </button>
    <a href="{{ route('admin.ppdb.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
