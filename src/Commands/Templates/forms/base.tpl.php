<div class="g12 padding-medium">
    <form action="" method="post" enctype="multipart/form-data">
        <fieldset>
            <legend>Colors</legend>
            <?= $this->fetch('forms/inputs/bgcolor'); ?>
            <?= $this->fetch('forms/inputs/color'); ?>
            <?php //= $this->fetch('forms/inputs/grey'); ?>
        </fieldset>

        <fieldset>
            <legend>Filters</legend>
            <?= $this->fetch('forms/inputs/filters'); ?>
        </fieldset>

        <fieldset>
            <legend>Effects</legend>
            <?= $this->fetch('forms/inputs/noise'); ?>
            <?= $this->fetch('forms/inputs/watermark'); ?>
            <?= $this->fetch('forms/inputs/transform'); ?>
        </fieldset>

        <fieldset>
            <legend>Sizes</legend>
            <?= $this->fetch('forms/inputs/size', ['image' => $entity ?? '', 'width' => $width, 'height' => $height]); ?>
            <?= $this->fetch('forms/inputs/crop', ['image' => $entity ?? '', 'width' => $width, 'height' => $height]); ?>
        </fieldset>

        <div class="g12">
            <div class="g6 m-g12 float-left">
                <label for="format">Select a final format:</label>
            </div>
            <div class="g6 m-g12 float-left">
                <select id="format" name="format">
                    <option value="image/png" <?= ($mimetype == 'image/png') ? 'selected="selected"' : ''; ?>>PNG</option>
                    <option value="image/webp" <?= ($mimetype == 'image/webp') ? 'selected="selected"' : ''; ?>>WEBP
                    </option>
                    <option value="image/avif" <?= ($mimetype == 'image/avif') ? 'selected="selected"' : ''; ?>>AVIF
                    </option>
                    <option value="image/jpeg" <?= ($mimetype == 'image/jpeg') ? 'selected="selected"' : ''; ?>>JPEG
                    </option>
                    <option value="image/bmp" <?= ($mimetype == 'image/bmp') ? 'selected="selected"' : ''; ?>>BMP
                    </option>
                    <option value="image/x-tga" <?= ($mimetype == 'image/x-tga') ? 'selected="selected"' : ''; ?>>TGA
                    </option>
                    <option value="image/xpm" <?= ($mimetype == 'image/xpm') ? 'selected="selected"' : ''; ?>>XPM
                    </option>
                    <?php if (false): ?>
                        <option value="image/xbm" <?= ($mimetype == 'image/xbm') ? 'selected="selected"' : ''; ?>>XBM
                        </option>
                        <option value="image/vnd.wap.wbmp" <?= ($mimetype == 'image/vnd.wap.wbmp') ? 'selected="selected"' : ''; ?>>WBMP
                        </option>
                        <option value="image/gd" <?= ($mimetype == 'image/gd') ? 'selected="selected"' : ''; ?>>GD
                        </option>
                        <option value="image/gd2" <?= ($mimetype == 'image/gd2') ? 'selected="selected"' : ''; ?>>GD2
                        </option>
                    <?php endif; ?>
                </select>
            </div>
        </div>
        <?php if (!empty($image)): ?>
            <div class="g12">
                <input type="hidden" id="image" name="image"
                    value="data:<?= $mimetype; ?>;base64,<?= base64_encode($image); ?>">
            </div>
            <input type="submit" value="Submit">
        <?php endif; ?>
    </form>
</div>