<?php
// WherebyController.php
class WherebyController {
    private $wherebyModel;

    public function __construct() {
        $this->wherebyModel = new WherebyModel();
    }

    public function getToken($roomId) {
        $tokenData = $this->wherebyModel->generateToken($roomId);
        if (isset($tokenData['token'])) {
            return $tokenData['token'];
        } else {
            // Gérer les erreurs ici
            return null;
        }
    }
}
?>