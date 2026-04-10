<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Récupère un utilisateur par son email
     */
    public function findByEmail(string $email) {
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['email' => $email]);
        
        // Retourne les données de l'utilisateur ou false s'il n'existe pas
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}