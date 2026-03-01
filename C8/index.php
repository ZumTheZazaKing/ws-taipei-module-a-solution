<?php
function imgToAscii($file, $maxW=200, $maxH=80) {
    $ratio = 0.6; // fixed correction factor (tweak if needed)

    $img = imagecreatefromstring(file_get_contents($file));
    if(!$img) return "Invalid image.";

    $w = imagesx($img); 
    $h = imagesy($img);

    // scale with correction
    $scale = min($maxW / $w, ($maxH / $h) / $ratio);
    $newW = $maxW;
    $newH = $maxH;

    $resized = imagecreatetruecolor($newW, $newH);
    imagecopyresampled($resized, $img, 0,0,0,0, $newW, $newH, $w, $h);

    $out = "";
    for($y=0; $y<$newH; $y++){
        for($x=0; $x<$newW; $x++){
            $rgb = imagecolorat($resized,$x,$y);
            $g = (($rgb>>16&0xFF)+($rgb>>8&0xFF)+($rgb&0xFF))/3;
            $out .= ($g < 128) ? "@" : ".";
        }
        $out .= "\n";
    }

    imagedestroy($img); 
    imagedestroy($resized);

    return "<pre style='font-family: monospace; line-height:6px; font-size:6px;'>$out</pre>";
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>ASCII Art Converter</title></head>
<body>
<h2>ASCII Art Converter</h2>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="img" accept="image/*" required>
    <button type="submit">Convert</button>
</form>
<?php
if($_FILES){
    echo imgToAscii($_FILES['img']['tmp_name']);
}
?>
</body>
</html>
