<?php
// Set folder path
$folder = __DIR__ . "/source/";

$results = [];
$message = "";
$sumLines = 0;
$sumFiles = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keyword = trim($_POST['keyword'] ?? "");

    if ($keyword === "") {
        $message = "Please enter a search keyword.";
    } elseif (!is_dir($folder)) {
        $message = "The source/ folder does not exist.";
    } else {
        $files = glob($folder . "*.txt");

        if (!$files) {
            $message = "No .txt files found in source/ folder.";
        } else {
            foreach ($files as $file) {
                $lines = file($file, FILE_IGNORE_NEW_LINES);
                $haveMatch = false;
                foreach ($lines as $num => $line) {
                    if (stripos($line, $keyword) !== false) {
                        $results[basename($file)][] = "<b>Line " . ($num + 1) . ":</b> " . htmlspecialchars($line);
                        $sumLines++;
                        if(!$haveMatch){
                            $haveMatch = true;
                            $sumFiles++;
                        }
                    }
                }
            }

            if (empty($results)) {
                $message = "No matches found for \"$keyword\".";
            }else{
                $message = "Search Results for \"$keyword\" ";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>File Content Search</title>
<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    input[type=text] { padding: 8px; width: 250px; }
    button { padding: 8px 12px; }
    .file-block { margin-top: 15px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
    .filename { font-weight: bold; margin-bottom: 5px; }
    ul{
        list-style-type: none;
    }
    li{
        margin-bottom: 10px;
    }
</style>
</head>
<body>
<h2>Search in .txt Files</h2>
<form method="post">
    <input type="text" name="keyword" placeholder="Enter keyword" value="<?= htmlspecialchars($_POST['keyword'] ?? "") ?>">
    <button type="submit">Search</button>
</form>

<?php if ($message): ?>
    <p><em><?= htmlspecialchars($message) ?></em></p>
<?php endif; ?>

<?php if ($results): ?>
    <?php foreach ($results as $filename => $lines): ?>
        <div class="file-block">
            <div class="filename">File: <?= htmlspecialchars($filename) ?></div>
            <ul>
                <?php foreach ($lines as $line): ?>
                    <li><?= $line ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
    <p><b>Summary:</b> Found <?= $sumLines ?> matching lines in <?= $sumFiles ?> file(s).</p>
<?php endif; ?>
</body>
</html>
