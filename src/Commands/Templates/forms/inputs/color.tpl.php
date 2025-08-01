<fieldset>
    <div class="g12 display-inblock">
        <div class="g2 float-left">
            <input class="g12" type="checkbox" id="color_change" name="color_change" value="1">
        </div>
        <div class="g10">
            <label for="color_change">Change color</label>
        </div>
    </div>
    <div id="color_childs" class="g12 display-none">
        <div class="l-g6 g6 m-g12 float-left">
            <label class="g12" for="color">Select origin color:</label><br>
            <input type="color" id="color" name="color" value="">
        </div>
        <div class="l-g6 g6 m-g12 float-left">
            <label class="g12" for="tocolor">Select destiny remove:</label><br>
            <input type="color" id="tocolor" name="tocolor" value="">
        </div>
         <div class="l-g6 g6 m-g12 float-left">
            <label for="bgtolerance">Select the comparing tolerance:</label><br>
            <input class="g12" type="range" min="0" max="25" step="1" id="tolerance" name="tolerance" value="15">
        </div>
    </div>
</fieldset>
<script>
    $("#color_change").on("change", function (e, s) {
        if ($(this).is(":checked")) {
            $("#color_childs input").removeAttr("disabled");
            $("#color_childs").show();
        } else {
            $("#color_childs input").attr("disabled", "disabled");
            $("#color_childs").hide();
        }
    });
</script>