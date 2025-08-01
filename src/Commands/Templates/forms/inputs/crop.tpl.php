<fieldset>
    <div class="g12 display-inblock">
        <div class="g2 float-left">
            <input class="g12" type="checkbox" id="crop" name="crop" value="1">
        </div>
        <div class="g10 float-left">
            <label for="crop">Crop image</label>
        </div>
    </div>
    <div id=childs_crop class="g12 display-none">
        <div class="g6 float-left">

            <div class="g12">
                <label for="cropx">Select a new width:</label>
            </div>
            <div class="g12">
                <input class="g12 margin-small" type="number" id="cropx" name="cropx" value="" placeholder="<?= $width; ?>" max="<?= $width; ?>"
                    min="1" step="1">
            </div>
        </div>
        <div class="g6 float-left">
            <div class="g12">
                <label for="cropy">Select a new height:</label>
            </div>
            <div class="g12">
                <input class="g12 margin-small" type="number" id="cropy" name="cropy" value="" placeholder="<?= $height; ?>"
                    max="<?= $height; ?>" min="1" step="1">
            </div>
        </div>
        <div class="g12 display-inblock">
            <div class="g12 float-center">
                <input id="custom" class="g1" type="hidden" id="cropping" name="cropping" value="">
            </div>
            <div class="g12 float-center">
                <input class="g1" type="radio" id="cropping" name="cropping" value="TOP_LEFT">
                <input class="g1" type="radio" id="cropping" name="cropping" value="TOP_CENTER">
                <input class="g1" type="radio" id="cropping" name="cropping" value="TOP_RIGTH">
            </div>
            <div class="g12 float-center">
                <input class="g1" type="radio" id="cropping" name="cropping" value="MIDDLE_LEFT">
                <input class="g1" type="radio" id="cropping" name="cropping" value="MIDDLE_CENTER">
                <input class="g1" type="radio" id="cropping" name="cropping" value="MIDDLE_RIGTH">
            </div>
            <div class="g12 float-center">
                <input class="g1" type="radio" id="cropping" name="cropping" value="BOTTOM_LEFT">
                <input class="g1" type="radio" id="cropping" name="cropping" value="BOTTOM_CENTER">
                <input class="g1" type="radio" id="cropping" name="cropping" value="BOTTOM_RIGTH">
            </div>
        </div>
    </div>
</fieldset>
<script>
    $("#crop").on("change", function (e, s) {
        if ($(this).is(":checked")) {
            $("#childs_crop input").removeAttr("disabled");
            $("#childs_crop").show();
        } else {
            $("#childs_crop input").attr("disabled", "disabled");
            $("#childs_crop").hide();
        }
    });
</script>