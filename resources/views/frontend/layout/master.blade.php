<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings->name ?? '' }}</title>
    {{--  Meta content  --}}
    @stack('meta')


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('public/frontend/asset/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
          integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

{{--  toastr  --}}
    {{-- toaster --}}
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- toastr css -->
    <link rel="stylesheet" href="{{asset('public/backEnd/')}}/assets/css/toastr.min.css" />

    @stack('css')
</head>
<body>

@include('frontend.include.header')

<main>
    @yield('content')
</main>


@include('frontend.include.footer')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
{{--toastr--}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

@stack('js')
<script>
    $(document).ready(function () {
        // Open sidepanel on mobile-menu click
        $('.mobile-menu').on('click', function () {
            $('#mySidepanel').removeClass('d-none');
            $('body').addClass('no-scroll');
        });

        // Close sidepanel on close button click
        $('.side-menu-close').on('click', function () {
            $('#mySidepanel').addClass('d-none');
            $('body').removeClass('no-scroll');
        });

        //Show Shopping Cart
        $('.cart-box').on('click', function () {
                $('.cart-menu').toggleClass('active');
                $('body').addClass('no-scroll');
                $('.cart-overlay').toggleClass('active');
            })

        //Close Shopping Cart
        $('.mobile-menu-close').on('click',function () {
            $('.cart-menu').removeClass('active');
            $('body').removeClass('no-scroll');
            $('.cart-overlay').removeClass('active');
        })


    });
</script>

<div class="cart-overlay"></div>
{!! Toastr::message() !!}
</body>
</html>
