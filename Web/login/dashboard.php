<?php
include('db.php'); // make sure this defines $conn as a mysqli connection

// Safety: if $conn is not set or not a mysqli instance, show friendly error
if (!isset($conn) || !($conn instanceof mysqli)) {
    die("<p style='color:red;padding:1rem;background:#fff6f6;border-radius:6px;'>Database connection not found. Make sure <code>db.php</code> defines <code>\$conn</code> as a valid <code>mysqli</code> connection.</p>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>PawConnect Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary-green: #4CAF50;
  --primary-dark: #388E3C;
  --bg: #ffffff;
  --card-bg: #fff;
  --text: #333;
}
body { margin:0; font-family:'Poppins',sans-serif; background:var(--bg); color:var(--text); }
.dashboard-container { max-width:1200px; margin:3rem auto; padding:2rem; background:var(--card-bg); border-radius:10px; box-shadow:0 8px 16px rgba(0,0,0,0.08); }
h2 { text-align:center; margin-bottom:2rem; color:var(--primary-green); border-bottom:2px solid var(--primary-dark); padding-bottom:.5rem; }
.grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; margin-bottom:2rem; }
.grid-card { background:var(--card-bg); padding:1.5rem; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.05); text-align:center; transition:transform .2s; }
.grid-card:hover { transform:translateY(-5px); }
.grid-card h3 { margin:0 0 .5rem 0; color:var(--primary-green); }
.grid-card p { font-size:2rem; font-weight:bold; color:#555; }
.reports-list { background:var(--card-bg); padding:1.5rem; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.05); margin-top:2rem; }
.reports-list h3 { color:var(--primary-green); margin-top:0; }
table { border-collapse:collapse; width:100%; margin-top:20px; border-radius:8px; overflow:hidden; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
thead { background-color:var(--primary-green); color:white; }
tbody tr:nth-child(odd) { background:#f9f9f9; }
tbody tr:hover { background:#f1f1f1; }
.no-scores-message { color:var(--primary-green); font-size:1.1rem; margin-top:20px; text-align:center; }
.debug { font-family:monospace; background:#fff8e1; padding:.6rem; border-radius:6px; margin-top:1rem; color:#333; }
.small { font-size:.9rem; color:#666; }
</style>
</head>
<body>
<div class="dashboard-container">
  <h2>🐾 PawConnect Admin Dashboard</h2>

  <div class="grid">
    <div class="grid-card"><h3>Total Adoptions</h3><p>124</p></div>
    <div class="grid-card"><h3>Reported Incidents</h3><p>37</p></div>
    <div class="grid-card"><h3>Registered Clinics</h3><p>15</p></div>
    <div class="grid-card"><h3>Active Campaigns</h3><p>6</p></div>
  </div>

  <!-- Quiz Scoreboard -->
  <div class="reports-list">
    <h3>📊 Quiz Scoreboard</h3>

    <?php
    $table = 'quiz_scores';

    // 1) Does table exist?
    try {
        $tblCheck = $conn->query("SHOW TABLES LIKE '{$table}'");
    } catch (mysqli_sql_exception $e) {
        echo "<p class='no-scores-message'>Database error checking table: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<div class='debug'>If you see permission or SQL errors, run <code>SHOW TABLES</code> in phpMyAdmin to confirm.</div>";
        exit;
    }

    if (!$tblCheck || $tblCheck->num_rows === 0) {
        echo "<p class='no-scores-message'>Table <strong>{$table}</strong> does not exist in this database.</p>";
        echo "<div class='debug small'>Create it or change <code>\$table</code> to the table that contains quiz results.</div>";
        exit;
    }

    // 2) Get columns
    $cols = [];
    try {
        $colRes = $conn->query("SHOW COLUMNS FROM `{$table}`");
    } catch (mysqli_sql_exception $e) {
        echo "<p class='no-scores-message'>Error reading columns for <strong>{$table}</strong>: " . htmlspecialchars($e->getMessage()) . "</p>";
        exit;
    }
    while ($c = $colRes->fetch_assoc()) { $cols[] = $c['Field']; }

    // 3) Detect best columns for name, score, date
    $nameCandidates = ['name','username','fullname','full_name','player_name','player','display_name','user','participant','nickname','first_name','last_name'];
    $scoreCandidates = ['score','points','result','total_score','marks','score_value'];
    $dateCandidates  = ['created_at','created','date_taken','date','timestamp','submitted_at','taken_at','added_at','createdDate'];

    $found_name = null; $use_name_concat = false;
    if (in_array('first_name',$cols,true) && in_array('last_name',$cols,true)) {
        $found_name = ['first_name','last_name'];
        $use_name_concat = true;
    } else {
        foreach ($nameCandidates as $cand) {
            if (in_array($cand,$cols,true)) { $found_name = $cand; break; }
        }
    }

    $found_score = null;
    foreach ($scoreCandidates as $cand) {
        if (in_array($cand,$cols,true)) { $found_score = $cand; break; }
    }

    $found_date = null;
    foreach ($dateCandidates as $cand) {
        if (in_array($cand,$cols,true)) { $found_date = $cand; break; }
    }

    // 4) Build SELECT
    $selectParts = [];
    $displayNameAlias = null;
    if ($use_name_concat && is_array($found_name)) {
        // Use CONCAT_WS to safely combine first + last
        $selectParts[] = "CONCAT_WS(' ',`{$found_name[0]}`,`{$found_name[1]}`) AS display_name";
        $displayNameAlias = 'display_name';
    } elseif ($found_name) {
        $selectParts[] = "`{$found_name}` AS display_name";
        $displayNameAlias = 'display_name';
    }

    if ($found_score) $selectParts[] = "`{$found_score}` AS score";
    if ($found_date)  $selectParts[] = "`{$found_date}` AS date_taken";

    // If nothing recognizable found, select all and we'll render columns dynamically
    $selectSql = '';
    $dynamicHeaders = false;
    if (empty($selectParts)) {
        $selectSql = "*";
        $dynamicHeaders = true;
    } else {
        $selectSql = implode(", ", $selectParts);
    }

    // Build ORDER BY
    $orderBy = "";
    if ($found_score) {
        $orderBy = "ORDER BY `score` DESC" . ($found_date ? ", `date_taken` DESC" : "");
    } elseif ($found_date) {
        $orderBy = "ORDER BY `date_taken` DESC";
    } else {
        $orderBy = ""; // no ordering preference
    }

    $limit = "LIMIT 200";

    $sql = "SELECT {$selectSql} FROM `{$table}` {$orderBy} {$limit}";

    try {
        $res = $conn->query($sql);
    } catch (mysqli_sql_exception $e) {
        echo "<p class='no-scores-message'>Query error: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<div class='debug small'>Tried SQL: <code>" . htmlspecialchars($sql) . "</code></div>";
        exit;
    }

    if (!$res || $res->num_rows === 0) {
        echo "<p class='no-scores-message'>No quiz scores found yet.</p>";
        // Helpful debugging info: show available columns so you can map names
        echo "<div class='debug small'>Available columns in <strong>{$table}</strong>: " . htmlspecialchars(implode(', ', $cols)) . "</div>";
    } else {
        echo "<table><thead><tr>";
        echo "<th>Rank</th>";
        if ($dynamicHeaders) {
            // We'll print all columns from the first row as table headers
            $firstRow = $res->fetch_assoc();
            $headers = array_keys($firstRow);
            foreach ($headers as $h) echo "<th>" . htmlspecialchars($h) . "</th>";
            echo "</tr></thead><tbody>";
            // print the first row and the rest
            $rank = 1;
            echo "<tr><td>{$rank}</td>";
            foreach ($headers as $h) {
                echo "<td>" . htmlspecialchars((string)$firstRow[$h]) . "</td>";
            }
            echo "</tr>";
            $rank++;
            while ($row = $res->fetch_assoc()) {
                echo "<tr><td>{$rank}</td>";
                foreach ($headers as $h) {
                    echo "<td>" . htmlspecialchars((string)$row[$h]) . "</td>";
                }
                echo "</tr>";
                $rank++;
            }
            echo "</tbody></table>";
        } else {
            // Known columns: display Name / Score / Date (only those available)
            if ($displayNameAlias) echo "<th>Name</th>";
            if ($found_score) echo "<th>Score</th>";
            if ($found_date) echo "<th>Date</th>";
            echo "</tr></thead><tbody>";

            $rank = 1;
            while ($row = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$rank}</td>";
                if ($displayNameAlias) {
                    echo "<td>" . htmlspecialchars((string)$row[$displayNameAlias]) . "</td>";
                }
                if ($found_score) {
                    echo "<td>" . htmlspecialchars((string)$row['score']) . "</td>";
                }
                if ($found_date) {
                    echo "<td>" . htmlspecialchars((string)$row['date_taken']) . "</td>";
                }
                echo "</tr>";
                $rank++;
            }
            echo "</tbody></table>";
        }
    }
    // end scoreboard
    ?>

  </div> <!-- .reports-list -->

  <div class="small" style="margin-top:1rem;">
    If you want fixed column names instead of auto-detection, edit the `$nameCandidates`, `$scoreCandidates`, and `$dateCandidates` arrays at the top of this script to include your actual column names (or rename your DB columns to match).
  </div>

</div> <!-- .dashboard-container -->
</body>
</html>
