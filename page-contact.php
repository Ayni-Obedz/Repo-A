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
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css" />
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/responsive.css" />
        <title>Contact | Homeland</title>
		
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

      <!-- nav-bar -->
        <section class="contact-title">
            <h1 class="text-center" data-aos="fade-up" data-aos-duration="800">
                Got A Question <br />
                Contact Homeland
            </h1>
        </section>
        <!--  -->
        <section class="contact-banner">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="contact-form">
                            <h2>WHAT CAN WE HELP YOU WITH?</h2>
                            <select class="form-select" aria-label="Default select example">
                                <option selected>Please Select</option>
                                <option value="Venice">Venice</option>
                                <option value="Silverspring">Silverspring</option>
                            </select>
                            <!--  -->
                            <hr />
                            <h2>CONTACT DETAILS</h2>
                            <div class="mb-3">
                                <input type="text" placeholder="Full Name" class="form-control" />
                            </div>
                            <div class="mb-3">
                                <input type="email" placeholder="Email" class="form-control" />
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <input type="text" placeholder="+234" class="form-control" />
                                    </div>
                                </div>
                                <div class="col-8">
                                    <div class="mb-3">
                                        <input type="text" placeholder="Mobile Phone" class="form-control" />
                                    </div>
                                </div>
                            </div>
                            <!--  -->
                            <hr />
                            <h2>MESSAGE</h2>
                            <div class="mb-3">
                                <textarea class="form-control" rows="3">Message</textarea>
                            </div>

                            <p class="privacy-text">Please visit <a href="#">privacy policy</a> to understand how Homeland handles your personal data.</p>

                            <div class="text-center">
                                <button class="green-btn" type="submit" name="button">Submit</button>
                            </div>
                            <!--  -->
                            <div id="successStories"></div>
                        </div>
                    </div>
                    <!--  -->
                    <div class="col-md-6">
                        <div class="contact-form-content">
                            <h2>
                                CALL US (24/7) ON <br />
                                +234 806 2880 111
                            </h2>
                            <div class="contact-address">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <p>
                                            HOMELAND <br />
                                            CORPORATE <br />
                                            HEADQUARTERS
                                        </p>
                                    </div>
                                    <div class="col-md-4">
                                        <p><small>36A Toyin Street Ikeja</small></p>
                                        <p>
                                            <small class="mb-0">
                                                Monday - Saturday: <br />
                                                08:00AM - 5:30PM
                                            </small>
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="#" class="learn-more">View Location</a>
                                    </div>
                                </div>
                            </div>
                            <!-- contact-address -->
                            <div class="contact-address">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <p>
                                            HOMELAND <br />
                                            SALES CENTRE
                                        </p>
                                    </div>
                                    <div class="col-md-4">
                                        <p><small>16A , Coopway Sangotedo</small></p>
                                        <p>
                                            <small class="mb-0">
                                                Monday - Saturday: <br />
                                                08:00AM - 5:30PM
                                            </small>
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <a href="#" class="learn-more">View Location</a>
                                    </div>
                                </div>
                            </div>
                            <!-- contact-address -->
                        </div>
                    </div>
                    <!--  -->
                </div>
            </div>
        </section>
        <!-- contact-banner -->

        <section class="success-stories">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h2>
                            Learn Why Our Users are raving <br />
                            continuously about the Homeland Service
                        </h2>
                        <p>More than 75 customers have used homeland, Here are just some of our many success stories</p>
                        <a href="#readSstories">
                            Read Success Stories
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- success-stories -->

        <section class="contact-testimonials" id="readSstories">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="contact-testimonials-inner">
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage01.png" alt="..." />
                                <div class="media-body">
                                    <p>This was by far my easiest real estate purchase , very seamless.</p>
                                    <h5 class="m-0">Tobi O****** 2021</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage02.png" alt="..." />
                                <div class="media-body">
                                    <p>I like their team approach, and they did a great job showcasing the place online with pictures , videos and virtual tours .</p>
                                    <h5 class="m-0">Seye O******2020</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage03.png" alt="..." />
                                <div class="media-body">
                                    <p>Best real estate purchase I ever made.</p>
                                    <h5 class="m-0">Seun E******2020</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage04.png" alt="..." />
                                <div class="media-body">
                                    <p>It was such a pleasure working with Ibironke, who seemed to have answered all of our questions, I would highly recommend them.</p>
                                    <h5 class="m-0">Adedayo A*****2021</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage05.png" alt="..." />
                                <div class="media-body">
                                    <p>Thank you so much for all of your help! We are so grateful for all of the hard work you've done.</p>
                                    <h5 class="m-0">Joyce A***2020</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage06.png" alt="..." />
                                <div class="media-body">
                                    <p>
                                        Magret @ homeland, was the BEST realtor I could have hoped for. She went above and beyond. She anticipated needs and met them all with a smile on her face and expert advice. She was an absolute
                                        pleasure to work with and made the purchase seamless.
                                    </p>
                                    <h5 class="m-0">Dami F****2021</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage07.png" alt="..." />
                                <div class="media-body">
                                    <p>
                                        Homeland is amazing. I was quite nervous about the process of this purchase, considering I was overseas for the entire process. Ibironke walked me through step-by-step, made sure I knew what to
                                        expect, and offered expert advice that helped me through the purchase.
                                    </p>
                                    <h5 class="m-0">Kayode ***2021</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage08.png" alt="..." />
                                <div class="media-body">
                                    <p>Magret was extremely helpful, knowledgeable and responsive.</p>
                                    <h5 class="m-0">Tayo O****2021</h5>
                                </div>
                            </div>
                            <!--  -->
                            <div class="media">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/ssimage09.png" alt="..." />
                                <div class="media-body">
                                    <p>
                                        Ibironke at Homeland was amazing to work with. She was so professional, organized, and she helped us work through all the details to purchase our home smoothly. Homeland is so nice to work with and I
                                        would highly recommend Them!
                                    </p>
                                    <h5 class="m-0">Olusesan F*****2021</h5>
                                </div>
                            </div>
                            <!--  -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-testimonials -->

        <section class="faq-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="faq-section-inner">
                            <h2 class="text-center">FAQs</h2>

                            <div class="accordion" id="accordionfaqs">
                                <div class="faqs-item">
                                    <h2 class="faqs-header" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true">
                                        RENT
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionfaqs">
                                        <div class="faqs-body">
                                            <p>Can I rent my property once it’s handed over to me? Yes, you can rent out your properties.</p>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="faqs-item">
                                    <h2 class="faqs-header" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false">
                                        RE-CONFIGURE
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionfaqs">
                                        <div class="faqs-body">
                                            <p>
                                                Can I make changes to my Apartment? Yes, as long as these changes will not effect the external façade and structure of the Apartment. However, before making any alterations, you first have to
                                                obtain a No Objection Certificate from Homeland. Please note that all external changes are not allowed
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="faqs-item">
                                    <h2 class="faqs-header" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false">
                                        HANDOVER PROCESS
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionfaqs">
                                        <div class="faqs-body">
                                            <p>
                                                What is the Property Handover Process? In order for a customer to take handover of their property, he/she/they must produce all the necessary documentation after which he/she/they can take
                                                possession of the property
                                            </p>
                                            <p>
                                                Is it possible to get the keys to my home one day before the handover date? Under normal circumstances, we will issue keys only on or after the handover date. If there is special circumstance
                                                under which you need to receive the keys prior to the handover date (subject to complete payment) kindly approach the Property Handover department with your request for consideration.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="faqs-item">
                                    <h2 class="faqs-header" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false">
                                        SELLING
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionfaqs">
                                        <div class="faqs-body">
                                            <p>
                                                I want to sell my property but haven’t paid in full, can I get the keys to show the property to a prospective buyer? Unfortunately, we can only give the keys upon handover to the customers
                                                after all entire payments and all associated formalities are completed.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="faqs-item">
                                    <h2 class="faqs-header" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false">
                                        DOCUMENTATION
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionfaqs">
                                        <div class="faqs-body">
                                            <p>
                                                How many days will it take to issue and deliver the title deed? Please note that the registration will be completed within 7 working days at Homeland. Following this, Homeland will notify the
                                                customer to collect the registration documents and proceed to the Land Department for issuance of title deed.
                                            </p>
                                            <p>
                                                I have recently been issued a Title Deed from the Land Department but there is no mention of a unique number assigned to my apartment or I have recently been issued a Title Deed from the Land
                                                Department but the property number given is wrong? Can Homeland assist? You may approach Property Handover who will arrange for a letter to be issued to you detailing the number assigned to
                                                your apartment. This letter will be issued upon payment of necessary fees. Please call the Homeland Contact Centre for more information.
                                            </p>
                                            <p>Which properties are eligible for registration of land? All property types need to be registered/ pre-registered with the required authorities</p>
                                            <p>
                                                If I don’t register my property now, can I do it at a later stage or is there a deadline? There is no deadline; however it is mandatory to complete the land registration for all completed
                                                projects as per Land Department’s law. Failure to register is the purchaser’s obligation and responsibility.
                                            </p>
                                            <p>If I own a property in an incomplete project, when will I be able to register the property? The property can be registered/ pre-registered soon after the purchase.</p>
                                            <p>
                                                How will I be notified regarding completion of my Registration? Once your registration is completed, you will be contacted by Homeland to collect the registration documents and proceed to the
                                                Land Department for issuance of the title deed.
                                            </p>
                                            <p>Can I register my property on the same day that I clear my outstanding payments? Yes, you can clear your outstanding payments after which you can proceed to apply for the registration.</p>
                                            <p>Do I need to turn up in person for the registration process? You may apply in person, or else you can authorize someone on your behalf to register the property with an authorization letter.</p>
                                            <p>Is a power of attorney mandatory if I am not able to register in person? No, registration can be done via an authorization letter only.</p>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                                <div class="faqs-item">
                                    <h2 class="faqs-header" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false">
                                        MORTGAGE
                                    </h2>
                                    <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionfaqs">
                                        <div class="faqs-body">
                                            <p>
                                                What is a Mortgage? A loan in which the borrower puts up the title/property documents to real estate as security (collateral) for a loan. If the borrower doesn’t pay back the debt on time, the
                                                lender can foreclose on the real estate and have it sold to pay off the loan.
                                            </p>
                                            <p>Mortgage available for Apartments ? Right Now , we don’t have mortgages opportunities available</p>
                                        </div>
                                    </div>
                                </div>
                                <!--  -->
                            </div>
                            <!-- faqs-item -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- faq-section -->

        <?php get_template_part("partials/footer") ?>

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
