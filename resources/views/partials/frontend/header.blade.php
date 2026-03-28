<div class="top-bar-area top-bar-style-one bg-theme text-light bg-transparent">
    <div class="container">
        <div class="row align-center">
            <div class="col-lg-7">
                <ul class="item-flex">
                    <li>
                        <a href="tel:+0359892831">
                            <img src="{{ asset('assets/frontend/img/icon/6.png') }}" alt="Icon"> Phone: (03) 5989 2831
                        </a>
                    </li>
                    <li>
                        <a href="mailto:reservations@manylittle.com.au">
                            <img src="{{ asset('assets/frontend/img/icon/7.png') }}" alt="Icon"> Email: reservations@manylittle.com.au
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-5 text-end">
                <p>
                    <i class="mdi mdi-home-map-marker"></i> 2-5, 159 Shoreham Rd, Red Hill South
                </p>
            </div>
        </div>
    </div>
</div>

<header>
    <!-- Start Navigation -->
    <nav class="navbar mobile-sidenav brand-center-style-two dark-layout brand-center navbar-default validnavs navbar-sticky">


        <div class="container">


            <!-- Start Header Navigation -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('assets/common/images/logo-light.png') }}" class="logo logo-display" alt="Logo">
                    <img src="{{ asset('assets/common/images/logo.png') }}" class="logo logo-scrolled" alt="Logo">
                </a>
            </div>
            <!-- End Header Navigation -->

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="navbar-menu">

                <img src="{{ asset('assets/common/images/logo.png') }}" alt="Logo">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                    <i class="fa fa-times"></i>
                </button>

                <ul class="nav navbar-nav navbar-center" data-in="fadeInDown" data-out="fadeOutUp">
                    <li><a href="javascript:void(0);">Home</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Menu</a>
                        <ul class="dropdown-menu">
                            <li><a href="javascript:void(0);">Menu Style One</a></li>
                            <li><a href="javascript:void(0);">Menu Style Two</a></li>
                            <li><a href="javascript:void(0);">Menu Style Three</a></li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" >Sub Menu</a>
                                <ul class="dropdown-menu">
                                    <li><a href="javascript:void(0);">Menu Style One</a></li>
                                    <li><a href="javascript:void(0);">Menu Style Two</a></li>
                                    <li><a href="javascript:void(0);">Menu Style Three</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li><a href="javascript:void(0);">Menu Item</a></li>
                    <li><a href="javascript:void(0);">Menu Item</a></li>
                    <li><a href="javascript:void(0);">Menu Item</a></li>
                    <li><a href="{{ url('/contact-us') }}">Contact Us</a></li>
                </ul>
            </div><!-- /.navbar-collapse -->



            <!-- Overlay screen for menu -->
            <div class="overlay-screen"></div>
            <!-- End Overlay screen for menu -->

        </div>

    </nav>
    <!-- End Navigation -->

</header>
