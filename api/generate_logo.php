<?php
require __DIR__ . '/../config.php';

$width = 500;
$height = 100;
$img = imagecreatetruecolor($width, $height);
imagesavealpha($img, true);
$transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
imagefill($img, 0, 0, $transparent);

$accent = imagecolorallocate($img, 230, 126, 34);
$white = imagecolorallocate($img, 255, 255, 255);
$dark = imagecolorallocate($img, 240, 240, 245);
$gray = imagecolorallocate($img, 102, 102, 119);

// Rounded rect background for icon
$radius = 12;
$bx1 = 8; $by1 = 12; $bx2 = 72; $by2 = 88;
imagefilledrectangle($img, $bx1 + $radius, $by1, $bx2 - $radius, $by2, $accent);
imagefilledrectangle($img, $bx1, $by1 + $radius, $bx2, $by2 - $radius, $accent);
imagefilledellipse($img, $bx1 + $radius, $by1 + $radius, $radius*2, $radius*2, $accent);
imagefilledellipse($img, $bx2 - $radius, $by1 + $radius, $radius*2, $radius*2, $accent);
imagefilledellipse($img, $bx1 + $radius, $by2 - $radius, $radius*2, $radius*2, $accent);
imagefilledellipse($img, $bx2 - $radius, $by2 - $radius, $radius*2, $radius*2, $accent);

// "V" letter
$fontBold = 'C:\Windows\Fonts\arialbd.ttf';
$fontRegular = 'C:\Windows\Fonts\arial.ttf';
imagettftext($img, 36, 0, 20, 62, $white, $fontBold, 'V');

// Brand name
imagettftext($img, 38, 0, 90, 56, $dark, $fontBold, 'VOKRA');
imagettftext($img, 12, 0, 92, 78, $gray, $fontRegular, 'DTF PRINT STUDIO');

// Orange underline
imagefilledrectangle($img, 90, 82, 310, 84, $accent);

imagepng($img, __DIR__ . '/../assets/img/logo_for_pdf.png');
imagedestroy($img);

echo "Logo generated: " . filesize(__DIR__ . '/../assets/img/logo_for_pdf.png') . " bytes\n";
