<fieldset>
    <div class="g12 display-inblock">
        <div class="g2 float-left">
            <input class="g12" type="checkbox" id="filter" name="filter" value="1" class="float-left">
        </div>
        <div class="g10 float-left">
            <label for="filter">Apply a filter</label>
        </div>
        <div id="filter_childs" class="g12 float-left display-none">
            <select id="filter" name="filter" class="">
                <option value="" selected="selected">Select a filter to apply</option>
                <option value="IMG_FILTER_NEGATE">Negative</option>
                <option value="IMG_FILTER_GRAYSCALE">Gray scale</option>
                <option value="IMG_FILTER_EDGEDETECT">Detect edges</option>
                <option value="IMG_FILTER_EMBOSS">Embosser</option>
                <option value="IMG_FILTER_GAUSSIAN_BLUR">Blur (Gaussian)</option>
                <option value="IMG_FILTER_MEAN_REMOVAL">Mean removal</option>
            </select>
        </div>
    </div>
</fieldset>
<script>
    $("#filter").on("change", function (e, s) {
        if ($(this).is(":checked")) {
            $("#filter_childs input").removeAttr("disabled");
            $("#filter_childs").show();
        } else {
            $("#filter_childs input").attr("disabled", "disabled");
            $("#filter_childs").hide();
        }
    });
</script>