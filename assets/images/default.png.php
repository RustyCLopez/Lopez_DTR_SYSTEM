<?php
// Generate a simple default avatar image
header("Content-Type: image/png");

// Create a 200x200 image
$width = 200;
$height = 200;
$image = imagecreate($width, $height);

// Define colors
$background = imagecolorallocate($image, 102, 126, 234); // #667eea
$text_color = imagecolorallocate($image, 255, 255, 255); // White

// Fill the background
imagefill($image, 0, 0, $background);

// Add text "User" in the center
$text = "User";
$font_size = 5;
$text_width = imagefontwidth($font_size) * strlen($text);
$text_height = imagefontheight($font_size);
$x = ($width - $text_width) / 2;
$y = ($height - $text_height) / 2;

imagestring($image, $font_size, $x, $y, $text, $text_color);

// Output the image
imagepng($image);

// Free up memory
imagedestroy($image);
?>