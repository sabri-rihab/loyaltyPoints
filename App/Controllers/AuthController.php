<?php
namespace App\Controllers;


require_once __DIR__ . '/../../vendor/autoload.php';
use App\Models\Entities\User;
use App\Models\Repositories\UserRepository;
use Twig\Environment;

class AuthController
{
    private Environment $twig;
    public function __construct($twig){
        $this->twig = $twig;
    }

    public function show_login(){
        if(!isset($_SESSION['user'])){
            echo $this->twig->render('login.html.twig');
        }else {
            echo "You are already logedIn <a href='/logout'> click to logout </a> <br> <a href='/products'> click to return to home page </a>";
        }
    }
        
    public function showHome(){
        if(isset($_SESSION['user'])){
            $products = $_SESSION['products'];
            echo $this->twig->render('home.html.twig', $products);
        }else {echo "You have to logIn first! <a href='/login'> click to logIn</a>";}
    }

    public function register(){
        if(isset($_POST['sign_up']) || $_POST['password'] === $_POST['confirm_password']){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = new User(0 ,$name, $email, $password);
            
            $repo = new UserRepository();
            $repo->add($user);
            header('location: /');
        }else{
            echo "something went wrong! try again.";
        }
    }

    public function login(){
        if(isset($_POST['login'])){
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $repo = new UserRepository();
            $user = $repo->Login($email, $password);

            if(empty($user)){
                echo 'email or password incorrect!';
            }else{
                // $_SESSION['user_id'] = $user->getUserID();
                // $_SESSION['username'] = $user->getUsername();
                $_SESSION['user'] = [
                    'id' => $user->getUserID(),
                    'username' => $user->getUsername(),
                    'loyalty_points' => $user->getTotalPoints()
                ];
                header('location: /products');
                // print_r($_SESSION);
            }

        }else{
            echo "something went wrong! Try again.";
        }
    }


        public function logout()
        {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_unset();
                session_destroy();
            }

            // Delete sessionID from  cookie
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }

            header('Location: /login');
            exit;
        }  















    public function history()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $pointsRepo = new \App\Models\Repositories\PointsTransactionRepository();
        $transactions = $pointsRepo->findAllByUserId($userId);

        echo $this->twig->render('history.html.twig', [
            'user' => $_SESSION['user'],
            'transactions' => $transactions
        ]);
    }
}