<fieldset>
    <div class="g12 display-inblock">
        <div class="g2 float-left">
            <input class="g12" type="checkbox" id="mark" name="mark" value="1">
        </div>
        <div class="g10 float-left">
            <label for="mark">Apply signature or watermark</label>
        </div>
    </div>
    <div id="mark_childs" class="display-none">
        <div class="g12 display-inblock">
            <div class="l-g6 g6 m-g12 float-left">
                <label class="g12" for="colortext">Select a color for text:</label><br>
                <input type="color" id="colortext" name="colortext" value="">
            </div>
            <div class="l-g6 g6 m-g12 float-left">
                <label for="alpha">Select the transparency level:</label><br>
                <input class="g12" type="range" min="0" max="127" step="1" id="alpha" name="alpha" value="63">
            </div>
        </div>
        <div class="g12 display-none">
            <label for="rotation">Select the rotation:</label>
        </div>
        <div class="g12 display-none">
            <input type="range" min="-90" max="90" step="1" id="rotation" name="rotation" value="0">
        </div>
        <div class="g12">
            <input class="g12" type="text" id="mark" name="mark" value="" placeholder="Enter the text">
        </div>
        <div class="g12 display-inblock">
            <div class="g12 float-center">
                <input class="g1" type="radio" id="position" name="position" value="TOP_LEFT">
                <input class="g1" type="radio" id="position" name="position" value="TOP_CENTER">
                <input class="g1" type="radio" id="position" name="position" value="TOP_RIGTH">
            </div>
            <div class="g12 float-center">
                <input class="g1" type="radio" id="position" name="position" value="MIDDLE_LEFT">
                <input class="g1" type="radio" id="position" name="position" value="MIDDLE_CENTER">
                <input class="g1" type="radio" id="position" name="position" value="MIDDLE_RIGTH">
            </div>
            <div class="g12 float-center">
                <input class="g1" type="radio" id="position" name="position" value="BOTTOM_LEFT">
                <input class="g1" type="radio" id="position" name="position" value="BOTTOM_CENTER">
                <input class="g1" type="radio" id="position" name="position" value="BOTTOM_RIGTH">
            </div>
        </div>
    </div>
</fieldset>
<script>
    $("#mark").on("change", function (e, s) {
        if ($(this).is(":checked")) {
            $("#mark_childs input").removeAttr("disabled");
            $("#mark_childs").show();
        } else {
            $("#mark_childs input").attr("disabled", "disabled");
            $("#mark_childs").hide();
        }
    });
</script>