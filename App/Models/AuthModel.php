<?php class AuthModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo =$pdo;
    }

    public function findUser($email){ 
        // Vérifie dans la table des admins
        $stmt = $this->pdo->prepare("SELECT * FROM administrateur WHERE email = ?");
        $stmt->execute([$email]);
        if ($user = $stmt->fetch()) {
            return ['user' =>$user, 'role' => 'admin'];
        }

        // Vérifie dans la table des médecins
        $stmt =$this->pdo->prepare("SELECT * FROM medecins WHERE email = ?");
        $stmt->execute([$email]);
        if ($user =$stmt->fetch()) {
            return ['user' => $user, 'role' => 'medecin'];
        }

        // Vérifie dans la table des patients
        $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE email = ?");
        $stmt->execute([$email]);
        if ($user =$stmt->fetch()){
        return ['user' =>$user, 'role' => 'patient'];
        }
        return null;
    }
}
?>