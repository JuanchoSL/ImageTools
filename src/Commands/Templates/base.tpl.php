<!DOCTYPE html>
<html>

<head>
    <base href="<?= $url; ?>">
    <title>Image Tools</title>
    <link rel="stylesheet" href="/assets/css/tweb.css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
    <script src="/assets/js/onload.js"></script>
</head>

<body>
    <div class="g12 display-inblock padding-medium">
        <div class="g4 float-left">
            <?= $content; ?>
        </div>
        <div class="g8 float-left">
            <?php if (empty($image)): ?>
                &nbsp;
                <form action="" method="post" enctype="multipart/form-data" id="upload">
                    <?= $this->fetch('forms/inputs/file'); ?>
                </form>
                <script>
                    $("#myfile").on("change", function () {
                        $(this).hide();
                        $("#upload").submit();
                    });
                </script>
            <?php else: ?>
                <div id="draggables" class="g12 txt-align-center padding-medium bg-grey">
                    <div id="resizable" class="bg-red">
                    <div id="draggable" style="background-color: rgba(0,0,0,63)">
                        </div>
                    </div>
                    <img id="image_container" class="border-1" style="max-width: 100%"
                        src="data:<?= $mimetype; ?>;base64, <?= base64_encode((string) $image); ?>" />
                    <script>
                        $("#image_container").on("mousemove", function (event) {
                            iniX = document.getElementById("image_container").offsetLeft;
                            iniY = document.getElementById("image_container").offsetTop;
                            var imageCoords = "( " + (event.pageX - iniX) + ", " + (event.pageY - iniY) + " )";
                            var pageCoords = "( " + event.pageX + ", " + event.pageY + " )";
                            var clientCoords = "( " + event.clientX + ", " + event.clientY + " )";
                            //$("span").first().text("( event.pageX, event.pageY ) : " + pageCoords);
                            $("span").last().text("( X, Y ) : " + imageCoords);
                            $("#image_container").on("mousedown", function (event) {
                                if ($("#custom").val() == '') {
                                    org_x = (event.pageX - iniX);
                                    org_y = (event.pageY - iniY);
                                    $("#custom").val(org_y + "_" + org_x)
                                } else {
                                    $("#cropx").val((event.pageX - iniX - org_x))
                                    $("#cropy").val((event.pageY - iniY - org_y))
                                }

                            });
                        });
                    </script>
                </div>
                <div class="g12 txt-align-center margin-medium">
                    <div class="g4 float-left">
                        <a href="?prev=1" title="Undo"
                            class="bg-darkgreen bg-green-hover padding-medium nodecoration txt-white round-corner-small">Undo</a>
                    </div>
                    <div class="g4 float-left">
                        <p>
                            <span>Move the mouse over the div.</span><br>
                            <span>&nbsp;</span>
                        </p>
                    </div>
                    <div class="g4 float-left"></div>
                    <a href="/" title="Reset"
                        class="bg-darkgreen bg-green-hover padding-medium nodecoration txt-white round-corner-small">Reset</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    </div>
</body>

</html>