@extends('layouts.frontend')

@section('page_title')
    Welcome
@endsection

@section('content')

    <!-- Start Banner Area
============================================= -->
    <div class="banner-style-four-area text-light text-center bg-cover" style="background-image: url({{ asset('assets/frontend/img/banner/14.jpg') }});">
        <div class="banner-style-four-content shadow dark">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <h2>Many Little</h2>
                        <div class="curve-text">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 150 150" version="1.1">
                                <path id="textPath" d="M 0,75 a 75,75 0 1,1 0,1 z"></path>
                                <text><textPath href="#textPath">BAR & DINING / RED HILL</textPath></text>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Banner -->

    <!-- Start Top Feature
    ============================================= -->
    <div class="feature-style-three-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 pr-80 pr-md-15 pr-xs-15">
                    <div class="reservation-form light">
                        <i class="fas fa-utensils"></i>
                        <h3>Book a table</h3>
                        <form action="#">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="form-control" id="phone" name="phone" placeholder="Phone" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <select id="subject">
                                            <option value="1">1 Person</option>
                                            <option value="2">2 Person</option>
                                            <option value="4">3 Person</option>
                                            <option value="5">4 Person</option>
                                            <option value="6">5 Person</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input-group date date-picker-one">
                                        <input type="text" class="form-control" id="date" placeholder="Date">
                                        <span class="input-group-addon"><i class="fas fa-calendar-alt"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <select id="time">
                                            <option value="1">10:00 AM</option>
                                            <option value="1">11:00 AM</option>
                                            <option value="1">12:00 AM</option>
                                            <option value="1">1:00 AM</option>
                                            <option value="1">2:00 AM</option>
                                            <option value="1">3:00 AM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <button type="submit" name="submit" id="submit">
                                        Book A Table
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="relative default-padding-top">
                        <!-- Navigation -->
                        <div class="food-swiper-nav">
                            <div class="food-cat-prev"></div>
                            <div class="food-cat-next"></div>
                        </div>

                        <div class="food-cat-items">
                            <h2 class="flex-title mb-35">Our Popular category</h2>
                            <div class="food-cat-carousel swiper">
                                <!-- Additional required wrapper -->
                                <div class="swiper-wrapper">
                                    <!-- Single Item -->
                                    <div class="swiper-slide">
                                        <a href="javascript:void(0);">
                                            <img src="{{ asset('assets/frontend/img/menu/25.jpg') }}" alt="Image Not Found">
                                            <div class="overlay">
                                                <span>Main Dishes</span>
                                                <h5>Chicken Alfredo</h5>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="swiper-slide">
                                        <a href="javascript:void(0);">
                                            <img src="{{ asset('assets/frontend/img/menu/26.jpg') }}" alt="Image Not Found">
                                            <div class="overlay">
                                                <span>Desserts</span>
                                                <h5>Cheesecakes</h5>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="swiper-slide">
                                        <a href="javascript:void(0);">
                                            <img src="{{ asset('assets/frontend/img/menu/27.jpg') }}" alt="Image Not Found">
                                            <div class="overlay">
                                                <span>Sea Food</span>
                                                <h5>Salmon Fry</h5>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="swiper-slide">
                                        <a href="javascript:void(0);">
                                            <img src="{{ asset('assets/frontend/img/menu/28.jpg') }}" alt="Image Not Found">
                                            <div class="overlay">
                                                <span>Beverage</span>
                                                <h5>Hot chocolate</h5>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- End Single Item -->
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Top Feature -->

    <!-- Start Why Choose us
    ============================================= -->
    <div class="choose-us-style-one-one-area default-padding">
        <div class="container">
            <div class="choose-us-style-one-items">
                <div class="row">
                    <!-- Single Item -->
                    <div class="col-lg-4 col-md-6 choose-us-style-one">
                        <div class="item animate" data-animate="fadeInUp">
                            <img src="{{ asset('assets/frontend/img/icon/13.png') }}" alt="Icon">
                            <h4>Sample Text</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-lg-4 col-md-6 choose-us-style-one">
                        <div class="item animate" data-animate="fadeInUp" data-delay="200ms">
                            <img src="{{ asset('assets/frontend/img/icon/14.png') }}" alt="Icon">
                            <h4>Sample Text</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-lg-4 col-md-6 choose-us-style-one">
                        <div class="item animate" data-animate="fadeInUp" data-delay="400ms">
                            <img src="{{ asset('assets/frontend/img/icon/15.png') }}" alt="Icon">
                            <h4>Sample Text</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Why Choose Us -->

    <!-- Start Big Deal
    ============================================= -->
    <div class="big-deal-area">
        <div class="container">
            <div class="deal-style-one-items" style="background-image: url({{ asset('assets/frontend/img/shape/4.jpg') }});">
                <div class="row align-center">
                    <div class="col-lg-6 pr-80 pr-md-15 pr-xs-15">
                        <div class="deal-thumb">
                            <img src="{{ asset('assets/frontend/img/illustration/1.png') }}" alt="Image Not Found">
                            <img src="{{ asset('assets/frontend/img/illustration/15.png') }}" alt="Image Not Found">
                            <img src="{{ asset('assets/frontend/img/illustration/12.png') }}" alt="Image Not Found">
                            <div class="offer-badge animate" data-animate="zoomIn">
                                Save <strong>55%</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="deal-info">
                            <h4 class="sub-heading">Today Special Offer</h4>
                            <h2>Explore Irresistible Promotions!</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                            <a class="btn btn-theme circle btn-md animation" href="javascript:void(0);">Order Today</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="food-menu-style-three-area default-padding-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="site-heading text-center">
                        <h4 class="sub-title">Food Menu</h4>
                        <h2 class="title">Our Specials Menu</h2>
                    </div>
                </div>
            </div>
            <div class="food-menu-three-two-items">
                <div class="row">
                    <div class="col-lg-12 text-center">

                        <div class="nav nav-tabs food-menu-nav style-three" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-id-1" data-bs-toggle="tab" data-bs-target="#tab1" type="button" role="tab" aria-controls="tab1" aria-selected="true">
                                Main Dishes
                            </button>
                            <button class="nav-link" id="nav-id-2" data-bs-toggle="tab" data-bs-target="#tab2" type="button" role="tab" aria-controls="tab2" aria-selected="false">
                                Desserts
                            </button>
                            <button class="nav-link" id="nav-id-3" data-bs-toggle="tab" data-bs-target="#tab3" type="button" role="tab" aria-controls="tab3" aria-selected="false">
                                Sea Food
                            </button>
                            <button class="nav-link" id="nav-id-4" data-bs-toggle="tab" data-bs-target="#tab4" type="button" role="tab" aria-controls="tab4" aria-selected="false">
                                Beverage
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="tab-content food-style-two-content" id="nav-tabContent">

                            <!-- Tab Single Item -->
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="nav-id-1">
                                <div class="row">
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/1.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.9(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$35.00</del> $34.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/2.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.2(3.1K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$25.00</del> $18.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/3.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(6.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$18.00</del> $12.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/4.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>5.0(3.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$38.00</del> $22.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/5.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.6(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$24.00</del> $19.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/6.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(5.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$40.00</del> $36.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                </div>
                            </div>
                            <!-- End Tab Single Item -->

                            <!-- Tab Single Item -->
                            <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="nav-id-2">
                                <div class="row">
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/7.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.9(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$35.00</del> $34.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/8.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.2(3.1K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$25.00</del> $18.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/9.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(6.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$18.00</del> $12.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/10.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>5.0(3.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$38.00</del> $22.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/11.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.6(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$24.00</del> $19.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/12.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(5.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$40.00</del> $36.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                </div>
                            </div>
                            <!-- End Tab Single Item -->

                            <!-- Tab Single Item -->
                            <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="nav-id-3">
                                <div class="row">
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/13.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.9(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$35.00</del> $34.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/14.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.2(3.1K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$25.00</del> $18.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/15.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(6.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$18.00</del> $12.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/16.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>5.0(3.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$38.00</del> $22.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/17.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.6(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$24.00</del> $19.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/18.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(5.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$40.00</del> $36.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                </div>
                            </div>
                            <!-- End Tab Single Item -->

                            <!-- Tab Single Item -->
                            <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="nav-id-4">
                                <div class="row">
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/19.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.9(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$35.00</del> $34.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/20.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.2(3.1K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$25.00</del> $18.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/21.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(6.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$18.00</del> $12.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/22.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>5.0(3.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$38.00</del> $22.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/23.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.6(5.7K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$24.00</del> $19.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                    <!-- Single Item -->
                                    <div class="col-xl-4 col-lg-6 col-md-6 mt-30">
                                        <div class="food-menu-style-three">
                                            <div class="thumb">
                                                <img src="{{ asset('assets/frontend/img/menu/24.jpg') }}" alt="Image Not Found">
                                                <div class="d-flex">
                                                    <div class="food-review">
                                                        <i class="fas fa-star"></i>
                                                        <span>4.8(5.5K)</span>
                                                    </div>
                                                    <div class="price">
                                                        <span><del>$40.00</del> $36.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="info">
                                                <h4><a href="javascript:void(0);">Test Item Name</a></h4>
                                                <ul>
                                                    <li>4 chicken legs</li>
                                                    <li>Chili sauce</li>
                                                    <li>Soft Drinks</li>
                                                </ul>
                                                <a href="javascript:void(0);" class="cart-btn-border"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Single Item -->
                                </div>
                            </div>
                            <!-- End Tab Single Item -->

                        </div>
                    </div>
                </div>
            </div>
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
                        <div class="opening-hours-info animate" data-animate="fadeInLeft">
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
