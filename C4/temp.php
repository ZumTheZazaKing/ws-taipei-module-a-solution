<?php
function parse_events($json) {
    $arr = json_decode($json, true);
    if (!is_array($arr)) return [null, "Invalid JSON"];
    foreach ($arr as $i => $e) {
        if (!isset($e['title'], $e['start'], $e['end'], $e['priority'])) return [null, "Missing fields at $i"];
        try {
            $s = new DateTime($e['start']);
            $en = new DateTime($e['end']);
        } catch (Exception $ex) {
            return [null, $ex->getMessage()];
        }
        if ($en <= $s) return [null, "End <= start at $i"];
        $out[] = [
            'title' => $e['title'],
            'start' => $s,
            'end' => $en,
            'priority' => (int)$e['priority'],
            'raw' => $e
        ];
    }
    return [$out, null];
}

function conflict($a, $b) {
    return ($a['start'] < $b['end']) && ($b['start'] < $a['end']);
}

function resolve($events) {
    usort($events, fn($x, $y) => $y['priority'] <=> $x['priority'] ?: $x['start'] <=> $y['start']);
    $accepted = $removed = [];
    foreach ($events as $e) {
        $bad = false;
        foreach ($accepted as $a) {
            if (conflict($e, $a)) {
                $removed[] = [
                    'event' => $e['raw'],
                    'reason' => "Conflicts with {$a['title']}"
                ];
                $bad = true;
                break;
            }
        }
        if (!$bad) $accepted[] = $e;
    }
    usort($accepted, fn($a, $b) => $a['start'] <=> $b['start']);
    foreach ($accepted as $a) $final[] = [
        'title' => $a['title'],
        'start' => $a['start']->format(DateTime::ATOM),
        'end' => $a['end']->format(DateTime::ATOM),
        'priority' => $a['priority']
    ];
    return [$final, $removed];
}

$default = json_encode([
    ['title' => 'Meeting', 'start' => '2025-09-25T09:00:00', 'end' => '2025-09-25T10:00:00', 'priority' => 2],
    ['title' => 'Call',    'start' => '2025-09-25T09:30:00', 'end' => '2025-09-25T10:15:00', 'priority' => 3],
    ['title' => 'Review',  'start' => '2025-09-25T10:00:00', 'end' => '2025-09-25T11:00:00', 'priority' => 1]
], JSON_PRETTY_PRINT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['events_json'] ?? '');
    if ($input) {
        [$events, $err] = parse_events($input);
        if (!$err) [$final, $removed] = resolve($events);
    } else $err = 'No input';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Timeline Conflict Resolver</title>
<style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; padding: 10px; }
    textarea { width: 100%; height: 200px; font-family: monospace; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 6px; }
    .error { color: red; }
</style>
</head>
<body>
<h1>Timeline Conflict Resolver</h1>
<form method="post">
    <textarea name="events_json"><?= htmlspecialchars($input ?? $default) ?></textarea><br>
    <button type="submit">Resolve</button>
</form>

<?php if (!empty($err)): ?>
    <p class="error">Error: <?= htmlspecialchars($err) ?></p>
<?php endif; ?>

<?php if (!empty($final)): ?>
    <h2>Final Schedule</h2>
    <pre><?= json_encode($final, JSON_PRETTY_PRINT) ?></pre>
    <h3>Removed Events</h3>
    <pre><?= json_encode($removed, JSON_PRETTY_PRINT) ?></pre>
<?php endif; ?>
</body>
</html>
