<?php
// Shared page header. Set $pageTitle and $activePage before including.
$links = [
    'index.php'      => 'Teams',
    'add-team.php'   => 'Add Team',
    'add-member.php' => 'Add Player / Member',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <?php foreach ($links as $href => $label): ?>
        <a href="<?= $href ?>" class="<?= $href === $activePage ? 'active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
<main>
    <?php if (!empty($_GET['msg'])): ?>
        <div class="notice"><?= e($_GET['msg']) ?></div>
    <?php endif; ?>
