<?php

namespace App\Service;


class Ex03Service
{

    public function upperCaseWords(string $output): string 
    {
        $words = trim($output);
        $words = explode(' ', $words);
        $words = array_filter($words, fn($word) => !empty($word));
        foreach ($words as &$word) {
            $word = trim(ucfirst(strtolower($word)));
        }
        return implode(' ', $words);
    }

    public  function countNumbers(string $output): int
    {
        $count = 0;
        for ($i = 0; $i < strlen($output); $i++) {
            if (is_numeric($output[$i])) {
                $count++;
            }
        }
        return $count;
    }
}