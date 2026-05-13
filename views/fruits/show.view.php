<?php require "views/components/header.php"; ?>

<h1><?= htmlspecialchars($fruit["NAME"]) ?></h1>

<div class="changes">
    <a href="/edit?id=<?= $fruit["ID"] ?>">Rediģēt</a>
    <form method="POST" action="/delete">
        <input type="hidden" name="id" value="<?= $fruit["ID"] ?>">
        <button class="delete" type="submit">Dzēst</button>
    </form>
    <a href="/">Atpakaļ</a>
</div>


<?php require "views/components/footer.php"; ?>