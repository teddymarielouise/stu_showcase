<?php
class UserRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    // Vérifier si un utilisateur existe déjà par son email
    public function findByEmail(string $email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un nouvel utilisateur de manière sécurisée (Requête préparée)
    public function create(string $nom, string $prenom, string $email, string $password): bool {
        // Hachage sécurisé du mot de passe (Algorithme Bcrypt automatique)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Correspondance parfaite avec vos colonnes SQL : lastName, firstName et role
        $stmt = $this->pdo->prepare("
            INSERT INTO users (lastName, firstName, email, password, role) 
            VALUES (:nom, :prenom, :email, :password, :role)
        ");
        
        return $stmt->execute([
            'nom'      => $nom,
            'prenom'   => $prenom,
            'email'    => $email,
            'password' => $hashedPassword,
            'role'     => 1 // Affectation d'un rôle par défaut pour éviter le bug SQL NOT NULL
        ]);
    }
}


// Récupérer toutes les formations uniques et non vides existantes en BDD
public function getDistinctFormations(): array {
    $stmt = $this->pdo->query("SELECT DISTINCT formation FROM users WHERE formation IS NOT NULL AND formation != ''");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Récupérer les utilisateurs (filtrés ou non par formation)
public function findAllWithPortfolio(string $formation = ''): array {
    $sql = "SELECT * FROM users WHERE formation IS NOT NULL AND formation != ''";
    $params = [];

    // Si une formation spécifique est demandée, on applique le filtre de manière sécurisée
    if (!empty($formation)) {
        $sql .= " AND formation = :formation";
        $params['formation'] = $formation;
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}