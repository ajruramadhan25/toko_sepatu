<?php
$img = imagecreatetruecolor(360, 360);
$white = imagecolorallocate($img, 255, 255, 255);
$black = imagecolorallocate($img, 0, 0, 0);
imagefilledrectangle($img, 0, 0, 360, 360, $white);
for ($x = 0; $x < 360; $x += 30) {
    for ($y = 0; $y < 360; $y += 30) {
        if ((($x + $y) / 30) % 2 === 0) {
            imagefilledrectangle($img, $x, $y, $x + 30, $y + 30, $black);
        }
    }
}
imagefilledrectangle($img, 20, 20, 80, 80, $white);
imagefilledrectangle($img, 40, 40, 60, 60, $black);
imagefilledrectangle($img, 260, 20, 340, 80, $white);
imagefilledrectangle($img, 280, 40, 320, 60, $black);
imagefilledrectangle($img, 20, 260, 80, 340, $white);
imagefilledrectangle($img, 40, 280, 60, 320, $black);
$fontColor = $black;
imagestring($img, 5, 130, 160, 'QRIS', $fontColor);
imagepng($img, __DIR__ . '/../public/qris.png');
imagedestroy($img);
