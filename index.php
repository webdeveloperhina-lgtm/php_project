<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- meta tag -->
    <meta charset="utf-8">
    <title>Home Two - Advocate</title>
    <meta name="description" content="">
    <!-- responsive tag -->
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon -->
    <link rel="apple-touch-icon" href="https://rstheme.com/">
    <link rel="shortcut icon" type="image/x-icon" href="images/fav.png">
    <!-- bootstrap v3.3.7 css -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <!-- font-awesome css -->
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <!-- animate css -->
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <!-- owl.carousel css -->
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.css">
    <!-- slick css -->
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <!-- off canvas css -->
    <link rel="stylesheet" type="text/css" href="css/off-canvas.css">
    <!-- linea-font css -->
    <link rel="stylesheet" type="text/css" href="fonts/linea-fonts.css">
    <!-- flaticon css  -->
    <link rel="stylesheet" type="text/css" href="fonts/flaticon.css">
    <!-- nivo slider CSS -->
    <link rel="stylesheet" type="text/css" href="inc/custom-slider/css/nivo-slider.css">
    <link rel="stylesheet" type="text/css" href="inc/custom-slider/css/preview.css">
    <!-- magnific popup css -->
    <link rel="stylesheet" type="text/css" href="css/magnific-popup.css">
    <!-- Main Menu css -->
    <link rel="stylesheet" href="css/rsmenu-main.css">
    <!-- rsmenu transitions css -->
    <link rel="stylesheet" href="css/rsmenu-transitions.css">
    <!-- spacing css -->
    <link rel="stylesheet" type="text/css" href="css/rs-spacing.css">
    <!-- style css -->
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- This stylesheet dynamically changed from style.less -->
    <!-- responsive css -->
    <link rel="stylesheet" type="text/css" href="css/responsive.css">
    <style>
        .rs-advantage {
            position: relative;
            background: linear-gradient(180deg, #f7f9fc 0%, #eef2f7 100%);
            overflow: hidden;
        }

        .rs-advantage:before {
            content: "";
            position: absolute;
            inset: -20% auto auto -10%;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(31, 47, 95, 0.14), transparent 70%);
        }

        .rs-advantage:after {
            content: "";
            position: absolute;
            right: -120px;
            bottom: -120px;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(201, 161, 59, 0.16), transparent 70%);
        }

        .advantage-wrap {
            position: relative;
            z-index: 1;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 32px 32px 28px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .advantage-head {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 24px;
            margin-bottom: 22px;
            align-items: center;
        }

        .advantage-head h2 {
            margin: 0;
            font-size: 32px;
        }

        .advantage-head p {
            margin: 6px 0 0;
            color: #475569;
        }

        .adv-stats {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .adv-stat {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            font-weight: 700;
            color: #0f172a;
            font-size: 13px;
        }

        .advantage-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .adv-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            background: #ffffff;
        }

        .adv-card h4 {
            margin: 0 0 6px;
            font-size: 18px;
        }

        .adv-card p {
            margin: 0;
            color: #556070;
            font-size: 14px;
        }

        .adv-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed #e2e8f0;
        }

        .adv-quote {
            color: #0f172a;
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .advantage-head {
                grid-template-columns: 1fr;
            }

            .advantage-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <style>
        .rs-case-care {
            background: #ffffff;
        }

        .case-care-wrap {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 10px 22px rgba(15, 23, 42, 0.06);
        }

        .case-care-head h2 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .case-care-head p {
            margin: 0;
            color: #475569;
        }

        .care-steps {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 22px;
        }

        .care-step {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
        }

        .care-step b {
            display: inline-block;
            font-size: 12px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 6px;
        }

        .care-step h4 {
            margin: 0 0 6px;
            font-size: 18px;
        }

        .care-step p {
            margin: 0;
            color: #556070;
            font-size: 14px;
        }

        @media (max-width: 991px) {
            .care-steps {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .case-care-wrap {
                padding: 22px;
            }

            .case-care-head h2 {
                font-size: 24px;
            }
        }
    </style>
    <style>
        .rs-why-choose {
            background: #ffffff;
        }

        .why-choose-wrap {
            background: #1f2839;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.2);
        }

        .why-left {
            padding: 36px 34px 28px;
            color: #ffffff;
            position: relative;
            min-height: 100%;
        }

        .why-left:before {
            content: "";
            position: absolute;
            left: -40px;
            top: 30px;
            width: 2px;
            height: 48px;
            background: #b69d74;
        }

        .why-title-top {
            color: #b69d74;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.18em;
            font-weight: 700;
        }

        .why-left h2 {
            margin: 8px 0 10px;
            font-size: 30px;
            color: #ffffff;
        }

        .why-left p {
            margin: 0 0 18px;
            color: #d5d8de;
            font-size: 14px;
        }

        .why-feature {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .why-feature:last-child {
            border-bottom: none;
        }

        .why-feature .icon-box {
            width: 40px;
            height: 40px;
            border: 1px solid #b69d74;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b69d74;
            font-size: 16px;
        }

        .why-feature h4 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #ffffff;
        }

        .why-feature p {
            margin: 0;
            color: #cfd3da;
            font-size: 13px;
        }

        .why-progress {
            margin-top: 16px;
        }

        .why-progress .progress-item {
            margin-bottom: 12px;
        }

        .why-progress .progress-label {
            display: flex;
            justify-content: space-between;
            color: #ffffff;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .why-progress .progress-bar {
            height: 4px;
            background: rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            overflow: hidden;
        }

        .why-progress .progress-bar span {
            display: block;
            height: 100%;
            background: #b69d74;
            border-radius: 999px;
            animation: whyGrow 1.4s ease forwards;
            transform-origin: left;
        }

        .why-right {
            height: 100%;
        }

        .why-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @keyframes whyGrow {
            from {
                transform: scaleX(0.2);
            }

            to {
                transform: scaleX(1);
            }
        }

        @media (max-width: 991px) {
            .why-left {
                padding: 28px 24px 24px;
            }
        }
    </style>

</head>

<body>

    <?php include 'header.php'; ?>
    <!-- Main content Start -->
    <div class="main-content">
        <!-- Slider Start -->
        <div id="rs-slider" class="rs-slider slider2">
            <div class="bend niceties">
                <div id="nivoSlider" class="slides">
                    <img src="images/slider/h2-sl1.jpg" alt="" title="#slide-1" />
                    <img src="images/slider/h2-sl2.jpg" alt="" title="#slide-2" />
                </div>
                <!-- Slide 1 -->
                <div id="slide-1" class="slider-direction">
                    <div class="display-table">
                        <div class="display-table-cell">
                            <div class="container text-center">
                                <div class="slider-des wow fadeInDown" data-wow-delay="0.1s">
                                    <div class="sl-sub-title">ADVOCATE DHAVAL PATEL</div>
                                    <h1 class="sl-title">Leading Law Firm</h1>
                                    <div class="sl-desc margin-0">
                                        Dhaval Patel Associates is a full service Law Firm based in Ahmedabad, Gujarat,
                                        India. <br>long established Practice since 1995.
                                    </div>
                                </div>
                                <div class="slider-bottom wow fadeInUp" data-wow-delay="0.2s">
                                    <ul>
                                        <li><a href="contact.php" class="readon">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div id="slide-2" class="slider-direction">
                    <div class="display-table">
                        <div class="display-table-cell">
                            <div class="container text-center">
                                <div class="slider-des wow fadeInDown" data-wow-delay="0.1s">
                                    <div class="sl-sub-title">Choose Us</div>
                                    <h1 class="sl-title">For Getting Your Justice</h1>
                                    <div class="sl-desc margin-0">
                                        We denounce with righteous indignation and dislike men who are <br>beguiled and
                                        demoralized by the charms of pleasure.
                                    </div>
                                </div>
                                <div class="slider-bottom wow fadeInUp" data-wow-delay="0.2s">
                                    <ul>
                                        <li><a href="contact.php" class="readon">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slider End -->

        <!-- About Section Start -->
        <div id="rs-about" class="rs-about style2 pt-120 pb-120 md-pt-80 md-pb-80 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container padding-0 md-pl-pr-15">
                <div class="wraping gray-bg">
                    <div class="row rs-vertical-middle">
                        <div class="col-lg-7 col-md-12 pl-75 pr-85 wow fadeInLeft" data-wow-delay="0.1s">
                            <div class="sec-title mb-24">
                                <div class="sub-title primary">About Us</div>
                                <h2 class="title mb-0">We Are The Most Populer Law Firm That
                                    Can Help You Perfectly!</h2>
                            </div>
                            <p class="des mb-36">The Lawyer you choose to represent you needs to be someone you can rely
                                upon for sound legal advice based on their knowledge and experience. That lawyer also
                                needs to be someone whom you can trust to achieve the best possible results on your
                                behalf.</p>
                            <p class="des">At Dhaval Patel Associates we have experienced lawyers who are able to assist
                                you to find practical solutions to your matters and help you to achieve the best
                                possible outcome.</p>
                            <div class="info mt-25">
                                <div class="row rs-vertical-middle ml-0">
                                    <div class="col-sm-2 pl-0">
                                        <img src="images/dhaval patel.jpg" alt="">
                                    </div>
                                    <div class="col-sm-10">

                                        <p class="designation">Dhaval Patel Associates is a full service Law Firm based
                                            in Ahmedabad, Gujarat, India. long established Practice since 1995.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-md-12 pl-0 md-pl-pr-15 wow fadeInRight" data-wow-delay="0.2s">
                            <div class="free-consultation">
                                <div class="sec-title mb-45">
                                    <div class="sub-title primary">Schedule For</div>
                                    <h2 class="title white-color mb-0">GET Consultation</h2>
                                </div>
                                <form action="appointment-mail.php" method="POST">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" name="name" placeholder="Your Name" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" name="email" placeholder="Your Email" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="tel" name="mobile" placeholder="Phone" pattern="[6-9][0-9]{9}"
                                                maxlength="10" required title="Enter valid 10-digit mobile number">
                                        </div>
                                        <div class="col-md-6">
                                            <div class="select-option">
                                                <select name="service" required>
                                                    <option value="Business Law">Business Law</option>
                                                    <option value="Traffic Law">Traffic Law</option>
                                                    <option value="Criminal Law">Criminal Law</option>
                                                    <option value="Family Law">Family Law</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="date-field">
                                             <input type="date" id="appointmentDate" name="date" min="<?= date('Y-m-d') ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="select-option">
                                                <select name="appointment_hour" required>
                                                    <option value="">Hour</option>
                                                    <option value="01">01</option>
                                                    <option value="02">02</option>
                                                    <option value="03">03</option>
                                                    <option value="04">04</option>
                                                    <option value="05">05</option>
                                                    <option value="06">06</option>
                                                    <option value="07">07</option>
                                                    <option value="08">08</option>
                                                    <option value="09">09</option>
                                                    <option value="10">10</option>
                                                    <option value="11">11</option>
                                                    <option value="12">12</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="select-option">
                                                <select name="appointment_minute" required>
                                                    <option value="">Minute</option>
                                                    <option value="00">00</option>
                                                    <option value="15">15</option>
                                                    <option value="30">30</option>
                                                    <option value="45">45</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="select-option">
                                                <select name="appointment_ampm" required>
                                                    <option value="AM">AM</option>
                                                    <option value="PM">PM</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <textarea name="message" placeholder="Your Message" required></textarea>
                                        </div>
                                    </div>
                                    <input type="hidden" name="source" value="home_consultation">
                                    <div class="sunbmit-btn mt-30">
                                        <button class="readon upper" type="submit">Submit request</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About Section End -->

        <style>
            .firm-highlight-section {
                padding: 90px 0;
                background: white;
            }

            .firm-container {
                width: 100%;
                max-width: 1200px;
                margin: auto;
                padding: 0 15px;
            }

            .firm-row {
                display: flex;
                align-items: center;
                gap: 60px;
            }

            /* LEFT IMAGES */

            .firm-images {
                position: relative;
                width: 45%;
            }

            .firm-images .justice {
                width: 100%;
                border-radius: 4px;
            }

            .firm-images .advocate {
                position: absolute;
                bottom: -60px;
                left: 70px;
                width: 280px;
                border: 12px solid white;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
                border-radius: 4px;
            }

            /* RIGHT CONTENT */

            .firm-content {
                width: 55%;
            }

            .firm-small {
                color: #c79a3b;
                font-weight: bold;
                font-size: 13px;
                letter-spacing: 1px;
            }

            .firm-content h2 {
                font-size: 34px;
                margin: 10px 0;
                color: #222;
            }

            .firm-content h4 {
                margin: 15px 0;
                color: #333;
            }

            .firm-content p {
                color: #555;
                line-height: 1.8;
                margin-bottom: 15px;
            }

            /* STATS */

            .stats {
                display: flex;
                gap: 60px;
                margin-top: 30px;
            }

            .stat {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .stat i {
                font-size: 22px;
                color: #c79a3b;
            }

            .stat h3 {
                margin: 0;
                font-size: 24px;
                color: #222;
            }

            .stat p {
                margin: 0;
                font-size: 14px;
                color: #555;
            }

            @media (max-width: 991px) {
                .firm-row {
                    flex-direction: column;
                    gap: 30px;
                }

                .firm-images,
                .firm-content {
                    width: 100%;
                }

                .firm-images .advocate {
                    position: static;
                    width: 70%;
                    margin: 16px auto 0;
                    display: block;
                    border-width: 10px;
                }

                .stats {
                    flex-wrap: wrap;
                    gap: 20px 30px;
                }
            }

            @media (max-width: 600px) {
                .firm-highlight-section {
                    padding: 0px 0;
                }

                .firm-content h2 {
                    font-size: 26px;
                }

                .firm-content h4 {
                    font-size: 18px;
                }

                .firm-images .advocate {
                    width: 80%;
                }
            }
        </style>

        <section class="firm-highlight-section wow fadeInUp" data-wow-delay="0.1s">

            <div class="firm-container">

                <div class="firm-row">

                    <!-- LEFT IMAGES -->

                    <div class="firm-images wow fadeInLeft" data-wow-delay="0.2s">

                        <img src="images/about/default-lawyers-5.jpg" class="justice">

                        <img src="images/about/Brown-and-White-Simple-Minimalist-Lawyer-Firm-Consultant-Service-Promotion-Instagram-Story-3-1024x1024.jpg"
                            class="advocate">

                    </div>


                    <!-- RIGHT CONTENT -->

                    <div class="firm-content wow fadeInRight" data-wow-delay="0.3s">

                        <span class="firm-small">FIRM HIGHLIGHTS ></span>

                        <h2>Trusted Legal Guidance in Ahmedabad</h2>

                        <h4>Dhaval Patel Associates</h4>

                        <p>
                            Dhaval Patel Associates is a full‑service law firm in Ahmedabad, Gujarat, delivering
                            focused counsel in civil, criminal, revenue, and family matters. Our advocates provide
                            clear case strategy and documentation support for complex court proceedings.
                        </p>

                        <p>
                            We represent clients across Gujarat High Court, District Courts, and Sessions Courts
                            with timely hearings, transparent updates, and practical outcomes.
                        </p>

                        <div class="stats">

                            <div class="stat">
                                <i class="fa-solid fa-scale-balanced"></i>
                                <h3>8+</h3>
                                <p>Experience</p>
                            </div>

                            <div class="stat">
                                <!-- <i class="fa-solid fa-gavel"></i> -->
                                <h3>95%</h3>
                                <p>Clients</p>
                            </div>

                            <div class="stat">
                                <i class="fa-regular fa-face-smile"></i>
                                <h3>100%</h3>
                                <p>Satisfaction</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- Our Services Start -->
        <div class="rs-services style2 gray-bg pt-70 pb-70 md-pt-80 md-pb-80 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container pl-0 md-pl-pr-15">
                <div class="row">
                    <div class="col-lg-4 pr-10 md-pl-pr-15 md-mb-30">
                        <div class="practice-area">
                            <div class="sec-title mb-0">
                                <div class="sub-title primary">What We Do</div>
                                <h2 class="title mb-20">Our Practice Areas</h2>
                                <div class="desc mb-30">We provide a clear and complete understanding of the legal
                                    process, ensuring informed decisions at every stage.</div>
                                <div class="btn-part">
                                    <a href="practice-areas.php" class="readon">View All Practice Areas</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-md-6 mb-30 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="service-inner">
                                    <div class="icon-part">
                                        <img src="images/services/icons/style2/4.png" alt="">
                                    </div>
                                    <div class="content-part">
                                        <h4 class="title"><a href="#">Civil Cases</a></h4>
                                        <div class="desc">Providing expert legal assistance in civil disputes with a
                                            practical and result-oriented approach.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-30 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="service-inner">
                                    <div class="icon-part">
                                        <img src="images/services/icons/style2/2.png" alt="">
                                    </div>
                                    <div class="content-part">
                                        <h4 class="title"><a href="#">All Revenue Cases</a></h4>
                                        <div class="desc">Handling revenue cases including land records, tenancy, and
                                            property-related disputes.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="service-inner">
                                    <div class="icon-part">
                                        <img src="images/services/icons/style2/3.png" alt="">
                                    </div>
                                    <div class="content-part">
                                        <h4 class="title"><a href="#">Criminal Cases</a></h4>
                                        <div class="desc">Expert legal representation in criminal cases with a focus on
                                            justice and due process.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-inner">

                                    <div class="icon-part">
                                        <img src="images/services/icons/style2/1.png" alt="">
                                    </div>
                                    <div class="content-part">
                                        <h4 class="title"><a href="#">Family Court Matter</a></h4>
                                        <div class="desc">Law is complex from a method view point except your activity
                                            about corporate business.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Services END -->

        <!-- Advocate Advantage Start -->
        <div class="rs-advantage pt-70 pb-70 md-pt-60 md-pb-60 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="advantage-wrap">
                    <div class="advantage-head">
                        <div>
                            <div class="sub-title primary">Dhaval Patel Associates</div>
                            <h2 class="title">Clear Guidance. Strong Representation.</h2>
                            <p>We provide practical legal solutions with transparency, integrity, and a client‑first
                                approach.</p>
                        </div>
                        <div class="adv-stats">
                            <span class="adv-stat">Since 1995</span>
                            <span class="adv-stat">Multi‑court Practice</span>
                            <span class="adv-stat">Client‑First Updates</span>
                        </div>
                    </div>
                    <div class="advantage-grid">
                        <div class="adv-card">
                            <h4>Case‑First Strategy</h4>
                            <p>Focused review, documentation, and realistic timelines before any filing.</p>
                        </div>
                        <div class="adv-card">
                            <h4>Transparent Communication</h4>
                            <p>Clear updates on hearings, filings, and next steps throughout the process.</p>
                        </div>
                        <div class="adv-card">
                            <h4>Local Court Expertise</h4>
                            <p>Experience across Gujarat courts, revenue cases, civil matters, and family law.</p>
                        </div>
                    </div>
                    <div class="adv-meta">
                        <span class="adv-quote">“Professional counsel with practical, result‑oriented solutions.”</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Advocate Advantage End -->


        <!-- Why Choose Us Start -->
        <div class="rs-why-choose pt-70 pb-70 md-pt-60 md-pb-60 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="why-choose-wrap">
                    <div class="row rs-vertical-middle">
                        <div class="col-lg-6 md-mb-30 wow fadeInLeft" data-wow-delay="0.1s">
                            <div class="why-left">
                                <div class="why-title-top">DHAVAL PATEL ASSOCIATES</div>
                                <h2>WHY CHOOSE US</h2>
                                <p>Dhaval Patel Associates provides expert advice and practical guidance for complex
                                    court proceedings across Gujarat.</p>
                                <div class="why-feature">
                                    <div class="icon-box"><i class="fa fa-briefcase"></i></div>
                                    <div>
                                        <h4>FIRM ARE EXPERIENCED</h4>
                                        <p>Our advocates are experienced and well‑versed with Gujarat laws and
                                            procedures.</p>
                                    </div>
                                </div>
                                <div class="why-feature">
                                    <div class="icon-box"><i class="fa fa-users"></i></div>
                                    <div>
                                        <h4>DEDICATED TEAM</h4>
                                        <p>We handle litigation across Trial Courts, Tribunals, Sessions, High Court,
                                            and Supreme Court.</p>
                                    </div>
                                </div>
                                <div class="why-feature">
                                    <div class="icon-box"><i class="fa fa-clock-o"></i></div>
                                    <div>
                                        <h4>24x7 HOURS SUPPORT</h4>
                                        <p>Systematic case handling with timely updates as per statutory requirements.
                                        </p>
                                    </div>
                                </div>
                                <div class="why-progress">
                                    <div class="progress-item">
                                        <div class="progress-label">
                                            <span>Criminal Lawyer</span>
                                            <span>95%</span>
                                        </div>
                                        <div class="progress-bar"><span style="width:95%"></span></div>
                                    </div>
                                    <div class="progress-item">
                                        <div class="progress-label">
                                            <span>Cheque Bounce Lawyer</span>
                                            <span>90%</span>
                                        </div>
                                        <div class="progress-bar"><span style="width:90%"></span></div>
                                    </div>
                                    <div class="progress-item">
                                        <div class="progress-label">
                                            <span>Anticipatory Bail Lawyer</span>
                                            <span>85%</span>
                                        </div>
                                        <div class="progress-bar"><span style="width:85%"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                            <div class="why-right">
                                <img src="images/about/new right side images.jpg" alt="Justice scale and gavel">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Why Choose Us End -->

        <!-- Team Inner Section Start -->
        <div id="rs-team" class="rs-team-slider gray-bg pt-70 pb-70 md-pb-80 md-pt-72 wow fadeInUp"
            data-wow-delay="0.1s">
            <div class="sec-title top-line text-center mb-51 xs-mb-31">
                <div class="sub-title primary">OUR</div>
                <h2 class="title mb-0">GALLARY</h2>
            </div>
            <div class="container">
                <div class="rs-carousel owl-carousel" data-loop="true" data-items="3" data-margin="30"
                    data-autoplay="true" data-hoverpause="true" data-autoplay-timeout="5000" data-smart-speed="800"
                    data-dots="false" data-nav="false" data-nav-speed="false" data-center-mode="true"
                    data-mobile-device="1" data-mobile-device-nav="false" data-mobile-device-dots="false"
                    data-ipad-device="2" data-ipad-device-nav="false" data-ipad-device-dots="false"
                    data-ipad-device2="1" data-ipad-device-nav2="false" data-ipad-device-dots2="false"
                    data-md-device="3" data-md-device-nav="false" data-md-device-dots="false">
                    <div class="team-item wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-image">
                            <img src="images/Advocate-dhaval1.png" alt="Team Image">
                            <div class="team-social">
                            </div>
                        </div>
                    </div>
                    <div class="team-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="team-image">
                            <img src="images/Advocate-dhaval2.png" alt="Team Image">
                            <div class="team-social">
                            </div>
                        </div>

                    </div>
                    <div class="team-item wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-image">
                            <img src="images/Advocate-dhaval3.png" alt="Team Image">
                            <div class="team-social">

                            </div>
                        </div>
                    </div>
                    <div class="team-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="team-image">
                            <img src="images/Advocate-dhaval4.png" alt="Team Image">
                            <div class="team-social">
                            </div>
                        </div>

                    </div>
                    <div class="team-item wow fadeInUp" data-wow-delay="0.5s">
                        <div class="team-image">
                            <img src="images/Advocate-dhaval5.png" alt="Team Image">
                            <div class="team-social">

                            </div>
                        </div>

                    </div>
                    <div class="team-item wow fadeInUp" data-wow-delay="0.6s">
                        <div class="team-image">
                            <img src="images/img2.png" alt="Team Image">
                            <div class="team-social">

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Team Inner Section End -->

        <!-- Section Wrap for Backgrund start -->
        <div class="gray-bg">

        </div>
    </div>
    </div>
    </div>
    <!-- Counter Down Section End Here-->


    </div>
    <!-- Section Wrap for Backgrund End -->
    </div>

    <?php include 'footer.php'; ?>

    <!-- start scrollUp  -->
    <div id="scrollUp">
        <i class="fa fa-angle-up"></i>
    </div>
    <!-- End scrollUp  -->

    <!-- Search Modal Start -->
    <div aria-hidden="true" class="modal fade search-modal" role="dialog" tabindex="-1">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span class="flaticon-cross"></span>
        </button>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="search-block clearfix">
                    <form>
                        <div class="form-group">
                            <input class="form-control" placeholder="Search Here..." type="text">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Search Modal End -->

    <!-- modernizr js -->
    <script src="js/modernizr-2.8.3.min.js"></script>
    <!-- jquery latest version -->
    <script src="js/jquery.min.js"></script>
    <!-- bootstrap js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Menu js -->
    <script src="js/rsmenu-main.js"></script>
    <!-- op nav js -->
    <script src="js/jquery.nav.js"></script>
    <!-- owl.carousel js -->
    <script src="js/owl.carousel.min.js"></script>
    <!-- Slick js -->
    <script src="js/slick.min.js"></script>
    <!-- isotope.pkgd.min js -->
    <script src="js/isotope.pkgd.min.js"></script>
    <!-- imagesloaded.pkgd.min js -->
    <script src="js/imagesloaded.pkgd.min.js"></script>
    <!-- wow js -->
    <script src="js/wow.min.js"></script>
    <!-- Skill bar js -->
    <script src="js/skill.bars.jquery.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <!-- counter top js -->
    <script src="js/waypoints.min.js"></script>
    <!-- video js -->
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <!-- magnific popup js -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- Nivo slider js -->
    <script src="inc/custom-slider/js/jquery.nivo.slider.js"></script>
    <!-- plugins js -->
    <script src="js/plugins.js"></script>
    <!-- contact form js -->
    <script src="js/contact.form.js"></script>
    <!-- main js -->
    <script src="js/main.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var homeForm = document.querySelector(".free-consultation form[action='appointment-mail.php']");
            if (!homeForm) return;

            var mobileInput = homeForm.querySelector("input[name='mobile']");
            var displayDateInput = homeForm.querySelector(".home-consult-date");
            var dateInput = homeForm.querySelector("input[name='date']");
            var dateField = homeForm.querySelector(".date-field");
            var dateIcon = homeForm.querySelector(".date-icon");
            var blockedDateSet = new Set();

            function formatDate(value) {
                if (!value) return "";
                var parts = value.split("-");
                if (parts.length !== 3) return value;
                return parts[2] + "/" + parts[1] + "/" + parts[0];
            }

            if (mobileInput) {
                mobileInput.addEventListener("input", function () {
                    var value = this.value.replace(/[^0-9]/g, '');
                    if (value.length > 10) value = value.slice(0, 10);
                    if (value.length === 1 && !/[6-9]/.test(value)) value = '';
                    this.value = value;
                });
            }

            if (dateInput) {
                var today = new Date();
                var yyyy = today.getFullYear();
                var mm = String(today.getMonth() + 1).padStart(2, '0');
                var dd = String(today.getDate()).padStart(2, '0');
                var minDate = yyyy + "-" + mm + "-" + dd;
                dateInput.setAttribute("min", minDate);
                fetch("get-blocked-dates.php")
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        var list = (data && data.blocked_dates) ? data.blocked_dates : [];
                        list.forEach(function (d) { blockedDateSet.add(d); });
                    })
                    .catch(function () {});

                function openDatePicker() {
                    if (typeof dateInput.showPicker === "function") {
                        dateInput.showPicker();
                    } else {
                        dateInput.focus();
                        dateInput.click();
                    }
                }

                if (displayDateInput) {
                    displayDateInput.addEventListener("click", openDatePicker);
                }
                if (dateIcon) {
                    dateIcon.addEventListener("click", function (e) {
                        e.preventDefault();
                        openDatePicker();
                    });
                }
                if (dateField) {
                    dateField.addEventListener("click", function (e) {
                        if (e.target === dateInput) return;
                        openDatePicker();
                    });
                }

                dateInput.addEventListener("change", function () {
                    if (!this.value) return;
                    var selectedDate = new Date(this.value + "T00:00:00");
                    var day = selectedDate.getDay();
                    if (this.value < minDate || day === 0) {
                        alert("Please select a valid date (today/future, not Sunday).");
                        this.value = "";
                        if (displayDateInput) {
                            displayDateInput.value = "";
                        }
                        return;
                    }
                    if (blockedDateSet.has(this.value)) {
                        alert("This date is fully booked/blocked. Please choose another date.");
                        this.value = "";
                        if (displayDateInput) {
                            displayDateInput.value = "";
                        }
                        return;
                    }
                    if (displayDateInput) {
                        displayDateInput.value = formatDate(this.value);
                    }
                });
            }
        });
    </script>
</body>

</html>
