<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Contact Us - UNiQ Digital</title>
    <link rel="icon" type="image/png" href="themes/uniqint/assets/common/resurgent-logo.webp">
    <link rel="stylesheet" href="fontawesome/releases/v5.10.0/css/all.css" />
    <link href="ajax/libs/bootstrap/5.2.2/css/bootstrap.min.css" rel="stylesheet" crossorigin>
    <link rel="stylesheet" href="ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <!-- ----------------------------custom styles------------------------ -->


    <link href="themes/uniqint/css/style.css" rel="stylesheet">
    <link href="themes/uniqint/css/header.css" rel="stylesheet">
    <link href="themes/uniqint/css/common.css" rel="stylesheet">
    <link href="themes/uniqint/css/contact.css" rel="stylesheet">


    <link href="themes/uniqint/css/responsive.css" rel="stylesheet">

</head>

<body>

    <!-- header will be here  -->
    <?php include("include/header.php"); ?>
          <div class="sending-mail">
        <div id="lottie-container"></div>
        <div id="lottie-container2"></div>
        <p class="success-msg">
        <span class="section-title">Hang tight!</span></p>
        <p class="success-msg">
        <span class="rest-msg">AV solutions are delivering to you</span>
        </p>
    </div>
    <div class="viewport">
        <main id="main">
            <!-- --------------------------------banner---------------------------------- -->
            <section class="common-banner sec-padding">
                <div class="container">
                    <div class="row position-relative justify-content-center align-items-center">
                        <div class="col-md-5">
                            <div class="common-banner-text p-0">
                                <h1 class="common-banner-title wow animate__animated animate__flipInX animate__one">
                                Contact UNiQ
                                </h1>
                                <h2 class="common-banner-sub wow animate__animated animate__fadeInUp animate__two">
                                WE'RE HERE TO HELP</h2>
                            </div>

                        </div>
                        <div class="col-md-7">

                            <div class="banner-shape">
                                <img src="themes/uniqint/assets/contact/contact.webp"
                                    alt="Contact Resurgent">
                                <div class="circle-1 wow animate__animated animate__zoomIn animate__two"></div>

                                <div class="circle-2 wow animate__animated animate__zoomIn animate__three"></div>
                            </div>
                        </div>


                        <div class="scroll">
                            <img loading="lazy"
                                src="themes/uniqint/assets/common/banner-arrow.svg" alt="">
                            <p>scroll</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="sec-padding">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="contact-form-content">
                                <h2 class="section-title wow animate__animated animate__fadeInUp animate__two">Connect
                                    with us</h2>
                                <p class="mb-0 wow animate__animated animate__fadeInUp animate__two">At the core of our
                                At UNiQ DIGITAL, collaboration is at the heart of everything we do. We align with your goals, vision, and aspirations to create tailored touchscreen and interactive solutions.
                                 Together, we embark on a journey of innovation, transforming ideas into extraordinary results.</p>
                                <ul>
                                    <li>
                                        <a href="https://www.linkedin.com/company/UNiQ-digital/?originalSubdomain=uk"
                                            target="_blank">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.facebook.com/UNiQdigitalindia"  target="_blank">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.instagram.com/UNiQdigital_ae/" target="_blank">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.youtube.com/@UNiQdigitalltd1849"
                                            target="_blank"><i class="fab fa-youtube"></i></a>
                                    </li>
                                    <li>
                                        <a href="https://x.com/i/flow/login?redirect_after_login=%2Fdigital_uniq"
                                            target="_blank"><i class="fab fa-twitter"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6 pt-lg-5">
                            <h4 class="form-heading">Let's talk about your business</h4>

                            <form id="myForm" class="contact-form">
                                <input type="hidden" name="submit" value="1">
                                <input type="text" id="name" name="name" placeholder="Name" required class="form-field">
                                <input type="email" id="email" name="email" placeholder="Email" required
                                    class="form-field">
                                <input type="tel" id="mobNumber" name="mobNumber" placeholder="Mobile Number"
                                    pattern="[0-9]{10}" required class="form-field">
                                <input type="text" id="companyName" name="companyName" placeholder="Company Name"
                                    required class="form-field">
                                <select id="solutions" name="solutions" required class="form-field form-select">
                                    <option value="" disabled selected>Select a sector</option>
                                    <option value="Corporate">Corporate</option>
                                    <option value="Education">Education</option>
                                    <option value="Healthcare">SMEs & Government</option>
                                    <option value="PublicSector">Commercial Spaces</option>
                                   
                                </select>
                                <select id="product" name="product" required class="form-field form-select">
                                    <option value="" disabled selected>Select a product/solution</option>
                                    <option value="Microsoft Surface Hub 2S">ProCam-Ai10GV</option>
                                    <option value="Samsung Flip">ProCAM-Ai31sDIP</option>
                                    <option value="Microsoft Teams">ProCAM-Ai12gVIP</option>
                                    <option value="Jabra Panacast">ProCAM-EdTechTS</option>
                                    <option value="PADS4 Digital Signage">ProCAM-Ai20NW</option>
                                   
                                </select>
                                <textarea id="message" name="message" rows="4" placeholder="Message..." required
                                    class="w-100"></textarea>
                                <div class="">
                                   
                                    <div class="banner-button1 button-hover1 m-0">
                                        <div class="circle-large"></div>
                                        <button id="subBtn" type="button" onclick="submitForm()">Submit</button>
                                        <div class="btn-bg-black"></div>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>
                </div>


            </section>

            <section class="sec-padding">
                <div class="container">
                    <h2 class="section-title text-md-center wow animate__animated animate__fadeInUp animate__two">
                        Locations
                    </h2>
                    <div class="all-locations pt-md-5">
                        <div class="each-location active">
                            <h3>UK</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/bengaluru.webp"
                                    alt="">
                            </div>
                            <div class="complete-details">
                                
                                <h3><i class="fas fa-phone-office"></i></h3>
                                <a href="tel:+91 8951762755" class="text-dark numbers">+91 89517 62755</a>
                                <!-- <p>080-2513 9300</p> -->
                                <!-- <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>
                        <div class="each-location">
                            <h3>KSA</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/chennai.webp" alt="">
                            </div>
                            <div class="complete-details">
                               
                                <h3><i class="fas fa-phone-office"></i></h3>
                                <a href="tel:+91 8951762755" class="text-dark numbers">+91 89517 62755</a>
                                <!-- <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>
                        <div class="each-location">
                            <h3>Dubai</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/mumbai.webp" alt="">
                            </div>
                            <div class="complete-details">
                                
                                <h3><i class="fas fa-phone-office"></i></h3>
                                <!-- <p>+91 8025139300</p> -->
                                <a href="tel:+91 8951762755" class="text-dark numbers">+91 89517 62755</a>

                                <!-- <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>
                        <div class="each-location">
                            <h3>Qatar</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/pune.webp" alt="">
                            </div>
                            <div class="complete-details">
                                
                                <h3><i class="fas fa-phone-office"></i></h3>
                                <!-- <p>020-4014 7535</p> -->
                                <a href="tel:+91 8951762755" class="text-dark numbers">+91 89517 62755</a>

                                <!-- <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>
                        <div class="each-location">
                            <h3>Singapore</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/ahmedabad.webp"
                                    alt="">
                            </div>
                            <div class="complete-details">
                                
                               
                                <!-- 
                                <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>
                        <div class="each-location">
                            <h3>India</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/delhi.webp" alt="">
                            </div>
                            <div class="complete-details">
                              
                                <h3><i class="fas fa-phone-office"></i></h3>
                                <!-- <p>011-6635 1567</p> -->
                                <a href="tel:+91 8951762755" class="text-dark numbers">+91 89517 62755</a>
                                <!-- 
                                <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>
                        <div class="each-location">
                            <h3>Africa</h3>
                            <div class="location-icon">
                                <img loading="lazy"
                                    src="themes/uniqint/assets/logos/hyderabad.webp"
                                    alt="">
                            </div>
                            <div class="complete-details">
                                <h3><i class="fas fa-map-marker-alt"></i></h3>
                                
                                <!-- <p>91-40-67843907</p> -->
                                <a href="tel:+91 8951762755" class="text-dark numbers">+91 89517 62755</a>

                                <!-- <h3><i class="fas fa-fax"></i></h3>
                                <p>080-2513 9331</p> -->
                                <h3><i class="far fa-envelope"></i></h3>
                                <a href="mailto:info@uniqint.com" class="text-dark">info@uniqint.com</a>
                                <h3><i class="fas fa-map-marked-alt"></i></h3>
                                <a class="text-dark" href="https://maps.app.goo.gl/TSvG5eWdFxtC2iZk6"
                                    target="blank">View in Map</a>
                            </div>
                        </div>



                    </div>
                </div>

            </section>
            <?php include("include/footer.php"); ?>
<div class="t-c">
    <div class="container p-0">
        <div class="row g-3 g-md-0 align-items-center">
            <div class="col-md-6">
                <p>Copyright @ 2024 uniqint. All rights reserved.</p>
            </div>
            <div class="col-md-6">
                <div class="row text-md-end justify-md-content-end  justify-content-center">
                    <div class="col-3">
                        <a href="#" target="_blank">Privacy Policy</a>
                    </div>
                    <div class="col-3">
                        <a href="#" target="_blank">Terms of Use</a>
                    </div>
                    <div class="col-3">
                        <a href="#" target="_blank">Cookies Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>             <div class="d-none d-md-block" style="height: 30px; background:#001533"></div>

        </main>
    </div>







    <script src="ajax/libs/gsap/3.11.3/gsap.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <script src="ajax/libs/gsap/3.11.3/ScrollTrigger.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>

    <script src="ajax/libs/jquery/3.4.1/jquery.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <script src="ajax/libs/bootstrap/5.2.2/js/bootstrap.min.js" crossorigin="anonymous">
    </script>
    <script src="ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" crossorigin="anonymous">
    </script>
    <script src="ajax/libs/wow/1.1.2/wow.min.js" crossorigin="anonymous"></script>
    <script src="ajax/libs/npm/toastify-js"></script>

    <script src="themes/uniqint/js/main.js"></script>



    <script>
    new WOW().init();
    </script>
    <script src="ajax/libs/bodymovin/5.7.4/lottie.min.js"></script>
    <script>
    var animation = lottie.loadAnimation({
        container: document.getElementById(
            'lottie-container'),
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: 'themes/uniqint/assets/animation.json'
    });
    var animation2 = lottie.loadAnimation({
        container: document.getElementById(
            'lottie-container2'),
        renderer: 'svg',
        loop: false,
        autoplay: false,
        path: 'themes/uniqint/assets/success.json'
    });
    </script>



    <script>
    const locations = document.querySelectorAll('.each-location');

    locations.forEach(location => {
        location.addEventListener('mouseover', () => {
            locations.forEach(otherLocation => {
                otherLocation.classList.remove('active');
            });

            location.classList.add('active');
        });
    });

    function submitForm() {
        var recaptchaResponse = grecaptcha.getResponse();

        if (recaptchaResponse.length == 0) {
            alert("Please validate the reCAPTCHA.");
        } else {
            var name = document.getElementById('name').value;
            var email = document.getElementById('email').value;
            var phone = document.getElementById('mobNumber').value;
            var company = document.getElementById('companyName').value;
            var solutions = document.getElementById('solutions').value;
            var products = document.getElementById('product').value;
            var message = document.getElementById('message').value;

            if (name.trim() === '' || email.trim() === '' || phone.trim() === '' || company.trim() === '' || solutions
                .trim() === '' || products.trim() === '' || message.trim() === '') {
                alert('Please fill in all fields.');
                return; // Exit the function if any field is empty
            }

            var form = document.getElementById("myForm");
            var formData = new FormData(form);
            document.getElementById("subBtn").innerText = "Submitting...";
            document.querySelector(".sending-mail").style.display = "flex";
            document.getElementById("lottie-container").style.display = "block";
            document.getElementById("lottie-container2").style.display = "none";
            document.querySelector(".success-msg .section-title").innerText = "Hang tight!";
            document.querySelector(".success-msg .rest-msg").innerText = "AV solutions are delivering to you";
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "themes/uniqint/form-submit.php", true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    // Display success toast
                    // Toastify({
                    //     text: "Form submitted successfully!",
                    //     duration: 4000,
                    //     gravity: "top",
                    //     position: "right",
                    //     style: {
                    //         background: "#0d335d",
                    //         top: "20px",
                    //         left: "calc(50vw - 200px)",
                    //         position: "fixed",
                    //         zIndex: "999",
                    //         height: "50px",
                    //         width: "400px",
                    //         borderRadius: "50px",
                    //         display: "flex",
                    //         alignItems: "center",
                    //         justifyContent: "center",
                    //         fontWeight: "600",
                    //         color: "#ffffff"
                    //     }
                    // }).showToast();
                    document.getElementById("lottie-container").style.display = "none";
                    document.getElementById("lottie-container2").style.display = "block";
                    animation2.stop();
                    animation2.play();
                    document.querySelector(".success-msg .section-title").innerText = "Success!";
                    document.querySelector(".success-msg .rest-msg").innerText = "Your message sent successfully";
                    setTimeout(() => {
                        document.querySelector(".sending-mail").style.display = "none";
                        form.reset();
                        grecaptcha.reset()
                    }, 4000);
                } else {
                    Toastify({
                        text: "There was a problem submitting the form.",
                        duration: 4000,
                        gravity: "bottom",
                        position: "right",
                        style: {
                            background: "#0d335d",
                            bottom: "20px",
                            top: "calc(50vh - 25px)",
                            left: "calc(50vw - 200px)",
                            position: "fixed",
                            zIndex: "999",
                            height: "50px",
                            width: "400px",
                            borderRadius: "50px",
                            display: "flex",
                            alignItems: "center",
                            justifyContent: "center",
                            fontWeight: "600",
                            color: "#ffffff"
                        }
                    }).showToast();
                    document.querySelector(".sending-mail").style.display = "none";
                }
                document.getElementById("subBtn").innerText = "Submit";
            };
            xhr.onerror = function() {
                // Display error toast
                Toastify({
                    text: "There was a problem submitting the form.",
                    duration: 4000,
                    gravity: "bottom",
                    position: "right",
                    style: {
                        background: "#0d335d",
                        bottom: "20px",
                        top: "calc(50vh - 25px)",
                        left: "calc(50vw - 200px)",
                        position: "fixed",
                        zIndex: "999",
                        height: "50px",
                        width: "400px",
                        borderRadius: "50px",
                        display: "flex",
                        alignItems: "center",
                        justifyContent: "center",
                        fontWeight: "600",
                        color: "#ffffff"
                    }
                }).showToast();
                document.getElementById("subBtn").innerText = "Submit";
                document.querySelector(".sending-mail").style.display = "none";
            };
            xhr.send(formData);
        }

    }
    </script>



</body>

</html>