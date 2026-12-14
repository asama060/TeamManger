<?php
// Page 4: add a player or member (name, player/member, jersey number, team)
require 'db.php';

$teams = db()->query('SELECT id, name FROM teams ORDER BY name')->fetchAll();
$teamIds = array_column($teams, 'id');

$values = [
    'name'          => '',
    'role'          => 'Player',
    'jersey_number' => '',
    'team_id'       => (string) ($_GET['team'] ?? ''),
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = trim($_POST[$key] ?? '');
    }
    $teamId = (int) $values['team_id'];

    if ($values['name'] === '') {
        $errors['name'] = 'Please enter a name.';
    }
    if (!in_array($values['role'], ['Player', 'Member'], true)) {
        $errors['role'] = 'Please choose Player or Member.';
    }
    if (!in_array($teamId, $teamIds)) {
        $errors['team_id'] = 'Please choose a team.';
    }

    // Jersey number: required for players, optional for members, 0–99, unique within a team
    $jersey = null;
    if ($values['jersey_number'] === '') {
        if ($values['role'] === 'Player') {
            $errors['jersey_number'] = 'Players need a jersey number.';
        }
    } elseif (!ctype_digit($values['jersey_number']) || (int) $values['jersey_number'] > 99) {
        $errors['jersey_number'] = 'Jersey number must be a whole number from 0 to 99.';
    } else {
        $jersey = (int) $values['jersey_number'];
        if (!isset($errors['team_id'])) {
            $check = db()->prepare('SELECT name FROM people WHERE team_id = ? AND jersey_number = ?');
            $check->execute([$teamId, $jersey]);
            if ($taken = $check->fetchColumn()) {
                $errors['jersey_number'] = "Number $jersey is already worn by $taken on this team.";
            }
        }
    }

    if (!$errors) {
        db()->prepare('INSERT INTO people (name, role, jersey_number, team_id) VALUES (?, ?, ?, ?)')
            ->execute([$values['name'], $values['role'], $jersey, $teamId]);
        redirect("team.php?id=$teamId&msg=" . urlencode("{$values['name']} added."));
    }
}

$pageTitle = 'Add Player / Member';
$activePage = 'add-member.php';
require 'header.php';
?>
<h1>Add a Player or Member</h1>

<?php if (!$teams): ?>
    <p>There are no teams yet. <a href="add-team.php">Add a team first</a>.</p>
<?php else: ?>
<form method="post" class="card" novalidate>
    <div class="field">
        <label for="role">Player or member *</label>
        <select id="role" name="role">
            <option value="Player" <?= $values['role'] === 'Player' ? 'selected' : '' ?>>Player</option>
            <option value="Member" <?= $values['role'] === 'Member' ? 'selected' : '' ?>>Member</option>
        </select>
        <div class="error"><?= e($errors['role'] ?? '') ?></div>
    </div>
    <div class="field">
        <label for="name" id="name-label"><?= $values['role'] === 'Member' ? 'Member' : 'Player' ?> name *</label>
        <input id="name" name="name" type="text" maxlength="60" required value="<?= e($values['name']) ?>">
        <div class="error"><?= e($errors['name'] ?? '') ?></div>
    </div>
    <div class="field">
        <label for="jersey_number" id="jersey-label">Jersey number<?= $values['role'] === 'Player' ? ' *' : ' (optional)' ?></label>
        <input id="jersey_number" name="jersey_number" type="number" min="0" max="99" step="1"
               value="<?= e($values['jersey_number']) ?>">
        <div class="error"><?= e($errors['jersey_number'] ?? '') ?></div>
    </div>
    <div class="field">
        <label for="team_id">Team *</label>
        <select id="team_id" name="team_id">
            <option value="">Select a team…</option>
            <?php foreach ($teams as $t): ?>
                <option value="<?= $t['id'] ?>" <?= (string) $t['id'] === $values['team_id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <div class="error"><?= e($errors['team_id'] ?? '') ?></div>
    </div>
    <div class="actions">
        <button class="btn" type="submit">Save</button>
        <a class="btn secondary" href="<?= $values['team_id'] ? 'team.php?id=' . (int) $values['team_id'] : 'index.php' ?>">Cancel</a>
    </div>
</form>
<script>
    // Update the labels when switching between Player and Member
    document.getElementById('role').addEventListener('change', function () {
        const isPlayer = this.value === 'Player';
        document.getElementById('name-label').textContent = (isPlayer ? 'Player' : 'Member') + ' name *';
        document.getElementById('jersey-label').textContent = 'Jersey number' + (isPlayer ? ' *' : ' (optional)');
    });
</script>
<?php endif; ?>
<?php require 'footer.php'; ?>
