<?php
namespace App\Controllers;

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Models\Entities\User;
use App\Models\Repositories\UserRepository;
use Twig\Environment;

class ProductController
{
    private Environment $twig;
    public function __construct($twig){
        $this->twig = $twig;
    }
        
    public function show_home(){
        if(isset($_SESSION['user'])){
            $products = $_SESSION['products'];
            echo $this->twig->render('home.html.twig', ['products' => $products]);
        }else {
            echo "<a href='/login'>login first!</a>";
        }

    }
}