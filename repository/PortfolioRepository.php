<?php
class PortfolioRepository {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getByUserId(int $userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM portfolio WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createOrUpdate(int $userId, string $userName, string $shortDescription, string $description): bool {
        $existing = $this->getByUserId($userId);

        if ($existing) {
            $stmt = $this->pdo->prepare("
                UPDATE portfolio 
                SET user_name = :user_name, short_description = :short_description, description = :description 
                WHERE user_id = :user_id
            ");
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO portfolio (user_id, user_name, short_description, description) 
                VALUES (:user_id, :user_name, :short_description, :description)
            ");
        }

        return $stmt->execute([
            'user_id'           => $userId,
            'user_name'         => $userName,
            'short_description' => $shortDescription,
            'description'       => $description
        ]);
    }
}
?>