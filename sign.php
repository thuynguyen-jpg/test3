<?php
error_reporting(0);
ini_set('display_errors', 0);

// Paths
$bgPath  = __DIR__ . "/img/sign.jpg";
$charDir = __DIR__ . "/chars/";

// Make sure background exists
if (!file_exists($bgPath)) {
    die(); // silently fail
}

// Load background
$bg = imagecreatefromjpeg($bgPath);
$W  = imagesx($bg);
$H  = imagesy($bg);

// Y positions
$lineY = [384, 411, 438, 466];
$letterSpacing = 40;

// Map special characters
$charMap = [
    "?" => "questionmark.png",
    "!" => "exclamationmark.png",
    "." => "period.png",
    "," => "comma.png",
    "-" => "hyphen.png",
    "+" => "plus.png",
    "=" => "equal.png",
    "/" => "slash.png",
    "\\"=> "backwardslash.png",
    ":" => "colon.png",
    ";" => "semicolon.png",
    "'" => "apostrophe.png",
    "(" => "openparentheses.png",
    ")" => "closeparentheses.png",
    "&" => "ampersand.png",
    "@" => "at.png",
    "#" => "hashtag.png",
    "%" => "percent.png",
    "*" => "asterisk.png",
    "^" => "circumflex.png",
    "$" => "dollar.png",
    "<" => "lessthan.png",
    ">" => "greaterthan.png",
    "€" => "euro.png",
    "£" => "pound.png",
    " " => null
];

// Process 4 lines
for ($i=1; $i<=4; $i++) {
    $line = isset($_GET["l$i"]) ? strtoupper($_GET["l$i"]) : "";
    $chars = preg_split('//u', $line, -1, PREG_SPLIT_NO_EMPTY);

    // Calculate total width for centering
    $totalWidth = 0;
    foreach ($chars as $ch) {
        if (preg_match('/[A-Z0-9]/', $ch)) {
            $filename = $ch . ".png";
        } else {
            $filename = $charMap[$ch] ?? null;
        }
        if ($filename && file_exists($charDir.$filename)) {
            $tile = imagecreatefrompng($charDir.$filename);
            $totalWidth += imagesx($tile) + $letterSpacing;
            imagedestroy($tile);
        } else {
            $totalWidth += $letterSpacing;
        }
    }
    if ($totalWidth > 0) $totalWidth -= $letterSpacing;

    // Starting X for horizontal centering
    $x = ($W - $totalWidth) / 2;

    foreach ($chars as $ch) {
        if (preg_match('/[A-Z0-9]/', $ch)) {
            $filename = $ch . ".png";
        } else {
            $filename = $charMap[$ch] ?? null;
        }
        if ($filename && file_exists($charDir.$filename)) {
            $tile = imagecreatefrompng($charDir.$filename);
            imagealphablending($tile, true);
            imagesavealpha($tile, true);
            imagecopy($bg, $tile, $x, $lineY[$i-1], 0, 0, imagesx($tile), imagesy($tile));
            $x += imagesx($tile) + $letterSpacing;
            imagedestroy($tile);
        } else {
            $x += $letterSpacing;
        }
    }
}

// Output PNG — **no whitespace or BOM allowed before this**
header("Content-Type: image/png");
imagepng($bg);
imagedestroy($bg);
exit; // ensures nothing else is sent
