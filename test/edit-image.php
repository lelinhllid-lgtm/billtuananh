<?php

if(isset($_GET['name'])){
    $socccd = trim($_GET['socccd']);
    $name = trim($_GET['name']);
    $birthday = trim($_GET['birthday']);
    $sex = trim($_GET['sex']);
    $quequan = trim($_GET['quequan']);
    $thuongtru = trim($_GET['thuongtru']);
    $thuongtru2 = trim($_GET['thuongtru2'] ?? '');

    $ngaycap = trim($_GET['ngaycap']);
    if(empty($socccd) || empty($name) || empty($birthday) || empty($sex) || empty($quequan) || empty($thuongtru) || empty($ngaycap)){
        die();
    }
function imagettftextSpWithEffects($image, $size, $angle, $x, $y, $text, $font, $spacing = 0, $textColor, $shadowColor, $shadowOffsetX, $shadowOffsetY, $outerGlowSize)
{
    // Create a temporary image for the text with shadow
    $temp_image = imagecreatetruecolor(imagesx($image), imagesy($image));

    // Allocate colors for text and shadow
    $textColor = imagecolorallocatealpha($temp_image, $textColor[0], $textColor[1], $textColor[2], $textColor[3]);
    $shadowColor = imagecolorallocatealpha($temp_image, $shadowColor[0], $shadowColor[1], $shadowColor[2], $shadowColor[3]);

    // Fill the temporary image with a transparent background
    $transparentColor = imagecolorallocatealpha($temp_image, 0, 0, 0, 127);
    imagefill($temp_image, 0, 0, $transparentColor);
    imagesavealpha($temp_image, true);

    // Draw the text on the temporary image with shadow
    if ($spacing == 0) {
        for ($i = 0; $i < $outerGlowSize; $i++) {
            imagettftext($temp_image, $size, $angle, $x + $shadowOffsetX, $y + $shadowOffsetY, $shadowColor, $font, $text);
        }
        imagettftext($temp_image, $size, $angle, $x, $y, $textColor, $font, $text);
    } else {
        $temp_x = $x;
        for ($i = 0; $i < strlen($text); $i++) {
            for ($j = 0; $j < $outerGlowSize; $j++) {
                imagettftext($temp_image, $size, $angle, $temp_x + $shadowOffsetX, $y + $shadowOffsetY, $shadowColor, $font, $text[$i]);
            }
            $bbox = imagettftext($temp_image, $size, $angle, $temp_x, $y, $textColor, $font, $text[$i]);
            $temp_x += $spacing + ($bbox[2] - $bbox[0]);
        }
    }

    // Merge the temporary image with the original image
    imagecopy($image, $temp_image, 0, 0, 0, 0, imagesx($image), imagesy($image));

    // Clean up
    imagedestroy($temp_image);
}

// Set the Content Type
header('Content-type: image/jpeg');

// Create Image From Existing File
$jpg_image = imagecreatefrompng('fsdf.png');
$white_image = imagecreatetruecolor(imagesx($jpg_image), imagesy($jpg_image));

// Allocate the white color
$whiteColor = imagecolorallocate($white_image, 255, 255, 255);

// Fill the white image with white color
imagefill($white_image, 0, 0, $whiteColor);

// Merge the white background with the original image
imagecopy($jpg_image, $white_image, 0, 0, 0, 0, imagesx($white_image), imagesy($white_image));

// Set Text to Be Printed On Image
$qr_image_url = 'https://quickchart.io/qr?text='.urlencode($socccd.'||'.$name.'|'.str_replace('/','',$birthday).'|'.$sex.'|'.$thuongtru.'|'.str_replace('/','',$ngaycap)).'&light=0000&ecLevel=Q&format=png&size=170';
$qr_image = imagecreatefromstring(file_get_contents($qr_image_url));
imagecopy($jpg_image, imagecreatefrompng('mattruoc.png'), 0, 0, 0, 0, imagesx(imagecreatefrompng('mattruoc.png')), imagesy(imagecreatefrompng('mattruoc.png')));

// Define colors
$textColor = [0, 0, 0, 0]; // Black text with alpha channel for transparency
$shadowColor = [0, 0, 0, 50]; // Black shadow with alpha channel for transparency

// Add the text with effects to the image
imagettftextSpWithEffects($jpg_image, 40, 0, 845, 535, $socccd,  __DIR__ . '/SVN-Arial 3 bold.ttf', 0, $textColor, $shadowColor, 0, 0, 2);
imagettftextSpWithEffects($jpg_image, 31, 0, 725, 630, mb_strtoupper($name, 'UTF-8'),  __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 28, 0, 1060, 670, $birthday,  __DIR__ . 'SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 28, 0, 935, 715, $sex,  __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 28, 0, 1340, 722, 'Việt Nam', __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 28, 0, 725, 810, $quequan,  __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 28, 0, 1187, 850, $thuongtru, __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 28, 0, 725, 900, $thuongtru2, __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 1, 1, 1);
imagettftextSpWithEffects($jpg_image, 18, 0, 555, 875, $ngaycap, __DIR__ . '/SVN-Arial Regular.ttf', 0, $textColor, $shadowColor, 0, 0, 1);
// Create a black overlay with transparency



// Send Image to Browser
imagecopy($jpg_image, $qr_image, 1360, 200, 0, 0, imagesx($qr_image), imagesy($qr_image));
$anhthePath = trim($_GET['anhthe']);
$anhtheFullPath = __DIR__ . '/../' . $anhthePath;

if (!file_exists($anhtheFullPath)) {
    die('❌ Ảnh thẻ không tồn tại!');
}

$mime = mime_content_type($anhtheFullPath);
switch ($mime) {
    case 'image/jpeg':
    case 'image/jpg':
        $anhthe = imagecreatefromjpeg($anhtheFullPath);
        break;
    case 'image/png':
        $anhthe = imagecreatefrompng($anhtheFullPath);
        break;
    case 'image/webp':
        $anhthe = imagecreatefromwebp($anhtheFullPath);
        break;
    case 'image/gif':
        $anhthe = imagecreatefromgif($anhtheFullPath);
        break;
    default:
        die("❌ Định dạng ảnh không được hỗ trợ.");
}

if (!$anhthe) {
    die("❌ Không thể mở ảnh thẻ.");
}


imagealphablending($anhthe, true);
imagesavealpha($anhthe, true);

// Resize & crop ảnh về đúng kích thước cần
$desiredWidth = 295;
$desiredHeight = 405;

$adjustedImage = imagecreatetruecolor($desiredWidth, $desiredHeight);

// Đổ nền trắng trước khi dán ảnh
$white = imagecolorallocate($adjustedImage, 255, 255, 255);
imagefill($adjustedImage, 0, 0, $white);

// Cho phép xử lý alpha nếu ảnh gốc là PNG
imagealphablending($adjustedImage, true);
imagesavealpha($adjustedImage, false);


$sourceWidth = imagesx($anhthe);
$sourceHeight = imagesy($anhthe);
$sourceAspect = $sourceWidth / $sourceHeight;
$desiredAspect = $desiredWidth / $desiredHeight;

if ($sourceAspect > $desiredAspect) {
    $cropWidth = $sourceHeight * $desiredAspect;
    $cropX = ($sourceWidth - $cropWidth) / 2;
    imagecopyresampled($adjustedImage, $anhthe, 0, 0, $cropX, 0, $desiredWidth, $desiredHeight, $cropWidth, $sourceHeight);
} else {
    $cropHeight = $sourceWidth / $desiredAspect;
    $cropY = ($sourceHeight - $cropHeight) / 2;
    imagecopyresampled($adjustedImage, $anhthe, 0, 0, 0, $cropY, $desiredWidth, $desiredHeight, $sourceWidth, $cropHeight);
}

// Dán ảnh thẻ đã resize lên vị trí trên CCCD (x=400, y=430)
imagecopy($jpg_image, $adjustedImage, 400, 430, 0, 0, $desiredWidth, $desiredHeight);




imagejpeg($jpg_image);

// Clear Memory
imagedestroy($jpg_image);
imagedestroy($qr_image);
imagedestroy($anhthe);


// Đừng quên dọn dẹp $adjustedImage khi bạn đã sử dụng xong
imagedestroy($adjustedImage);
}
?>
