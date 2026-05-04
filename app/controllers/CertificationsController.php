<?php

require_once __DIR__ . '/../models/Certifications.php';

class CertificationsController
{
    public function index()
    {
        $model = new Certifications();

        $obtenues = $model->getByStatut('obtenue');
        $encours  = $model->getByStatut('en_cours');
        $prevues  = $model->getByStatut('prevue');

        $title = "Certifications";
        $view  = 'certifications.php';

        require __DIR__ . '/../views/layout/base.php';
    }
}
