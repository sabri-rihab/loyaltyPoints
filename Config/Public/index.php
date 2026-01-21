<?php
// php -S localhost:8000 -t public
// C:\xampp\htdocs\MVC\App\Views

// echo $twig->render('index.html.twig');
// echo $twig->render('index.html.twig', ['username' => $_SESSION['username'] ?? null]);

// echo "URI: " . $_SERVER['REQUEST_URI'];


session_start();
$_SESSION['products'] = [
            1 => [
                'id' => 1,
                'name' => 'Smartphone Premium',
                'price' => 799.99,
                'description' => 'Dernier modèle avec écran OLED et caméra 108MP',
                'icon' => 'SP'
            ],
            2 => [
                'id' => 2,
                'name' => 'Casque Bluetooth',
                'price' => 129.99,
                'description' => 'Son haute fidélité avec réduction de bruit active',
                'icon' => 'CB'
            ],
            3 => [
                'id' => 3,
                'name' => 'Livre PHP',
                'price' => 49.99,
                'description' => 'Maîtrisez PHP 8 et les design patterns MVC',
                'icon' => 'LP'
            ],
            4 => [
                'id' => 4,
                'name' => 'T-shirt ShopEasy',
                'price' => 24.99,
                'description' => 'T-shirt 100% coton bio avec logo ShopEasy',
                'icon' => 'TS'
            ],
            5 => [
                'id' => 5,
                'name' => 'Sac à dos',
                'price' => 59.99,
                'description' => 'Sac à dos ergonomique avec compartiment laptop',
                'icon' => 'SD'
            ],
            6 => [
                'id' => 6,
                'name' => 'Tablette graphique',
                'price' => 299.99,
                'description' => 'Tablette professionnelle pour designers',
                'icon' => 'TG'
            ]
        ];
require_once __DIR__ . '/../../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use App\Router;
use App\Controllers\AuthController;
use App\Controllers\ShopController;
use App\Controllers\ProductController;
use App\Controllers\RewardController;
use App\Controllers\CartController;

$loader = new FilesystemLoader(__DIR__ . '/../../App/Views');
$twig = new Environment($loader);

    // <a href="/cart">Panier</a>
    // <a href="/rewards">Rewards</a>
    // <a href="/logout">Logout</a>
$router = new Router();


    $router->add('GET', '/products', 'ProductController', 'show_home');
    $router->add('GET', '/logout', 'AuthController', 'logout'); 
    $router->add('GET','/rewards', 'RewardController', 'show_reward' ); 
    $router->add('POST','/rewards/redeem', 'RewardController', 'redeem' ); 
    $router->add('GET','/history', 'AuthController', 'history' ); 
    $router->add('GET','/cart', 'ShopController', 'cart' );  

    $router->add('GET', '/login', 'AuthController', 'show_login');
    $router->add('POST', '/register', 'AuthController', 'register');
    $router->add('POST', '/login', 'AuthController', 'login');

    $router->add('POST', '/shop/add', 'ShopController', 'addToCart');
    $router->add('POST', '/shop/update', 'ShopController', 'updateCart');
    $router->add('POST', '/shop/remove', 'ShopController', 'removeFromCart');

    $router->add('GET', '/shop/checkout', 'ShopController', 'checkout');
    $router->add('POST', '/shop/process-checkout', 'ShopController', 'processCheckout');
    $router->add('GET', '/shop/purchase-result', 'ShopController', 'purchaseResult');


$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// echo  "requestUri : ". $requestUri . "<br>";
// echo  "requestMethod : ". $requestMethod . "<br>";
// // die;
$requestUri = str_replace(dirname($_SERVER['SCRIPT_NAME']), '', $requestUri);

$router->dispatch($requestUri, $_SERVER['REQUEST_METHOD'], $twig);
