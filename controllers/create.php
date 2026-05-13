<?php

$pageTitle = "Pievienot jaunu augli";

require "Validator.php";

$categories = $db->query("SELECT * FROM fruits")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $errors = [];

    if (!Validator::string($_POST["name"], max:40)){
        $errors["name"] = "Saturam jābūt ievadītam, ne īsākam par 2 un ne garākam par 40 rakstzīmēm.";
    }
 
    if (empty($errors)) {

        $sql = "INSERT INTO fruits (name) VALUES (:name)";
        $params = ["name" => $_POST["name"]];
        $db->query($sql, $params);
        header("Location: /");
        exit();
    }
}

require "./views/fruits/create.view.php";
?>