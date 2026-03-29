<footer>
    <div class="container">
        <div class="footer-style-one bg-dark text-light">

            <div class="row">
                <!-- Singel Item -->
                <div class="col-lg-3 col-md-6 footer-item mt-50">
                    <div class="f-item about">

                        <h4 class="widget-title">About Us</h4>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>

                        <ul class="footer-social">
                            <li>
                                <a href="#">
                                    <i class="mdi mdi-facebook"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="mdi mdi-instagram"></i>
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>
                <!-- End Singel Item -->


                <!-- Singel Item -->
                <div class="col-lg-6 col-md-6 footer-item  mt-50">
                    <div class="f-item contact">
                        <h4 class="widget-title">Contact Info</h4>
                        <ul>
                            <li>
                                <div class="icon">
                                    <i class="mdi mdi-home-map-marker"></i>
                                </div>
                                <div class="content">
                                    2-5, 159 Shoreham Rd, Red Hill South
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="mdi mdi-phone"></i>
                                </div>
                                <div class="content">
                                    <a href="tel:0359892831">(03) 5989 2831</a>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="mdi mdi-email"></i>
                                </div>
                                <div class="content">
                                    <a href="mailto:reservations@manylittle.com.au">reservations@manylittle.com.au</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- End Singel Item -->

                <!-- Singel Item -->
                <div class="col-lg-3 col-md-6 footer-item mt-50">
                    <h4 class="widget-title">Newsletter</h4>
                    <p>
                        Join our subscribers list to get the latest news and special offers.
                    </p>
                    <div class="f-item newsletter">
                        <form action="#">
                            <input type="email" placeholder="Your Email" class="form-control" name="email">
                            <button type="submit"> <i class="mdi mdi-arrow-right"></i></button>
                        </form>
                    </div>
                    <fieldset>
                        <input type="checkbox" id="privacy" name="privacy">
                        <label for="privacy">I agree to the Privacy Policy</label>
                    </fieldset>
                </div>
                <!-- End Singel Item -->


            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom text-light">
        <div class="footer-bottom-shape">
            <img src="{{ asset('assets/frontend/img/shape/9.png') }}" alt="Image Not Found">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="footer-logo">
                        <img src="{{ asset('assets/common/images/logo-light.png') }}" alt="Logo">
                    </div>
                </div>
                <div class="col-lg-6 text-end">
                    <p>
                        © Copyright {{ date('Y', time()) }} Many Little. All Rights Reserved
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Bottom -->
</footer>
