<?php require "views/components/header.php"; ?>

    <header>
        <div class="nav">
            <?php require "views/components/navbar.php"; ?>
        </div>
    </header>

    <h1>Izveidot augli!</h1>

    <div class="create">
        <form method="POST">
            <label><input name="name" placeholder="Augļa nosaukums..."><?= $_POST['name'] ?? '' ?></input></label>
            <?php if(isset($errors["name"])) { ?>
                <p><?= $errors["name"] ?></p>
            <?php } ?>
            <button type="submit">Saglabāt</button>
        </form>
    </div>

<?php require "views/components/footer.php"; ?>