@extends('layouts.frontend')

@section('page_title')
    Welcome
@endsection

@section('content')

    <div class="breadcrumb-area bg-cover shadow dark text-center text-light" style="background-image: url({{ asset('assets/frontend/img/shape/5.jpg') }});">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Contact Us</h1>
                    <ul class="breadcrumb">
                        <li><a href="#"><i class="fas fa-home"></i> Home</a></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Contact Us
    ============================================= -->
    <div class="contact-style-one-area default-padding overflow-hidden">

        <div class="container">
            <div class="row align-center">

                <div class="col-lg-10 offset-lg-1">

                    <div class="contact-style-one-info">
                        <ul>
                            <li class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <div class="icon">
                                    <i class="mdi mdi-phone"></i>
                                </div>
                                <div class="content">
                                    <h5 class="title">Hotline</h5>
                                    <a href="tel:+0359892831">(03) 5989 2831</a>
                                </div>
                            </li>
                            <li class="wow fadeInUp" data-wow-delay="300ms" style="visibility: visible; animation-delay: 300ms; animation-name: fadeInUp;">
                                <div class="icon">
                                    <i class="mdi mdi-home-map-marker"></i>
                                </div>
                                <div class="info">
                                    <h5 class="title">Our Location</h5>
                                    <p>2-5, 159 Shoreham Rd, Red Hill South</p>
                                </div>
                            </li>
                            <li class="wow fadeInUp" data-wow-delay="500ms" style="visibility: visible; animation-delay: 500ms; animation-name: fadeInUp;">
                                <div class="icon">
                                    <i class="mdi mdi-email"></i>
                                </div>
                                <div class="info">
                                    <h5 class="title">Official Email</h5>
                                    <a href="mailto:reservations@manylittle.com.au">reservations@manylittle.com.au</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-10 offset-lg-1">
                    <div class="contact-form-style-one">
                        <div class="heading text-center">
                            <h5 class="sub-title">Keep in touch</h5>
                            <h2 class="heading">Send us a Massage</h2>
                        </div>
                        <form action="#" method="POST" class="contact-form contact-form">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="form-control" id="name" name="name" placeholder="Name" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" id="email" name="email" placeholder="Email*" type="email">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input class="form-control" id="phone" name="phone" placeholder="Phone" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group comments">
                                        <textarea class="form-control" id="comments" name="comments" placeholder="Your Message *"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <button type="submit" name="submit" id="submit">
                                        <i class="fa fa-paper-plane"></i> Get in Touch
                                    </button>
                                </div>
                            </div>
                            <!-- Alert Message -->
                            <div class="col-lg-12 alert-notification">
                                <div id="message" class="alert-msg"></div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <div class="maps-area overflow-hidden">
        <div class="google-maps">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3127.63166744584!2d145.02244947673944!3d-38.380641466649905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad5c7da41b4511f%3A0xd991b8ec47fbea84!2sMany%20Little%20Bar%20%26%20Dining!5e0!3m2!1sen!2slk!4v1774666372452!5m2!1sen!2slk" width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

    <div class="opening-hours-area default-padding overflow-hidden">
        <div class="container">
            <div class="opening-hour-items">
                <h2 class="text-fixed">Many Little</h2>
                <div class="shape">
                    <img src="{{ asset('assets/frontend/img/shape/4.png') }}" alt="Image Not Found">
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="opening-hours-thumb video-bg-live">
                            <img src="{{ asset('assets/frontend/img/banner/7.jpg') }}" alt="Image Not Found">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="opening-hours-info">
                            <h3>Opening Hours</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                            <h4>BAR</h4>
                            <ul class="opening-hours-table">
                                <li>
                                    <h6>Thursday to Friday :</h6> <span>4.00pm</span>
                                </li>
                                <li>
                                    <h6>Saturday and Sunday:</h6> <span>12.00pm (Walk-in only)</span>
                                </li>
                            </ul>

                            <h4 class="mt-4">DINING/DINNER</h4>
                            <ul class="opening-hours-table">
                                <li>
                                    <h6>Thursday to Sunday :</h6> <span>5.00pm till late</span>
                                </li>
                            </ul>

                            <h4 class="mt-4">LUNCH</h4>
                            <ul class="opening-hours-table">
                                <li>
                                    <h6>Saturday and Sunday :</h6> <span>12.00pm - 3.00pm</span>
                                </li>
                            </ul>

                            <div class="call-to-action">
                                <div class="icon">
                                    <img src="{{ asset('assets/frontend/img/icon/6.png') }}" alt="Image Not Found">
                                </div>
                                <div class="info">
                                    <p>Call Anytime</p>
                                    <h4><a href="tel:+0359892831">(03) 5989 2831</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom_scripts')

@endsection
