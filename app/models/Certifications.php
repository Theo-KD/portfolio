<?php

require_once __DIR__ . '/../../config/Database1.php';

class Certifications
{
    public function getAll()
    {
        $pdo = Database1::getInstance();
        $stmt = $pdo->query("SELECT * FROM certifications ORDER BY statut, created_at DESC");
        return $stmt->fetchAll();
    }

    public function getByStatut($statut)
    {
        $pdo = Database1::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM certifications WHERE statut = ? ORDER BY created_at DESC");
        $stmt->execute([$statut]);
        return $stmt->fetchAll();
    }
}
