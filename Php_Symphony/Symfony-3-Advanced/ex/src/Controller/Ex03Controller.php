<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class Ex03Controller extends AbstractController
{
    #[Route('/{_locale}/ex03', name: 'app_ex03')]
    public function ex03WithLocale(): Response
    {
        return $this->render('ex03/ex03.html.twig');
    }

    #[Route('/ex03', name: 'app_ex03_without_locale')]
    public function ex03WithoutLocale(): Response
    {
        return $this->render('ex03/ex03.html.twig');
    }
}
