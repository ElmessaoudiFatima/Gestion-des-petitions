<?php

//Génère un token aléatoire sécurisé
function generateToken($length = 64) {
    return bin2hex(random_bytes($length / 2));
}


//Hashage du mot de passe

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}


// Vérifie le mot de passe

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}


// Nettoyage des données d'entrée

function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}


//Validation  de l'adresse email

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}


// Validdation du mot de passe (min 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre)

function validatePassword($password) {
    return strlen($password) >= 8 
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password);
}


// Vérifie si l'utilisateur est connecté

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}


// Redirige vers une page

function redirect($url) {
    header("Location: " . $url);
    exit();
}


// Définit un message flash

function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}


// Récupère et supprime le message flash

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}


// Vérifie le reCAPTCHA v2

function verifyRecaptcha($response, $secretKey) {
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $secretKey,
        'response' => $response,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];
    
    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    $resultJson = json_decode($result);
    
    return $resultJson->success ?? false;
}
?>