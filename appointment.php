<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Get an Appointment</title>


    <!-- Appointment Popup -->
    <div id="appointmentPopup" class="popup">
        <div class="popup-content">
            <span class="close" onclick="closePopup()">&times;</span>

            <h2>Get an Appointment</h2>

            <form action="appointment-mail.php" method="POST">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="tel" name="mobile" placeholder="Mobile Number" pattern="[6-9][0-9]{9}" maxlength="10"
                    required title="Enter valid 10-digit mobile number starting with 6,7,8 or 9">
                <script>
                    document.querySelector("input[name='mobile']").addEventListener("input", function () {
                        let value = this.value.replace(/[^0-9]/g, '');

                        if (value.length > 10) value = value.slice(0, 10);

                        if (value.length === 1 && !/[6-9]/.test(value)) {
                            value = '';
                        }

                        this.value = value;
                    });
                </script>


                <input type="date" name="date" id="appointmentDate" required>
                <script>
                    (function () {
                        const dateInput = document.querySelector("input[name='date']");
                        if (!dateInput) return;
                        const blockedDateSet = new Set();

                        const today = new Date();
                        const yyyy = today.getFullYear();
                        const mm = String(today.getMonth() + 1).padStart(2, '0');
                        const dd = String(today.getDate()).padStart(2, '0');
                        const minDate = `${yyyy}-${mm}-${dd}`;

                        dateInput.setAttribute('min', minDate);
                        fetch("get-blocked-dates.php")
                            .then(function (res) { return res.json(); })
                            .then(function (data) {
                                const list = (data && data.blocked_dates) ? data.blocked_dates : [];
                                list.forEach(function (d) { blockedDateSet.add(d); });
                            })
                            .catch(function () {});

                        dateInput.addEventListener("change", function () {
                            if (!this.value) return;

                            const selectedDate = new Date(this.value + "T00:00:00");
                            const day = selectedDate.getDay();

                            if (this.value < minDate) {
                                alert("Past dates are not allowed.");
                                this.value = "";
                                return;
                            }

                            if (day === 0) {
                                alert("Appointments are not available on Sundays. Please choose another date.");
                                this.value = "";
                                return;
                            }

                            if (blockedDateSet.has(this.value)) {
                                alert("This date is fully booked/blocked. Please choose another date.");
                                this.value = "";
                            }
                        });
                    })();
                </script>


                <textarea name="message" placeholder="Your Message"></textarea>

                <button type="submit">Submit Appointment</button>
            </form>
        </div>
    </div>
    <style>
        /* BODY & BACKGROUND */
        body {
            font-family: 'Arial', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        /* POPUP BACKDROP */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
        }

        /* POPUP CONTAINER */
        .popup-content {
            background: #ffffff;
            width: 450px;
            max-width: 90%;
            padding: 30px 35px;
            margin: 80px auto;
            border-radius: 12px;
            position: relative;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.3s ease-in-out;
        }

        /* POPUP HEADER */
        /* POPUP HEADER / FORM TITLE */
        .popup-content h2 {
            text-align: center;
            color: #6d7277;
            /* professional blue */
            font-size: 26px;
            margin-bottom: 25px;
            font-weight: 600;
            position: relative;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* UNDERLINE DESIGN */
        .popup-content h2::after {
            content: '';
            display: block;
            width: 80px;
            /* length of underline */
            height: 3px;
            /* thickness of underline */
            background: #007bff;
            /* underline color */
            margin: 8px auto 0;
            /* spacing below title */
            border-radius: 2px;
            /* smooth corners */
        }


        /* INPUT & TEXTAREA */
        .popup-content input,
        .popup-content textarea {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        /* FOCUS EFFECT */
        .popup-content input:focus,
        .popup-content textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
            outline: none;
        }

        /* BUTTON */
        .popup-content button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .popup-content button:hover {
            background: #0056b3;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        /* CLOSE BUTTON */
        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 26px;
            cursor: pointer;
            color: #555;
            transition: color 0.2s;
        }

        .close:hover {
            color: #007bff;
        }

        /* FADE IN ANIMATION */
        @keyframes fadeIn {
            0% {
                transform: translateY(-50px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* BUTTON TO OPEN POPUP */
        .open-btn {
            display: inline-block;
            margin: 50px auto;
            padding: 12px 25px;
            font-size: 18px;
            background: #007bff;
            color: #fff;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }

        .open-btn:hover {
            background: #0056b3;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }
    </style>
    <script>
        function openPopup() {
            document.getElementById("appointmentPopup").style.display = "block";
        }

        function closePopup() {
            document.getElementById("appointmentPopup").style.display = "none";
        }
    </script>
    </body>

</html>
