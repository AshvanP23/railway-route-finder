<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Railway Route Finder</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>
</head>
<body>
    <div class="container">
        <h1>TRACK & TIME</h1>

        <form action="search_trains.php" method="GET" class="search-box">
            <div class="search-row">
                <div class="input-group">
                    <label for="source">From</label>
                    <select name="source" id="source" required>
                        <option value="">Select Source</option>
                        <?php
                        $res = $conn->query("SELECT Code, StationName FROM Stations ORDER BY StationName ASC");
                        if ($res) {
                            while ($row = $res->fetch_assoc()){
                                $code = $row['Code'];
                                $name = htmlspecialchars($row['StationName'], ENT_QUOTES, 'UTF-8');
                                echo "<option value='{$code}'>{$name} ({$code})</option>";
                            }
                            $res->free();
                        }
                        ?>
                    </select>
                </div>

                <div class="input-group">
                    <label for="destination">To</label>
                    <select name="destination" id="destination" required>
                        <option value="">Select Destination</option>
                        <?php
                        $res2 = $conn->query("SELECT Code, StationName FROM Stations ORDER BY StationName ASC");
                        if ($res2) {
                            while ($row = $res2->fetch_assoc()){
                                $code = $row['Code'];
                                $name = htmlspecialchars($row['StationName'], ENT_QUOTES, 'UTF-8');
                                echo "<option value='{$code}'>{$name} ({$code})</option>";
                            }
                            $res2->free();
                        }
                        ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn">Search Trains</button>
        </form>
    </div>
</body>
</html>