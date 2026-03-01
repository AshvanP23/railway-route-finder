<?php
include('db.php');

function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$source = isset($_GET['source']) ? trim($_GET['source']) : '';
$destination = isset($_GET['destination']) ? trim($_GET['destination']) : '';
$journeyDate = isset($_GET['journey_date']) ? trim($_GET['journey_date']) : '';

$err = null;
if ($source === '' || $destination === '') {
    $err = 'Please select both source and destination.';
} elseif ($source === $destination) {
    $err = 'Source and destination must be different.';
}
if (!$err && $journeyDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $journeyDate)) {
    $err = 'Invalid journey date format.';
}

$sql = "
SELECT DISTINCT
  t.trainid,
  t.trainnumber,
  t.trainname,
  r1.departuretime AS segment_departure,
  r2.arrivaltime   AS segment_arrival,
  CASE 
    WHEN r2.arrivaltime >= r1.departuretime 
      THEN TIMEDIFF(r2.arrivaltime, r1.departuretime)
    ELSE ADDTIME(TIMEDIFF(r2.arrivaltime, r1.departuretime), '24:00:00')
  END AS segment_duration
FROM trains t
JOIN trainroutes r1 ON t.trainid = r1.trainid
JOIN trainroutes r2 ON t.trainid = r2.trainid
WHERE r1.stationcode = ? 
  AND r2.stationcode = ? 
  AND r1.stoporder < r2.stoporder
ORDER BY t.trainnumber ASC
";

$result = null;
if (!$err) {
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ss', $source, $destination);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $err = 'Failed to prepare query.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Trains</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>Trains from <?= h($source) ?> ➜ <?= h($destination) ?></h2>

    <?php if ($err): ?>
        <p class="error"><?= h($err) ?></p>
        <a href="index.php" class="btn back-btn">Back</a>
    <?php else: ?>
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Train Number</th>
                        <th>Train Name</th>
                        <th>Departs (<?= h($source) ?>)</th>
                        <th>Arrives (<?= h($destination) ?>)</th>
                        <th>Segment Duration</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= h($row['trainnumber']) ?></td>
                        <td><?= h($row['trainname']) ?></td>
                        <td><?= h($row['segment_departure']) ?></td>
                        <td><?= h($row['segment_arrival']) ?></td>
                        <td><?= h($row['segment_duration']) ?></td>
                        <td><a class="btn" href="train_details.php?id=<?= urlencode($row['trainid']) ?>">View</a></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No trains found between these stations</p>
        <?php endif; ?>

        <a href="index.php" class="btn back-btn">Back</a>
    <?php endif; ?>
</div>
</body>
</html>