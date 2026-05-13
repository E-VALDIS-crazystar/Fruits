<?php require "views/components/header.php"; ?>

<h2>Rediģēt augli - <?= $_POST['name'] ?? $fruits['NAME'] ?></h2>

<form method="POST">
    <label><input name="name" placeholder="Augļa nosaukums..." value="<?= $_POST['name'] ?? $fruits['NAME'] ?>"></input></label>
    <label><input style="display:none;" name="id" value="<?= $fruits['ID'] ?>"></input></label>
    <?php if(isset($errors["name"])) { ?>
        <p><?= $errors["name"] ?></p>
    <?php } ?>

    <button type="submit">Rediģēt</button>
    <a href="/">Atlikt</a>