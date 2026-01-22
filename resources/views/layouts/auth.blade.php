<!DOCTYPE html>
<html lang="en">


<head>

    <meta charset="utf-8" />
    <title>{{config('app.name')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Favicon -->
    <link rel="shortcut icon" href=" {{ asset('images/favicon.png') }} ">

    <!-- Template CSS Files -->
    <link rel="stylesheet" href=" {{ asset('css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/skins/orange.css') }}">

    <!-- Live Style Switcher - demo only -->
    <link rel="alternate stylesheet" type="text/css" title="orange" href="{{ asset('css/skins/orange.css') }}" />
    <link rel="alternate stylesheet" type="text/css" title="green" href="{{ asset('css/skins/green.css') }}" />
    <link rel="alternate stylesheet" type="text/css" title="blue" href="{{ asset('css/skins/blue.css') }}" />
    
    <!-- Custom Auth Styles -->
    <style>
        .user-auth .form-control {
            border-radius: 50px !important;
        }
        .user-auth .btn-primary {
            border-radius: 50px !important;
        }
        .user-auth > div {
            padding-top: 80px;
        }
        @media (max-width: 768px) {
            .user-auth > div {
                padding-top: 40px;
            }
            .user-auth .form-group p.text-center {
                text-align: left !important;
                padding-left: 0;
                margin-left: 0;
                margin-top: 15px;
            }
        }
        /* Desktop-only: ensure auth form fields (login & register) match login field color */
        @media (min-width: 992px) {
            body.auth-page .form-container .form-control {
                background-color: #f2f2f2 !important;
                color: #555;
            }
        }
    </style>

    <!-- Template JS Files -->
    <script src="{{ asset('js/modernizr.js') }}"></script>
    {{-- google translator --}}
    {{-- <div id="google_translate_element"></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script> --}}

{{-- jivo chat --}}
<script src="//code.jivosite.com/widget/qjEaKzdJET" async></script>


</head>

<body class="auth-page">
    <!-- Wrapper Starts -->
    <div class="wrapper">
        <div class="container-fluid user-auth">
            <div class="col-xs-12 col-sm-10 col-md-6 col-lg-5 col-sm-offset-1 col-md-offset-3 col-lg-offset-3" style="padding-left: 20px; padding-right: 20px;">
                @yield('content')
                <!-- Copyright Text Starts -->
                <!-- Copyright Text Ends -->
            </div>
        </div>
        <!-- Template JS Files -->
        <script src="{{ asset('js/jquery-2.2.4.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('js/select2.min.js') }}"></script>
        <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('js/custom.js') }}"></script>

    </div>
    <!-- Wrapper Ends -->
</body>

</html>