<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(string $nom, string $prenom, string $email, string $password): bool {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
            INSERT INTO users (lastName, firstName, email, password, role) 
            VALUES (:nom, :prenom, :email, :password, :role)
        ");

        return $stmt->execute([
            'nom'      => $nom,
            'prenom'   => $prenom,
            'email'    => $email,
            'password' => $hashedPassword,
            'role'     => 1
        ]);
    }

    public function getDistinctFormations(): array {
        $stmt = $this->pdo->prepare("SELECT DISTINCT formation FROM users WHERE formation IS NOT NULL AND formation != ''");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function findAllWithPortfolio(string $formation = ''): array {
        $sql    = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if (!empty($formation)) {
            $sql             .= " AND formation = :formation";
            $params['formation'] = $formation;
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}