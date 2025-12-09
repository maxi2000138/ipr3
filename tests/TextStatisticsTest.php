<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\TextStatistics;

class TextStatisticsTest extends TestCase
{
    private TextStatistics $_textStatistics;

    protected function setUp(): void
    {
        $this->_textStatistics = new TextStatistics();
    }

    public function testCountWordsWithNormalText(): void
    {
        $text = "Это простой текст для тестирования";
        $this->assertEquals(5, $this->_textStatistics->countWords($text));
    }

    public function testCountWordsWithMultipleSpaces(): void
    {
        $text = "Слова    с    множественными    пробелами";
        $this->assertEquals(4, $this->_textStatistics->countWords($text));
    }

    public function testCountWordsWithEmptyString(): void
    {
        $text = "";
        $this->assertEquals(0, $this->_textStatistics->countWords($text));
    }

    public function testCountWordsWithOnlySpaces(): void
    {
        $text = "     ";
        $this->assertEquals(0, $this->_textStatistics->countWords($text));
    }

    public function testCountWordsWithSingleWord(): void
    {
        $text = "Слово";
        $this->assertEquals(1, $this->_textStatistics->countWords($text));
    }

    public function testCountSentencesWithNormalText(): void
    {
        $text = "Первое предложение. Второе предложение! Третье предложение?";
        $this->assertEquals(3, $this->_textStatistics->countSentences($text));
    }

    public function testCountSentencesWithSingleSentence(): void
    {
        $text = "Одно предложение.";
        $this->assertEquals(1, $this->_textStatistics->countSentences($text));
    }

    public function testCountSentencesWithEmptyString(): void
    {
        $text = "";
        $this->assertEquals(0, $this->_textStatistics->countSentences($text));
    }

    public function testCountSentencesWithOnlySpaces(): void
    {
        $text = "     ";
        $this->assertEquals(0, $this->_textStatistics->countSentences($text));
    }

    public function testCountSentencesWithMultiplePunctuation(): void
    {
        $text = "Предложение!!! Второе... Третье???";
        $this->assertEquals(3, $this->_textStatistics->countSentences($text));
    }

    public function testCountSentencesWithoutPunctuation(): void
    {
        $text = "Текст без знаков препинания";
        $this->assertEquals(1, $this->_textStatistics->countSentences($text));
    }

    public function testGetAverageWordLengthWithNormalText(): void
    {
        $text = "один два три";
        $this->assertEqualsWithDelta(3.33, $this->_textStatistics->getAverageWordLength($text), 0.01);
    }

    public function testGetAverageWordLengthWithDifferentLengths(): void
    {
        $text = "я программист";
        $average = $this->_textStatistics->getAverageWordLength($text);
        $this->assertEquals(6.0, $average);
    }

    public function testGetAverageWordLengthWithEmptyString(): void
    {
        $text = "";
        $this->assertEquals(0.0, $this->_textStatistics->getAverageWordLength($text));
    }

    public function testGetAverageWordLengthWithOnlySpaces(): void
    {
        $text = "     ";
        $this->assertEquals(0.0, $this->_textStatistics->getAverageWordLength($text));
    }

    public function testGetAverageWordLengthWithSingleWord(): void
    {
        $text = "программирование";
        $this->assertEquals(16.0, $this->_textStatistics->getAverageWordLength($text));
    }

    public function testGetAverageWordLengthWithLongText(): void
    {
        $text = "Это очень длинный текст для проверки средней длины слов в предложении";
        $average = $this->_textStatistics->getAverageWordLength($text);
        $this->assertGreaterThan(0, $average);
        $this->assertIsFloat($average);
    }

    public function testGetAverageWordLengthWithSpecialCharacters(): void
    {
        $text = "текст с символами! и знаками?";
        $average = $this->_textStatistics->getAverageWordLength($text);
        $this->assertGreaterThan(0, $average);
    }
}

