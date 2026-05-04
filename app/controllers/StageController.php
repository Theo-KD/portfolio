<?php

class StageController
{
    public function index()
    {
        $title = "Stages";
        $view  = "stage.php";

        // Fichiers PDF (à placer dans /public/assets/docs/)
        $attestation1 = "assets/docs/Attestation_beeliz.pdf";
        $attestation2 = "assets/docs/Attestation_college.pdf";
        $ficheSynthèse = "assets/docs/Fiche_Synthese.pdf";

        require __DIR__ . '/../views/layout/base.php';
    }
}
