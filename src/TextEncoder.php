<?php
declare(strict_types=1);

namespace App;

use InvalidArgumentException;

/**
 * Класс TextEncoder
 * Реализует методы:
 *  - base64Encode($text)
 *  - rot13($text)
 */
class TextEncoder
{
    /**
     * Кодирует строку в Base64.
     *
     * @param string $text Входной текст
     * @return string Закодированная строка
     * @throws InvalidArgumentException если строка пустая
     */
    public function base64Encode(string $text): string
    {
        if (trim($text) === '') {
            throw new InvalidArgumentException('Строка для кодирования не может быть пустой');
        }

        return base64_encode($text);
    }

    /**
     * Применяет ROT13 к латинским буквам в строке.
     *
     * @param string $text Входной текст
     * @return string Преобразованный текст
     * @throws InvalidArgumentException если строка пустая
     */
    public function rot13(string $text): string
    {
        if (trim($text) === '') {
            throw new InvalidArgumentException('Строка для кодирования не может быть пустой');
        }

        return str_rot13($text);
    }
}
