@php
    $editing = isset($project);
    $action = $editing
        ? route('admin.project.update', $project->id)
        : route('admin.project.store');
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" data-submit-loading>
    @csrf
    @if ($editing)
        @method('PATCH')
    @endif

    <div class="admin-card project-form-card">
        <div class="project-form-banner">
            <span class="project-form-icon"><i class="fas fa-laptop-code"></i></span>
            <div>
                <h2>{{ $editing ? 'Detail Project' : 'Informasi Project' }}</h2>
                <p>{{ $editing ? 'Perubahan akan langsung tersimpan pada data project ini.' : 'Isi detail project dan pilih gambar yang mewakili karya.' }}</p>
            </div>
        </div>

        <div class="project-form-body">
            <section class="project-form-section">
                <div class="project-form-section-title">
                    <span>01</span>
                    <div>
                        <h3>Informasi utama</h3>
                        <p>Judul, kategori, dan ringkasan karya.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="judul" class="form-label">Judul Project <span class="text-danger">*</span></label>
                        <input id="judul" type="text" name="judul" maxlength="255" required
                            class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul', $project->judul ?? '') }}"
                            placeholder="Contoh: Aplikasi Perpustakaan Digital">
                        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input id="kategori" type="text" name="kategori" maxlength="255"
                            class="form-control @error('kategori') is-invalid @enderror"
                            value="{{ old('kategori', $project->kategori ?? '') }}"
                            placeholder="Website, Aplikasi, Desain">
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label">Deskripsi Project <span class="text-danger">*</span></label>
                        <textarea id="deskripsi" name="deskripsi" rows="6" required
                            class="form-control @error('deskripsi') is-invalid @enderror"
                            placeholder="Jelaskan tujuan, fitur, dan teknologi yang digunakan">{{ old('deskripsi', $project->deskripsi ?? '') }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            <section class="project-form-section">
                <div class="project-form-section-title">
                    <span>02</span>
                    <div>
                        <h3>Detail tambahan</h3>
                        <p>Informasi pendukung dan tautan project (opsional).</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="lokasi" class="form-label">Lokasi</label>
                        <div class="input-group project-input-group">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            <input id="lokasi" type="text" name="lokasi" maxlength="255"
                                class="form-control @error('lokasi') is-invalid @enderror"
                                value="{{ old('lokasi', $project->lokasi ?? '') }}"
                                placeholder="Contoh: Lubuk Sikaping">
                            @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_project" class="form-label">Tanggal Project</label>
                        <input id="tanggal_project" type="date" name="tanggal_project"
                            class="form-control @error('tanggal_project') is-invalid @enderror"
                            value="{{ old('tanggal_project', isset($project) && $project->tanggal_project ? \Carbon\Carbon::parse($project->tanggal_project)->format('Y-m-d') : '') }}">
                        @error('tanggal_project')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="link_project" class="form-label">Link Project</label>
                        <div class="input-group project-input-group">
                            <span class="input-group-text"><i class="fas fa-link"></i></span>
                            <input id="link_project" type="url" name="link_project" maxlength="255"
                                class="form-control @error('link_project') is-invalid @enderror"
                                value="{{ old('link_project', $project->link_project ?? '') }}"
                                placeholder="https://">
                            @error('link_project')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="project-form-section project-image-section">
                <div class="project-form-section-title">
                    <span>03</span>
                    <div>
                        <h3>Gambar project</h3>
                        <p>{{ $editing ? 'Pilih gambar baru jika ingin mengganti gambar yang sekarang.' : 'Unggah gambar JPG, JPEG, PNG, atau WEBP maksimal 2 MB.' }}</p>
                    </div>
                </div>

                <label for="gambar" class="form-label">
                    {{ $editing ? 'Ganti Gambar' : 'Pilih Gambar' }}
                    @unless ($editing)<span class="text-danger">*</span>@endunless
                </label>
                <input id="gambar" type="file" name="gambar"
                    accept="image/jpeg,image/png,image/webp"
                    data-preview-target="#project-preview"
                    data-preview-placeholder="#project-preview-empty"
                    class="form-control @error('gambar') is-invalid @enderror"
                    @unless ($editing) required @endunless>
                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror

                <div class="project-preview-frame mt-3">
                    @if ($editing)
                        <img id="project-preview" src="{{ asset('storage/' . $project->gambar) }}"
                            alt="Gambar project saat ini">
                    @else
                        <img id="project-preview" class="d-none" alt="Pratinjau gambar project">
                        <div id="project-preview-empty" class="project-preview-empty">
                            <i class="far fa-image"></i>
                            <strong>Pratinjau gambar</strong>
                            <span>Gambar yang dipilih akan terlihat di sini</span>
                        </div>
                    @endif
                </div>
            </section>

            <div class="project-form-actions">
                <a href="{{ route('admin.project.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-admin-primary">
                    <i class="fas fa-save me-2"></i>{{ $editing ? 'Simpan Perubahan' : 'Simpan Project' }}
                </button>
            </div>
        </div>
    </div>
</form>
