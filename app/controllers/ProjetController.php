<?php

class ProjetController
{
    public function index()
    {
        // Charge le modèle
        require_once __DIR__ . '/../models/Projets.php';

        // Instancie la classe Projets (avec S)
        $model = new Projets();
        $projets = $model->getAll();

        // Titre de la page
        $title = "Projets";

        // Vue à charger
        $view  = 'projets.php';

        // Layout principal
        require __DIR__ . '/../views/layout/base.php';
    }
}

