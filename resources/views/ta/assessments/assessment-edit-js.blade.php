<script>
    $(document).on("change", ".score", function() {
        let sum = 0;
        let grade;
        $(".score").each(function(){
            sum += +$(this).val();
        });

        if (sum >= 80) {
            grade = "A"
        } else if (sum >= 77 && sum < 80) {
            grade = "A-"
        } else if (sum >= 75 && sum < 77) {
            grade = "B+"
        } else if (sum >= 70 && sum < 75) {
            grade = "B"
        } else if (sum >= 66 && sum < 70) {
            grade = "B-"
        } else if (sum >= 61 && sum < 66) {
            grade = "C+"
        } else if (sum >= 55 && sum < 61) {
            grade = "C"
        } else if (sum >= 50 && sum < 55) {
            grade = "D+"
        } else if (sum >= 40 && sum < 50) {
            grade = "D"
        } else {
            grade = "E"
        }

        $(".total-score").val(`${sum} (${grade})`);
        $('.total-score-without-grade').html(sum);
    });


    $(document).ready(function () {
        let currentGfgStep, nextGfgStep, previousGfgStep
        let opacity
        let next = true
        let steps = $('.tab-pane').length

        $(".next-step").click(function () {

            currentGfgStep = $(this).closest('.tab-pane');
            nextGfgStep = $(this).closest('.tab-pane').next();

            $('input[required]', $(this).closest('.tab-pane')).each(function () {
                next = true
                if ($(this).val() === '') {
                    next = false
                }
            });

            $('textarea[required]', $(this).closest('.tab-pane')).each(function () {
                next = true
                if ($(this).val() === '') {
                    next = false
                }
            });

            let isPassed = $('input[name="is_passed"]:checked').length > 0;
            if (!isPassed) next = false;

            if (next) {
                $(".nav .nav-item .nav-link").eq($(".tab-pane").index(nextGfgStep)).addClass("active");
                $(".nav .nav-item .nav-link").eq($(".tab-pane").index(currentGfgStep)).removeClass(
                    "active");

                $(".tab-content .tab-pane").eq($(".tab-pane").index(nextGfgStep)).addClass(
                    "active show");
                $(".tab-content .tab-pane").eq($(".tab-pane").index(currentGfgStep)).removeClass(
                    "active show");

            } else {
                alert("Masih ada input yang belum terisi.");
            }
        });

        $(".previous-step").click(function () {
            currentGfgStep = $(this).closest('.tab-pane');
            previousGfgStep = $(this).closest('.tab-pane').prev();

            $(".nav .nav-item .nav-link").eq($(".tab-pane").index(currentGfgStep)).removeClass(
                "active");
            $(".nav .nav-item .nav-link").eq($(".tab-pane").index(previousGfgStep)).addClass("active");

            $(".tab-content .tab-pane").eq($(".tab-pane").index(currentGfgStep)).removeClass(
                "active show");
            $(".tab-content .tab-pane").eq($(".tab-pane").index(previousGfgStep)).addClass(
                "active show");
        });

    });

</script>
