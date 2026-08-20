<?php

namespace App\Tests\Service;

use PHPUnit\Framework\TestCase;
use App\Service\Ex03Service;

final class Ex03ServiceTest extends TestCase
{
    public function testWhitoutString(): void
    {
        $service = new Ex03Service();
        $result = $service->upperCaseWords('');
        $this->assertEquals('', $result);
    }

    public function testWithString(): void
    {
        $service = new Ex03Service();
        $result = $service->upperCaseWords('hello world');
        $this->assertEquals('Hello World', $result);
    }

    public function testWithStringWithMultipleSpaces(): void
    {
        $service = new Ex03Service();
        $result = $service->upperCaseWords('  CEci      eSt      uN       TEST    !  ');
        $this->assertEquals('Ceci Est Un Test !', $result);
    }

    public function testWhitoutNubers(): void
    {
        $service = new Ex03Service();
        $result = $service->countNumbers("Il y'a pas de nombre dans cette phrase");
        $this->assertEquals(0, $result);
    }

    public function testWithNumbers(): void
    {
        $service = new Ex03Service();
        $result = $service->countNumbers("Il y' a 2 chiens et 2 chats dans ma rue");
        $this->assertEquals(2, $result);
    }

    public function testWithBiggerNumbers(): void
    {
        $service = new Ex03Service();
        $result = $service->countNumbers("Vous savez combien ca fait 1 000 000 ?");
        $this->assertEquals(7, $result);
    }
}