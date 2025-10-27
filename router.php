<?php
require './utils/fonctions.php';
require 'config.php';
$config = require "config.php";
$routes = $config["routes"];
$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
// if ($uri === "/") {
//     require './controllers/index.php';
// } elseif ($uri === "/about") {
//     require './controllers/about.php';
// } elseif ($uri === "/contact") {
//     require './controllers/contact.php';
// }
// $routes = [
//     '/' => './controllers/index.php',
//     "/about" => './controllers/about.php',
//     "/contact" => './controllers/contact.php'
// ];
if (array_key_exists($uri, $routes)) {
    require $routes[$uri];
} else {
    //echo ("Perdu!");
    //die("Perdu");
    Abort(404);
}
Debug($uri);