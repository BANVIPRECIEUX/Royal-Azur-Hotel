<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/connexion.php';

$contact = ['nom' => '', 'email' => '', 'sujet' => '', 'message' => ''];
$erreurContact = '';
$confirmationContact = $_SESSION['contact_envoye'] ?? false;
unset($_SESSION['contact_envoye']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($contact as $cle => $valeur) {
        $contact[$cle] = champ($_POST, $cle);
    }
    if (!bonJeton('csrf_contact')) {
        $erreurContact = 'Formulaire expiré. Actualisez la page.';
    } elseif ($contact['nom'] === '' || mb_strlen($contact['nom']) > 100
        || strlen($contact['email']) > 254 || !filter_var($contact['email'], FILTER_VALIDATE_EMAIL)
        || $contact['sujet'] === '' || mb_strlen($contact['sujet']) > 150
        || $contact['message'] === '' || mb_strlen($contact['message']) > 2000) {
        $erreurContact = 'Vérifiez votre nom, e-mail, sujet et message.';
    } else {
        $q = $pdo->prepare('INSERT INTO messages_contact (nom,email,sujet,message) VALUES (:nom,:email,:sujet,:message)');
        $q->execute($contact);
        $_SESSION['contact_envoye'] = true;
        header('Location: contact.php', true, 303);
        exit;
    }
}
