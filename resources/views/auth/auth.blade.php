<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
        <title>@yield('title', 'SISTI - Bureau d\'Études & Services')</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="SISTI Bureau d'Études, Génie Rural, BTP, Formations, Conseil" name="keywords">
        <meta content="Bureau d'Étude SISTI - Expertise en Études & Conseil, Génie Rural & BTP, Formations & Communications" name="description">

        <!-- Favicon -->
        <link href="{{ asset('img/favicon.ico') }}" rel="icon">

        <!-- Google Font -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- CSS Libraries -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="{{ asset('lib/flaticon/font/flaticon.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/slick/slick.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/slick/slick-theme.css') }}" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">

        @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-card">

        <!-- LEFT -->
        <div class="auth-left">
            <div class="wave wave-1"></div>
            <div class="wave wave-2"></div>

            <div class="auth-left-content">
                <h1>WELCOME</h1>
                <p>Plateforme professionnelle<br>Sécurisée & Moderne</p>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="auth-right">
            @yield('content')
        </div>

    </div>
</div>

</body>
</html>
