<?php
include './system/common.php';
include './system/functions.php';

$g = (int)($_GET['g'] ?? 0);
if ($g < 0 || $g > 1) $g = 0;

// The bg query parameter accepts pet IDs 0-6 and the original named modes.
$petBackgroundAliases = [
    'dragon' => '1',
    'hydra' => '2',
    'cerberus' => '3',
    'beast' => '4',
    'tiger' => '4',
    'panther' => '4',
    'griffin' => '5',
    'phoenix' => '6',
];
$namedBackgrounds = ['battle', 'arena', 'coliseum', 'altars'];
$bg = strtolower(trim((string)($_GET['bg'] ?? '0')));
if (isset($petBackgroundAliases[$bg])) $bg = $petBackgroundAliases[$bg];
if (!preg_match('/^[0-6]$/', $bg) && !in_array($bg, $namedBackgrounds, true)) $bg = '0';

$basePath = './images/maneken/'.$g.'.png';
if (!is_file($basePath)) $basePath = './images/maneken/0.png';
$baseImage = is_file($basePath) ? @imagecreatefrompng($basePath) : false;

if (!$baseImage) {
    http_response_code(404);
    exit;
}

// The existing bg/1..4 PNGs are complete mannequin scene renders (the
// character is already painted into each image), not empty background plates.
// Use the selected scene as the canvas directly; overlaying the base mannequin
// again would duplicate the character. If a scene is unavailable, retain the
// plain base mannequin as the fallback.
$otherGender = $g === 1 ? 0 : 1;
$backgroundCandidates = [
    './images/maneken/'.$g.'/bg/'.$bg.'.png',
    './images/maneken/'.$otherGender.'/bg/'.$bg.'.png',
];
if ($bg !== '0') {
    $backgroundCandidates[] = './images/maneken/'.$g.'/bg/0.png';
    $backgroundCandidates[] = './images/maneken/'.$otherGender.'/bg/0.png';
}

$image = false;
foreach ($backgroundCandidates as $candidate) {
    if (!is_file($candidate)) continue;
    $image = @imagecreatefrompng($candidate);
    if ($image) break;
}
if (!$image) {
    $image = $baseImage;
} else {
    imagedestroy($baseImage);
}

$width = imagesx($image);
$height = imagesy($image);

$slots = [7, 8, 3, 1, 2, 4, 6, 5];
foreach ($slots as $slot) {
    $itemId = (int)($_GET['w_'.$slot] ?? 0);
    if ($itemId <= 0) continue;

    $itemResult = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$itemId.'"');
    $item = $itemResult ? mysql_fetch_array($itemResult) : false;
    $itemPath = './images/maneken/'.$g.'/'.$itemId.'.png';

    if ($item && (int)$item['w'] === $slot && is_file($itemPath)) {
        $layer = @imagecreatefrompng($itemPath);
        if ($layer) {
            imagealphablending($image, true);
            imagecopy($image, $layer, 0, 0, 0, 0, min($width, imagesx($layer)), min($height, imagesy($layer)));
            imagedestroy($layer);
        }
    }
}

header('Content-Type: image/jpeg');
imagejpeg($image, null, 90);
imagedestroy($image);
?>