<?php

namespace app\controllers;

use Flight;
use PDO;
use flight\Engine;
use app\models\ProduitModel;

class categorie {

	protected Engine $app;
	public function __construct($app) {
		$this->app = $app;
	}

    public function liste_categories():array
    {
        $statement = Flight::db()->prepare("select * from categorie");
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}