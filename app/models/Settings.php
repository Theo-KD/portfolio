<?php

require_once __DIR__ . '/../../config/Database1.php';

class Settings
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database1::getInstance();
    }

    public function getSettings()
    {
        $sql = "SELECT cv_path, fiche_path FROM settings LIMIT 1";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC); // ← IMPORTANT
    }
}
