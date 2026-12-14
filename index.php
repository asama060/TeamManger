<?php
// Page 1: list of teams (team name and date joined)
require 'db.php';

$teams = db()->query('SELECT id, name, date_joined FROM teams ORDER BY name')->fetchAll();

$pageTitle = 'Teams';
$activePage = 'index.php';
require 'header.php';
?>
<div class="toolbar">
    <h1>Teams</h1>
    <a class="btn" href="add-team.php">+ Add Team</a>
</div>

<table>
    <thead>
    <tr>
        <th>Team name</th>
        <th>Date joined</th>
    </tr>
    </thead>
    <tbody>
    <?php if (!$teams): ?>
        <tr><td colspan="2" class="empty">No teams yet. <a href="add-team.php">Add the first team</a>.</td></tr>
    <?php endif; ?>
    <?php foreach ($teams as $team): ?>
        <tr>
            <td><a href="team.php?id=<?= $team['id'] ?>"><strong><?= e($team['name']) ?></strong></a></td>
            <td><?= show_date($team['date_joined']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require 'footer.php'; ?>
