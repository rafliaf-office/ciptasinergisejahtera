@extends('layouts.super-main')

@section('super_content')
<div class="bs-stack-4 pb-3 max-w-7xl mx-auto">

    <!-- Top Breadcrumb Bar -->
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 fs-xs fw-semibold text-body-secondary mb-1">
                <a href="{{ route('super.dashboard') }}" class="">
                    <i class="fa-solid fa-house fs-xs me-1"></i> Dashboard
                </a>
                <i class="fa-solid fa-chevron-right fs-2xs text-body-secondary"></i>
                <span class="text-indigo fw-bold">Profil Pengguna</span>
            </div>
            <h1 class="fs-3 fw-bold text-body d-flex align-items-center gap-2">
                <i class="fa-solid fa-id-badge text-indigo"></i>
                <span>Profil Pengguna</span>
            </h1>
            <p class="fs-xs text-body-secondary mt-1">Kelola informasi data diri, foto profil, dan keamanan akun Anda.</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('super.dashboard') }}" onclick="return window.goBackRealtime ? window.goBackRealtime(this.href) : true;" class="d-inline-flex align-items-center gap-2 px-3 py-2 fs-xs fw-semibold rounded-3 bg-body border border-secondary-subtle text-body-secondary shadow-sm cursor-pointer">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Feedback Alerts -->
    @if (isset($errors) && $errors->any())
    <div class="p-3 rounded-4 surface-soft-rose border border-danger-subtle text-danger fs-sm shadow-sm animate-fadeIn">
        <div class="d-flex align-items-start gap-3">
            <div class="w-8 h-8 rounded-3 bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm mt-1">
                <i class="fa-solid fa-triangle-exclamation fs-sm"></i>
            </div>
            <div class="flex-grow-1">
                <p class="fw-bold text-danger mb-1">Terdapat kesalahan pengisian data:</p>
                <ul class="fs-xs text-danger bs-stack-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Profile Header Hero Banner -->
    <div class="position-relative overflow-hidden rounded-4 text-white shadow-lg p-3 p-sm-5">
        {{-- Decorative Background Elements --}}
        <div class="position-absolute -right-12 -top-12 w-64 h-64 rounded-pill btn-indigo blur-3xl pe-none"></div>
        <div class="position-absolute -left-12 -bottom-12 w-64 h-64 rounded-pill bg-primary text-white blur-3xl pe-none"></div>
        
        <div class="position-relative z-10 d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3">
            {{-- Big Avatar with Hover Edit Trigger --}}
            <div class="position-relative group flex-shrink-0">
                <div class="w-28 h-28 w-32 h-32 rounded-4 p-1 bg-body backdrop-blur-md overflow-hidden shadow-lg">
                    <img id="hero-avatar-preview" 
                         src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name ?? 'User' }}" 
                         class="w-100 h-100 object-cover rounded-[22px] bg-dark text-white" />
                </div>
                
                <button type="button" 
                        onclick="switchTab('avatar-tab'); document.getElementById('avatar-input').click();" 
                        class="position-absolute -bottom-2 -right-2 w-10 h-10 rounded-4 btn-indigo text-white d-flex align-items-center justify-content-center shadow-lg" 
                        title="Ubah Foto Profil">
                    <i class="fa-solid fa-camera fs-sm"></i>
                </button>
            </div>

            {{-- User Details & Meta --}}
            <div class="flex-grow-1 text-center text-md-start">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                    <span class="px-3 py-1 rounded-pill btn-indigo border border-primary-subtle text-indigo fs-xs fw-bold d-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-halved fs-2xs text-indigo"></i>
                        {{ $user->getRoleNames()->first() ?? 'Super Admin' }}
                    </span>
                    <span class="px-2 py-1 rounded-pill bg-success text-white border border-success-subtle text-success fs-xs fw-semibold d-flex align-items-center gap-2">
                        <span class="w-2 h-2 rounded-pill bg-emerald-400 animate-pulse"></span>
                        Status: {{ ucfirst($user->status ?? 'Active') }}
                    </span>
                    <span class="px-2 py-1 rounded-pill bg-body text-light fs-xs fw-medium">
                        ID: #{{ $user->user_id }}
                    </span>
                </div>

                <h2 class="fs-2 fw-bold text-white">{{ $user->name }}</h2>
                <p class="fs-sm text-indigo mt-1 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                    <i class="fa-solid fa-envelope text-indigo fs-xs"></i>
                    <span>{{ $user->email }}</span>
                </p>

                {{-- Quick Meta Grid --}}
                <div class="mt-3 d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-4 gap-3 pt-3 border-top border-white/10 fs-xs">
                    <div class="bg-body backdrop-blur-xs rounded-4 p-2 border border-white/5">
                        <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Jabatan</span>
                        <span class="fw-semibold text-white text-truncate d-block mt-1">{{ $profile->job_title ?? 'Lead Administrator' }}</span>
                    </div>
                    <div class="bg-body backdrop-blur-xs rounded-4 p-2 border border-white/5">
                        <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Departemen</span>
                        <span class="fw-semibold text-white text-truncate d-block mt-1">{{ $profile->department ?? 'Operations & IT' }}</span>
                    </div>
                    <div class="bg-body backdrop-blur-xs rounded-4 p-2 border border-white/5">
                        <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">No. Telepon</span>
                        <span class="fw-semibold text-white text-truncate d-block mt-1">{{ $profile->phone ?? '-' }}</span>
                    </div>
                    <div class="bg-body backdrop-blur-xs rounded-4 p-2 border border-white/5">
                        <span class="text-body-secondary d-block fs-2xs text-uppercase fw-bold">Bergabung Sejak</span>
                        <span class="fw-semibold text-white text-truncate d-block mt-1">{{ $user->created_at ? $user->created_at->format('d M Y') : 'Sep 2026' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="d-flex align-items-center gap-2 border-bottom border-secondary-subtle overflow-x-auto pb-1">
        <button type="button" 
                onclick="switchTab('personal-tab')" 
                id="btn-personal-tab"
                class="tab-btn active px-3 py-2 rounded-3 fw-bold fs-xs d-flex align-items-center gap-2 cursor-pointer text-nowrap btn-indigo text-white shadow-sm">
            <i class="fa-solid fa-user-pen"></i>
            <span>Data Pribadi & Kontak</span>
        </button>

        <button type="button" 
                onclick="switchTab('avatar-tab')" 
                id="btn-avatar-tab"
                class="tab-btn px-3 py-2 rounded-3 fw-semibold fs-xs d-flex align-items-center gap-2 cursor-pointer text-nowrap text-body-secondary">
            <i class="fa-solid fa-image"></i>
            <span>Ubah Foto Profil</span>
        </button>

        <button type="button" 
                onclick="switchTab('security-tab')" 
                id="btn-security-tab"
                class="tab-btn px-3 py-2 rounded-3 fw-semibold fs-xs d-flex align-items-center gap-2 cursor-pointer text-nowrap text-body-secondary">
            <i class="fa-solid fa-lock"></i>
            <span>Keamanan & Password</span>
        </button>

        <button type="button" 
                onclick="switchTab('account-tab')" 
                id="btn-account-tab"
                class="tab-btn px-3 py-2 rounded-3 fw-semibold fs-xs d-flex align-items-center gap-2 cursor-pointer text-nowrap text-body-secondary">
            <i class="fa-solid fa-circle-info"></i>
            <span>Informasi Akun</span>
        </button>
    </div>

    <!-- TAB 1: DATA PRIBADI & KONTAK -->
    <div id="personal-tab" class="tab-content bs-stack-4">
        <form action="{{ route('super.profile_update') }}" method="POST" enctype="multipart/form-data" class="bs-stack-4">
            @csrf
            @method('PUT')

            <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="fw-bold text-body fs-sm fs-6 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-address-card text-indigo"></i>
                            <span>Informasi Akun & Data Diri</span>
                        </h3>
                        <p class="fs-xs text-body-secondary">Perbarui data utama akun dan informasi identitas Anda.</p>
                    </div>
                    <span class="fs-xs text-body-secondary fst-italic d-none d-sm-inline">* Kolom bertanda bintang wajib diisi</span>
                </div>

                <div class="p-3 bs-stack-4">
                    {{-- Grid 1: Name & Email --}}
                    <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                        <div>
                            <label for="name" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-user fs-sm"></i>
                                </div>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $user->name) }}" 
                                       required
                                       placeholder="Masukkan nama lengkap"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            </div>
                        </div>

                        <div>
                            <label for="email" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Alamat Email <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-envelope fs-sm"></i>
                                </div>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', $user->email) }}" 
                                       required
                                       placeholder="contoh@domain.com"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            </div>
                        </div>
                    </div>

                    {{-- Grid 2: Telepon & Posisi/Jabatan --}}
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 bs-lg-cols-3 gap-3">
                        <div>
                            <label for="phone" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Nomor Telepon / WhatsApp
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-phone fs-sm"></i>
                                </div>
                                <input type="text" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone', $profile->phone ?? '') }}" 
                                       placeholder="+62 812-xxxx-xxxx"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            </div>
                        </div>

                        <div>
                            <label for="job_title" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Jabatan / Posisi
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-briefcase fs-sm"></i>
                                </div>
                                <input type="text" 
                                       id="job_title" 
                                       name="job_title" 
                                       value="{{ old('job_title', $profile->job_title ?? '') }}" 
                                       placeholder="e.g. Lead Depo Manager"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            </div>
                        </div>

                        <div>
                            <label for="department" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Departemen / Divisi
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-building fs-sm"></i>
                                </div>
                                <input type="text" 
                                       id="department" 
                                       name="department" 
                                       value="{{ old('department', $profile->department ?? '') }}" 
                                       placeholder="e.g. Operasional & Logistik"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            </div>
                        </div>
                    </div>

                    {{-- Grid 3: Gender & Tanggal Lahir --}}
                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3">
                        <div>
                            <label for="gender" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Jenis Kelamin
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-venus-mars fs-sm"></i>
                                </div>
                                <select id="gender" 
                                        name="gender" 
                                        class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>Laki-laki (Male)</option>
                                    <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>Perempuan (Female)</option>
                                    <option value="other" {{ old('gender', $profile->gender ?? '') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="birth_date" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Tanggal Lahir
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-regular fa-calendar fs-sm"></i>
                                </div>
                                <input type="date" 
                                       id="birth_date" 
                                       name="birth_date" 
                                       value="{{ old('birth_date', $profile->birth_date ? $profile->birth_date->format('Y-m-d') : '') }}" 
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            </div>
                        </div>
                    </div>

                    {{-- Alamat & Bio --}}
                    <div class="bs-stack-3">
                        <div>
                            <label for="address" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Alamat Lengkap
                            </label>
                            <textarea id="address" 
                                      name="address" 
                                      rows="3" 
                                      placeholder="Tuliskan alamat domisili atau tempat tinggal lengkap..."
                                      class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body">{{ old('address', $profile->address ?? '') }}</textarea>
                        </div>

                        <div>
                            <label for="bio" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Bio Singkat / Catatan Profil
                            </label>
                            <textarea id="bio" 
                                      name="bio" 
                                      rows="3" 
                                      placeholder="Tuliskan biografi singkat, catatan tanggung jawab, atau ringkasan profil Anda..."
                                      class="w-100 px-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body">{{ old('bio', $profile->bio ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3">
                    <button type="reset" class="px-3 py-2 rounded-3 border border-secondary-subtle text-body-secondary fw-semibold fs-xs">
                        Reset
                    </button>
                    <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-600/20 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Perubahan Data</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- TAB 2: UBAH FOTO PROFIL (AVATAR) -->
    <div id="avatar-tab" class="tab-content bs-stack-4 d-none">
        <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
            {{-- Current Avatar Card --}}
            <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm p-3 d-flex flex-column align-items-center text-center">
                <h3 class="fw-bold text-body fs-sm text-uppercase mb-3">Foto Saat Ini</h3>
                
                <div class="w-40 h-40 rounded-4 p-1 bg-body shadow-lg overflow-hidden mb-3 position-relative group">
                    <img id="tab-avatar-preview" 
                         src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name ?? 'User' }}" 
                         class="w-100 h-100 object-cover rounded-[22px] bg-body-tertiary" />
                </div>

                <p class="fs-sm fw-bold text-body">{{ $user->name }}</p>
                <p class="fs-xs text-body-secondary mt-1">{{ $user->email }}</p>

                <div class="mt-3 pt-3 border-top border-secondary-subtle w-100 d-flex flex-column gap-2">
                    @if($profile && !empty($profile->avatar))
                    <form action="{{ route('super.profile_avatar_remove') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil ini dan kembali ke inisial default?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-100 py-2 px-3 rounded-3 surface-soft-rose text-danger fw-semibold fs-xs d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-trash-can fs-xs"></i>
                            <span>Hapus Foto Kustom</span>
                        </button>
                    </form>
                    @else
                    <span class="fs-2xs text-body-secondary fst-italic">Menggunakan avatar generator bawaan</span>
                    @endif
                </div>
            </div>

            {{-- Upload New Avatar Form Card --}}
            <div class="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                    <h3 class="fw-bold text-body fs-sm fs-6 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-cloud-arrow-up text-indigo"></i>
                        <span>Unggah Foto Profil Baru</span>
                    </h3>
                    <p class="fs-xs text-body-secondary">Pilih berkas gambar foto profil Anda. Gambar akan disimpan ke folder storage dan terhubung ke tabel data user.</p>
                </div>

                <form action="{{ route('super.profile_avatar_update') }}" method="POST" enctype="multipart/form-data" class="p-3 bs-stack-4">
                    @csrf

                    <!-- Dropzone Container -->
                    <div id="avatar-dropzone" class="border border-2 border-dashed border-secondary-subtle rounded-4 p-3 text-center cursor-pointer bg-body-tertiary group">
                        <input type="file" 
                               id="avatar-input" 
                               name="avatar" 
                               accept="image/png, image/jpeg, image/jpg, image/webp, image/gif"
                               class="d-none" 
                               onchange="handleAvatarFileSelect(this)" />

                        <div class="w-16 h-16 rounded-4 surface-soft-indigo text-indigo d-flex align-items-center justify-content-center mx-auto mb-3">
                            <i class="fa-solid fa-image fs-3"></i>
                        </div>

                        <h4 class="fw-bold text-body fs-sm fs-6 mb-1">
                            Klik di sini atau geser (drag & drop) gambar foto ke area ini
                        </h4>
                        <p class="fs-xs text-body-secondary max-w-sm mx-auto mb-3">
                            Mendukung format gambar: <strong>JPG, JPEG, PNG, WEBP, GIF</strong>. Ukuran maksimum: <strong>2 MB</strong>.
                        </p>
                        
                        <button type="button" 
                                onclick="document.getElementById('avatar-input').click();" 
                                class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-body border border-secondary-subtle text-body-secondary fw-semibold fs-xs shadow-sm">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Pilih Berkas dari Komputer</span>
                        </button>
                    </div>

                    <!-- Selected File Info & Live Preview Badge -->
                    <div id="selected-file-container" class="d-none p-3 rounded-4 surface-soft-indigo border border-primary-subtle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <img id="selected-file-thumb" src="" alt="Thumbnail" class="w-12 h-12 rounded-3 object-cover" />
                            <div>
                                <p id="selected-file-name" class="fs-xs fw-bold text-indigo text-truncate max-w-xs">filename.png</p>
                                <p id="selected-file-size" class="fs-2xs text-indigo">0 KB</p>
                            </div>
                        </div>
                        <button type="button" onclick="clearAvatarSelection()" class="text-danger p-2 rounded-3" title="Batal">
                            <i class="fa-solid fa-xmark fs-sm"></i>
                        </button>
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-3 pt-2">
                        <button type="submit" id="btn-save-avatar" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-600/20 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-upload"></i>
                            <span>Simpan & Terapkan Foto Profil</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 3: KEAMANAN & PASSWORD -->
    <div id="security-tab" class="tab-content bs-stack-4 d-none">
        <div class="d-grid bs-cols-1 bs-lg-cols-3 gap-3">
            {{-- Security Tips / Rules Card --}}
            <div class="text-white rounded-4 p-3 shadow d-flex flex-column justify-content-between">
                <div>
                    <div class="w-12 h-12 rounded-4 btn-indigo border border-primary-subtle text-indigo d-flex align-items-center justify-content-center fs-4 mb-3">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="fw-bold text-white fs-6 mb-2">Panduan Keamanan Akun</h3>
                    <p class="fs-xs text-indigo-200/80 lh-lg mb-3">
                        Untuk menjaga keamanan akun Super Admin dan integritas sistem Depo Kontainer, pastikan Anda menggunakan kata sandi yang kuat dan tidak membagikannya ke pihak lain.
                    </p>

                    <div class="bs-stack-2 fs-xs text-light">
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check text-success mt-1 fs-xs"></i>
                            <span>Minimal 6 karakter (disarankan 8+ karakter)</span>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check text-success mt-1 fs-xs"></i>
                            <span>Kombinasi huruf besar, huruf kecil & angka</span>
                        </div>
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa-solid fa-circle-check text-success mt-1 fs-xs"></i>
                            <span>Jangan gunakan tanggal lahir atau kata mudah ditebak</span>
                        </div>
                    </div>
                </div>

                <div class="mt-3 pt-3 border-top border-white/10 fs-2xs text-body-secondary">
                    Terakhir diperbarui: {{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}
                </div>
            </div>

            {{-- Form Update Password Card --}}
            <div class="bs-lg-col-span-2 bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
                <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                    <h3 class="fw-bold text-body fs-sm fs-6 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-key text-indigo"></i>
                        <span>Ubah Kata Sandi (Password)</span>
                    </h3>
                    <p class="fs-xs text-body-secondary">Masukkan password saat ini untuk verifikasi keamanan sebelum mengatur password baru.</p>
                </div>

                <form action="{{ route('super.profile_password_update') }}" method="POST" class="p-3 bs-stack-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                            Password Saat Ini <span class="text-danger">*</span>
                        </label>
                        <div class="position-relative">
                            <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                <i class="fa-solid fa-lock fs-sm"></i>
                            </div>
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password" 
                                   required
                                   placeholder="Masukkan password Anda saat ini"
                                   class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                            <button type="button" onclick="togglePasswordVisibility('current_password', 'eye-curr')" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary">
                                <i id="eye-curr" class="fa-solid fa-eye fs-sm"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid bs-cols-1 bs-sm-cols-2 gap-3 pt-2">
                        <div>
                            <label for="new_password" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Password Baru <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-shield-keyhole fs-sm"></i>
                                </div>
                                <input type="password" 
                                       id="new_password" 
                                       name="new_password" 
                                       required
                                       minlength="6"
                                       placeholder="Minimal 6 karakter"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                                <button type="button" onclick="togglePasswordVisibility('new_password', 'eye-new')" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary">
                                    <i id="eye-new" class="fa-solid fa-eye fs-sm"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="new_password_confirmation" class="d-block fs-xs fw-bold text-uppercase text-body-secondary mb-2">
                                Konfirmasi Password Baru <span class="text-danger">*</span>
                            </label>
                            <div class="position-relative">
                                <div class="position-absolute inset-y-0 start-0 ps-3 d-flex align-items-center pe-none text-body-secondary">
                                    <i class="fa-solid fa-shield-check fs-sm"></i>
                                </div>
                                <input type="password" 
                                       id="new_password_confirmation" 
                                       name="new_password_confirmation" 
                                       required
                                       minlength="6"
                                       placeholder="Ulangi password baru"
                                       class="w-100 ps-3 pe-3 py-2 bg-body-tertiary border border-secondary-subtle rounded-3 fs-sm text-body" />
                                <button type="button" onclick="togglePasswordVisibility('new_password_confirmation', 'eye-conf')" class="position-absolute inset-y-0 end-0 pe-3 d-flex align-items-center text-body-secondary">
                                    <i id="eye-conf" class="fa-solid fa-eye fs-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="px-3 py-3 bg-body-tertiary border-top border-secondary-subtle d-flex align-items-center justify-content-end gap-3 -mx-6 -mb-6 mt-3">
                        <button type="submit" class="px-3 py-2 rounded-3 btn-indigo text-white fw-bold fs-xs shadow shadow-indigo-600/20 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 4: INFORMASI AKUN & HAK AKSES -->
    <div id="account-tab" class="tab-content bs-stack-4 d-none">
        <div class="bg-body rounded-4 border border-secondary-subtle shadow-sm overflow-hidden">
            <div class="px-3 py-3 border-bottom border-secondary-subtle bg-body-tertiary">
                <h3 class="fw-bold text-body fs-sm fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-server text-indigo"></i>
                    <span>Informasi Sistem & Hak Akses Akun</span>
                </h3>
                <p class="fs-xs text-body-secondary">Detail metadata akun, peranan (role), dan status keamanan sistem.</p>
            </div>

            <div class="p-3">
                <div class="d-grid bs-cols-1 bs-md-cols-2 gap-3">
                    <div class="bs-stack-3">
                        <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="fs-xs fw-semibold text-body-secondary">ID Pengguna (Primary Key)</span>
                            <span class="fs-xs font-monospace fw-bold text-body">#{{ $user->user_id }}</span>
                        </div>

                        <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="fs-xs fw-semibold text-body-secondary">Status Akun</span>
                            <span class="px-2 py-1 fs-xs fw-bold rounded-3 surface-soft-emerald text-success">
                                {{ strtoupper($user->status ?? 'ACTIVE') }}
                            </span>
                        </div>

                        <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="fs-xs fw-semibold text-body-secondary">Peran Pengguna (Spatie Role)</span>
                            <span class="px-2 py-1 fs-xs fw-bold rounded-3 surface-soft-indigo text-indigo">
                                {{ $user->getRoleNames()->first() ?? 'Super Admin' }}
                            </span>
                        </div>
                    </div>

                    <div class="bs-stack-3">
                        <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="fs-xs fw-semibold text-body-secondary">Waktu Pembuatan Akun</span>
                            <span class="fs-xs fw-semibold text-body">{{ $user->created_at ? $user->created_at->format('d F Y, H:i:s') : '-' }}</span>
                        </div>

                        <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="fs-xs fw-semibold text-body-secondary">Terakhir Diperbarui</span>
                            <span class="fs-xs fw-semibold text-body">{{ $user->updated_at ? $user->updated_at->format('d F Y, H:i:s') : '-' }}</span>
                        </div>

                        <div class="p-3 rounded-4 bg-body-tertiary border border-secondary-subtle d-flex align-items-center justify-content-between">
                            <span class="fs-xs fw-semibold text-body-secondary">Relasi Profil Database</span>
                            <span class="fs-xs font-monospace fw-semibold text-indigo">tabel: user_profile (FK: user_id)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Client-side Scripts -->
<script>
    // Tab switching logic
    function switchTab(tabId) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('d-none');
        });

        // Reset all buttons style
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('btn-indigo', 'text-white', 'shadow-sm');
            btn.classList.add('text-body-secondary', 'bs-noop', 'bs-noop');
        });

        // Show target tab
        const targetTab = document.getElementById(tabId);
        if (targetTab) {
            targetTab.classList.remove('d-none');
        }

        // Highlight active button
        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-body-secondary', 'bs-noop', 'bs-noop');
            activeBtn.classList.add('btn-indigo', 'text-white', 'shadow-sm');
        }

        // Update hash in URL
        window.location.hash = tabId.replace('-tab', '');
    }

    // Avatar live client-side preview
    function handleAvatarFileSelect(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Validation client-side
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Format berkas tidak didukung. Harap pilih gambar JPG, PNG, WEBP, atau GIF.');
                input.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran berkas terlalu besar. Maksimum ukuran adalah 2 MB.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                // Update live previews
                const heroPreview = document.getElementById('hero-avatar-preview');
                const tabPreview = document.getElementById('tab-avatar-preview');
                const thumb = document.getElementById('selected-file-thumb');
                const nameLabel = document.getElementById('selected-file-name');
                const sizeLabel = document.getElementById('selected-file-size');
                const container = document.getElementById('selected-file-container');

                if (heroPreview) heroPreview.src = e.target.result;
                if (tabPreview) tabPreview.src = e.target.result;
                if (thumb) thumb.src = e.target.result;
                if (nameLabel) nameLabel.textContent = file.name;
                if (sizeLabel) sizeLabel.textContent = (file.size / 1024).toFixed(1) + ' KB';
                if (container) container.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    }

    function clearAvatarSelection() {
        const input = document.getElementById('avatar-input');
        if (input) input.value = '';
        const container = document.getElementById('selected-file-container');
        if (container) container.classList.add('d-none');
    }

    // Toggle Password Visibility
    function togglePasswordVisibility(inputId, eyeIconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(eyeIconId);
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Drag and drop on dropzone
    const dropzone = document.getElementById('avatar-dropzone');
    const avatarInput = document.getElementById('avatar-input');

    if (dropzone && avatarInput) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.add('border', 'border-primary-subtle', 'surface-soft-indigo');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.remove('border', 'border-primary-subtle', 'surface-soft-indigo');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                avatarInput.files = e.dataTransfer.files;
                handleAvatarFileSelect(avatarInput);
            }
        });
    }

    // Check hash on page load to open specific tab
    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash.replace('#', '');
        if (hash) {
            const tabName = hash + '-tab';
            if (document.getElementById(tabName)) {
                switchTab(tabName);
            }
        }
    });
</script>
@endsection
