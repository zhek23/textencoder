<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\TextEncoder;

class TextEncoderTest extends TestCase
{
    private TextEncoder $encoder;

    protected function setUp(): void
    {
        $this->encoder = new TextEncoder();
    }

    public function testBase64EncodeSimpleAscii(): void
    {
        $encoded = $this->encoder->base64Encode('Hello');
        $this->assertEquals('SGVsbG8=', $encoded);
    }

    public function testBase64EncodeHelloWorld(): void
    {
        $encoded = $this->encoder->base64Encode('Hello, world!');
        $this->assertEquals('SGVsbG8sIHdvcmxkIQ==', $encoded);
    }

    public function testBase64EncodeEmptyString(): void
    {
        $encoded = $this->encoder->base64Encode('');
        $this->assertEquals('', $encoded);
    }

    public function testBase64EncodeUnicode(): void
    {
        $text = 'Привет, мир!';
        $encoded = $this->encoder->base64Encode($text);
        $this->assertEquals($text, base64_decode($encoded));
    }
public function testBase64EncodeThrowsOnEmptyString(): void
{
    $this->expectException(InvalidArgumentException::class);
    $this->encoder->base64Encode('');
}

public function testRot13ThrowsOnEmptyString(): void
{
    $this->expectException(InvalidArgumentException::class);
    $this->encoder->rot13('');
}

    public function testRot13Simple(): void
    {
        $encoded = $this->encoder->rot13('Hello');
        $this->assertEquals('Uryyb', $encoded);
    }

    public function testRot13IsReversible(): void
    {
        $text = 'PHP 8.2 is cool!';
        $encoded = $this->encoder->rot13($text);
        $decoded = $this->encoder->rot13($encoded);
        $this->assertEquals($text, $decoded);
    }

    public function testRot13NotAffectDigitsAndPunctuation(): void
    {
        $text = '1234!?-';
        $encoded = $this->encoder->rot13($text);
        $this->assertEquals($text, $encoded);
    }

}

