
<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.frontend.head')
</head>

<body>

<div id="preloader">
    <div id="restan-preloader" class="restan-preloader">
        <div class="animation-preloader">
            <div class="spinner"></div>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>
</div>


@include('partials.frontend.header')


@yield('content')


@include('partials.frontend.footer')


@include('partials.frontend.script')

</body>
</html>
