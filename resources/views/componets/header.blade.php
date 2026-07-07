<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>Sistem Manajemen Laudry</title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('backend/vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('backend/vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/vendors/images/favicon-16x16.png') }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('backend/src/plugins/datatables/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('backend/src/plugins/datatables/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/vendors/styles/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-119386393-1');
    </script>
    <style>
        /* =========================
           RESET
        ========================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* =========================
           BODY & BACKGROUND
        ========================== */
        body.login-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9, #eff6ff);
        }

        body.login-page::before {
            content: "";
            position: absolute;
            top: -150px;
            left: -150px;
            width: 400px;
            height: 400px;
            background: #dbeafe;
            border-radius: 50%;
            filter: blur(120px);
            opacity: .8;
        }

        body.login-page::after {
            content: "";
            position: absolute;
            right: -150px;
            bottom: -150px;
            width: 350px;
            height: 350px;
            background: #e0e7ff;
            border-radius: 50%;
            filter: blur(120px);
            opacity: .8;
        }

        /* =========================
           CONTAINER
        ========================== */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 470px;
            padding: 20px;
        }

        /* =========================
           LOGIN CARD
        ========================== */
        .login-box {
            padding: 45px;
            border-radius: 35px;
            background: rgba(255, 255, 255, .7);
            border: 1px solid rgba(255, 255, 255, .8);
            backdrop-filter: blur(20px);
            box-shadow: 0 10px 40px rgba(15, 23, 42, .08);
            transition: .3s;
        }

        .login-box:hover {
            transform: translateY(-4px);
        }

        /* =========================
           LOGO
        ========================== */

        .logo-box {
            width: 95px;
            height: 95px;
            margin: auto;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.25);
            position: relative;
            overflow: hidden;
        }

        .logo-box img {
            width: 82px;
            height: 82px;
            object-fit: contain;
            z-index: 2;
            filter: drop-shadow(0 8px 12px rgba(0, 0, 0, 0.15));
            transition: 0.3s;
            border-radius: 30%;
        }

        .logo-box:hover img {
            transform: scale(1.08) rotate(-3deg);
        }

        /* =========================
           TITLE
        ========================== */
        .login-title {
            margin-top: 25px;
            text-align: center;
        }

        .login-title h2 {
            margin-bottom: 10px;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .login-title p {
            margin-bottom: 3px;
            color: #64748b;
            font-size: 15px;
        }

        .sub-title {
            font-size: 14px !important;
            color: #94a3b8 !important;
        }

        /* =========================
           FORM
        ========================== */
        .input-group {
            margin-bottom: 20px;
        }

        .form-control {
            height: 58px;
            padding-left: 20px;
            border: none;
            border-radius: 18px;
            background: #f8fafc;
            color: #334155;
            font-size: 15px;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 5px rgba(59, 130, 246, .12);
        }

        .input-group-text {
            border: none;
            border-radius: 0 18px 18px 0;
            background: #f8fafc;
            color: #64748b;
        }

        /* =========================
           FORGOT PASSWORD
        ========================== */
        .custom-control-label,
        .forgot-password a {
            font-size: 14px;
            color: #64748b !important;
        }

        .forgot-password a:hover {
            text-decoration: none;
            color: #2563eb !important;
        }

        /* =========================
           BUTTON
        ========================== */
        .btn-primary {
            height: 58px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 15px 30px rgba(37, 99, 235, .15);
            transition: .3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 35px rgba(37, 99, 235, .25);
        }

        /* =========================
           REGISTER
        ========================== */
        .register-text {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .register-text a {
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* =========================
           RESPONSIVE
        ========================== */
        @media (max-width:576px) {

            .login-container {
                padding: 15px;
            }

            .login-box {
                padding: 35px 25px;
                border-radius: 30px;
            }

            .login-title h2 {
                font-size: 28px;
            }

            .logo-box {
                width: 75px;
                height: 75px;
                font-size: 28px;
            }
        }
    </style>
</head>
