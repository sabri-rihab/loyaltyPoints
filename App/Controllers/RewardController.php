<?php
namespace App\Controllers;

use App\Models\Repositories\RewardRepository;
use App\Models\Repositories\UserRepository;
use App\Models\Repositories\PointsTransactionRepository;
use Twig\Environment;

class RewardController
{
    private Environment $twig;
    private $rewardRepo;
    private $userRepo;
    private $pointsRepo;

    public function __construct($twig)
    {
        $this->twig = $twig;
        $this->rewardRepo = new RewardRepository();
        $this->userRepo = new UserRepository();
        $this->pointsRepo = new PointsTransactionRepository();
    }
        
    public function show_reward()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $rewards = $this->rewardRepo->findAll();
        $userPoints = $_SESSION['user']['loyalty_points'] ?? 0;

        echo $this->twig->render('rewards.html.twig', [
            'rewards' => $rewards,
            'user_points' => $userPoints,
            'user' => $_SESSION['user'] ?? null
        ]);
    }

    public function redeem()
    {
        if (!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $rewardId = $_POST['reward_id'];
        
        $reward = $this->rewardRepo->findById($rewardId);

        if (!$reward) {
            // Error handling
            header('Location: /rewards');
            exit;
        }

        $currentPoints = $_SESSION['user']['loyalty_points'];

        if ($currentPoints >= $reward->getPointsRequired()) {
            
            if ($reward->getStock() == 0) {
                $_SESSION['flash_error'] = "Désolé, cette récompense est en rupture de stock !";
                header('Location: /rewards');
                exit;
            }

            $newPoints = $currentPoints - $reward->getPointsRequired();
            
            // Update User Points
            $this->userRepo->updateLoyaltyPoints($userId, $newPoints);
            $_SESSION['user']['loyalty_points'] = $newPoints;
            
            $this->rewardRepo->decrementStock($rewardId);

            // Log Transaction
            $this->pointsRepo->create(
                $userId,
                'redeemed',
                -$reward->getPointsRequired(),
                "Redeemed reward: " . $reward->getName(),
                $newPoints
            );
            
            $_SESSION['flash_message'] = "Récompense débloquée : " . $reward->getName();
        } else {
            $_SESSION['flash_error'] = "Points insuffisants !";
        }

        header('Location: /rewards');
        exit;
    }
}