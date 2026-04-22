<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response; // On change JsonResponse par Response
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        // Cette ligne dit à Symfony d'aller chercher le fichier HTML dans templates/home/
        return $this->render('index.html.twig');
    }
}
