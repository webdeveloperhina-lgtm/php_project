<style>
.admin-footer{
    text-align:center;
    padding:15px;
    margin-top:30px;
    font-size:17px;
    color:#777;
    background:#000;
    border-top:1px solid #eee;
    font-family:'Segoe UI', Arial;
}
</style>

<div class="admin-footer">
    &copy; <?= date('Y') ?> Advocate Dhaval | All Rights Reserved
    <br>
    Powered by Adplus Web Technology
</div>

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
