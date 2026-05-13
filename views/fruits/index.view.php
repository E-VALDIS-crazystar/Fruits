<?php require "views/components/header.php"; ?>

    <header>
        <div class="nav">
            <?php require "views/components/navbar.php"; ?>
        </div>
    </header>
    
    <div class="searchbar">
        <form>
            <p>Meklēt augļus pēc nosaukuma:</p>
            <input name='search_query' placeholder='Meklēt...' value='<?= $_GET["search_query"] ?? "" ?>' />
            <button>Atlasīt</button>
        </form>
    </div>
    
    <div class="Fruits">
        <?php if (count($fruits) == 0) { ?>
            <p>❌ Nav atrasts neviens auglis ar šādu vārdu! ❌</p>
        <?php } else { ?>
            <ul>
                <?php foreach($fruits as $fruit) { ?>
                <li><a href="show?id=<?= $fruit["ID"]?>"> <?= htmlspecialchars($fruit["NAME"]) ?> </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </div>

<?php require "views/components/footer.php"; ?>