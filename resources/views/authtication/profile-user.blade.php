@extends('index')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f1f5f9, #eef2ff);
        font-family: 'Inter', sans-serif;
    }

    /* CARD BASE */
    .profile-card,
    .edit-card {
        background: rgba(255, 255, 255, .65);
        backdrop-filter: blur(22px);
        border: 1px solid rgba(255, 255, 255, .4);
        border-radius: 26px;
        box-shadow: 0 12px 40px rgba(15, 23, 42, .08);
        overflow: hidden;
        transition: all .35s ease;
        animation: fadeUp .7s ease;
    }

    .profile-card:hover,
    .edit-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 55px rgba(15, 23, 42, .12);
    }

    /* HEADER */
    .profile-header {
        height: 170px;
        background: linear-gradient(135deg, #6366f1, #3b82f6);
        /* position: relative; */
        border-radius: 26px 26px 70px 70px;
        overflow: hidden;
        z-index: 1;
    }

    .profile-header::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,.15);
        border-radius: 50%;
        top: -120px;
        right: -120px;
    }

    /* AVATAR */
    .user-photo1 {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        margin-top: -70px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, .15);
        transition: .3s ease;
    }

    .user-photo1:hover {
        transform: scale(1.06);
    }

    /* BADGE */
    .role-badge {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(99, 102, 241, .12);
        color: #4f46e5;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    /* INFO */
    .info-item {
        background: rgba(241,245,249,.8);
        padding: 12px 14px;
        border-radius: 14px;
        margin-bottom: 10px;
        transition: .25s ease;
        border: 1px solid rgba(148,163,184,.15);
    }

    .info-item:hover {
        transform: translateX(4px);
        background: #fff;
        box-shadow: 0 10px 25px rgba(15,23,42,.08);
    }

    .info-item small {
        color: #64748b;
        font-size: 12px;
    }

    .info-item h6 {
        margin: 0;
        font-weight: 600;
        color: #0f172a;
    }

    /* FORM */
    .form-control {
        height: 50px;
        border-radius: 14px;
        border: 1px solid rgba(148,163,184,.25);
        background: #f8fafc;
        transition: .3s;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99,102,241,.15);
        background: #fff;
    }

    /* BUTTON */
    .btn-update {
        border: none;
        padding: 13px 26px;
        border-radius: 14px;
        background: linear-gradient(135deg, #6366f1, #3b82f6);
        color: white;
        font-weight: 600;
        transition: .3s ease;
        width: 100%;
    }

    .btn-update:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 35px rgba(99,102,241,.25);
    }

    /* PREVIEW */
    #photoPreview {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 18px;
        border: 3px solid #fff;
        box-shadow: 0 10px 25px rgba(0,0,0,.1);
    }

    /* ANIMATION */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .user-photo1 {
            width: 105px;
            height: 105px;
            margin-top: -55px;
        }
    }
</style>

<div class="min-height-200px">

    <!-- HEADER -->
    <div class="page-header mb-4">
        <h4 class="font-weight-bold text-dark">Profile Saya</h4>
        <nav>
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>

    <div class="row">

        <!-- LEFT -->
        <div class="col-lg-4 mb-30">
            <div class="profile-card text-center">

                <div class="profile-header"></div>

                <img class="user-photo1"
                    src="{{ Auth::user()->photo_user
                        ? asset('storage/user/' . Auth::user()->photo_user)
                        : asset('backend/src/images/user.png') }}">

                @php
                    $levelLabel = match (Auth::user()->level) {
                        2.0 => 'Admin',
                        1.0 => 'Pegawai',
                        4.0 => 'Admin',
                        0.0 => 'Super Admin',
                        default => 'Tidak diketahui',
                    };
                @endphp

                <div class="p-4">
                    <h4 class="mb-1 font-weight-bold">{{ Auth::user()->name }}</h4>
                    <div class="role-badge mb-3">{{ $levelLabel }}</div>

                    <div class="text-left">

                        <div class="info-item">
                            <small>Username</small>
                            <h6>{{ Auth::user()->username }}</h6>
                        </div>

                        <div class="info-item">
                            <small>Email</small>
                            <h6>{{ Auth::user()->email }}</h6>
                        </div>

                        <div class="info-item">
                            <small>Nama Lengkap</small>
                            <h6>{{ Auth::user()->name }}</h6>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- RIGHT -->
        <div class="col-lg-8">
            <div class="edit-card p-4 p-md-5">

                <form id="CreateEditProfileForm" enctype="multipart/form-data">
                    @csrf

                    <h4 class="text-dark font-weight-bold mb-4">
                        Edit Profile
                    </h4>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Username</label>
                            <input class="form-control" name="username" value="{{ Auth::user()->username }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama</label>
                            <input class="form-control" name="name" value="{{ Auth::user()->name }}">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Email</label>
                            <input class="form-control" type="email" name="email" value="{{ Auth::user()->email }}">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Password Baru</label>
                            <input class="form-control" type="password" name="password"
                                placeholder="Kosongkan jika tidak diubah">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Foto Profile</label>

                            <div class="mb-3">
                                <img id="photoPreview"
                                    src="{{ Auth::user()->photo_user
                                        ? asset('storage/user/' . Auth::user()->photo_user)
                                        : asset('backend/src/images/user.png') }}">
                            </div>

                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>

                    </div>

                    <button class="btn-update mt-3">
                        Update Profile
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection

@section('js')
<script>
$(function () {

    // FIX: input file name "photo"
    $('input[name="photo"]').on('change', function (e) {
        let reader = new FileReader();

        reader.onload = function (e) {
            $('#photoPreview').attr('src', e.target.result);
        };

        reader.readAsDataURL(e.target.files[0]);
    });

    $('#CreateEditProfileForm').submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('profile.update') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    toast: true,
                    position: 'top-end',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => location.reload());
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let msg = '';

                    $.each(errors, function (key, val) {
                        msg += val + '<br>';
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Error',
                        html: msg
                    });

                } else {
                    Swal.fire('Error', 'Terjadi kesalahan', 'error');
                }
            }
        });
    });

});
</script>
@endsection
