
<?php

$pageTitle = "Viens auglis";

if (!isset($_GET["id"]) || $_GET["id"] == "") {
    redirectIfNotFound();
}

$sql = "SELECT * FROM Fruits WHERE id = :id";
$params = ["id" => $_GET["id"]];
$fruit = $db->query($sql, $params)->fetch();

if (!$fruit) {
    redirectIfNotFound();
}

require "views/fruits/show.view.php";

?>