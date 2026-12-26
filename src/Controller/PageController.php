<?php
// src/Controller/PageController.php
namespace Kasikja\Carlent\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/lucky/number/{max}', name: 'app_lucky_number')]
    public function number(int $max): Response
    {
        $number = random_int(0, $max);

        return new Response(
            '<html><body>Lucky number: '.$number.'</body></html>'
        );
    }

    #[Route('/ahoj', name: 'ahoj')]
    public function test():Response

    {
        return $this->render("base.html.twig", []);
    }


    #[Route('/', name: 'home')]
    public function home():Response
    {
        return $this->render("home.html.twig", []);
    }


    #[Route('/car', name: 'car')]
    public function car():Response
    {
        return $this->render("car.html.twig", []);
    }
}