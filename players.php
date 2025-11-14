<?php
require_once 'Includes/authen.php';
redirectIfNotLoggedIn();
require_once 'Config/database.php';

// Add new player
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_player'])) {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $specialty = $_POST['specialty'];
    $joining_date = $_POST['joining_date'];
    
    $stmt = $pdo->prepare("INSERT INTO players (user_id, full_name, phone, specialty, joining_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $full_name, $phone, $specialty, $joining_date]);
    $success = "Player added successfully!";
}

// Fetch players
$stmt = $pdo->prepare("SELECT * FROM players WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$players = $stmt->fetchAll();
?>

<?php include 'Includes/header.php'; ?>

<h2>Player Management</h2>

<?php if (isset($success)): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="form-section">
    <h3>Add New Player</h3>
    <form method="POST">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="phone">
        </div>
        <div class="form-group">
            <label>Specialty:</label>
            <select name="specialty" required>
                <option value="Batsman">Batsman</option>
                <option value="Bowler">Bowler</option>
                <option value="All-rounder">All-rounder</option>
                <option value="Wicketkeeper">Wicketkeeper</option>
            </select>
        </div>
        <div class="form-group">
            <label>Joining Date:</label>
            <input type="date" name="joining_date" required>
        </div>
        <button type="submit" name="add_player" class="btn">Add Player</button>
    </form>
</div>

<div class="table-section">
    <h3>Your Players</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Specialty</th>
                <th>Joining Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($players as $player): ?>
            <tr>
                <td><?php echo $player['player_id']; ?></td>
                <td><?php echo $player['full_name']; ?></td>
                <td><?php echo $player['phone']; ?></td>
                <td><?php echo $player['specialty']; ?></td>
                <td><?php echo $player['joining_date']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'Includes/footer.php'; ?>