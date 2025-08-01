<fieldset>
    <div class="g12 display-inblock">
        <div class="g2 float-left">
            <input class="g12" type="checkbox" id="size" name="size" value="1">
        </div>
        <div class="g10 float-left">
            <label for="size">Resize image</label>
        </div>
    </div>
    <div id=childs_size class="g12 display-none">
        <div class="g6 float-left">

            <div class="g12">
                <label for="size">Select a new width:</label>
            </div>
            <div class="g12">
                <input class="g12 margin-small" type="number" id="size" name="size" value=""
                    placeholder="<?= $width; ?>" max="<?= $width; ?>" min="1" step="1">
            </div>
        </div>
        <div class="g6 float-left">
            <div class="g12">
                <label for="size">Select a new height:</label>
            </div>
            <div class="g12">
                <input class="g12 margin-small" type="number" id="height" name="height" value=""
                    placeholder="<?= $height; ?>" max="<?= $height; ?>" min="1" step="1">
            </div>
        </div>
    </div>
</fieldset>
<script>
    $("#size").on("change", function (e, s) {
        if ($(this).is(":checked")) {
            $("#childs_size input").removeAttr("disabled");
            $("#childs_size").show();
        } else {
            $("#childs_size input").attr("disabled", "disabled");
            $("#childs_size").hide();
        }
    });
</script>