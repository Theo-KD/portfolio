<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../models/Contact.php';
require_once __DIR__ . '/../models/Settings.php';
require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';

class ContactController
{
    public function index()
    {
        $title = "Contact";
        $view  = 'contact.php';
        $errors = [];
        $success = "";

        // Charger les chemins CV + fiche
        $settingsModel = new Settings();
        $settings = $settingsModel->getSettings();

        // Variables envoyées à la vue
        $cv_path = $settings['cv_path'] ?? '';
        $fiche_path = $settings['fiche_path'] ?? '';

        // Gestion du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name      = trim($_POST['name'] ?? '');
            $firstname = trim($_POST['firstname'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $message   = trim($_POST['message'] ?? '');

            $model = new Contact();
            $errors = $model->validate($name, $email, $message, $firstname);

            if (empty($errors)) {

                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'tonmailz@gmail.com';
                    $mail->Password = 'tonmdp';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom($email, $name . ' ' . $firstname);
                    $mail->addAddress('tonmailz@gmail.com');

                    $mail->isHTML(false);
                    $mail->Subject = "Message depuis ton portfolio";
                    $mail->Body =
                        "Nom : $name\n" .
                        "Prénom : $firstname\n" .
                        "Email : $email\n\n" .
                        "Message :\n$message";

                    $mail->send();
                    $success = "Votre message a bien été envoyé.";

                } catch (Exception $e) {
                    $errors[] = "Erreur lors de l'envoi : " . $mail->ErrorInfo;
                }
            }
        }

        require __DIR__ . '/../views/layout/base.php';
    }
}
