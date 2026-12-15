<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);
use app\controllers\categorie;


require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produits.php';

$pd = new produits(Flight::app());
$produit = $pd->produit_par_categorie(1);
var_dump($produit);

// function page(string $vue, array $donnees, string $titre) {
//     $cats = new categorie(Flight::app());
//     $categories = $cats->liste_categories();
//     Flight::render('partials/header', ['categories' => $categories], 'header'); 
//     Flight::render('partials/footer', [], 'footer'); 
//     Flight::render($vue, $donnees, 'contenu');
//     Flight::render('layout', ['titre' => $titre]);
// }

// Flight::route('GET /', function () {
//     page('home', [], 'Acceuil');
// });

// Flight::route('GET /categorie/@id', function () {
//     page('produits', ['id' => $id], 'Produits');
// });


Flight::start();
