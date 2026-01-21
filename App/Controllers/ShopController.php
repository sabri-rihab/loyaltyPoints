<?php
namespace App\Controllers;
use Twig\Environment;
use App\Controllers\Cart;
use App\Models\Purchase;
use App\Models\Repositories\UserRepository;


class ShopController
{
   
    private \Twig\Environment $twig;
    private Cart $cart;
    private array $products;

    
    public function __construct(\Twig\Environment $twig)
    {
        $this->twig = $twig;
        $this->cart = new Cart();
        $this->products = $_SESSION['products'];
    }

    private function getCommonData(): array
    {
        return [
            'user' => $_SESSION['user'],
            'cart_count' => $this->cart->getCount()
        ];
    }

    public function index(): void
    {
        echo $this->twig->render('index.html.twig', array_merge(
            $this->getCommonData(),
            ['products' => $this->products]
        ));
    }

    public function cart(): void
    {
        echo $this->twig->render('cart.html.twig', array_merge(
            $this->getCommonData(),

            [
                'cart_items' => $this->cart->getItems(),
                'cart_total' => $this->cart->getTotal(),
                'loyalty_points' => $this->cart->calculateLoyaltyPoints()
            ]
        ));
    }

    public function addToCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /products');
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if (isset($this->products[$productId]) && $quantity > 0) {
            $product = $this->products[$productId];
            $this->cart->addItem(
                $product['id'],
                $product['name'],
                $product['price'],
                $quantity
            );
        }

        header('Location: /products');
        exit;
    }

    public function updateCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /shop/cart');
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 0);

        $this->cart->updateQuantity($productId, $quantity);

        header('Location: /shop/cart');
        exit;
    }

    public function removeFromCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /shop/cart');
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $this->cart->removeItem($productId);

        header('Location: /shop/cart');
        exit;
    }

    public function checkout(): void
    {
        if ($this->cart->isEmpty()) {
            header('Location: /shop/cart');
            exit;
        }

        $checkoutError = $_SESSION['checkout_error'] ?? null;
        unset($_SESSION['checkout_error']);

        echo $this->twig->render('shop/checkout.html.twig', array_merge(
            $this->getCommonData(),
            [
                'cart_items' => $this->cart->getItems(),
                'cart_total' => $this->cart->getTotal(),
                'loyalty_points' => $this->cart->calculateLoyaltyPoints(),
                'checkout_error' => $checkoutError
            ]
        ));
    }

    public function processCheckout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /shop/checkout');
            exit;
        }

        if ($this->cart->isEmpty()) {
            header('Location: /shop/cart');
            exit;
        }

        $cardName = trim($_POST['card_name'] ?? '');
        $cardNumber = trim($_POST['card_number'] ?? '');
        $cardExpiry = trim($_POST['card_expiry'] ?? '');
        $cardCvv = trim($_POST['card_cvv'] ?? '');

        if (empty($cardName) || empty($cardNumber) || empty($cardExpiry) || empty($cardCvv)) {
            $_SESSION['checkout_error'] = 'Veuillez remplir tous les champs.';
            header('Location: /shop/checkout');
            exit;
        }

        $cartTotal = $this->cart->getTotal();
        $pointsEarned = $this->cart->calculateLoyaltyPoints();
        $previousPoints = $_SESSION['user']['loyalty_points'];

        $_SESSION['user']['loyalty_points'] += $pointsEarned;
        $userId = $_SESSION['user']['id'];

        //----------------    save total points    ------------------
        $userRepo = new UserRepository();
        $userRepo->updateLoyaltyPoints($userId, $_SESSION['user']['loyalty_points']);

        //----------------   log points transaction   ----------------
        $pointsRepo = new \App\Models\Repositories\PointsTransactionRepository();
        $pointsRepo->create(
            $userId,
            'earned',
            $pointsEarned,
            "Purchase earning (Cart: {$cartTotal}€)",
            $_SESSION['user']['loyalty_points']
        );

        //----------------  save puchase    ---------------------
        $purchaseModel = new Purchase();
        $purchaseModel->create([
            'user_id' => $userId,
            'total_amount' => $cartTotal,
            'status' => 'completed'
        ]);

        $_SESSION['last_purchase'] = [
            'items' => $this->cart->getItems(),
            'total' => $cartTotal,
            'points_earned' => $pointsEarned,
            'previous_points' => $previousPoints,
            'new_points' => $_SESSION['user']['loyalty_points'],
            'date' => date('Y-m-d H:i:s')
        ];

        $this->cart->clear();

        header('Location: /shop/purchase-result');
        exit;
    }

    public function purchaseResult(): void
    {
        if (!isset($_SESSION['last_purchase'])) {
            header('Location: /shop');
            exit;
        }

        echo $this->twig->render('shop/purchase_result.html.twig', array_merge(
            $this->getCommonData(),
            ['purchase' => $_SESSION['last_purchase']]
        ));
    }
}
