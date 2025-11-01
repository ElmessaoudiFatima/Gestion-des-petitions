<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../vendor/autoload.php'; 
require_once '../includes/send_email.php';

// Configuration SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'elmessaoudifatima2027@gmail.com'); 
define('SMTP_PASSWORD', 'nkce lvpe qsgq oynp'); 
define('SMTP_FROM_EMAIL', 'elmessaoudifatima2027@gmail.com');
define('SMTP_FROM_NAME', 'Gestion des pétitions');


// Envoie un email de vérification

function sendVerificationEmail($email, $nom, $prenom, $token) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Destinataires
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, "$prenom $nom");
        
        // Contenu de l'email
        $mail->isHTML(true);
        $mail->Subject = 'Vérification de votre compte - Pétitions';
        
        $verificationLink = "http://localhost/petitions/public/verify_email.php?token=" . $token;
        
        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    margin: 0;
                    padding: 0;
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    padding: 20px; 
                }
                .header { 
                    background-color: #4ade80; 
                    color: white; 
                    padding: 20px; 
                    text-align: center; 
                    border-radius: 5px 5px 0 0; 
                }
                .content { 
                    background-color: #f9f9f9; 
                    padding: 30px; 
                    border-radius: 0 0 5px 5px; 
                }
                .button { 
                    display: inline-block; 
                    padding: 12px 30px; 
                    background-color: #4ade80; 
                    color: white !important; 
                    text-decoration: none; 
                    border-radius: 5px; 
                    margin: 20px 0; 
                }
                .footer { 
                    text-align: center; 
                    margin-top: 20px; 
                    font-size: 12px; 
                    color: #666; 
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Pétitions</h1>
                </div>
                <div class='content'>
                    <h2>Bonjour $prenom $nom,</h2>
                    <p>Merci de vous être inscrit sur notre plateforme de pétitions !</p>
                    <p>Pour activer votre compte, veuillez cliquer sur le bouton ci-dessous :</p>
                    <p style='text-align: center;'>
                        <a href='$verificationLink' class='button'>Vérifier mon email</a>
                    </p>
                    <p>Ou copiez ce lien dans votre navigateur :</p>
                    <p style='word-break: break-all; font-size: 12px; color: #666;'>$verificationLink</p>
                    <p><strong>Ce lien est valide pendant 24 heures.</strong></p>
                    <p>Si vous n'avez pas créé de compte, ignorez simplement cet email.</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2025 Pétitions. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Version texte alternative
        $mail->AltBody = "Bonjour $prenom $nom,\n\n"
                       . "Merci de vous être inscrit sur notre plateforme de pétitions !\n\n"
                       . "Pour activer votre compte, cliquez sur ce lien :\n"
                       . "$verificationLink\n\n"
                       . "Ce lien est valide pendant 24 heures.\n\n"
                       . "Si vous n'avez pas créé de compte, ignorez simplement cet email.\n\n"
                       . "Cordialement,\nL'équipe Pétitions";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Erreur d'envoi d'email : {$mail->ErrorInfo}");
        return false;
    }
}


// Envoie un email de réinitialisation de mot de passe

function sendPasswordResetEmail($email, $nom, $prenom, $token) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Destinataires
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, "$prenom $nom");
        
        // Contenu de l'email
        $mail->isHTML(true);
        $mail->Subject = 'Réinitialisation de votre mot de passe - Pétitions';
        
        $resetLink = "http://localhost/petitions/public/reset_password.php?token=" . $token;
        
        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    margin: 0;
                    padding: 0;
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    padding: 20px; 
                }
                .header { 
                    background-color: #4ade80; 
                    color: white; 
                    padding: 20px; 
                    text-align: center; 
                    border-radius: 5px 5px 0 0; 
                }
                .content { 
                    background-color: #f9f9f9; 
                    padding: 30px; 
                    border-radius: 0 0 5px 5px; 
                }
                .button { 
                    display: inline-block; 
                    padding: 12px 30px; 
                    background-color: #4ade80; 
                    color: white !important; 
                    text-decoration: none; 
                    border-radius: 5px; 
                    margin: 20px 0; 
                }
                .warning { 
                    background-color: #fef3c7; 
                    padding: 15px; 
                    border-left: 4px solid #f59e0b; 
                    margin: 20px 0; 
                }
                .footer { 
                    text-align: center; 
                    margin-top: 20px; 
                    font-size: 12px; 
                    color: #666; 
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Pétitions</h1>
                </div>
                <div class='content'>
                    <h2>Bonjour $prenom $nom,</h2>
                    <p>Nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.</p>
                    <p>Pour créer un nouveau mot de passe, cliquez sur le bouton ci-dessous :</p>
                    <p style='text-align: center;'>
                        <a href='$resetLink' class='button'>Réinitialiser mon mot de passe</a>
                    </p>
                    <p>Ou copiez ce lien dans votre navigateur :</p>
                    <p style='word-break: break-all; font-size: 12px; color: #666;'>$resetLink</p>
                    <div class='warning'>
                        <strong>Important :</strong> Ce lien est valide pendant 1 heure seulement.
                    </div>
                    <p>Si vous n'avez pas demandé cette réinitialisation, ignorez cet email. Votre mot de passe actuel reste inchangé.</p>
                </div>
                <div class='footer'>
                    <p>&copy; 2025 Pétitions. Tous droits réservés.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Version texte alternative
        $mail->AltBody = "Bonjour $prenom $nom,\n\n"
                       . "Nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.\n\n"
                       . "Pour créer un nouveau mot de passe, cliquez sur ce lien :\n"
                       . "$resetLink\n\n"
                       . "⚠️ Important : Ce lien est valide pendant 1 heure seulement.\n\n"
                       . "Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.\n\n"
                       . "Cordialement,\nL'équipe Pétitions";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Erreur d'envoi d'email : {$mail->ErrorInfo}");
        return false;
    }
}
?>