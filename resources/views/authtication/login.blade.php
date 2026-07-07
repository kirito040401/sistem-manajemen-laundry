<!DOCTYPE html>
<html lang="en">

@include('componets.header')

<body class="login-page">

    <div class="login-container">

        <div class="login-box">

            <!-- Logo -->
            <div class="logo-box">
                <img src="{{ asset('backend/vendors/images/logo1.png') }}" alt="Logo">
            </div>

            <!-- Title -->
            <div class="login-title">
                <h2>Sign In</h2>
                <p>Selamat Datang</p>
                <p class="sub-title">
                    Di Sistem Manajemen Laundry
                </p>
            </div>

            <form method="POST" id="formLogin" action="">
                @csrf
                <!-- Username -->
                <div class="input-group mt-4">

                    <input type="text" id="username" name="username" class="form-control" placeholder="Username">

                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="dw dw-user1"></i>
                        </span>
                    </div>

                </div>

                <!-- Password -->
                <div class="input-group">

                    <input type="password" id="password" name="password" class="form-control" placeholder="Password">

                    <div class="input-group-append">
                        <span class="input-group-text">
                            <i class="dw dw-padlock1"></i>
                        </span>
                    </div>

                </div>

                <!-- CAPTCHA -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="form-control text-center font-weight-bold captcha-box" id="captcha-box"
                            style="background:#eef2ff; font-size:20px; letter-spacing:5px;
                                    user-select:none;
                                    -webkit-user-select:none;
                                    -moz-user-select:none;
                                    -ms-user-select:none;
                                    pointer-events:none;">
                            {{ session('captcha') }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-secondary btn-block reload-captcha"> <i
                                class="fa fa-refresh"></i>
                        </button>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="captcha" placeholder="Masukkan Captcha">
                </div>

                <!-- Button -->
                <button type="submit" class="btn btn-primary btn-block">
                    Login
                </button>
            </form>

        </div>

    </div>

    @include('layout.script')
    <script>
        $('.reload-captcha').click(function() {
            $.get("{{ route('reload-captcha') }}", function(response) {
                $('#captcha-box').html(response.captcha);
            });
        });
        $('#formLogin').submit(function(e) {

            e.preventDefault();

            let btn = $('button[type=submit]');

            btn.prop('disabled', true)
                .html('Loading...');

            $.ajax({

                type: "POST",

                url: "{{ route('auth-login') }}",

                data: $(this).serialize(),

                success: function(response) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    setTimeout(() => {

                        window.location.href = response.redirect;

                    }, 1500);

                },

                error: function(xhr) {

                    let res = xhr.responseJSON;

                    // VALIDASI
                    if (xhr.status === 422) {

                        let errorMessages = '';

                        // VALIDATION ERROR
                        if (res.errors) {

                            $.each(res.errors, function(key, value) {

                                errorMessages += value[0] + '<br>';

                            });

                        } else {

                            errorMessages = res.message;

                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            html: errorMessages
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message
                        });

                    }

                    // RELOAD CAPTCHA
                    // $('.reload-captcha').click(function() {
                    //     $.get("{{ route('reload-captcha') }}", function(response) {
                    //         $('#captcha-box').html(response.captcha);
                    //     });
                    // });

                    btn.prop('disabled', false)
                        .html('Masuk');

                }

            });

        });
    </script>
</body>

</html>
