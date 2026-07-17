<!-- Footer Start -->
<footer id="rs-footer" class="rs-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12 col-sm-12 footer-widget-one md-mb-50">
                    <div class="about-widget">
                        <a href="index.html">
                            <img src="images/logo.png" alt="Footer Logo">
                        </a>
                        <div class="footer-info">
                            <p class="footer-desc">At Dhaval Patel Associates we aim to deliver innovative and pragmatic
                                outcomes for our clients, with integrity and commitment, to meet the needs and
                                intentions of its clients.</p>
                            <p class="footer-desc">At Dhaval Patel Associates we have experienced lawyers who are able
                                to assist you to find practical solutions to your matters and help you to achieve the
                                best possible outcome.</p>
                        </div>
                        <ul class="social-links">
                            <li><a href="https://www.facebook.com/"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="https://twitter.com/"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="https://www.pinterest.com/"><i class="fa fa-pinterest-p"></i></a></li>
                            <li><a href="https://www.linkedin.com/"><i class="fa fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12 footer-widget-two md-mb-50">
                    <h5 class="footer-title">Quick Contact Info</h5>
                    <div class="desc mb-24">Dhaval Patel Associates is a full service Law Firm based in Ahmedabad. long
                        established Practice since 1995. The Firm's approach rests on following the traditions of
                        integrity and commitment with an aim to deliver innovative and pragmatic legal solutions to its
                        clients.</div>
                    <ul class="footer-address">
                        <li><i class="fa fa-globe"></i><span>32, Astha complex, Opp. RTO, Nr.Collecter Office, Subhash
                                Bridge, Ahmedabad-380027, Gujarat, India.</span></li>
                        <li>
                            <i class="fa fa-phone"></i>
                            <a href="https://wa.me/919825064643" target="_blank">098250 64643</a>,
                            <a href="https://wa.me/918140233303" target="_blank">81402 33303</a>
                        </li>
                        <li>
                            <i class="fa fa-envelope"></i>
                            <a href="https://mail.google.com/mail/?view=cm&to=dppatelassociate@yahoo.co.in"
                                target="_blank">
                                dppatelassociate@yahoo.co.in
                            </a>
                        </li>
                        <li><i class="fa fa-clock-o"></i>Mon Fri: 09:00 - 15:00</li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12 footer-widget-four">
                    <h5 class="footer-title">Law & Legal Insights</h5>
                    <p class="desc">We denounce with righteous indignation and dislike men who are so beguiled and
                        demoralized by the charms.</p>
                    <p class="desc">Righteous indignation and dislike men who are so the charms.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="copyright text-center">
                <p>&copy; Advocate Dhaval | All Rights Reserved
                    <br>
                    Powered by Adplus Web Technology
                </p>
            </div>
        </div>
    </div>
</footer>
<script>
    (function () {
        function toIso(dateObj) {
            var y = dateObj.getFullYear();
            var m = String(dateObj.getMonth() + 1).padStart(2, '0');
            var d = String(dateObj.getDate()).padStart(2, '0');
            return y + '-' + m + '-' + d;
        }

        function isSunday(isoDate) {
            var dt = new Date(isoDate + 'T00:00:00');
            return dt.getDay() === 0;
        }

        function attachDateRules() {
            var todayIso = toIso(new Date());
            var dateInputs = document.querySelectorAll('input[type="date"]');

            dateInputs.forEach(function (input) {
                input.setAttribute('min', todayIso);

                input.addEventListener('change', function () {
                    if (!this.value) return;

                    if (this.value < todayIso) {
                        alert('Past dates are not allowed.');
                        this.value = '';
                        return;
                    }

                    if (isSunday(this.value)) {
                        alert('Sunday is not allowed. Please select another date.');
                        this.value = '';
                    }
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', attachDateRules);
        } else {
            attachDateRules();
        }
    })();
</script>
</body>

</html>
<!-- Footer End -->