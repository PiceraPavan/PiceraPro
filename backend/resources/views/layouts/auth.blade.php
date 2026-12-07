<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PicEra Pro')</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            color: #211c35;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            background: #f8f6ff;
        }

        .auth-page {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 40px 20px;
            background:
                radial-gradient(ellipse at 12% 18%, rgba(124, 58, 237, .16), transparent 38%),
                radial-gradient(ellipse at 88% 82%, rgba(236, 72, 153, .13), transparent 34%),
                linear-gradient(135deg, #faf8ff 0%, #f5f0ff 52%, #fff7fb 100%);
        }

        .auth-page::before,
        .auth-page::after {
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(124, 58, 237, .12);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .auth-page::before {
            top: -150px;
            right: 12%;
        }

        .auth-page::after {
            bottom: -180px;
            left: 10%;
            width: 360px;
            height: 360px;
        }

        .auth-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 22px;
            color: #35205e;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -.4px;
        }

        .auth-brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #7c3aed, #ec4899);
            box-shadow: 0 6px 16px rgba(124, 58, 237, .24);
            color: #fff;
            font-size: 18px;
        }

        .card {
            padding: 32px;
            border: 1px solid rgba(124, 58, 237, .13);
            border-radius: 20px;
            background: rgba(255, 255, 255, .9);
            box-shadow: 0 24px 70px rgba(53, 32, 94, .12);
            backdrop-filter: blur(12px);
        }

        h2 {
            margin-bottom: 22px;
            color: #211c35;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -.5px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #403750;
            font-size: 13px;
            font-weight: 600;
        }

        input[type=text],
        input[type=email],
        input[type=password] {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #e3deec;
            border-radius: 9px;
            background: #fff;
            color: #211c35;
            font: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus {
            border-color: #9b6cf0;
            outline: none;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, .13);
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-row input {
            accent-color: #7c3aed;
        }

        .checkbox-row label {
            margin: 0;
            font-weight: 400;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px 20px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(110deg, #7c3aed, #a855f7 58%, #ec4899);
            box-shadow: 0 7px 16px rgba(124, 58, 237, .2);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            transition: filter .2s, transform .2s;
        }

        .btn:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .link {
            color: #7136d5;
            font-weight: 600;
        }

        .link:hover {
            text-decoration: underline;
        }

        .text-center {
            text-align: center;
        }

        .mt-2 {
            margin-top: 18px;
        }

        .alert {
            margin-bottom: 16px;
            padding: 11px 14px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fff1f2;
            color: #991b1b;
        }

        .alert-success {
            border-color: #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }

        .error-text {
            display: block;
            margin-top: 4px;
            color: #dc2626;
            font-size: 12px;
        }

        .is-invalid {
            border-color: #dc2626 !important;
        }

        .auth-caption {
            margin-top: 20px;
            color: #786f88;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .auth-page {
                padding: 24px 14px;
            }

            .card {
                padding: 24px 20px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">
        <div class="auth-content">
            <div class="auth-brand">
                <span class="auth-brand-mark" aria-hidden="true">P</span>
                <span>PicEra Pro</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')

            <p class="auth-caption">Premium photo retouching, made simple.</p>
        </div>
    </main>
</body>

</html>
