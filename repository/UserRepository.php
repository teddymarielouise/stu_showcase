<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Vérifier si un utilisateur existe déjà
    public function findByEmail(string $email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un nouvel utilisateur
    public function create(string $prenom, string $email, string $password): bool {
        // Hachage sécurisé du mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("INSERT INTO users (prenom, email, password) VALUES (:prenom, :email, :password)");
        return $stmt->execute([
            'prenom'   => $prenom,
            'email'    => $email,
            'password' => $hashedPassword
        ]);
    }
}