<?php

namespace app\controllers;

use Flight;
use PDO;
use flight\Engine;
use app\models\ProduitModel;

class produits {

	protected Engine $app;
	public function __construct($app) {
		$this->app = $app;
	}

    public function produits_par_categorie($idCategorie):array
    {
        $statement = Flight::db()->prepare("select * from produit where id = ?", [$idCategorie]);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}