<?php

namespace App;

class TextStatistics
{
    /**
     * Подсчитывает количество слов в тексте
     */
    public function countWords(string $text): int
    {
        if (empty(trim($text)))
            return 0;

        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return count($words);
    }

    /**
     * Подсчитывает количество предложений в тексте
     */
    public function countSentences(string $text): int
    {
        if (empty(trim($text)))
            return 0;

        $sentences = preg_split('/[.!?]+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        return count($sentences);
    }

    /**
     * Вычисляет среднюю длину слова в тексте
     */
    public function getAverageWordLength(string $text): float
    {
        if (empty(trim($text)))
            return 0.0;

        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        
        if (count($words) === 0)
            return 0.0;

        $totalLength = 0;
        foreach ($words as $word)
        {
            $totalLength += mb_strlen($word);
        }

        return $totalLength / count($words);
    }
}

