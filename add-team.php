<?php
// Page 2: add a new team (team name, date joined)
require 'db.php';

$values = ['name' => '', 'date_joined' => date('Y-m-d')];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['name'] = trim($_POST['name'] ?? '');
    $values['date_joined'] = trim($_POST['date_joined'] ?? '');

    if ($values['name'] === '') {
        $errors['name'] = 'Please enter a team name.';
    } elseif (mb_strlen($values['name']) > 60) {
        $errors['name'] = 'Team name must be 60 characters or fewer.';
    } else {
        $check = db()->prepare('SELECT 1 FROM teams WHERE LOWER(name) = LOWER(?)');
        $check->execute([$values['name']]);
        if ($check->fetchColumn()) {
            $errors['name'] = 'A team with this name already exists.';
        }
    }

    $date = DateTime::createFromFormat('!Y-m-d', $values['date_joined']);
    if (!$date || $date->format('Y-m-d') !== $values['date_joined']) {
        $errors['date_joined'] = 'Please enter a valid date.';
    } elseif ($date > new DateTime('today')) {
        $errors['date_joined'] = 'Date joined cannot be in the future.';
    }

    if (!$errors) {
        db()->prepare('INSERT INTO teams (name, date_joined) VALUES (?, ?)')
            ->execute([$values['name'], $values['date_joined']]);
        redirect('index.php?msg=' . urlencode("Team \"{$values['name']}\" added."));
    }
}

$pageTitle = 'Add Team';
$activePage = 'add-team.php';
require 'header.php';
?>
<h1>Add a New Team</h1>

<form method="post" class="card" novalidate>
    <div class="field">
        <label for="name">Team name *</label>
        <input id="name" name="name" type="text" maxlength="60" required value="<?= e($values['name']) ?>">
        <div class="error"><?= e($errors['name'] ?? '') ?></div>
    </div>
    <div class="field">
        <label for="date_joined">Date joined *</label>
        <input id="date_joined" name="date_joined" type="date" required
               max="<?= date('Y-m-d') ?>" value="<?= e($values['date_joined']) ?>">
        <div class="error"><?= e($errors['date_joined'] ?? '') ?></div>
    </div>
    <div class="actions">
        <button class="btn" type="submit">Save Team</button>
        <a class="btn secondary" href="index.php">Cancel</a>
    </div>
</form>
<?php require 'footer.php'; ?>
