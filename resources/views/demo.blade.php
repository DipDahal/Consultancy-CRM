<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <title>EduTech Consultancy & Visa Services</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assetsWelcome/css/fontawesome.css">
    <link rel="stylesheet" href="assetsWelcome/css/eduTech.css">
    <link rel="stylesheet" href="assetsWelcome/css/owl.css">
    <link rel="stylesheet" href="assetsWelcome/css/lightbox.css">

</head>

<body>


    <!--header-->



    <header class="main-header clearfix" role="header">
        <div class="logo">
            <a href="#"><em>Edutech</em> <small><b>Consultancy</b> </small> </a>
        </div>

        <a href="#menu" class="menu-link"><i class="fa fa-bars"></i></a>
        <nav id="menu" class="main-nav" role="navigation">
            <div class="main-navigation">
                <a class="smooth-scroll" href="condat_com_default.html#features">Migrate</a>
                <a class="smooth-scroll" href="condat_com_default.html#pricing">Study</a>
                <a class="smooth-scroll" href="condat_com_default.html#testimonials">Work</a>
                <a class="smooth-scroll" href="https://condat.com.au/condat_com_default.html#contact">Visit</a>
                <a class="smooth-scroll" href="condat_com_default.html#features">Features</a>
                <a class="smooth-scroll" href="condat_com_default.html#pricing">Pricing</a>
                <a class="smooth-scroll" href="condat_com_default.html#testimonials">Testimonials</a>
                <a class="smooth-scroll" href="https://condat.com.au/condat_com_default.html#contact">Contact</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Home</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">Login</a>
                    @endauth
                @endif

            </div>
        </nav>
    </header>

    <section class="section coming-soon" data-section="section3">
        <div class="container">
            <div class="row">
                <div class="col-md-7 col-xs-12">
                    <div class="continer centerIt">
                        <div>
                            <div class="counter">

                            </div>
                            <div class="heading-study">

                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="right-content">
                        <div class="text-center">
                            <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/lotus.webp"
                                style="width: 185px; margin:-50px" alt="logo">
                        </div>
                        <form id="contact" action="" method="get">
                            <div class="row">
                                <div class="col-md-12">
                                    <fieldset>
                                        <input name="name" type="text" class="form-control" id="name"
                                            placeholder="Your Name" required="">
                                    </fieldset>
                                </div>
                                <div class="col-md-12">
                                    <fieldset>
                                        <input name="email" type="text" class="form-control" id="email"
                                            placeholder="Your Email" required="">
                                    </fieldset>
                                </div>
                                <div class="col-md-12">
                                    <fieldset>
                                        <input name="phone-number" type="text" class="form-control" id="phone-number"
                                            placeholder="Your Phone Number" required="">
                                    </fieldset>
                                </div>
                                <div class="col-md-12">
                                    <fieldset>
                                        <button type="submit" id="form-submit" class="button">Consult Now</button>
                                    </fieldset>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p><i class="fa fa-copyright"></i> <i>Copyright 2022 </i> <span style="color: aquamarine;">EduTech
                            Consultancy</span>

                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assetsWelcome/js/isotope.min.js"></script>
    <script src="assetsWelcome/js/owl-carousel.js"></script>
    <script src="assetsWelcome/js/lightbox.js"></script>
    <script src="assetsWelcome/js/tabs.js"></script>
    <script src="assetsWelcome/js/video.js"></script>
    <script src="assetsWelcome/js/slick-slider.js"></script>
    <script src="assetsWelcome/js/custom.js"></script>
    <script>
        //according to loftblog tut
        $('.nav li:first').addClass('active');

        var showSection = function showSection(section, isAnimate) {
            var
                direction = section.replace(/#/, ''),
                reqSection = $('.section').filter('[data-section="' + direction + '"]'),
                reqSectionPos = reqSection.offset().top - 0;

            if (isAnimate) {
                $('body, html').animate({
                        scrollTop: reqSectionPos
                    },
                    800);
            } else {
                $('body, html').scrollTop(reqSectionPos);
            }

        };

        var checkSection = function checkSection() {
            $('.section').each(function() {
                var
                    $this = $(this),
                    topEdge = $this.offset().top - 80,
                    bottomEdge = topEdge + $this.height(),
                    wScroll = $(window).scrollTop();
                if (topEdge < wScroll && bottomEdge > wScroll) {
                    var
                        currentId = $this.data('section'),
                        reqLink = $('a').filter('[href*=\\#' + currentId + ']');
                    reqLink.closest('li').addClass('active').
                    siblings().removeClass('active');
                }
            });
        };

        $('.main-menu, .scroll-to-section').on('click', 'a', function(e) {
            if ($(e.target).hasClass('external')) {
                return;
            }
            e.preventDefault();
            $('#menu').removeClass('active');
            showSection($(this).attr('href'), true);
        });

        $(window).scroll(function() {
            checkSection();
        });
    </script>
</body>

</html>
