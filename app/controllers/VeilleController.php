<?php

require_once __DIR__ . '/../models/Veille.php';

class VeilleController
{
    public function index()
    {
        $model = new Veille();
        $articles = $model->getAll();

        $title = "Veille";
        $view  = 'veille.php';

        require __DIR__ . '/../views/layout/base.php';
    }
}



