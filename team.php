<?php
// Page 3: team details and the players/members who belong to that team
require 'db.php';

$teamId = (int) ($_GET['id'] ?? 0);

// Delete a player/member from this team
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    db()->prepare('DELETE FROM people WHERE id = ? AND team_id = ?')
        ->execute([(int) $_POST['delete_id'], $teamId]);
    redirect("team.php?id=$teamId&msg=" . urlencode('Removed from team.'));
}

$stmt = db()->prepare('SELECT * FROM teams WHERE id = ?');
$stmt->execute([$teamId]);
$team = $stmt->fetch();

if (!$team) {
    http_response_code(404);
    $pageTitle = 'Team not found';
    $activePage = '';
    require 'header.php';
    echo '<h1>Team not found</h1><p><a href="index.php">Back to teams</a></p>';
    require 'footer.php';
    exit;
}

$stmt = db()->prepare("SELECT * FROM people WHERE team_id = ?
                       ORDER BY role = 'Member', jersey_number IS NULL, jersey_number, name");
$stmt->execute([$teamId]);
$people = $stmt->fetchAll();
$playerCount = count(array_filter($people, fn($p) => $p['role'] === 'Player'));

$pageTitle = $team['name'];
$activePage = '';
require 'header.php';
?>
<p><a href="index.php">&larr; All teams</a></p>

<div class="toolbar">
    <h1><?= e($team['name']) ?></h1>
    <a class="btn" href="add-member.php?team=<?= $team['id'] ?>">+ Add Player / Member</a>
</div>

<dl class="details">
    <div><dt>Date joined</dt><dd><?= show_date($team['date_joined']) ?></dd></div>
    <div><dt>Players</dt><dd><?= $playerCount ?></dd></div>
    <div><dt>Members</dt><dd><?= count($people) - $playerCount ?></dd></div>
</dl>

<h2>Players &amp; Members</h2>
<table>
    <thead>
    <tr>
        <th class="num">Jersey #</th>
        <th>Name</th>
        <th>Type</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php if (!$people): ?>
        <tr><td colspan="4" class="empty">
            No players or members yet. <a href="add-member.php?team=<?= $team['id'] ?>">Add one</a>.
        </td></tr>
    <?php endif; ?>
    <?php foreach ($people as $p): ?>
        <tr>
            <td class="num"><?= $p['jersey_number'] !== null ? (int) $p['jersey_number'] : '—' ?></td>
            <td><strong><?= e($p['name']) ?></strong></td>
            <td><span class="badge <?= $p['role'] === 'Member' ? 'member' : '' ?>"><?= e($p['role']) ?></span></td>
            <td class="num">
                <form method="post" class="inline" onsubmit="return confirm('Remove this person from the team?')">
                    <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                    <button class="btn danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require 'footer.php'; ?>
