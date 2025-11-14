<?php
require_once 'Includes/authen.php';
redirectIfNotLoggedIn();
require_once 'Config/database.php';

// Fetch player statistics
$stmt = $pdo->query("SELECT pl.full_name, pl.specialty,
                     SUM(p.runs) as total_runs,
                     SUM(p.wickets) as total_wickets,
                     SUM(p.catches) as total_catches,
                     COUNT(p.performance_id) as matches_played
                     FROM players pl
                     LEFT JOIN performances p ON pl.player_id = p.player_id
                     GROUP BY pl.player_id
                     ORDER BY total_runs DESC");
$player_stats = $stmt->fetchAll();
?>

<?php include 'Includes/header.php'; ?>

<h2>Player Statistics</h2>

<div class="stats-container">
    <table>
        <thead>
            <tr>
                <th>Player Name</th>
                <th>Specialty</th>
                <th>Matches Played</th>
                <th>Total Runs</th>
                <th>Total Wickets</th>
                <th>Total Catches</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($player_stats as $stat): ?>
            <tr>
                <td><?php echo $stat['full_name']; ?></td>
                <td><?php echo $stat['specialty']; ?></td>
                <td><?php echo $stat['matches_played']; ?></td>
                <td><?php echo $stat['total_runs'] ?: 0; ?></td>
                <td><?php echo $stat['total_wickets'] ?: 0; ?></td>
                <td><?php echo $stat['total_catches'] ?: 0; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'Includes/footer.php'; ?>