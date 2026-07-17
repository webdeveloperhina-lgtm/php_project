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
</head>


<!-- Preloader area start here   -->
<div id="loading" class="image-preloader">
    <div class="loader"><img src="images/logo1.png" alt=""></div>
</div>
<!--End preloader here -->

<!--Full width header Start-->
<div class="full-width-header header-transparent2">
    <!--Header Start-->
    <header id="rs-header" class="rs-header">
        <!-- Menu Start -->
        <div class="menu-area menu-sticky">
            <div class="top-part hidden-md">
                <div class="container">
                    <div class="row rs-vertical-middle">
                        <div class="col-md-3">
                            <div class="logo-area">
                                <a href="index.php"><img src="images/logo.png" alt="logo"></a>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <ul class="info-address">
                                <li>
                                    <div class="address">
                                        <div class="icon-part">
                                            <i class="flaticon-call"></i>
                                        </div>
                                        <div class="content-part">
                                            <span class="title">Call Us:</span>
                                            <a href="https://wa.me/917927559812?text=Hello%2C%20I%20need%20a%20legal%20consultation." target="_blank" rel="noopener noreferrer" class="top-link" aria-label="Chat on WhatsApp">
                                                079-2755 9812
                                            </a>

                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="address">
                                        <div class="icon-part">
                                            <i class="flaticon-email"></i>
                                        </div>
                                        <div class="content-part">
                                            <span class="title">E-mail:</span>
                                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=dppatelassociate@yahoo.co.in&su=Legal%20Consultation%20Request" target="_blank" rel="noopener noreferrer" class="top-link">
                                                <i class="fa fa-envelope"></i> dppatelassociate@yahoo.co.in
                                            </a>

                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="address">
                                        <div class="icon-part">
                                            <i class="flaticon-location"></i>
                                        </div>
                                        <div class="content-part">
                                            <span class="title">Opening Hours:</span>
                                            <p class="margin-0 white-color">9:00 AM - 05:00 PM</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="menu-part">
                <div class="container">
                    <div class="row rs-vertical-middle">
                        <div class="col-lg-8">
                            <div class="logo-md">
                                <div class="logo-area">
                                    <a href="index.php"><img src="images/logo.png" alt="logo"></a>
                                </div>
                            </div>
                            <div class="main-menu">
                                <a class="rs-menu-toggle rs-menu-toggle-close"><i class="fa fa-bars"></i></a>
                                <nav class="rs-menu rs-menu-close">
                                    <ul class="nav-menu">
                                        <li><a href="index.php">Home</a></li>
                                        <li><a href="about.php">About Us</a></li>
                                        <li><a href="practice-areas.php">Practice Areas</a></li>
                                        <li><a href="our-team.php">Our Team</a></li>
                                        <li><a href="blog2.php">Blog</a></li>
                                        <li><a href="case-track.php">Track Case</a></li>
                                        <li><a href="contact.php">Contact</a></li>
                                    </ul> <!-- //.nav-menu -->
                                </nav>
                            </div> <!-- //.main-menu -->
                        </div>
                       <!-- get an appointment -->
                        <div class="btn-part hidden-md" style="margin-left:auto; padding-right:15px;">
                            <a href="javascript:void(0)" class="btn" onclick="openPopup(); return false;">GET AN APPOINTMENT</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>
<!-- Menu End -->
</header>
<!--Header End-->
</div>
<!--Full width header End-->

<div id="appointmentPopup" class="popup">
    <div class="popup-content">
        <span class="close" onclick="closePopup()">&times;</span>
        <h2>Get an Appointment</h2>
        <form action="appointment-mail.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="tel" name="mobile" placeholder="Mobile Number" pattern="[6-9][0-9]{9}" maxlength="10" required title="Enter valid 10-digit mobile number">
            <input type="date" name="date" required>
            <div class="popup-time-row">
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
                <select name="appointment_minute" required>
                    <option value="">Minute</option>
                    <option value="00">00</option>
                    <option value="15">15</option>
                    <option value="30">30</option>
                    <option value="45">45</option>
                </select>
                <select name="appointment_ampm" required>
                    <option value="AM">AM</option>
                    <option value="PM">PM</option>
                </select>
            </div>
            <textarea name="message" placeholder="Your Message"></textarea>
            <input type="hidden" name="source" value="header_popup">
            <button type="submit">Submit Appointment</button>
        </form>
    </div>
</div>

<style>
    .popup {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px 12px;
        overflow-y: auto;
    }
    .popup-content {
        background: #fff;
        width: 450px;
        max-width: 90%;
        padding: 30px 35px;
        margin: 0;
        border-radius: 12px;
        position: relative;
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        max-height: calc(100vh - 40px);
        overflow-y: auto;
    }
    .popup-content h2 {
        text-align: center;
        color: #6d7277;
        font-size: 26px;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .popup-content h2::after {
        content: '';
        display: block;
        width: 80px;
        height: 3px;
        background: #007bff;
        margin: 8px auto 0;
        border-radius: 2px;
    }
    .popup-content input,
    .popup-content select,
    .popup-content textarea {
        width: 100%;
        padding: 12px 15px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }
    .popup-content button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }
    .popup-content button:hover {
        background: #0056b3;
    }
    .popup-time-row {
        display: flex;
        gap: 8px;
    }
    .popup-time-row select {
        margin: 0;
    }
    .popup .close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 26px;
        cursor: pointer;
        color: #555;
    }
    .popup .close:hover {
        color: #007bff;
    }
</style>

<script>
    function openPopup() {
        var el = document.getElementById("appointmentPopup");
        if (el) el.style.display = "flex";
    }

    function closePopup() {
        var el = document.getElementById("appointmentPopup");
        if (el) el.style.display = "none";
    }

    document.addEventListener("DOMContentLoaded", function () {
        var mobileInput = document.querySelector("#appointmentPopup input[name='mobile']");
        var dateInput = document.querySelector("#appointmentPopup input[name='date']");
        var blockedDateSet = new Set();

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
            var mm = String(today.getMonth() + 1).padStart(2, "0");
            var dd = String(today.getDate()).padStart(2, "0");
            var minDate = yyyy + "-" + mm + "-" + dd;
            dateInput.setAttribute("min", minDate);

            fetch("get-blocked-dates.php")
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    var list = (data && data.blocked_dates) ? data.blocked_dates : [];
                    list.forEach(function (d) { blockedDateSet.add(d); });
                })
                .catch(function () {});

            dateInput.addEventListener("change", function () {
                if (!this.value) return;

                var selectedDate = new Date(this.value + "T00:00:00");
                var day = selectedDate.getDay();
                if (this.value < minDate || day === 0) {
                    alert("Please select a valid date (today/future, not Sunday).");
                    this.value = "";
                    return;
                }
                if (blockedDateSet.has(this.value)) {
                    alert("This date is fully booked/blocked. Please choose another date.");
                    this.value = "";
                }
            });
        }
    });
</script>
