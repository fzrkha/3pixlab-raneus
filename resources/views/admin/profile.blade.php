
@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div class="d-flex">
    @include('parts.sidebar')

    <style>
        :root {
            --main-blue: #394D96;
            --main-dark: #25356D;
            --main-pink: #E63F89;
        }

        .profile-content {
            min-width: 0;
            margin-left: 230px;
        }

        .profile-card {
            background-color: #FFFFFF;
            border-radius: 20px;
            padding: 35px 40px;
            color: var(--main-blue);
        }

        .profile-photo {
            width: 105px;
            height: 105px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--main-pink);
        }

        .profile-name {
            color: var(--main-pink);
            font-size: 18px;
            font-weight: 700;
        }

        .profile-level {
            color: var(--main-blue);
            font-size: 12px;
        }

        .profile-form label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .profile-form .form-control {
            border-radius: 10px;
            font-size: 13px;
            padding: 11px 14px;
        }

        .profile-form .form-control:focus {
            border-color: var(--main-blue);
            box-shadow: 0 0 0 0.2rem rgba(57, 77, 150, 0.12);
        }

        .btn-profile {
            background-color: var(--main-pink);
            color: #FFFFFF;
            border: none;
            border-radius: 9px;
            padding: 10px 25px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-profile:hover:not(:disabled) {
            background-color: var(--main-dark);
            color: #FFFFFF;
        }

        .btn-profile:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .crop-container {
            width: 100%;
            max-height: 400px;
            background-color: #F1F1F1;
            overflow: hidden;
            border-radius: 12px;
            display: none;
        }

        .crop-container img {
            display: block;
            max-width: 100%;
        }

        .crop-status {
            font-size: 12px;
        }

        @media (max-width: 991.98px) {
            .profile-content {
                margin-left: 0;
                padding: 20px !important;
            }
        }

        @media (max-width: 575.98px) {
            .profile-card {
                padding: 25px 20px;
            }

            .profile-photo {
                width: 85px;
                height: 85px;
            }

            .profile-name {
                font-size: 16px;
            }
        }
    </style>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

    <div class="profile-content flex-grow-1 p-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
            <h2 class="text-white fw-bold">Profil Saya</h2>

            <div class="d-flex align-items-center gap-2">
                <span class="text-white">{{ Auth::user()->nama }}</span>

                <img src="{{ asset('img/' . Auth::user()->profile) }}"
                     width="45"
                     height="45"
                     class="rounded-circle"
                     style="object-fit: cover;"
                     alt="Foto Profil">
            </div>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success rounded-3">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Card Profil --}}
        <div class="profile-card">

            <form action="/admin/profil"
                  method="POST"
                  enctype="multipart/form-data"
                  id="profileForm">

                @csrf
                @method('PUT')

                {{-- Foto Profil --}}
                <div class="d-flex align-items-center gap-4 mb-4">

                    <img src="{{ asset('img/' . Auth::user()->profile) }}"
                         id="profilePreview"
                         class="profile-photo"
                         alt="Foto Profil">

                    <div>
                        <div class="profile-name">
                            {{ Auth::user()->nama }}
                        </div>

                        <div class="profile-level">
                            {{ ucfirst(Auth::user()->level) }}
                        </div>

                        <button type="button"
                                class="btn btn-sm btn-profile mt-2"
                                id="btnChoosePhoto">
                            <i class="bi bi-camera"></i>
                            Ubah Foto Profil
                        </button>

                        <input type="file"
                               id="profileInput"
                               class="d-none"
                               accept="image/jpeg,image/png,image/webp">

                        <input type="file"
                               name="profile_image"
                               id="croppedInput"
                               class="d-none">
                    </div>

                </div>

                {{-- Crop Area --}}
                <div class="crop-container mb-3" id="cropContainer">
                    <img id="cropImage" alt="Gambar untuk crop">
                </div>

                <div class="mb-3">
                    <button type="button"
                            id="btnCrop"
                            class="btn btn-outline-primary btn-sm d-none">
                        <i class="bi bi-crop"></i>
                        Terapkan Crop
                    </button>

                    <span id="cropStatus"
                          class="crop-status text-success ms-2"></span>
                </div>

                <hr class="my-4">

                {{-- Data Profil --}}
                <div class="profile-form">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label>Username</label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ Auth::user()->username }}"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label>Nama Lengkap</label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ old('nama', Auth::user()->nama) }}"
                                   data-original-value="{{ Auth::user()->nama }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', Auth::user()->email) }}"
                                   data-original-value="{{ Auth::user()->email }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label>No. Telepon</label>

                            <input type="text"
                                   name="no_telp"
                                   class="form-control"
                                   value="{{ old('no_telp', Auth::user()->no_telp) }}"
                                   data-original-value="{{ Auth::user()->no_telp }}"
                                   maxlength="16"
                                   required>
                        </div>

                        <div class="col-12">
                            <label>Alamat</label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      data-original-value="{{ Auth::user()->alamat }}"
                                      required>{{ old('alamat', Auth::user()->alamat) }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- Tombol Simpan --}}
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit"
                            id="btnSave"
                            class="btn-profile"
                            disabled>
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
    let cropper = null;
    let croppedBlob = null;

    const profileForm = document.getElementById('profileForm');
    const profileInput = document.getElementById('profileInput');
    const croppedInput = document.getElementById('croppedInput');

    const cropImage = document.getElementById('cropImage');
    const cropContainer = document.getElementById('cropContainer');
    const btnCrop = document.getElementById('btnCrop');
    const btnSave = document.getElementById('btnSave');
    const btnChoosePhoto = document.getElementById('btnChoosePhoto');

    const profilePreview = document.getElementById('profilePreview');
    const cropStatus = document.getElementById('cropStatus');

    // Membuka pilihan gambar
    btnChoosePhoto.addEventListener('click', function () {
        profileInput.click();
    });

    // Memilih gambar
    profileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 5 MB.');
            this.value = '';
            return;
        }

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        croppedBlob = null;
        croppedInput.value = '';
        cropStatus.textContent = '';

        checkChanges();

        const reader = new FileReader();

        reader.onload = function (event) {
            cropImage.src = event.target.result;
            cropContainer.style.display = 'block';
            btnCrop.classList.remove('d-none');

            cropImage.onload = function () {
                if (cropper) {
                    cropper.destroy();
                }

                cropper = new Cropper(cropImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.8,

                    responsive: true,
                    guides: true,
                    center: true,
                    background: false,

                    movable: true,
                    zoomable: true,
                    zoomOnWheel: true,

                    cropBoxMovable: false,
                    cropBoxResizable: false,

                    rotatable: false,
                    scalable: false
                });

                checkChanges();
            };
        };

        reader.readAsDataURL(file);
    });

    // Menerapkan hasil crop
    btnCrop.addEventListener('click', function () {
        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            width: 500,
            height: 500,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        if (!canvas) {
            alert('Gagal memproses gambar. Silakan coba lagi.');
            return;
        }

        canvas.toBlob(function (blob) {
            if (!blob) {
                alert('Gagal memproses gambar. Silakan coba lagi.');
                return;
            }

            croppedBlob = blob;

            profilePreview.src = URL.createObjectURL(blob);
            cropStatus.textContent = 'Crop berhasil diterapkan.';

            cropper.destroy();
            cropper = null;

            cropContainer.style.display = 'none';
            btnCrop.classList.add('d-none');

            checkChanges();
        }, 'image/jpeg', 0.9);
    });

    // Memeriksa perubahan data
    function checkChanges() {
        const inputs = profileForm.querySelectorAll(
            'input[name], textarea[name]'
        );

        let changed = false;

        inputs.forEach(input => {
            if (input.name === 'profile_image') return;

            if (input.value !== input.dataset.originalValue) {
                changed = true;
            }
        });

        if (croppedBlob) {
            changed = true;
        }

        // Foto yang belum selesai di-crop tidak boleh disimpan
        btnSave.disabled = !changed || cropper !== null;
    }

    // Memantau perubahan input
    profileForm.querySelectorAll(
        'input[name], textarea[name]'
    ).forEach(input => {
        input.addEventListener('input', checkChanges);
        input.addEventListener('change', checkChanges);
    });

    // Mengirim hasil crop ke controller
    profileForm.addEventListener('submit', function (event) {
        if (cropper !== null) {
            event.preventDefault();
            alert('Silakan terapkan crop gambar terlebih dahulu.');
            return;
        }

        if (croppedBlob) {
            event.preventDefault();

            const croppedFile = new File(
                [croppedBlob],
                'profile.jpg',
                { type: 'image/jpeg' }
            );

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(croppedFile);

            croppedInput.files = dataTransfer.files;

            profileForm.submit();
        }
    });
</script>

@endsection
