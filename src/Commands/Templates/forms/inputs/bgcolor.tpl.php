<fieldset>
    <div class="g12 display-inblock">
        <div class="g2 float-left">
            <input class="g12" type="checkbox" id="remove_color" name="remove_color" value="1">
        </div>
        <div class="g10">
            <label for="alpha">Remove color</label>
        </div>
    </div>
    <div id="bgcolor_childs" class="g12 display-none">
        <div class="l-g6 g6 m-g12 float-left">
            <label class="g12" for="bgcolor">Select a color to remove:</label><br>
            <input type="color" id="bgcolor" name="bgcolor" value="">
        </div>
        <div class="l-g6 g6 m-g12 float-left">
            <label for="bgtolerance">Select the comparing tolerance:</label><br>
            <input class="g12" type="range" min="0" max="25" step="1" id="bgtolerance" name="bgtolerance" value="10">
        </div>
    </div>
</fieldset>
<script>
    $("#remove_color").on("change", function (e, s) {
        if ($(this).is(":checked")) {
            $("#bgcolor_childs input").removeAttr("disabled");
            $("#bgcolor_childs").show();
        } else {
            $("#bgcolor_childs input").attr("disabled", "disabled");
            $("#bgcolor_childs").hide();
        }
    });
</script>