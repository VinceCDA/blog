<?php
function Debug($value)
{
    echo ("<pre>");
    var_dump($value);
    echo ("<pre/>");
}
function DebugDie($value)
{
    echo ("<pre>");
    var_dump($value);
    echo ("<pre/>");
    die();
}
function Abort($statusCode = 404)
{
    http_response_code($statusCode);
    require "views/$statusCode.view.php";
}
function IsCurrentUrl($value){
   return $_SERVER["REQUEST_URI"] === $value;
}
function IsNullOrEmpty($value){
    return (!isset($value) && empty($value));
}
function ConnectDB(){
    try {
        $connexion = new PDO("mysql:host=localhost;dbname=blog","root","");
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $connexion;
    } catch (PDOException $error) {
        echo("Erreur de connexion à la base de donnée.".$error->getMessage());
        throw $error;
    }
}
function InsertContact($nom, $titre, $message){
    global $db;
    $stm = $db->prepare("INSERT INTO contact (nom,titre,message) VALUES (?, ?, ? )");
    $stm->execute([$nom,$titre,$message]);
    $stm = null;
    $db = null;
}
function DeleteContact($id){
    global $db;
    $stm = $db->prepare("DELETE FROM contact WHERE id = ?");
    $stm->execute([$id]);
}