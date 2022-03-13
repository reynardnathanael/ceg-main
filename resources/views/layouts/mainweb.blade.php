<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('mainweb/images/icon/title_leaf.ico') }}">

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('mainweb/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/unicons.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/owl.theme.default.min.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet">

    <!-- MAIN STYLE -->

    <link rel="stylesheet" href="{{ asset('mainweb/css/tooplate-style.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/aboutus.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/faq.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/announcement.css') }}">
    <link rel="stylesheet" href="{{ asset('mainweb/css/article.css') }}">



    <style>
        #particles-js {
            width: 100%;
            height: 120vh;
            position: fixed;
            top: -10%;
            z-index: -2;
            overflow: hidden;
        }
    </style>

    @yield('style')

    <!-- Tooplate 2115 Marvel https://www.tooplate.com/view/2115-marvel -->

</head>

<body>
    <!-- MENU -->
    @include('layouts.navbar')

    <div id="particles-js"></div>
    @yield('content')

    <!-- FOOTER -->

    <footer class="footer py-3" style="margin-top:auto;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-12">
                    <p class="copyright-text text-center">Copyright &copy; 2022 CEG UBAYA 2022 Committee. All rights
                        reserved</p>
                    <p class="copyright-text text-center">Developed by <a rel="nofollow"
                            href="mailto:si.cegubaya@gmail.com" class="copyright">CEG 2022 Information System</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('mainweb/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('mainweb/js/popper.min.js') }}"></script>
    <script src="{{ asset('mainweb/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('mainweb/js/Headroom.js') }}"></script>
    <script src="{{ asset('mainweb/js/jQuery.headroom.js') }}"></script>
    <script src="{{ asset('mainweb/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('mainweb/js/smoothscroll.js') }}"></script>
    <script src="{{ asset('mainweb/js/custom.js') }}"></script>
    <script src="{{ asset('mainweb/js/pagination.js') }}"></script>
    <script src="https://unpkg.com/ionicons@5.2.3/dist/ionicons.js"></script>
    <script src="{{ asset('mainweb/js/particles.js') }}"></script>
    <script src="{{ asset('mainweb/js/app.js') }}"></script>

    @yield('script')

    @yield('modal')

</body>

</html>
