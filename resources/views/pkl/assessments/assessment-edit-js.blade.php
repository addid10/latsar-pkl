<script>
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
