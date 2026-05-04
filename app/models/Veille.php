<?php

require_once __DIR__ . '/../../config/Database1.php';

class Veille
{
    public function getAll()
    {
        $pdo = Database1::getInstance();
        $stmt = $pdo->query("SELECT * FROM veille ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}

