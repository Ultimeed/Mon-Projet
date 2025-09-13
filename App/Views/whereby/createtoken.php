<?php
// Exemple d'utilisation
$wherebyController = new WherebyController();
$roomId = 'ult514a57d5-898e-46db-9b8a-280c25795283'; // Remplacez par votre ID de salle
$token = $wherebyController->getToken($roomId);

if ($token) {
    echo "Token généré : " . $token;
} else {
    echo "Erreur lors de la génération du token.";
}
?>