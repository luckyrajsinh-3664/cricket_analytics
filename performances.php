<?php
require_once 'Includes/authen.php';
redirectIfNotLoggedIn();
require_once 'Config/database.php';

// Add performance
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_performance'])) {
    $player_id = $_POST['player_id'];
    $match_id = $_POST['match_id'];
    $runs = $_POST['runs'];
    $wickets = $_POST['wickets'];
    $catches = $_POST['catches'];
    
    $stmt = $pdo->prepare("INSERT INTO performances (player_id, match_id, runs, wickets, catches) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$player_id, $match_id, $runs, $wickets, $catches]);
    $success = "Performance recorded successfully!";
}

// Fetch performances
$stmt = $pdo->query("SELECT p.*, pl.full_name, m.match_date 
                     FROM performances p 
                     JOIN players pl ON p.player_id = pl.player_id 
                     JOIN matches m ON p.match_id = m.match_id 
                     ORDER BY m.match_date DESC");
$performances = $stmt->fetchAll();

// Fetch players and matches for dropdowns
$players = $pdo->query("SELECT * FROM players")->fetchAll();
$matches = $pdo->query("SELECT * FROM matches ORDER BY match_date DESC")->fetchAll();
?>

<?php include 'Includes/header.php'; ?>

<h2>Performance Tracking</h2>

<?php if (isset($success)): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="form-section">
    <h3>Record Player Performance</h3>
    <form method="POST">
        <div class="form-group">
            <label>Player:</label>
            <select name="player_id" required>
                <option value="">Select Player</option>
                <?php foreach ($players as $player): ?>
                <option value="<?php echo $player['player_id']; ?>"><?php echo $player['full_name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Match:</label>
            <select name="match_id" required>
                <option value="">Select Match</option>
                <?php foreach ($matches as $match): ?>
                <option value="<?php echo $match['match_id']; ?>">
                    Match <?php echo $match['match_id']; ?> - <?php echo $match['match_date']; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Runs Scored:</label>
            <input type="number" name="runs" value="0" min="0">
        </div>
        <div class="form-group">
            <label>Wickets Taken:</label>
            <input type="number" name="wickets" value="0" min="0" max="10">
        </div>
        <div class="form-group">
            <label>Catches:</label>
            <input type="number" name="catches" value="0" min="0">
        </div>
        <button type="submit" name="add_performance" class="btn">Record Performance</button>
    </form>
</div>

<div class="table-section">
    <h3>Performance History</h3>
    <table>
        <thead>
            <tr>
                <th>Player</th>
                <th>Match Date</th>
                <th>Runs</th>
                <th>Wickets</th>
                <th>Catches</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($performances as $performance): ?>
            <tr>
                <td><?php echo $performance['full_name']; ?></td>
                <td><?php echo $performance['match_date']; ?></td>
                <td><?php echo $performance['runs']; ?></td>
                <td><?php echo $performance['wickets']; ?></td>
                <td><?php echo $performance['catches']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'Includes/footer.php'; ?>