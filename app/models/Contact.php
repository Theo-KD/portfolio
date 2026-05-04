<?php
require_once __DIR__ . '/Model.php';

class Contact extends Model
{
    /**
     * Valide les données du formulaire de contact.
     */
    public function validate(string $name, string $email, string $message, string $firstname): array
    {
        $errors = [];

        // 🔹 Nom
        if (empty($name)) {
            $errors[] = "Le nom est obligatoire.";
        } elseif (preg_match('/\d/', $name)) {
            $errors[] = "Le nom ne peut pas contenir de chiffres.";
        }

        // 🔹 Prénom
        if (empty($firstname)) {
            $errors[] = "Le prénom est obligatoire.";
        } elseif (preg_match('/\d/', $firstname)) {
            $errors[] = "Le prénom ne peut pas contenir de chiffres.";
        }

        // 🔹 Email
        if (empty($email)) {
            $errors[] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email est invalide.";
        } elseif (preg_match('/^[0-9]+@[0-9]+\.(com|fr)$/i', $email)) {
            // Cas d'emails suspects du type "123@456.com"
            $errors[] = "L'adresse email semble invalide.";
        }

        // 🔹 Message
        if (empty($message)) {
            $errors[] = "Le message ne peut pas être vide.";
        } elseif (strlen($message) < 5) {
            $errors[] = "Le message est trop court.";
        }

        return $errors;
    }
}
