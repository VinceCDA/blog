<?php
//DebugDie($_SERVER);
$nom = $titre = $message = "";
//DebugDie(ConnectDB());
$db = ConnectDB();
$stm = $db->query("SELECT * FROM contact");
$result = $stm->fetchAll(PDO::FETCH_ASSOC);
Debug($result);
Debug($stm);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // if (IsNullOrEmpty($_POST["nom"]) && IsNullOrEmpty($_POST["titre"]) && IsNullOrEmpty($_POST["titre"])) {
    //     $nom = htmlspecialchars($_POST["nom"], ENT_QUOTES);
    //     $titre = htmlspecialchars($_POST["titre"], ENT_QUOTES);
    //     $message = htmlspecialchars($_POST["titre"], ENT_QUOTES);
    //     Debug($message);
    // } else {
    //     echo ("Veuilez remplir les champs obligatoires !");
    // }
    $nom = filter_input(INPUT_POST, "nom", FILTER_SANITIZE_SPECIAL_CHARS);
    $titre = filter_input(INPUT_POST, "titre", FILTER_SANITIZE_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, "message", FILTER_SANITIZE_SPECIAL_CHARS);
    if (!$nom || !$titre || !$message) {
        echo ("Veuilez remplir les champs obligatoires !");
    }
    InsertContact($nom, $titre, $message);
    // $errorsTable[] = [];
    foreach ($_POST as $key => $value) {
        //Debug($value);
    }
}
$pageTitle = "Contact";
//Debug(($_POST));



require "./views/contact.view.php";
