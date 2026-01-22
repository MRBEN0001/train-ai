@extends('layouts.guest')
@section('title', 'About Us')

@section('content')
  <!-- CONTENT START -->
  <div class="page-content">
            
    <!-- INNER PAGE BANNER -->
    <div class="wt-bnr-inr overlay-wraper" style="background-image:url('{{ asset('assets/atlas/images/banner/about-banner.jpg') }}');">

        <div class="overlay-main bg-black opacity-07"></div>
        <div class="container">
            <div class="wt-bnr-inr-entry">
                <h1 class="text-white">About {{ config('app.name') }}</h1>
            </div>
        </div>
    </div>
    <!-- INNER PAGE BANNER END --> 
        
    <!-- BREADCRUMB ROW -->                            
    <div class="bg-gray-light p-tb20">
        <div class="container">
            <ul class="wt-breadcrumb breadcrumb-style-2">
                <li><a href="{{ url('/') }}"><i class="fa fa-home"></i> Home</a></li>
                <li>About Us</li>
            </ul>
        </div>
    </div>
    <!-- BREADCRUMB  ROW END --> 
    
    <!-- ABOUT COMPANY SECTION START -->
    <div class="section-full p-t80 p-b50">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 m-b30">
                    <div class="section-head text-left">
                        <span class="wt-title-subline text-gray-dark font-16 m-b15">About {{ config('app.name') }}</span>
                        <h2 class="text-uppercase">Your Trusted Cryptocurrency Investment Partner</h2>
                        <div class="wt-separator-outer"><div class="wt-separator site-bg-primary"></div></div>
                        <p><strong>{{ config('app.name') }} is a leading cryptocurrency investment platform dedicated to providing secure, transparent, and profitable investment opportunities for individuals seeking to grow their wealth in the digital asset market.</strong></p>
                        <p>
                            Founded with a vision to democratize cryptocurrency investments, {{ config('app.name') }} combines cutting-edge technology with proven investment strategies to deliver consistent returns. Our platform offers guaranteed daily returns of 1% for 30 days on all investment plans, making it accessible for both beginners and experienced investors. We pride ourselves on complete transparency, advanced security measures, and a user-friendly experience that empowers our clients to make informed investment decisions.
                        </p>
                        <p>
                            At {{ config('app.name') }}, we understand that trust is the foundation of any successful investment relationship. That's why we've implemented state-of-the-art encryption, secure wallet protection, and transparent processes that allow you to track your investments in real-time. We operate exclusively with USDT (Tether) on the NEAR blockchain, leveraging one of the most efficient and secure blockchain networks available. This choice ensures fast transaction processing, minimal fees, and enhanced security through NEAR's innovative sharding technology. Our innovative AG Token rewards system provides additional value through referral bonuses and active participation incentives, creating a comprehensive investment ecosystem that benefits all our members.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 m-b30">
                    <div class="wt-media">
                        <img src="{{ asset('assets/atlas/images/gallery/ag-token.png') }}" alt="" class="img-responsive"/>
                    </div>
                </div>
            </div>
        </div>
    </div>   
    <!-- ABOUT COMPANY SECTION END --> 
         
    <!-- WHY CHOOSE US SECTION START  -->
    <div class="section-full  p-t80 p-b50 bg-gray">
        <div class="container">
            <!-- TITLE START-->
            <div class="section-head text-center">
                <span class="wt-title-subline font-16 text-gray-dark m-b15">Investment Excellence</span>
                <h2 class="text-uppercase">Why Choose {{ config('app.name') }}</h2>
                <div class="wt-separator-outer">
                    <div class="wt-separator site-bg-primary"></div>
                </div>
                <p>{{ config('app.name') }} stands out in the cryptocurrency investment landscape through our commitment to security, transparency, and consistent returns. Discover what makes us the preferred choice for thousands of investors worldwide.</p>
            </div>
            <!-- TITLE END-->
            <div class="section-content">
                <div class="row">
                
                    <!-- COLUMNS 1 -->
                    <div class="col-lg-4 col-md-6 m-b30 animate_line">
                        <div class="wt-icon-box-wraper  p-a30 center bg-white m-a5">
                            <div class="icon-lg site-text-primary m-b20">
                                <a href="#" class="icon-cell"><img src="{{ asset('assets/atlas/images/icon/pick-29.png') }}" alt=""></a>
                            </div>
                            <div class="icon-content">
                                <h4 class="wt-tilte text-uppercase font-weight-500">Guaranteed Daily Returns</h4>
                                <p>Earn consistent 1% daily returns for 30 days on all investment plans. Our proven investment strategies ensure reliable income generation with complete transparency in every transaction.</p>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 2 -->
                    <div class="col-lg-4 col-md-6 m-b30 animate_line">
                        <div class="wt-icon-box-wraper  p-a30 center bg-white m-a5">
                            <div class="icon-lg site-text-primary m-b20">
                                <a href="#" class="icon-cell"><img src="{{ asset('assets/atlas/images/icon/pick-28.png') }}" alt=""></a>
                            </div>
                            <div class="icon-content ">
                                <h4 class="wt-tilte text-uppercase font-weight-500">Multiple Investment Plans</h4>
                                <p>Choose from a variety of investment plans designed to suit different financial goals and risk preferences. All plans offer the same guaranteed 1% daily return structure.</p>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 3 -->
                    <div class="col-lg-4 col-md-6 m-b30 animate_line">
                        <div class="wt-icon-box-wraper  p-a30 center bg-white m-a5">
                            <div class="icon-lg site-text-primary m-b20">
                                <a href="#" class="icon-cell"><img src="{{ asset('assets/atlas/images/icon/pick-17.png') }}" alt=""></a>
                            </div>
                            <div class="icon-content">
                                <h4 class="wt-tilte text-uppercase font-weight-500">Advanced Security</h4>
                                <p>Your investments are protected by state-of-the-art encryption, secure wallet technology, and multi-layer security protocols. We prioritize the safety of your digital assets above all else.</p>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 4 -->
                    <div class="col-lg-4 col-md-6 m-b30 animate_line">
                        <div class="wt-icon-box-wraper  p-a30 center bg-white m-a5">
                            <div class="icon-lg site-text-primary m-b20">
                                <a href="#" class="icon-cell"><img src="{{ asset('assets/atlas/images/icon/pick-19.png') }}" alt=""></a>
                            </div>
                            <div class="icon-content">
                                <h4 class="wt-tilte text-uppercase font-weight-500">AG Token Rewards</h4>
                                <p>Earn bonus AG Tokens through our referral program and active participation. Our native token system adds extra value to your investment portfolio and provides additional earning opportunities.</p>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 5 -->
                    <div class="col-lg-4 col-md-6 m-b30 animate_line">
                        <div class="wt-icon-box-wraper  p-a30 center bg-white m-a5">
                            <div class="icon-lg site-text-primary m-b20">
                                <a href="#" class="icon-cell"><img src="{{ asset('assets/atlas/images/icon/pick-12.png') }}" alt=""></a>
                            </div>
                            <div class="icon-content">
                                <h4 class="wt-tilte text-uppercase font-weight-500">Complete Transparency</h4>
                                <p>Track all your investments in real-time with our transparent reporting system. Every transaction is recorded and accessible, ensuring you have full visibility into your portfolio performance.</p>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 6 -->
                    <div class="col-lg-4 col-md-6 m-b30 animate_line">
                        <div class="wt-icon-box-wraper  p-a30 center bg-white m-a5">
                            <div class="icon-lg site-text-primary m-b20">
                                <a href="#" class="icon-cell"><img src="{{ asset('assets/atlas/images/icon/pick-38.png') }}" alt=""></a>
                            </div>
                            <div class="icon-content">
                                <h4 class="wt-tilte text-uppercase font-weight-500">USDT on NEAR Blockchain</h4>
                                <p>Invest using USDT (Tether) on the NEAR blockchain, one of the fastest and most cost-effective blockchain networks. Enjoy near-instant transactions, minimal fees, and enhanced security through NEAR's innovative sharding technology.</p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        
        </div>
    </div>
    <!-- WHY CHOOSE US SECTION END -->  
    
    <!-- SECTION CONTENT -->
    {{-- <div class="section-full site-bg-primary p-t50 p-b30">
        <div class="container">
            <div class="section-content">
                <div class="row">
                        
                    <div class="col-md-3 col-sm-6">
                        <div class="text-black wt-icon-box-wraper center">
                            <div class="counter font-70 font-weight-800 m-b5">50+</div>
                            <span class="font-18">Countries Served</span>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6">
                        <div class="m-b30 text-black wt-icon-box-wraper center">
                            <div class="font-70 font-weight-800 m-b5"><span class="counter">10,000+</span></div>
                            <span class="font-18">Active Investors</span>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6">
                        <div class="m-b30 text-black wt-icon-box-wraper center">
                            <div class="counter font-70 font-weight-800 m-b5">$50M+</div>
                            <span class="font-18">Total Investments</span>
                        </div>
                    </div>
                    
                    <div class="col-md-3 col-sm-6">
                        <div class="m-b30 wt-icon-box-wraper center text-black">
                            <div class="counter font-70 font-weight-800 m-b5">99.9%</div>
                            <span class="font-18">Uptime Guarantee</span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div> --}}
    <!-- SECTION CONTENT END --> 
    
    <!-- OUR TEAM MEMBER SECTION START -->
    {{-- <div class="section-full text-center wt-our-team bg-gray p-t80 p-b50">
        <div class="container">
         --}}
            <!-- TITTLE START -->
            {{-- <div class="section-head text-center">
                <span class="wt-title-subline font-16 text-gray-dark m-b15">Three steps bticoin</span>
                <h2 class="text-uppercase">Our Consultants</h2>
                <div class="wt-separator-outer">
                    <div class="wt-separator site-bg-primary"></div>
                </div>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
            </div> --}}
            <!-- TITLE END -->
            
            {{-- <div class="section-content">
                <div class="row d-flex justify-content-center">
                
                    <!-- COLUMNS 1 -->
                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                        <div class="wt-team-one bg-white">
                            <div class="wt-team-media">
                                <a href="javascript:void(0);"><img src="{{ asset('assets/atlas/images/our-team/pic1.jpg') }}"  class="" alt=""></a>
                            </div>
                            <div class="wt-team-info text-center bg-white p-a20">
                                <h4 class="wt-team-title"><a href="javascript:void(0);">Richard Wagner</a></h4>
                                <p>Consultant</p>
                                <ul class="social-icons social-square social-dark m-b0">
                                    <li><a href="javascript:void(0);" class="fa fa-facebook"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-twitter"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-linkedin"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-rss"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-youtube"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-instagram"></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 2 -->
                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                        <div class="wt-team-one bg-white">
                            <div class="wt-team-media ">
                                <a href="javascript:void(0);"><img src="{{ asset('assets/atlas/images/our-team/pic2.jpg') }}" alt=""></a>
                            </div>
                            <div class="wt-team-info text-center bg-white p-a20">
                                <h4 class="wt-team-title"><a href="javascript:void(0);">Lisa Anderson</a></h4>
                                <p>Ceo & Founder</p>
                                <ul class="social-icons social-square social-dark m-b0">
                                    <li><a href="javascript:void(0);" class="fa fa-facebook"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-twitter"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-linkedin"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-rss"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-youtube"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-instagram"></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- COLUMNS 3 -->
                    <div class="col-lg-4 col-md-6 col-sm-6 m-b30">
                        <div class="wt-team-one  bg-white">
                            <div class="wt-team-media">
                                <a href="javascript:void(0);"><img src="{{ asset('assets/atlas/images/our-team/pic3.jpg') }}" alt=""></a>
                            </div>
                            <div class="wt-team-info text-center bg-white p-a20">
                                <h4 class="wt-team-title"><a href="javascript:void(0);">Tommy Atkins</a></h4>
                                <p>Manager</p>
                                <ul class="social-icons social-square social-dark m-b0">
                                    <li><a href="javascript:void(0);" class="fa fa-facebook"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-twitter"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-linkedin"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-rss"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-youtube"></a></li>
                                    <li><a href="javascript:void(0);" class="fa fa-instagram"></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
             --}}
        
        {{-- </div>
    </div> --}}
    <!-- OUR TEAM MEMBER SECTION END -->
            
</div>
<!-- CONTENT END -->

@endsection
