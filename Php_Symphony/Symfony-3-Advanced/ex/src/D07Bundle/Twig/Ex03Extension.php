<?php

namespace App\D07Bundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;
use App\Service\Ex03Service;

class Ex03Extension extends AbstractExtension
{
    public function __construct(private Ex03Service $ex03Service)
    {
    }


    public function getFilters(): array
    {
        return [
            new TwigFilter('upperCaseWords', [$this->ex03Service, 'upperCaseWords'])
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('countNumbers', [$this->ex03Service, 'countNumbers'])
        ];
    }
}