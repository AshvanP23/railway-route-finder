<?php
include('db.php');

function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$trainId = isset($_GET['id']) ? $_GET['id'] : '';
if (!preg_match('/^\d+$/', $trainId)) {
    http_response_code(400);
    echo '<!DOCTYPE html><html><body><p>Invalid train id.</p><a href="index.php">Back</a></body></html>';
    exit;
}

$trainSql = "SELECT trainid, trainnumber, trainname, sourcename, destname, departuretime, arrivaltime, duration, runningdays
             FROM trains
             WHERE trainid = ?";

$train = null;
if ($stmt = $conn->prepare($trainSql)) {
    $stmt->bind_param('i', $trainId);
    $stmt->execute();
    $res = $stmt->get_result();
    $train = $res->fetch_assoc();
    $stmt->close();
}
if (!$train) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><body><p>Train not found.</p><a href="index.php">Back</a></body></html>';
    exit;
}

$routeSql = "
SELECT 
  r.stoporder,
  s.StationName AS station_name,
  r.arrivaltime,
  r.departuretime,
  r.ticketprice
FROM trainroutes r
JOIN Stations s ON r.stationcode = s.Code
WHERE r.trainid = ?
ORDER BY r.stoporder ASC
";

$routes = [];
if ($stmt2 = $conn->prepare($routeSql)) {
    $stmt2->bind_param('i', $trainId);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    while ($row = $res2->fetch_assoc()) {
        $routes[] = $row;
    }
    $stmt2->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= h($train['trainname']) ?> Details</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2><?= h($train['trainname']) ?> (<?= h($train['trainnumber']) ?>)</h2>
    <p><strong>From:</strong> <?= h($train['sourcename']) ?> | <strong>To:</strong> <?= h($train['destname']) ?></p>
    <p><strong>Departure:</strong> <?= h($train['departuretime']) ?> | <strong>Arrival:</strong> <?= h($train['arrivaltime']) ?></p>
    <p><strong>Duration:</strong> <?= h($train['duration']) ?> | <strong>Running Days:</strong> <?= h($train['runningdays']) ?></p>

    <h3>Route Details</h3>
    <?php if (count($routes) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Stop No.</th>
                <th>Station</th>
                <th>Arrival</th>
                <th>Departure</th>
                <th>Ticket Price (₹)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($routes as $r): ?>
            <tr>
                <td><?= h($r['stoporder']) ?></td>
                <td><?= h($r['station_name']) ?></td>
                <td><?= $r['arrivaltime'] !== null ? h($r['arrivaltime']) : '-' ?></td>
                <td><?= $r['departuretime'] !== null ? h($r['departuretime']) : '-' ?></td>
                <td><?= $r['ticketprice'] !== null ? h(number_format((float)$r['ticketprice'], 2)) : '-' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No route details available.</p>
    <?php endif; ?>

    <a href="javascript:history.back()" class="btn back-btn">Back</a>
</div>
</body>
</html>