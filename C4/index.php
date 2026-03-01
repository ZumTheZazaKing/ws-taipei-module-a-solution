<?php

$message = "Please submit JSON input";
$events = [];
$finalSchedule = [];
$removedEvents = [];

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $input = trim($_POST['events'] ?? '');
    $events = json_decode($input, true);

    if($events){
        $message = "";

        $processingQueue = $events;
        usort($processingQueue, function($a,$b){
            return $b['priority'] <=> $a['priority'];
        });

        foreach($processingQueue as $candidate){
            $isConflict = false;
            $conflictName = '';

            foreach($finalSchedule as $scheduled){
                if($candidate['start'] < $scheduled['end'] && $candidate['end'] > $scheduled['start']){
                    $isConflict = true;
                    $conflictName = $scheduled['title'];
                    break;
                }
            }

            if($isConflict){
                $candidate['reason'] = 'conflicts with '.$conflictName;
                $removedEvents[] = $candidate;
            }else{
                $finalSchedule[] = $candidate;
            }
        }

        usort($finalSchedule, function($a,$b){
            return $a['start'] <=> $b['start'];
        });


    }else{
        $message = "Invalid JSON input: Syntax error";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timeline Conflict Resolver</title>
</head>
<body>
    <h1>Timeline Conflict Resolver</h1>
    <form method="post">
        <textarea name="events" cols="100" rows="10" required></textarea>
        <br>
        <button type="submit">Submit</button>
    </form>
    <?php if(!empty($message)): ?>
        <p style="color:red"><?= $message ?></p>
    <?php endif ?>
    <?php if($events): ?>
        <h2>Original Events (<?= count($events) ?>):</h2>
        <?php foreach($events as $event): ?>
            <p>
                <div>
                    <?= $event['title'] ?> |
                    <?= $event['start'] ?> - <?= $event['end'] ?> |
                    Priority: <?= $event['priority'] ?>
                </div>
            </p>
        <?php endforeach; ?>
    <?php endif ?>
    <?php if($finalSchedule): ?>
        <h2>Final Schedule (<?= count($finalSchedule) ?>):</h2>
        <?php foreach($finalSchedule as $event): ?>
            <p>
                <div>
                    <?= $event['title'] ?> |
                    <?= $event['start'] ?> - <?= $event['end'] ?> |
                    Priority: <?= $event['priority'] ?>
                </div>
            </p>
        <?php endforeach; ?>
    <?php endif ?>
    <?php if($finalSchedule): ?>
        <h2>Removed Events:</h2>
        <?php foreach($removedEvents as $event): ?>
            <p >
                <div style="color:red">
                    <?= $event['title'] ?>
                    (priority <?= $event['priority'] ?>)
                    - <?= $event['reason'] ?>
                </div>
            </p>
        <?php endforeach; ?>
    <?php endif ?>
    <?php if($finalSchedule): ?>
        <h2>JSON Output:</h2>
        <pre><?php echo json_encode($finalSchedule, JSON_PRETTY_PRINT) ?></pre>
    <?php endif ?>
</body>
</html>