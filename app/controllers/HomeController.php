<?php

class HomeController
{
    public function index()
    {
        $title = "Accueil";
        $view  = 'home.php';
        require '../app/views/layout/base.php';
    }
}
