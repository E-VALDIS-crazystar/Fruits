<?php

$pageTitle = "Augļi";

$sql_query = "SELECT * FROM Fruits";
$params = [];

if(isset($_GET["search_query"]) && trim($_GET["search_query"]) != "") {
    $sql_query = "SELECT * FROM Fruits WHERE name LIKE :search";
    $params["search"] = "%" . $_GET["search_query"] . "%";
}

$fruits = $db->query($sql_query, $params)->fetchAll(PDO::FETCH_ASSOC);

require "./views/fruits/index.view.php";

?>