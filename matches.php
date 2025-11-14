<?php
require_once 'Includes/authen.php';
redirectIfNotLoggedIn();
require_once 'Config/database.php';

// Add new match
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_match'])) {
    $team1_id = $_POST['team1_id'];
    $team2_id = $_POST['team2_id'];
    $match_date = $_POST['match_date'];
    $venue = $_POST['venue'];
    
    $stmt = $pdo->prepare("INSERT INTO matches (team1_id, team2_id, match_date, venue) VALUES (?, ?, ?, ?)");
    $stmt->execute([$team1_id, $team2_id, $match_date, $venue]);
    $success = "Match added successfully!";
}

// Fetch matches
$stmt = $pdo->query("SELECT m.*, t1.team_name as team1_name, t2.team_name as team2_name 
                     FROM matches m 
                     LEFT JOIN teams t1 ON m.team1_id = t1.team_id 
                     LEFT JOIN teams t2 ON m.team2_id = t2.team_id 
                     ORDER BY m.match_date DESC");
$matches = $stmt->fetchAll();

// Fetch teams for dropdown
$teams = $pdo->query("SELECT * FROM teams")->fetchAll();
?>

<?php include 'Includes/header.php'; ?>

<h2>Match Management</h2>

<?php if (isset($success)): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="form-section">
    <h3>Schedule New Match</h3>
    <form method="POST">
        <div class="form-group">
            <label>Team 1:</label>
            <select name="team1_id" required>
                <option value="">Select Team</option>
                <?php foreach ($teams as $team): ?>
                <option value="<?php echo $team['team_id']; ?>"><?php echo $team['team_name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Team 2:</label>
            <select name="team2_id" required>
                <option value="">Select Team</option>
                <?php foreach ($teams as $team): ?>
                <option value="<?php echo $team['team_id']; ?>"><?php echo $team['team_name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Match Date:</label>
            <input type="date" name="match_date" required>
        </div>
        <div class="form-group">
            <label>Venue:</label>
            <input type="text" name="venue" required>
        </div>
        <button type="submit" name="add_match" class="btn">Schedule Match</button>
    </form>
</div>

<div class="table-section">
    <h3>All Matches</h3>
    <table>
        <thead>
            <tr>
                <th>Match ID</th>
                <th>Teams</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matches as $match): ?>
            <tr>
                <td><?php echo $match['match_id']; ?></td>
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