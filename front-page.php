<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta http-equiv="X-Frame-Options" content="DENY">
<meta http-equiv="X-Content-Type-Options" content="nosniff">
<meta http-equiv="Strict-Transport-Security" content="max-age=31536000; preload">

        <!-- Style, Bootstrap CSS -->
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
            integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
            crossorigin="anonymous"
            referrerpolicy="no-referrer"
        />
        <link href="<?php echo get_template_directory_uri(); ?>/css/slick.css" rel="stylesheet" />
        <link href="<?php echo get_template_directory_uri(); ?>/css/aos.css" rel="stylesheet" />
        <link href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css?v=1" />
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/responsive.css" />
        <title>Home | Homeland</title>
		
						<!-- Meta Pixel Code -->
	<script>
  		!function(f,b,e,v,n,t,s)
  		{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  		n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  		if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  		n.queue=[];t=b.createElement(e);t.async=!0;
  		t.src=v;s=b.getElementsByTagName(e)[0];
  		s.parentNode.insertBefore(t,s)}(window, document,'script',
  		'https://connect.facebook.net/en_US/fbevents.js');
  		fbq('init', '5290094701106091');
  		fbq('track', 'PageView');
	</script>
	<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=5290094701106091&ev=PageView&noscript=1"/></noscript>
	<!-- End Meta Pixel Code -->

        <?php wp_head(); ?>
    </head>
    <body>
        
        <?php get_template_part("partials/nav") ?>

        <section class="home-banner">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="home-banner-inner">
                            <h1 data-aos="fade-up" data-aos-duration="800">
                                Building the future <br />
                                community
                            </h1>
                            <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                                <p>
                                    Homeland is on a mission to shape new lifestyles with a focus <br> on design excellence, build quality and timely delivery.
                                </p>

                                <div class="">
                                    <a href="#journey" class="green-btn">Start your home journey</a>
                                    <a href="#" class="btn-360"> <img src="<?php echo get_template_directory_uri(); ?>/images/360.png" alt="" /> Start your virtual tour</a>
                                </div>

                                <ul>
                                    <li>
                                        Transparency <br />
                                        on pricing
                                    </li>
                                    <li>
                                        We build with <br />
                                        Integrity
                                    </li>
                                    <li>
                                        Money-back <br />
                                        Guarantee
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- home-banner -->

        <section class="communities" id="journey">
            <div class="container">
                <div class="communities-header text-center" data-aos="fade-down" data-aos-duration="800">
                    <h2>
                        We Create Amazing <br />
                        <span>Communities</span>
                    </h2>
                    <p>
                        You can find a perfect place to live <br />
                        within our multiple projects
                    </p>
                </div>
                <div class="row g-5">
                    <div class="col-md-4">
                        <div class="communities-block cblock-after01" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                            <a href="<?php echo home_url( '/silverspring' ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/image01.png" alt="" /></a>
                            <div class="cblock-inner">
                                <h2>Silver Springs Residence</h2>
                                <p>Consisting of 80 plots located in the heart of Ibeju Lekki around the Dangote refinery</p>
                                <a href="<?php echo home_url( '/silverspring' ); ?>" class="learn-more">Learn More</a>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                    <div class="col-md-4">
                        <div class="communities-block cblock-after02" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <a href="<?php echo home_url( '/venice' ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/image02.png" alt="" /></a>
                            <div class="cblock-inner">
                                <h2>The Venice</h2>
                                <p>A smart community consisting of 164 homes powered with technology located in Sangotedo</p>
                                <a href="<?php echo home_url( '/venice' ); ?>" class="learn-more">Learn More</a>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                    <div class="col-md-4">
                        <div class="communities-block cblock-after03" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                            <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/images/image03.png" alt="" /></a>
                            <div class="cblock-inner">
                                <h2>The Orchid</h2>
                                <p>An ambient environment consisting of 240 townhouses with top notch facilities such as drainage</p>
                                <a href="<?php echo home_url( '/bridge-water' ); ?>" class="learn-more">Learn More</a>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>
        </section>
        <!-- communities -->

        <section class="partners">
            <div class="container position-relative">
                <svg
                    data-aos="fade-up"
                    data-aos-duration="800"
                    version="1.1"
                    class="frontpage-logowall-bg"
                    xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                    x="0px"
                    y="0px"
                    width="702px"
                    height="698px"
                    viewBox="0 0 702 698"
                    style="overflow: visible; enable-background: new 0 0 702 698;"
                    xml:space="preserve"
                    preserveAspectRatio="none"
                >
                    <path
                        class="st0"
                        d="M701.9,251.2c-1.3,75.7-17.9,95.2-13.6,157.1c4.2,61.9-12.3,101-9.2,135.3c3.1,34.2,12.1,101.6,9.9,144.5h-11 h-4c-56.2,0-55.3,10.5-128,10c-72.7-0.6-245.7-7.5-305.1-5.7c-59.4,1.8-89.2-5.1-122.1-3.8c-32.9,1.3-53.6,8.5-94.8,7.5h-3.1 C18.2,569.6-1.3,533.5,0.1,457.8c1.3-75.7,17.9-95.2,13.6-157.1c-4.2-61.9,12.3-101,9.2-135.3C19.8,131.3,10.8,63.9,13,21h11 C145.3,18.3,180-1.3,252.7,0.1C325.4,1.4,344,18,403.5,13.7c59.4-4.2,97,12.3,129.9,9.2C566.2,19.7,636.8,3.2,678,5.4h3.1 C683.8,131.8,703.3,175.4,701.9,251.2z"
                    ></path>
                </svg>
                <div class="row flex-column-reverse flex-md-row">
                    <div class="col-md-7 col-lg-8">
                        <div class="partners-logo">
                            <ul>
                                <li data-aos="fade-down" data-aos-delay="100" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand01.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="150" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand02.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="200" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand03.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="250" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand04.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="300" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand05.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="350" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand06.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="400" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand07.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="450" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand08.png" alt="" /></li>
                                <li data-aos="fade-down" data-aos-delay="300" data-aos-duration="800"><img src="<?php echo get_template_directory_uri(); ?>/images/brand09.png" alt="" /></li>
                            </ul>
                        </div>
                    </div>
                    <!--  -->
                    <div class="col-md-5 col-lg-4">
                        <div class="partners-content" data-aos="fade-left" data-aos-delay="600" data-aos-duration="800">
                            <h2>Over 8+ <span>Reputable</span> Marketing Brands have partnered with Homeland.</h2>
                            <a href="#" class="border-btn" href="##" data-bs-toggle="modal" data-bs-target="#reserveNow">Get in touch</a>
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>
        </section>
        <!-- partners -->

        <section class="next-home">
            <div class="container position-relative">
                <svg
                    version="1.1"
                    class="frontpage-contact-background"
                    xmlns="http://www.w3.org/2000/svg"
                    style="fill: #fdaf52;"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                    x="0px"
                    y="0px"
                    width="654px"
                    height="698.1px"
                    viewBox="0 0 654 698.1"
                    xml:space="preserve"
                    preserveAspectRatio="none"
                >
                    <path
                        class="st0"
                        id="clipme"
                        d="M654,688.1h-4c-56.2,0-55.3,10.5-128,10c-72.7-0.6-245.7-7.5-305.1-5.7s-89.2-5.1-122.1-3.8s-53.6,8.5-94.8,7.5 V21C0,21,156-1.3,228.7,0.1C301.4,1.4,320,18,379.5,13.7c59.4-4.2,97,12.3,129.9,9.2C542.2,19.7,626.2,3.3,654,5.4 C654,29.2,654,688.1,654,688.1z"
                    ></path>
                </svg>

                <div class="row">
                    <div class="col-md-12">
                        <ul>
                            <li data-aos="zoom-in" data-aos-delay="150" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build01.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="100" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build02.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="200" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build03.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="250" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build04.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="300" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build05.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="350" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build06.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="400" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build07.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="450" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build08.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="500" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build01.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="550" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build02.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="600" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build03.png" alt="" /></li>
                            <li data-aos="zoom-in" data-aos-delay="650" data-aos-duration="500"><img src="<?php echo get_template_directory_uri(); ?>/images/build04.png" alt="" /></li>
                        </ul>

                        <!--  -->

                        <div class="next-home-contact-inner" data-aos="fade-left" data-aos-delay="300" data-aos-duration="800">
                            <p>Ready to help you get started 🚀</p>
                            <h2>Let's Build your next home</h2>
                            <a href="#" class="green-btn">Start your home journey</a>
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>
        </section>
        <!-- next-home -->

        <section class="homeland-app">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="homeland-app-image" data-aos-delay="300" data-aos="fade-right" data-aos-duration="800">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/graphic01.png" alt="" />
                        </div>
                    </div>
                    <!--  -->
                    <div class="col-md-6">
                        <div class="homeland-app-content ps-md-4" data-aos-delay="300" data-aos="fade-left" data-aos-duration="800">
                            <h6>A Digital Experience</h6>
                            <h2>Manage your Property 24/7, with the Homeland One App</h2>
                            <p>
                                Homeland One allows home owners and tenants to fully manage their property from their phone. From raising service requests to digital access cards, it has been designed using the latest technology to make
                                your life with Homeland as easy as possible.
                            </p>

                            <div class="store-btns">
                                <a href="#"> <img src="<?php echo get_template_directory_uri(); ?>/images/app-store.png" alt="" /> </a>
                                <a href="#"> <img src="<?php echo get_template_directory_uri(); ?>/images/google-store.png" alt="" /> </a>
                            </div>
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>
        </section>
        <!-- homeland-app -->

        <section class="customers">
            <div class="container">
                <div class="row g-5">
                    <div class="col-md-5">
                        <div class="customers-image pe-md-5" data-aos-delay="300" data-aos="fade-right" data-aos-duration="800">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/graphic02.png" alt="" />
                        </div>
                    </div>
                    <div class="col-md-7 d-flex align-items-center position-relative" data-aos-delay="300" data-aos="fade-left" data-aos-duration="800">
                        <div class="customers-content">
                            <h2>It was so easy to purchase my first home with homeland. Their customer success team is super service minded and ready to help your home ownership.</h2>
                            <p>
                                Mayowa Talabi <br />
                                Shell, Germany
                            </p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/graphic03.png" class="graphic03" alt="" />
                    </div>
                </div>
                <!--  -->

                <h2 class="customers-title" data-aos="fade-down" data-aos-duration="800">
                    145+ happy <br />
                    customers
                </h2>
            </div>
            <!--  -->

            <div class="customers-points">
                <ul>
                    <span>
                        <li class="customers-icon01">
                            <a>You guys rock</a>
                        </li>

                        <li class="customers-icon02">
                            <a>Homeland is so easy to work with</a>
                        </li>
                        <li>
                            <a class="link" href="#">Fantastic Team</a>
                        </li>

                        <li class="customers-icon01">
                            <a>easiest real estate purchase</a>
                        </li>

                        <li class="customers-icon02">
                            <a>Best real estate purchase I ever made</a>
                        </li>

                        <li>
                            <a class="link" href="#">Thank you so much for all of your help!</a>
                        </li>

                        <li>
                            <a class="link" href="#">Homeland is amazing</a>
                        </li>

                        <li class="customers-icon01">
                            <a>extremely helpful, knowledgeable and responsive</a>
                        </li>

                        <li>
                            <a class="link" href="#">so professional, organized</a>
                        </li>

                        <li class="customers-icon01">
                            <a>answered all of our questions, I would highly recommend them</a>
                        </li>

                        <li class="customers-icon02">
                            <a>You guys rock</a>
                        </li>
                    </span>
                    <span>
                        <li>
                            <a class="link" href="#">Homeland is so easy to work with</a>
                        </li>

                        <li>
                            <a class="link" href="#">Fantastic Team</a>
                        </li>

                        <li class="customers-icon01">
                            <a>easiest real estate purchase</a>
                        </li>

                        <li class="customers-icon02">
                            <a>Best real estate purchase I ever made</a>
                        </li>
                        <li>
                            <a class="link" href="#">Thank you so much for all of your help!</a>
                        </li>
                        <li>
                            <a class="link" href="#">Homeland is amazing</a>
                        </li>

                        <li class="customers-icon01">
                            <a>extremely helpful, knowledgeable and responsive</a>
                        </li>
                        <li class="customers-icon02">
                            <a>so professional, organized</a>
                        </li>
                        <li>
                            <a class="link" href="#">answered all of our questions, I would highly recommend them</a>
                        </li>
                        <li>
                            <a class="link" href="#">You guys rock</a>
                        </li>

                        <li class="customers-icon01">
                            <a>Homeland is so easy to work with</a>
                        </li>

                        <li class="customers-icon01">
                            <a>Fantastic Team</a>
                        </li>

                        <li class="customers-icon02">
                            <a>easiest real estate purchase</a>
                        </li>

                        <li class="customers-icon01">
                            <a>Best real estate purchase I ever made</a>
                        </li>

                        <li class="customers-icon02">
                            <a>Thank you so much for all of your help!</a>
                        </li>
                        <li class="customers-icon02">
                            <a>Homeland is amazing</a>
                        </li>
                        <li>
                            <a class="link" href="#">extremely helpful, knowledgeable and responsive</a>
                        </li>
                        <li>
                            <a class="link" href="#">so professional, organized</a>
                        </li>

                        <li class="customers-icon01">
                            <a>answered all of our questions, I would highly recommend them</a>
                        </li>

                        <li class="customers-icon01">
                            <a>You guys rock</a>
                        </li>

                        <li class="customers-icon02">
                            <a>Homeland is so easy to work wit</a>
                        </li>
                    </span>

                    <span>
                      <li class="customers-icon01">
                          <a>Homeland is so easy to work with</a>
                      </li>

                      <li class="customers-icon01">
                          <a>Fantastic Team</a>
                      </li>

                      <li class="customers-icon02">
                          <a>easiest real estate purchase</a>
                      </li>

                      <li class="customers-icon01">
                          <a>Best real estate purchase I ever made</a>
                      </li>

                      <li class="customers-icon02">
                          <a>Thank you so much for all of your help!</a>
                      </li>
                      <li class="customers-icon02">
                          <a>Homeland is amazing</a>
                      </li>
                      <li>
                          <a class="link" href="#">extremely helpful, knowledgeable and responsive</a>
                      </li>
                      <li>
                          <a class="link" href="#">so professional, organized</a>
                      </li>

                      <li class="customers-icon01">
                          <a>answered all of our questions, I would highly recommend them</a>
                      </li>

                      <li class="customers-icon01">
                          <a>You guys rock</a>
                      </li>

                      <li class="customers-icon02">
                          <a>Homeland is so easy to work wit</a>
                      </li>

                      <li>
                          <a class="link" href="#">You guys rock</a>
                      </li>

                      <li class="customers-icon01">
                          <a>Homeland is so easy to work with</a>
                      </li>

                      <li class="customers-icon01">
                          <a>Fantastic Team</a>
                      </li>

                      <li class="customers-icon02">
                          <a>easiest real estate purchase</a>
                      </li>

                      <li class="customers-icon01">
                          <a>Best real estate purchase I ever made</a>
                      </li>

                      <li class="customers-icon02">
                          <a>Thank you so much for all of your help!</a>
                      </li>
                      <li class="customers-icon02">
                          <a>Homeland is amazing</a>
                      </li>
                      <li>
                          <a class="link" href="#">extremely helpful, knowledgeable and responsive</a>
                      </li>
                      <li>
                          <a class="link" href="#">so professional, organized</a>
                      </li>

                      <li class="customers-icon01">
                          <a>answered all of our questions, I would highly recommend them</a>
                      </li>

                      <li class="customers-icon01">
                          <a>You guys rock</a>
                      </li>

                      <li class="customers-icon02">
                          <a>Homeland is so easy to work wit</a>
                      </li>
                    </span>
                </ul>
            </div>
            <!-- customers-points -->

            <div class="container">
                <div class="text-end">
                    <a href="#" class="more-reviews">We got 15 more like this</a>
                </div>
            </div>
        </section>
        <!-- customers -->

        <?php get_template_part("partials/footer") ?>

        <!-- reserveNow -->
        <div class="modal fade" id="reserveNow" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Register your interest</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-5">
                        <?php get_template_part("partials/reg-form") ?>
                    </div>
                </div>
            </div>
        </div>

        <?php get_template_part("partials/submitted") ?>

        <!--  -->

        <!-- Bootstrap Bundle with Popper / Custom -->
        <script src="https://code.jquery.com/jquery-1.12.4.min.js" integrity="sha256-ZosEbRLbNQzLpnKIkEdrPv7lOy9C27hHQ+Xp8a4MxAQ=" crossorigin="anonymous"></script>
		
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
		
		<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
		
        <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
		
        <script>
		
		AOS.init({
    disable: function () {
        var maxWidth = 1200;
        return window.innerWidth < maxWidth;
    },
});

//

$(".project-item, .projects-dropdown").hover(function () {
    $(".navbar.mega-menu").toggleClass("project-active");
});
$(".company-item, .company-dropdown").hover(function () {
    $(".navbar.mega-menu").toggleClass("company-active");
});
$(".learn-item, .learn-dropdown").hover(function () {
    $(".navbar.mega-menu").toggleClass("learn-active");
});
$("button.navbar-toggler").click(function () {
    $(".navbar.mega-menu").toggleClass("navbar-active");
});

$(window).scroll(function () {
    var sticky = $("nav.navbar.mega-menu"),
        scroll = $(window).scrollTop();

    if (scroll >= 5) sticky.addClass("fixed-header");
    else sticky.removeClass("fixed-header");
});

//

$(window).on("scroll", function () {
    var trainPosition = Math.round(($(window).scrollTop() / $(window).height()) * 80);
    $(".customers-points ul>span").css("transform", "translateX(" + (trainPosition - 50) + "px)");
});

//

$(".gallerySlider").slick({
    arrows: true,
    dots: false,
    autoplay: false,
    autoplaySpeed: 4000,
    slidesToShow: 3,
    prevArrow: '<div class="left-arrow"><i class="fas fa-chevron-left"></i></div>',
    nextArrow: '<div class="right-arrow"><i class="fas fa-chevron-right"></i></div>',
    responsive: [
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1,
            },
        },
    ],
});

//

$(".veniceSlider").slick({
    arrows: true,
    dots: false,
    autoplay: false,
    autoplaySpeed: 4000,
    slidesToShow: 1,
    prevArrow: '<div class="left-arrow"><i class="fas fa-chevron-left"></i></div>',
    nextArrow: '<div class="right-arrow"><i class="fas fa-chevron-right"></i></div>',
});

//

$(".luxurySlider").slick({
    arrows: true,
    dots: false,
    infinite: false,
    autoplay: false,
    autoplaySpeed: 4000,
    slidesToShow: 3,
    prevArrow: '<div class="left-arrow"><i class="fas fa-chevron-left"></i></div>',
    nextArrow: '<div class="right-arrow"><i class="fas fa-chevron-right"></i></div>',
    responsive: [
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 1,
            },
        },
    ],
});
//

$(".offerSlider").slick({
    arrows: true,
    dots: false,
    autoplay: false,
    autoplaySpeed: 4000,
    slidesToShow: 1,
    prevArrow: '<div class="left-arrow"><i class="fas fa-chevron-left"></i></div>',
    nextArrow: '<div class="right-arrow"><i class="fas fa-chevron-right"></i></div>',
});

//


var videos = {
    howitWorkVideo: "https://www.youtube.com/embed/-tRciNvnt8k?autoplay=1&vq=highres&rel=0",
};

function playVideo(key) {
    $("#video-iframe").attr("src", videos[key]);
    $("#video-modal").modal("show");
}
$("#video-modal").on("hide.bs.modal", function () {
    $("#video-iframe").attr("src", "");
});

//


$(document).ready(function () {
    $('a[href^="#"]').on("click", function (e) {
        e.preventDefault();
        var target = this.hash;
        var $target = $(target);
        var scroll;
        if ($(window).scrollTop() == 0) {
            scroll = $target.offset().top - 160;
        } else {
            scroll = $target.offset().top - 60;
        }
        $("html, body")
            .stop()
            .animate(
                {
                    scrollTop: scroll,
                },
                500,
                "swing",
                function () {
                    //window.location.hash = target;
                }
            );
    });
});
			
			$(document).ready(function(){

    $(".registerBtn").click(function() {
        var $this = $(this);

        var form = $this.parents("form");

        process($this, form);

    });

    function process(that, form) {
        var obj = form.serializeArray().reduce(function(obj, v) { obj[v.name] = v.value; return obj; }, { });
        if(obj.firstName === "") {
            alert("Please enter first name");
            return false;
        }
        if(obj.lastName === "") {
            alert("Please enter last name");
            return false;
        }
        if(obj.email === "") {
            alert("Please enter email address");
            return false;
        }
        if(obj.phone === "") {
            alert("Please enter phone number");
            return false;
        }
        if(obj.country === "") {
            alert("Please enter country");
            return false;
        }
        /*
        if(obj.type === "") {
            alert("Please choose a type");
            return false;
        }
        */
        obj['_ajax_nonce'] = h_ajax_obj.nonce;
        obj['action'] = "submit_registration";

        that.text("SUBMITTING").attr("disabled", "disabled");
        $.post(h_ajax_obj.ajax_url, obj, function(data) {
            if(data === "success") {
                $('#reserveNow').modal('hide');
                $('#submittedNow').modal('show');
                form.trigger("reset");
            } else {
                alert(data);
            }
            that.text("Submit").removeAttr("disabled");
        });
    }
});
			
			
		</script>

        <?php wp_footer(); ?>
    </body>
</html>
