<?php
require_once 'Includes/authen.php';
redirectIfNotLoggedIn();
require_once 'Config/database.php';
?>

<?php include 'Includes/header.php'; ?>

<h2>Dashboard</h2>
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Players</h3>
        <?php
        $stmt = $pdo->query("SELECT COUNT(*) FROM players");
        $player_count = $stmt->fetchColumn();
        ?>
        <p class="stat-number"><?php echo $player_count; ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Matches</h3>
        <?php
        $stmt = $pdo->query("SELECT COUNT(*) FROM matches");
        $match_count = $stmt->fetchColumn();
        ?>
        <p class="stat-number"><?php echo $match_count; ?></p>
    </div>
    <div class="stat-card">
        <h3>Your Role</h3>
        <p class="stat-number"><?php echo ucfirst($_SESSION['role']); ?></p>
    </div>
</div>

<div class="recent-activities">
    <h3>Recent Matches</h3>
    <?php
    $stmt = $pdo->query("SELECT m.*, t1.team_name as team1_name, t2.team_name as team2_name 
                         FROM matches m 
                         LEFT JOIN teams t1 ON m.team1_id = t1.team_id 
                         LEFT JOIN teams t2 ON m.team2_id = t2.team_id 
                         ORDER BY m.match_date DESC LIMIT 5");
    $matches = $stmt->fetchAll();
    ?>
    
    <table>
        <thead>
            <tr>
                <th>Match</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matches as $match): ?>
            <tr>
                <td><?php echo $match['team1_name'] . ' vs ' . $match['team2_name']; ?></td>
                <td><?php echo $match['match_date']; ?></td>
                <td><?php echo $match['venue']; ?></td>
                <td><?php echo $match['result'] ?: 'Not Played'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'Includes/footer.php'; ?>