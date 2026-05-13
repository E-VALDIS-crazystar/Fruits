<?php 

$pageTitle = "Rediģēt augli";

require "Validator.php";

$sql = "SELECT * FROM Fruits WHERE ID = :ID";
$params = ["ID" => $_GET["id"]];
$fruits = $db->query($sql, $params)->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $errors = [];

    if (!Validator::string($_POST["name"], max:40)){
        $errors["name"] = "Saturam jābūt ievadītam, ne īsākam par 2 un ne garākam par 40 rakstzīmēm.";
    }
 
    if (empty($errors)) {

        $sql = "UPDATE Fruits SET NAME = :NAME WHERE ID = :ID";
        $params = ["NAME" => $_POST["name"], "ID" => $fruits["ID"]];
        $db->query($sql, $params);
        header("Location: /show?id=" . $fruits["ID"]);
        exit();
    }
}

require "views/fruits/edit.view.php";

?>