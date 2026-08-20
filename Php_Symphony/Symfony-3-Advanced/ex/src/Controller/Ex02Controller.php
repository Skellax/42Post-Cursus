<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class Ex02Controller extends AbstractController
{
  
    #[Route('/{_locale}/ex02/{count}', name: 'app_ex02')]
    public function ex02Action(Request $request): Response
    {
        $_locale = $request->getLocale();
        $count = $request->attributes->get('count');
        if (!in_array($_locale, ['en', 'fr'])) {
            throw $this->createNotFoundException('Locale not supported');
        }
        if ($count < 0 || $count > 9) {
            throw $this->createNotFoundException('Count must be between 0 and 9');
        }

        $number = $this->getParameter('d07.number');

        return $this->render('ex02/ex02.html.twig', [
            'number' => $number,
            'count' => $count,
        ]);
    }
}
