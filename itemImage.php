<?php
// Универсальная выдача иконок предметов для сумки, экипировки и карточек.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$file = __DIR__ . '/images/items/' . $id . '.png';

header('Content-Type: image/png');
header('Cache-Control: public, max-age=86400');

if ($id > 0 && is_file($file) && is_readable($file) && function_exists('imagecreatefrompng')) {
    $image = @imagecreatefrompng($file);
    if ($image !== false) {
        imagealphablending($image, true);
        imagesavealpha($image, true);
        imagepng($image);
        imagedestroy($image);
        exit;
    }
}

// Не отдаём пустой ответ/битое изображение, если конкретного файла нет.
if (function_exists('imagecreatetruecolor')) {
    $image = imagecreatetruecolor(50, 50);
    imagealphablending($image, false);
    imagesavealpha($image, true);
    $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
    imagefill($image, 0, 0, $transparent);
    imagealphablending($image, true);
    $frame = imagecolorallocate($image, 115, 115, 115);
    $fill = imagecolorallocatealpha($image, 55, 55, 55, 25);
    $text = imagecolorallocate($image, 210, 210, 210);
    imagefilledrectangle($image, 5, 5, 44, 44, $fill);
    imagerectangle($image, 5, 5, 44, 44, $frame);
    imagefilledrectangle($image, 15, 13, 34, 36, $frame);
    imagefilledrectangle($image, 18, 16, 31, 33, $fill);
    imagestring($image, 3, 21, 19, '?', $text);
    imagepng($image);
    imagedestroy($image);
}
exit;
?>