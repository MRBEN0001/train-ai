@extends('layouts.guest')
@section('title', 'Investment Plans')

@section('content')
  <!-- CONTENT START -->
  <div class="page-content">
            
    <!-- INNER PAGE BANNER -->
    <div class="wt-bnr-inr overlay-wraper" style="background-image:url('{{ asset('assets/atlas/images/banner/about-banner.jpg') }}');">

        <div class="overlay-main bg-black opacity-07"></div>
        <div class="container">
            <div class="wt-bnr-inr-entry">
                <h1 class="text-white">Investment Plans</h1>
            </div>
        </div>
    </div>
    <!-- INNER PAGE BANNER END --> 
        
    <!-- BREADCRUMB ROW -->                            
    <div class="bg-gray-light p-tb20">
        <div class="container">
            <ul class="wt-breadcrumb breadcrumb-style-2">
                <li><a href="{{ url('/') }}"><i class="fa fa-home"></i> Home</a></li>
                <li>Investment Plans</li>
            </ul>
        </div>
    </div>
    <!-- BREADCRUMB  ROW END --> 
    
    <!-- INVESTMENT PLANS SECTION START -->
    <div class="section-full p-t80 p-b50">
        <div class="container">
            <!-- TITLE START-->
            <div class="section-head text-center">
                <span class="wt-title-subline font-16 text-gray-dark m-b15">Choose Your Plan</span>
                <h2 class="text-uppercase">Our Investment Plans</h2>
                <div class="wt-separator-outer">
                    <div class="wt-separator site-bg-primary"></div>
                </div>
                <p>All our investment plans offer <strong>1% daily returns for 30 days</strong>. Choose the plan that best suits your investment goals. Capital is locked for 30 days before withdrawal.</p>
            </div>
            <!-- TITLE END-->
            
            <div class="section-content">
                <div class="row">
                    @forelse($plans as $plan)
                    <!-- PLAN CARD -->
                    <div class="col-lg-4 col-md-6 col-sm-12 m-b30">
                        <div class="wt-icon-box-wraper p-a30 bg-white text-center plan-card" style="border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 100%;">
                            <div class="icon-lg site-text-primary m-b20" style="text-align: center !important; display: flex !important; justify-content: center !important; align-items: center !important; width: 100% !important;">
                                <div class="icon-cell" style="font-size: 48px; font-weight: 700; color: #fd961a; text-align: center !important; display: inline-block !important; margin: 0 auto !important; width: auto !important;">
                                    {{ $plan->name }}
                                </div>
                            </div>
                            
                            <div class="icon-content">
                                
                                <div class="plan-details m-b30" style="text-align: left;">
                                    <div class="plan-item m-b15" style="padding: 12px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #fd961a;">
                                        <strong style="color: #333; display: block; margin-bottom: 5px;">Daily Return:</strong>
                                        <span style="color: #fd961a; font-size: 20px; font-weight: 700;">1% Daily</span>
                                    </div>
                                    
                                    <div class="plan-item m-b15" style="padding: 12px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #fd961a;">
                                        <strong style="color: #333; display: block; margin-bottom: 5px;">Investment Period:</strong>
                                        <span style="color: #666; font-size: 16px;">30 Days</span>
                                    </div>
                                    
                                    <div class="plan-item m-b15" style="padding: 12px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #fd961a;">
                                        <strong style="color: #333; display: block; margin-bottom: 5px;">Minimum Investment:</strong>
                                        <span style="color: #666; font-size: 18px; font-weight: 600;">${{ number_format($plan->min, 2) }}</span>
                                    </div>
                                    
                                    <div class="plan-item m-b15" style="padding: 12px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #fd961a;">
                                        <strong style="color: #333; display: block; margin-bottom: 5px;">Maximum Investment:</strong>
                                        <span style="color: #666; font-size: 18px; font-weight: 600;">${{ number_format($plan->max, 2) }}</span>
                                    </div>
                                    
                                    <div class="plan-item m-b15" style="padding: 12px; background: #f8f9fa; border-radius: 5px; border-left: 3px solid #fd961a;">
                                        <strong style="color: #333; display: block; margin-bottom: 5px;">Referral Bonus:</strong>
                                        <span style="color: #666; font-size: 16px;">$1 + 100 AG Tokens</span>
                                    </div>
                                    
                                    <div class="plan-item m-b15" style="padding: 12px; background: #e8f5e9; border-radius: 5px; border-left: 3px solid #4caf50;">
                                        <strong style="color: #333; display: block; margin-bottom: 5px;">Total Return (30 Days):</strong>
                                        <span style="color: #4caf50; font-size: 20px; font-weight: 700;">30% Total</span>
                                    </div>
                                </div>
                                
                                <div class="plan-action">
                                    @auth
                                        <a href="{{ route('form') }}" class="site-button site-btn-effect" style="background-color: #fd961a !important; border-color: #fd961a !important; padding: 12px 30px; border-radius: 50px; font-weight: 600; text-transform: uppercase; color: #fff !important;">
                                            Invest Now
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="site-button site-btn-effect" style="background-color: #fd961a !important; border-color: #fd961a !important; padding: 12px 30px; border-radius: 50px; font-weight: 600; text-transform: uppercase; color: #fff !important;">
                                            Invest Now
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-lg-12">
                        <div class="alert alert-info text-center">
                            <p>No investment plans available at the moment. Please check back later.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <!-- INVESTMENT PLANS SECTION END -->
    
    <!-- ABOUT COMPANY SECTION START -->
     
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
