<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class Ex01Controller extends AbstractController
{
    #[Route('/ex01', name: 'app_ex01')]
    public function ex01Action(): JsonResponse
    {
        $number = $this->getParameter('d07.number');
        $enable = $this->getParameter('d07.enable');

        return new JsonResponse([
            'number' => $number,
            'enable' => $enable,
        ]);
    }
}
