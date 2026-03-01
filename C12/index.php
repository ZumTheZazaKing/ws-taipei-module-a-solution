<?php

$cellSize = isset($_GET['cell_size']) ? $_GET['cell_size'] : 50;
$source = imagecreatefromjpeg('original.jpg');

$width = imagesx($source);
$height = imagesy($source);

$image = imagecreatetruecolor($width, $height);

$rows = ceil($height/$cellSize);
$cols = ceil($width/$cellSize);

for($y = 0; $y < $rows; $y++){
    for($x = 0; $x < $cols; $x++){
        $sumR = 0;
        $sumG = 0;
        $sumB = 0;
        $count = 0;
        $sx = $x * $cellSize;
        $sy = $y * $cellSize;
        $ex = min($sx + $cellSize, $width);
        $ey = min($sy + $cellSize, $height);

        for($cy = $sy; $cy < $ey; $cy++){
            for($cx = $sx; $cx < $ex; $cx++){
                $count++;
                $colorIndex = imagecolorat($source,$cx,$cy);
                $colors = imagecolorsforindex($source,$colorIndex);

                $sumR += $colors['red'];
                $sumG += $colors['green'];
                $sumB += $colors['blue'];

                $color = imagecolorallocate($image, round($sumR/$count), round($sumG/$count), round($sumB/$count));
                $x1 = $sx;
                $y1 = $sy;
                $x2 = $x1 + $cellSize;
                $y2 = $y1 + $cellSize;
                imagefilledrectangle($image, $x1, $y1, $x2, $y2, $color);
            }
        }
    }
}

header("Content-Type: image/jpg");
imagejpeg($image);
imagedestroy($source);
imagedestroy($image);