<!-- Stylesheets ============================================= -->
<!-- Bootstrap CSS -->

<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/settings.css') }}" property='stylesheet' />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/bootstrap.min.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/animate.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/stylesheet.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/menu.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/owl.carousel.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/font-awesome.min.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/icheck.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/filter_product.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/responsive.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/wide-grid.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/default.css') }}" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastify-js/1.6.1/toastify.min.css">
{{-- --}}
<link rel="stylesheet" href="{{ asset('/themes/frontend/select2/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('themes/frontend/css/style-ver13.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('themes/frontend/css/media.css-ver-13.css') }}" />

@isset($web_information->source_code->css)
    <style>
        {!! $web_information->source_code->css !!}
    </style>
@endisset


<link href="{{ asset('themes/frontend/css/swiper.min.css') }}" rel="stylesheet" type="text/css">

<script src="{{ asset('themes/frontend/js/swiper.query.min.js') }}"></script>
<script type="text/javascript">
    function LoadSwiper3(swiperid) {
        var swipers = new Swiper('#' + swiperid, {
            pagination: '.swiper-pagination',

            slidesPerView: 10,
            paginationClickable: true,
            spaceBetween: 20,
            autoplay: 8500,
            keyboardControl: true,
            preventClicks: false,
            preventClicksPropagation: false,
            nextButton: '.swiper-button-nexts-' + swiperid,
            prevButton: '.swiper-button-prevs-' + swiperid,
            breakpoints: {
                1024: {
                    slidesPerView: 6,
                    spaceBetween: 40
                },
                853: {
                    slidesPerView: 4,
                    spaceBetween: 30
                },
                640: {
                    slidesPerView: 4,
                    spaceBetween: 20
                },
                480: {
                    slidesPerView: 3,
                    spaceBetween: 10
                }
            }
        });
    }


    function LoadSwiper(swiperid) {
        var swipers = new Swiper('#' + swiperid, {
            pagination: '.swiper-pagination',

            slidesPerView: 5,
            paginationClickable: true,
            spaceBetween: 20,
            autoplay: 8500,
            keyboardControl: true,
            preventClicks: false,
            preventClicksPropagation: false,
            nextButton: '.swiper-button-nexts-' + swiperid,
            prevButton: '.swiper-button-prevs-' + swiperid,
            breakpoints: {
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 40
                },
                853: {
                    slidesPerView: 3,
                    spaceBetween: 30
                },
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },
                480: {
                    slidesPerView: 2,
                    spaceBetween: 10
                }
            }
        });
    }

    function LoadSwiper2(swiperid) {
        var swipers = new Swiper('#' + swiperid, {
            pagination: '.swiper-pagination',

            slidesPerView: 1,
            paginationClickable: true,
            spaceBetween: 20,
            autoplay: 8500,
            keyboardControl: true,
            preventClicks: false,
            preventClicksPropagation: false,
            nextButton: '.swiper-button-nexts-' + swiperid,
            prevButton: '.swiper-button-prevs-' + swiperid,
            breakpoints: {
                1024: {
                    slidesPerView: 1,
                    spaceBetween: 40
                },
                853: {
                    slidesPerView: 1,
                    spaceBetween: 30
                },
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20
                },
                480: {
                    slidesPerView: 1,
                    spaceBetween: 10
                }
            }
        });
    }
</script>

<style>
    :root {
        --primary-color: #4a984c;
        --linear-gradient: linear-gradient(to right, #00b09b, #96c93d);
    }

    .list-group.panelvmenu::-webkit-scrollbar-track {
        -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
        background-color: #F5F5F5;
    }

    .list-group.panelvmenu::-webkit-scrollbar {
        width: 6px;
        background-color: #F5F5F5;
    }

    .list-group.panelvmenu::-webkit-scrollbar-thumb {
        background-color: #ff8484;
    }

	@media (max-width: 768px) {
		#bs-chatbot-widget-container__21E7F.website-chat-plugin__ON4Sg {
			right: -13px !important;
		}

		#bs-chatbot-widget-container__21E7F {
			bottom: 40px !important;
		}
	}
</style>
