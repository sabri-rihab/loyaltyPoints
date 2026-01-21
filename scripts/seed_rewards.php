<?php
// scripts/seed_rewards.php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Database;

try {
    $db = Database::getConnection();
    
    // Check if rewards table exists
    $db->exec("CREATE TABLE IF NOT EXISTS rewards (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        points_required INT NOT NULL,
        description TEXT,
        stock INT DEFAULT -1
    )");

    // Check if points_transactions table exists
    $db->exec("CREATE TABLE IF NOT EXISTS points_transactions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        type ENUM('earned', 'redeemed', 'expired') NOT NULL,
        amount INT NOT NULL,
        description VARCHAR(255),
        balance_after INT NOT NULL,
        createdat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        -- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // create purchases table if not exists (for shop controller)
    $db->exec("CREATE TABLE IF NOT EXISTS purchases (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        total_amount DECIMAL(10, 2) NOT NULL,
        status VARCHAR(50) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Clear existing rewards? Maybe check if empty first.
    $stmt = $db->query("SELECT COUNT(*) FROM rewards");
    if ($stmt->fetchColumn() == 0) {
        $sql = "INSERT INTO rewards (name, points_required, description, stock) VALUES 
        ('Réduction 10%', 500, 'Bénéficiez d''une réduction de 10% sur votre prochain achat', -1),
        ('Livraison gratuite', 300, 'Profitez de la livraison gratuite pour une commande', -1),
        ('Réduction 20%', 1000, 'Obtenez une réduction de 20% sur votre prochain achat', -1),
        ('Cadeau mystère', 750, 'Recevez un cadeau surprise avec votre prochaine commande', 50),
        ('Accès VIP', 2000, 'Accès anticipé aux nouvelles collections pendant 1 mois', 10),
        ('Bon d''achat 50€', 3000, 'Un bon d''achat de 50€ valable sur tout le site', 5)";
        
        $db->exec($sql);
        echo "Rewards seeded successfully.\n";
    } else {
        echo "Rewards already exist.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
