<!DOCTYPE html>

<html lang="en">


<!-- Mirrored from thewebmax.org/bitinvest/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 22 Jun 2025 08:00:49 GMT -->
<head>

	<!-- META -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />    
    <meta name="description" content="" />
    
    <!-- FAVICONS ICON -->
    <link rel="icon" href="images/favicon.html" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/atlas/images/favicon.png') }}" />
    
    <!-- PAGE TITLE HERE -->
    <title>Bit-invest Template | Home Page 1</title>
    
    <!-- MOBILE SPECIFIC -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    
    
    <!-- BOOTSTRAP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/bootstrap.min.css') }}">
    <!-- FONTAWESOME STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/fontawesome/css/font-awesome.min.css') }}" />
    <!-- FLATICON STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/flaticon.min.css') }}">
    <!-- ANIMATE STYLE SHEET --> 
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/animate.min.css') }}">
    <!-- OWL CAROUSEL STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/owl.carousel.min.css') }}">
    <!-- BOOTSTRAP SELECT BOX STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/bootstrap-select.min.css') }}">
    <!-- MAGNIFIC POPUP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/magnific-popup.min.css') }}">
    <!-- LOADER STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/loader.min.css') }}">    
    <!-- MAIN STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/style.css') }}">
    <!-- THEME COLOR CHANGE STYLE SHEET -->
    <link rel="stylesheet" class="skin" type="text/css" href="{{ asset('assets/atlas/css/skin/skin-1.css') }}">
    <!-- CUSTOM  STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/css/custom.css') }}">

    {{-- jivo chat --}}
<script src="//code.jivosite.com/widget/qjEaKzdJET" async></script>

    <!-- REVOLUTION SLIDER CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/plugins/revolution/revolution/css/settings.css') }}">
    <!-- REVOLUTION NAVIGATION STYLE -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/atlas/plugins/revolution/revolution/css/navigation.css') }}">
    
    <!-- GOOGLE FONTS -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">  
	<link href="https://fonts.googleapis.com/css?family=Crete+Round:400,400i&amp;subset=latin-ext" rel="stylesheet">
  
    <!-- Custom Styles for Login/Register Buttons -->
    <style>
        /* Prevent horizontal scroll globally - Hide scrollbar and prevent overflow */
        html {
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100vw !important;
            overflow-y: auto !important;
        }
        
        body {
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100vw !important;
        }
        
        /* Hide horizontal scrollbar */
        ::-webkit-scrollbar:horizontal {
            display: none !important;
        }
        
        body::-webkit-scrollbar {
            width: 0 !important;
            display: none !important;
        }
        
        /* Make all text content display in block form for better readability */
        p {
            display: block !important;
            line-height: 1.8 !important;
            margin-bottom: 1em !important;
            word-wrap: break-word !important;
        }
        
        .section-content p,
        .wt-box p,
        .widget p,
        .testimonial-text p,
        .service-box p,
        .icon-content p {
            display: block !important;
            line-height: 1.8 !important;
            margin-bottom: 1em !important;
        }
        
        .header-nav .navbar-nav li a.btn[href*="login"],
        .header-nav .navbar-nav li a.btn[href*="register"] {
            background-color: #fd961a !important;
            border-color: #fd961a !important;
            color: #fff !important;
            vertical-align: middle;
            display: inline-flex;
            align-items: center;
        }
        .header-nav .navbar-nav li a.btn[href*="login"]:hover,
        .header-nav .navbar-nav li a.btn[href*="register"]:hover {
            background-color: #e6850f !important;
            border-color: #e6850f !important;
            color: #fff !important;
        }
        .header-nav .navbar-nav > li {
            display: flex;
            align-items: center;
        }
        /* Mobile Logo Sizing - Match Footer Logo */
        @media (max-width: 991px) {
            .logo-header img {
                width: 230px !important;
                height: 67px !important;
                max-width: 230px !important;
                min-width: 230px !important;
                object-fit: contain;
            }
        }
        
        /* Mobile Header Position - Ensure Header Stays at Top */
        @media (max-width: 991px) {
            html, body {
                overflow-x: hidden !important;
                overflow-y: auto !important;
                width: 100vw !important;
                max-width: 100vw !important;
                position: relative !important;
                touch-action: pan-y !important;
                -webkit-overflow-scrolling: touch !important;
            }
            
            /* Hide scrollbar completely */
            body {
                -ms-overflow-style: none !important;
                scrollbar-width: none !important;
            }
            
            body::-webkit-scrollbar {
                display: none !important;
                width: 0 !important;
            }
            
            .page-wraper {
                touch-action: pan-y !important;
                -webkit-overflow-scrolling: touch !important;
            }
            
            .page-wraper {
                padding-top: 0 !important;
                overflow-x: hidden !important;
                width: 100vw !important;
                max-width: 100vw !important;
                position: relative !important;
            }
            
            /* Make page header image touch the nav on mobile */
            .page-content {
                margin-top: 0 !important;
                padding-top: 0 !important;
            }
            
            .wt-bnr-inr,
            .overlay-wraper {
                margin-top: 0 !important;
                padding-top: 80px !important;
            }
            
            /* Center page header text on mobile only */
            .wt-bnr-inr-entry {
                text-align: center !important;
            }
            
            .wt-bnr-inr-entry h1 {
                text-align: center !important;
            }
            
            .site-header,
            header.site-header {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                width: 100vw !important;
                max-width: 100vw !important;
                z-index: 9999 !important;
                background-color: #000 !important;
                overflow-x: hidden !important;
            }
            
            .main-bar,
            .sticky-header,
            .main-bar-wraper {
                background-color: #000 !important;
            }
            
            .header-nav,
            .navbar-nav {
                background-color: #000 !important;
            }
            
            /* Make nav toggle button visible on black background */
            #mobile-side-drawer,
            button#mobile-side-drawer,
            .navbar-toggler {
                background-color: transparent !important;
            }
            
            .icon-bar,
            .icon-bar-first,
            .icon-bar-two,
            .icon-bar-three {
                background-color: #fff !important;
            }
            
            .sticky-header,
            .main-bar-wraper {
                position: relative !important;
                z-index: 9999 !important;
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }
            
            .main-bar {
                width: 100% !important;
                max-width: 100% !important;
                overflow-x: hidden !important;
            }
            
            .main-bar .container {
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 15px !important;
                padding-right: 15px !important;
                margin-left: auto !important;
                margin-right: auto !important;
                overflow-x: hidden !important;
                box-sizing: border-box !important;
            }
            
            .logo-header,
            .logo-header.mostion {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
                padding-top: 5px !important;
            }
            
            .logo-header img {
                max-width: 100% !important;
                height: auto !important;
            }
            
            #mobile-side-drawer,
            button#mobile-side-drawer,
            .navbar-toggler {
                display: block !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            
            .icon-bar,
            .icon-bar-first,
            .icon-bar-two,
            .icon-bar-three {
                display: block !important;
                visibility: visible !important;
            }
            
            /* Prevent container overflow without breaking content */
            .container,
            .container-fluid {
                max-width: 100% !important;
                overflow-x: hidden !important;
                box-sizing: border-box !important;
            }
            
            .row {
                margin-left: 0 !important;
                margin-right: 0 !important;
                max-width: 100% !important;
            }
            
            [class*="col-"] {
                padding-left: 15px !important;
                padding-right: 15px !important;
                max-width: 100% !important;
            }
            
            /* Ensure slider doesn't cause overflow */
            .main-slider,
            .tp-banner-container,
            .rev_slider_wrapper,
            .rev_slider {
                max-width: 100vw !important;
                overflow-x: hidden !important;
            }
            
            /* Increase slider text font size on mobile */
            #slide-100-layer-5,
            #slide-101-layer-5,
            #slide-102-layer-5 {
                font-size: 24px !important;
                line-height: 34px !important;
            }
            
            /* Push login button to left edge of screen on mobile */
            .header-nav .navbar-nav > li[style*="margin-left: 30px"] {
                margin-left: 0 !important;
            }
            
            .header-nav .navbar-nav {
                padding-left: 0 !important;
            }
            
            /* Move scroll to top button to left side on mobile */
            @media (max-width: 991px) {
                button.scroltop {
                    left: 15px !important;
                    right: auto !important;
                }
            }
        }
    </style>
 
</head>

<body id="bg">

    
 
	<div class="page-wraper"> 
       	
        <!-- HEADER START -->
        <header class="site-header header-style-3 topbar-transparent mobile-sider-drawer-menu">
        
            {{-- <div class="top-bar">
                <div class="container">
                    <div class="row">
                        <div class="clearfix">
                        	<div class="wt-topbar-left">
                           	    <ul class="list-unstyled e-p-bx pull-left">
                                    <li><i class="fa fa-envelope"></i>{{ config('app.email') }}</li>
                                    <li><i class="fa fa-phone"></i>(654) 321-7654</li>
                                </ul>
                            </div>
                            
                        	<div class="wt-topbar-right">
                            	<div class=" language-select pull-right">
                                      <div class="dropdown">
                                            <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">Language
                                            <span class="caret"></span></button>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                              <li><a href="#"><img src="{{ asset('assets/atlas/images/united-states.png') }}" alt="">English</a></li>
                                              <li><a href="#"><img src="{{ asset('assets/atlas/images/france.png') }}" alt="">French</a></li>
                                              <li><a href="#"><img src="{{ asset('assets/atlas/images/germany.png') }}" alt="">German</a></li>
                                            </ul>
                                      </div>
                                </div>
                                
                        		<ul class="list-unstyled e-p-bx pull-right">
                                    <li><a href="{{ route('login') }}"><i class="fa fa-user"></i>Login</a></li>
                                    <li><a href="{{ route('register') }}"><i class="fa fa-sign-in"></i>Register</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
            
            <div class="sticky-header main-bar-wraper">
                <div class="main-bar">
                    <div class="container">
                        
                            <div class="logo-header mostion">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('assets/atlas/images/logo-1.png') }}" width="230" height="67" alt="{{ config('app.name') }}" title="{{ config('app.name') }}" />
                                </a>
                            </div>
                            
                             <!-- NAV Toggle Button -->
                            <button id="mobile-side-drawer" data-target=".header-nav" data-toggle="collapse" type="button" class="navbar-toggler collapsed">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar icon-bar-first"></span>
                                <span class="icon-bar icon-bar-two"></span>
                                <span class="icon-bar icon-bar-three"></span>
                            </button>
                            <!-- SITE Search -->

                            <!-- MAIN Vav -->
                            <div class="header-nav navbar-collapse collapse ">
                            <ul class=" nav navbar-nav">
                                    <li class="{{ url()->current() === url('/') ? 'active' : '' }}">
                                        <a href="{{ url('/') }}">Home<i class=""></i></a>
                                            {{-- <ul class="sub-menu">
                                                <li><a href="index.html">Home 1</a></li>
                                                <li><a href="index-2.html">Home 2</a></li>
                                                <li><a href="index-3.html">Home 3</a></li>
                                                <li><a href="index-4.html">Home 4</a></li>                                            
                                            </ul> --}}
                                    </li>
                                
                                    <li class="{{ request()->routeIs('about-us') ? 'active' : '' }}">
                                        <a href="{{ route('about-us') }}">About Us<i class=""></i></a>
                                        {{-- <ul class="sub-menu">
                                            <li>
                                                <a href="javascript:;">About us</a>
                                                <ul class="sub-menu">
                                                    <li><a href="about-1.html">About us 1</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">Contact us</a>
                                                <ul class="sub-menu">
                                                    <li><a href="contact-1.html">Contact us 1</a></li>
                                                    <li><a href="contact-2.html">Contact us 2</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">Error</a>
                                                <ul class="sub-menu">
                                                    <li><a href="error-403.html">Error 403</a></li>
                                                    <li><a href="error-404.html">Error 404</a></li>
                                                    <li><a href="error-500.html">Error 500</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">FAQ</a>
                                                <ul class="sub-menu">
                                                    <li><a href="faq-1.html">FAQ 1</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">Our Team</a>
                                                <ul class="sub-menu">
                                                    <li><a href="our-team.html">Our Team 1</a></li>
                                                    <li><a href="our-team-detail.html">Our Team Detail</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">Services</a>
                                                <ul class="sub-menu">
                                                    <li><a href="services-1.html">Services 1</a></li>
                                                    <li><a href="services-2.html">Services 2</a></li>
                                                    <li><a href="services-detail.html">Services Detail</a></li>
                                                </ul>
                                            </li>
                                            
                                            
                                        </ul> --}}
                                    </li>
                                    
                                    <li class="{{ request()->routeIs('plan') ? 'active' : '' }}">
                                        <a href="{{ route('plan') }}">Investment Plans<i class=""></i></a>
                                        {{-- <ul class="sub-menu">
                                            <li>
                                                <a href="javascript:;">Header</a>
                                                <ul class="sub-menu">
                                                    <li><a href="header-style-1.html">Header 1</a></li>
                                                    <li><a href="header-style-2.html">Header 2</a></li>
                                                    <li><a href="header-style-3.html">Header 3</a></li>
                                                    <li><a href="header-style-4.html">Header 4</a></li>
                                                    <li><a href="header-style-5.html">Header 5</a></li>
                                                    <li><a href="header-style-6.html">Header 6</a></li>
                                                    <li><a href="header-style-7.html">Header 7</a></li>
                                                    <li><a href="header-style-8.html">Header 8</a></li>
                                                    <li><a href="header-style-9.html">Header 9</a></li>
                                                    <li><a href="header-style-10.html">Header 10</a></li>
                                                </ul>
                                            </li>
                                            <li><a href="footer-fixed.html">Footer Fixed</a></li>
                                            <li><a href="footer-light.html">Footer Light</a></li>
                                            <li><a href="footer-dark.html">Footer Dark</a></li>
                                        </ul> --}}
                                    </li>
                                
                                    <li>
                                        <a href="javascript:;" onclick="showAgTokenModal()">AG Token<i class=""></i></a>
                                        {{-- <ul class="sub-menu">
                                            <li><a href="product.html">Product</a></li>
                                            <li><a href="product-detail.html">Product Detail</a></li>
                                            <li><a href="shopping-cart.html">Shopping cart</a></li>
                                            <li><a href="wish-list.html">Wishlist</a></li>
                                            <li><a href="checkout.html">Checkout</a></li>
                                        </ul> --}}
                                    </li>
                                    
                                    {{-- <li class="submenu-direction">
                                        <a href="javascript:;">Blog<i class="fa fa-chevron-down"></i></a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="javascript:;">Single</a>
                                                <ul class="sub-menu">
                                                    <li><a href="blog-single.html">Single full</a></li>
                                                    <li><a href="blog-single-left-sidebar.html">Single sidebar left</a></li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">list</a>
                                                <ul class="sub-menu">
                                                    <li><a href="blog-half-img.html">Half image</a></li>
                                                    <li><a href="blog-half-img-left-sidebar.html">Half image sidebar left</a></li>
                                                    <li><a href="blog-large-img.html">Large image</a></li>
                                                    <li><a href="blog-large-img-left-sidebar.html">Large image sidebar left</a></li>                                                    
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="javascript:;">Grid</a>
                                                <ul class="sub-menu">
                                                    <li><a href="blog-grid-2.html">Grid 2</a></li>
                                                    <li><a href="blog-grid-2-sidebar-left.html">Grid 2 sidebar left</a></li>
                                                    <li><a href="blog-grid-3.html">Grid 3</a></li>
                                                    <li><a href="blog-grid-3-sidebar-left.html">Grid 3 sidebar left</a></li>
                                                </ul>
                                            </li>                                        
                                            <li>
                                                <a href="javascript:;">Media</a>
                                                <ul class="sub-menu">
                                                    <li><a href="blog-media-list.html">Media list</a></li>
                                                    <li><a href="blog-media-grid.html">Media grid</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li> --}}
                                    
                                    {{-- <li class="has-mega-menu ">
                                        <a href="javascript:;">Elements<i class="fa fa-chevron-down"></i></a>
                                        <ul class="mega-menu">
                                            <li>
                                                
                                                <ul>
                                                    <li><a href="shortcode-animations.html"><i class="fa fa-ravelry"></i> Animations</a></li>
                                                    <li><a href="shortcode-accordians.html"> <i class="fa fa-bars"></i>Accordians</a></li>
                                                    <li><a href="shortcode-alert-box.html"> <i class="fa fa-bell-o"></i>Alert box</a></li>
                                                    <li><a href="shortcode-buttons.html"> <i class="fa fa-toggle-on"></i>Buttons</a></li>
                                                    <li><a href="shortcode-client.html"> <i class="fa fa-group"></i>Clients</a></li>
                                                    <li><a href="shortcode-client-slider.html"> <i class="fa fa-drivers-license-o"></i>Clients slider</a></li>
                                                    <li><a href="shortcode-carousel-sliders.html"> <i class="fa fa-sliders"></i>Carousel sliders</a></li>
                                                </ul>
                                            </li>
                                
                                            <li>
                                                
                                                <ul>
                                                    <li><a href="shortcode-counters.html"> <i class="fa fa-calculator"></i>Counters</a></li>
                                                    <li><a href="shortcode-dividers.html"> <i class="fa fa-ellipsis-h"></i>Dividers</a></li>
                                                    <li><a href="shortcode-google-map.html"> <i class="fa fa-map-o"></i>Google map</a></li>
                                                    <li><a href="shortcode-icons.html"> <i class="fa fa-ellipsis-h"></i>Icons Shortcodes</a></li>
                                                    <li><a href="shortcode-icon-box.html"> <i class="fa fa-square-o"></i>Icon-box</a></li>
                                                    <li><a href="shortcode-icon-box-styles.html"> <i class="fa fa-square-o"></i>Icon box styles</a></li>
                                                    <li><a href="shortcode-image-box-content.html"> <i class="fa fa-address-card-o"></i>Image box content</a></li>
                                                </ul>
                                            </li>
                                
                                            <li>
                                                
                                                <ul>
                                                    <li><a href="shortcode-images-effects.html"> <i class="fa fa-photo"></i>Images effects</a></li>
                                                    <li><a href="shortcode-list-group.html"> <i class="fa fa-list-ol"></i>List group</a></li>
                                                    <li><a href="shortcode-modal-popup.html"> <i class="fa fa-window-maximize"></i>Modal popup</a></li>
                                                    <li><a href="shortcode-pagination.html"> <i class="fa fa-terminal"></i>Pagination</a></li>
                                                    <li><a href="shortcode-pricing-table.html"> <i class="fa fa-dollar"></i>Pricing table</a></li>
                                                    <li><a href="shortcode-toggles.html"> <i class="fa fa-plus-square-o"></i>Toggles</a></li>
                                                    <li><a href="shortcode-tooltips.html"> <i class="fa fa-window-maximize"></i>Tooltips</a></li>
                                                </ul>
                                            </li>
                                            
                                            <li>
                                                
                                                <ul>
                                                    <li><a href="shortcode-tabs.html"> <i class="fa fa-th-list"></i>Tabs</a></li>
                                                    <li><a href="shortcode-table.html"> <i class="fa fa-table"></i>Table</a></li>
                                                    <li><a href="shortcode-testimonials.html"> <i class="fa fa-twitch"></i>Testimonials</a></li>
                                                    <li><a href="shortcode-testimonials-grid.html"> <i class="fa fa-twitch"></i>Testimonials grid</a></li>
                                                    <li><a href="shortcode-title-separators.html"> <i class="fa fa-ellipsis-h"></i>Title-separators</a></li>
                                                    <li><a href="shortcode-video.html"> <i class="fa fa-video-camera"></i>Video</a></li>
                                                    <li><a href="shortcode-all-widgets.html"> <i class="fa fa-retweet"></i>Widgets</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li> --}}
                                    
                                    <li style="margin-left: 30px;">
                                        <a href="{{ route('login') }}" class="btn" style="margin: 15px 5px 8px 5px; padding: 8px 15px; border-radius: 50px; background-color: #fd961a !important; border-color: #fd961a !important; color: #fff !important;"> Login</a>
                                    </li>
                                    
                                    <li>
                                        <a href="{{ route('register') }}" class="btn" style="margin: 15px 5px 8px 5px; padding: 8px 15px; border-radius: 50px; background-color: #fd961a !important; border-color: #fd961a !important; color: #fff !important;"> Register</a>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- ETRA Nav -->
                            {{-- <div class="extra-nav">
                                <div class="extra-cell">
                                    <a href="#search" class="site-search-btn"><i class="fa fa-search"></i></a>
                                </div>
                                <div class="extra-cell">
                                    <a href="javascript:;" class="wt-cart cart-btn dropdown-toggle" title="Your Cart" data-bs-toggle="dropdown">
                                        <span class="link-inner">
                                            <span class="woo-cart-total"> </span>
                                            <span class="woo-cart-count">
                                                <span class="shopping-bag wcmenucart-count ">2</span>
                                            </span>
                                        </span>
                                    </a>
                                    <div class="dropdown-menu cart-dropdown-item-wraper">
                                        <div class="nav-cart-content">
                                            
                                            <div class="nav-cart-items p-a15">
                                                <div class="nav-cart-item clearfix">
                                                    <div class="nav-cart-item-image">
                                                        <a href="#"><img src="{{ asset('assets/atlas/images/cart/pic-3.jpg') }}" alt="p-1"></a>
                                                    </div>
                                                    <div class="nav-cart-item-desc">
                                                        <a href="#">Product Three</a>
                                                        <span class="nav-cart-item-price"><strong>2</strong> x $19.99</span>
                                                        <a href="#" class="nav-cart-item-quantity">x</a>
                                                    </div>
                                                </div>
                                                <div class="nav-cart-item clearfix">
                                                    <div class="nav-cart-item-image">
                                                        <a href="#"><img src="{{ asset('assets/atlas/images/cart/pic-4.jpg') }}" alt="p-2"></a>
                                                    </div>
                                                    <div class="nav-cart-item-desc">
                                                        <a href="#">Product Four</a>
                                                        <span class="nav-cart-item-price"><strong>1</strong> x $24.99</span>
                                                        <a href="#" class="nav-cart-item-quantity">x</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="nav-cart-title p-tb10 p-lr15 clearfix">
                                                <h4  class="pull-left m-a0">Subtotal:</h4>
                                                <h5 class="pull-right m-a0">$114.95</h5>
                                            </div>
                                            <div class="nav-cart-action p-a15 clearfix">
                                                <button class="site-button  btn-block m-b15 " type="button">View Cart</button>
                                                <button class="site-button  btn-block" type="button">Checkout </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div> --}}
                             
                            <!-- SITE Search -->
                            <div id="search"> 
                                <span class="close"></span>
                                <form role="search" id="searchform" action="https://thewebmax.org/search" method="get" class="radius-xl">
                                    <div class="input-group">
                                        <input value="" name="q" type="search" placeholder="Type to search"/>
                                        <span class="input-group-btn"><button type="button" class="search-btn"><i class="fa fa-search"></i></button></span>
                                    </div>   
                                </form>
                            </div>

                            
                            
                    </div>
                </div>
            </div>
            
        </header>













        @yield('content')
        <footer class="site-footer footer-dark bg-no-repeat bg-full-height bg-center "  style="background-image: url('{{ asset('assets/atlas/images/background/footer-bg.jpg') }}');">
            <!-- FOOTER BLOCKES START -->  
            <div class="footer-top overlay-wraper">
                <div class="overlay-main bg-black opacity-05"></div>
                <div class="container">
                    <div class="row">
                        <!-- ABOUT COMPANY -->
                        <div class="col-lg-3 col-md-6">  
                            <div class="widget widget_about">
                                <h4 class="widget-title text-white">About Company</h4>
                                <div class="logo-footer clearfix p-b15">
                                    <a href="{{ url('/') }}"><img src="{{ asset('assets/atlas/images/logo-1.png') }}" width="230" height="67" alt=""/></a>
                                </div>
                                <p>{{ config('app.name') }} is a leading cryptocurrency investment platform dedicated to providing secure and profitable investment opportunities.
                                     We offer guaranteed daily returns, transparent processes, and innovative features like our native AG Token rewards system. Our mission is to empower investors with the tools and knowledge needed to succeed in the digital asset market while maintaining the highest standards of security and customer service.                                   
                                </p>  
                            </div>
                        </div> 
                        <!-- USEFUL LINKS -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="widget widget_services">
                                <h4 class="widget-title text-white">Useful links</h4>
                                <ul>
                                    <li><a href="javascript:;">About Us</a></li>
                                    <li><a href="javascript:;">Investment Plans</a></li>
                                    <li><a href="javascript:;" onclick="showAgTokenModal()">AG Token</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- NEWSLETTER -->
                        <div class="col-lg-3 col-md-6">
                            <div class="widget widget_newsletter">
                                <h4 class="widget-title text-white">Newsletter</h4>
                                <div class="newsletter-bx">
                                    <form role="search" method="post">
                                        <div class="input-group">
                                        <input name="news-letter" class="form-control" placeholder="ENTER YOUR EMAIL" type="text">
                                        <span class="input-group-btn">
                                            <button type="submit" class="site-button" style="height: 100%; padding: 10px 15px; line-height: 1.42857143;"><i class="fa fa-paper-plane-o"></i></button>
                                        </span>
                                    </div>
                                     </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                    
                       <div class="col-lg-3 col-md-6 col-sm-6 p-tb20">
                           <div class="wt-icon-box-wraper left  bdr-1 bdr-gray-dark p-tb15 p-lr10 clearfix">
                                <div class="icon-md site-text-primary">
                                    <span class="iconmoon-travel"></span>
                                </div>
                                <div class="icon-content text-white">
                                    <h5 class="wt-tilte text-uppercase m-b0">Address</h5>
                                    <p>Level 16, One Central, The Offices 3, Dubai World Trade Centre (DWTC), Dubai, UAE.</p>
                                </div>
                           </div>
                        </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 p-tb20">
                           <div class="wt-icon-box-wraper left  bdr-1 bdr-gray-dark p-tb15 p-lr10 clearfix">
                                <div class="icon-md site-text-primary">
                                    <span class="iconmoon-email"></span>
                                </div>
                                <div class="icon-content text-white">
                                    <h5 class="wt-tilte text-uppercase m-b0">Email</h5>
                                    <p class="m-b0">{{ config('app.email') }}</p>
                                   
                                </div>
                            </div>
                        </div>

                  </div>
                </div>
            </div>
            <!-- FOOTER COPYRIGHT -->
            <div class="footer-bottom  overlay-wraper">
                <div class="overlay-main"></div>
                <div class="constrot-strip"></div>
                <div class="container p-t30">
                    <div class="cpr-ftr-section">
                        <div class="wt-footer-bot-left">
                            <span class="copyrights-text">© {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.</span>
                        </div>
                        {{-- <div class="wt-footer-bot-right">
                            <ul class="copyrights-nav pull-right"> 
                                <li><a href="services-1.html">Terms  & Condition</a></li>
                                <li><a href="about-1.html">Privacy Policy</a></li>
                                <li><a href="contact-1.html">Contact Us</a></li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
            </div>
        </footer>
        <!-- FOOTER END -->
        
        <!-- AG Token Modal -->
        <div class="modal fade" id="agTokenModal" tabindex="-1" role="dialog" aria-labelledby="agTokenModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="agTokenModalLabel">$AG Token</h5>
                        <button type="button" class="close" onclick="closeAgTokenModal()" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <ul style="list-style: none; padding: 0; text-align: left; display: inline-block; font-size: 18px; margin: 20px 0;">
                            <li style="margin: 15px 0;">
                                <span style="color: #ffd700; font-size: 24px; margin-right: 10px;">•</span>
                                <span>Our native token is launching Q1, 2028</span>
                            </li>
                            <li style="margin: 15px 0;">
                                <span style="color: #ffd700; font-size: 24px; margin-right: 10px; vertical-align: top; display: inline-block;">•</span>
                                <span style="display: inline-block;">Tokenomics and more details coming soon, do well to earn some tokens</span>
                            </li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="site-button" onclick="closeAgTokenModal()">Close</button>
                    </div>
                </div>
            </div>
        </div>
        
        <style>
            #agTokenModal {
                z-index: 99999;
            }
            #agTokenModal.show {
                display: block !important;
            }
            .modal-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 99998;
            }
            
            /* Mobile responsive styles for AG Token Modal */
            @media (max-width: 768px) {
                #agTokenModal .modal-dialog {
                    margin: 20px 15px;
                    max-width: calc(100% - 30px);
                }
                
                #agTokenModal .modal-content {
                    border-radius: 8px;
                }
                
                #agTokenModal .modal-body {
                    padding: 20px 15px;
                }
                
                #agTokenModal .modal-body ul {
                    font-size: 16px !important;
                    margin: 15px 0 !important;
                }
                
                #agTokenModal .modal-body li {
                    margin: 12px 0 !important;
                    display: flex;
                    align-items: flex-start;
                }
                
                #agTokenModal .modal-body li span:first-child {
                    font-size: 20px !important;
                    margin-right: 8px !important;
                    flex-shrink: 0;
                    margin-top: 2px;
                }
                
                #agTokenModal .modal-body li span:last-child {
                    flex: 1;
                    line-height: 1.5;
                }
                
                #agTokenModal .modal-header {
                    padding: 15px;
                }
                
                #agTokenModal .modal-title {
                    font-size: 18px;
                }
                
                #agTokenModal .modal-footer {
                    padding: 15px;
                }
            }
        </style>
        
        <script>
            function showAgTokenModal() {
                var modal = document.getElementById('agTokenModal');
                var backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop';
                backdrop.id = 'modalBackdrop';
                backdrop.onclick = closeAgTokenModal;
                document.body.appendChild(backdrop);
                modal.classList.add('show');
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
            
            function closeAgTokenModal() {
                var modal = document.getElementById('agTokenModal');
                var backdrop = document.getElementById('modalBackdrop');
                modal.classList.remove('show');
                modal.style.display = 'none';
                if (backdrop) {
                    backdrop.remove();
                }
                document.body.style.overflow = '';
            }
            
            // Close modal when clicking outside
            document.addEventListener('click', function(e) {
                var modal = document.getElementById('agTokenModal');
                if (e.target === modal) {
                    closeAgTokenModal();
                }
            });
        </script>
        
        <!-- BUTTON TOP START -->
        <button type="button" class="scroltop" id="scroll-to-top-btn"><span class=" iconmoon-house relative" id="btn-vibrate"></span>Top</button>

                
    </div>
 

<!-- LOADING AREA START ===== -->
<div class="loading-area">
    <div class="loading-box"></div>
    <div class="loading-pic">
        <div class="cssload-container">
            <div class="cssload-dot site-bg-primary"></div>
            <div class="step" id="cssload-s1"></div>
            <div class="step" id="cssload-s2"></div>
            <div class="step" id="cssload-s3"></div>
        </div>
    </div>
</div>
<!-- LOADING AREA  END ====== -->


<!-- JAVASCRIPT  FILES ========================================= --> 
<script src="{{ asset('assets/atlas/js/jquery-3.7.0.min.js') }}"></script><!-- JQUERY.MIN JS -->
<script src="{{ asset('assets/atlas/js/bootstrap.min.js') }}"></script><!-- BOOTSTRAP.MIN JS -->
<script src="{{ asset('assets/atlas/js/bootstrap-select.min.js') }}"></script><!-- FORM JS -->
<script src="{{ asset('assets/atlas/js/jquery.bootstrap-touchspin.min.js') }}"></script><!-- FORM JS -->
<script src="{{ asset('assets/atlas/js/magnific-popup.min.js') }}"></script><!-- MAGNIFIC-POPUP JS -->
<script src="{{ asset('assets/atlas/js/waypoints.min.js') }}"></script><!-- WAYPOINTS JS -->
<script src="{{ asset('assets/atlas/js/counterup.min.js') }}"></script><!-- COUNTERUP JS -->
<script src="{{ asset('assets/atlas/js/waypoints-sticky.min.js') }}"></script><!-- COUNTERUP JS -->
<script src="{{ asset('assets/atlas/js/isotope.pkgd.min.js') }}"></script><!-- MASONRY  -->
<script src="{{ asset('assets/atlas/js/imagesloaded.pkgd.min.js') }}"></script><!-- MASONRY  -->
<script src="{{ asset('assets/atlas/js/owl.carousel.min.js') }}"></script><!-- OWL  SLIDER  -->
<script src="{{ asset('assets/atlas/js/scrolla.min.js') }}"></script><!-- ON SCROLL CONTENT ANIMTE   -->
<script src="{{ asset('assets/atlas/js/custom.js') }}"></script><!-- CUSTOM FUCTIONS  -->
<script src="{{ asset('assets/atlas/js/shortcode.js') }}"></script><!-- SHORTCODE FUCTIONS  -->
<script src="{{ asset('assets/atlas/js/jquery.bgscroll.js') }}"></script><!-- BACKGROUND SCROLL -->
<script src="{{ asset('assets/atlas/js/tickerNews.min.js') }}"></script><!-- TICKERNEWS-->


<!-- TICKERNEWS FUNCTiON -->
<script>
	jQuery(function(){
		var timer = !1;
		_Ticker = jQuery("#T1").newsTicker();
		_Ticker.on("mouseenter",function(){
			var __self = this;
			timer = setTimeout(function(){
				__self.pauseTicker();
			},200);
		});
		_Ticker.on("mouseleave",function(){
			clearTimeout(timer);
			if(!timer) return !1;
			this.startTicker();
		});
	});
</script>

<!-- Investment Calculator Script -->
<script>
	jQuery(document).ready(function($) {
		function calculateReturns() {
			var investmentAmount = parseFloat($('#investment-amount').val()) || 0;
			var dailyReturnRate = 0.01; // 1% daily
			var days = 30;
			
			var dailyReturn = investmentAmount * dailyReturnRate;
			var totalReturn = dailyReturn * days;
			var totalAmount = investmentAmount + totalReturn;
			
			$('#daily-return').val('$' + dailyReturn.toFixed(2));
			$('#total-return').val('$' + totalReturn.toFixed(2));
			$('#total-amount').val('$' + totalAmount.toFixed(2));
		}
		
		$('#investment-amount').on('input', function() {
			calculateReturns();
		});
		
		// Calculate on page load
		calculateReturns();
	});
</script>

<!-- Scroll to Top Button Fix - Must run after jQuery loads -->
<script>
	// Ensure this runs after jQuery is loaded
	function initScrollToTopButton() {
		if (typeof jQuery !== 'undefined') {
			jQuery(function($) {
				// Remove all existing click handlers
				$('.scroltop').off('click.scrollTop');
				$('button.scroltop').off('click.scrollTop');
				$('#scroll-to-top-btn').off('click.scrollTop');
				
				// Add click handler with namespace
				$(document).off('click.scrollTop', '.scroltop, button.scroltop, #scroll-to-top-btn');
				$(document).on('click.scrollTop', '.scroltop, button.scroltop, #scroll-to-top-btn', function(e) {
					e.preventDefault();
					e.stopPropagation();
					
					$('html, body').stop(true, true).animate({
						scrollTop: 0
					}, 800);
					
					return false;
				});
			});
		}
		
		// Vanilla JS fallback
		var scrollBtn = document.querySelector('.scroltop') || 
		                document.querySelector('button.scroltop') || 
		                document.querySelector('#scroll-to-top-btn');
		
		if (scrollBtn) {
			scrollBtn.onclick = function(e) {
				e.preventDefault();
				e.stopPropagation();
				window.scrollTo({top: 0, behavior: 'smooth'});
				return false;
			};
		}
	}
	
	// Try multiple times to ensure it runs
	if (typeof jQuery !== 'undefined') {
		initScrollToTopButton();
	}
	
	jQuery(document).ready(function() {
		initScrollToTopButton();
	});
	
	// Fallback after window load
	window.addEventListener('load', initScrollToTopButton);
	setTimeout(initScrollToTopButton, 1500);
</script>
<!-- REVOLUTION JS FILES -->
<script  src="{{ asset('assets/atlas/plugins/revolution/revolution/js/jquery.themepunch.tools.min.js') }}"></script>
<script  src="{{ asset('assets/atlas/plugins/revolution/revolution/js/jquery.themepunch.revolution.min.js') }}"></script>
<script  src="{{ asset('assets/atlas/plugins/revolution/revolution/js/extensions/revolution-plugin.js') }}"></script>
<!-- REVOLUTION SLIDER FUNCTION  ===== -->
<script   src="{{ asset('assets/atlas/js/rev-script-1.js') }}"></script>





</body>


<!-- Mirrored from thewebmax.org/bitinvest/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 22 Jun 2025 08:01:57 GMT -->
</html>
