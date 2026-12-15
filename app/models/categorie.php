<?php

namespace app\controllers;

use Flight;
use PDO;
use flight\Engine;
use app\models\ProduitModel;

class Controller {

	protected Engine $app;
	public function __construct($app) {
		$this->app = $app;
	}

    public function getDepot():array
    {
        $statement = Flight::db()->prepare("select * from depots");
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}