<?php

namespace Tests\Unit\Support;

use App\Support\WhatsApp;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class WhatsAppTest extends TestCase
{
    /**
     * @return array<string, array{?string, ?string}>
     */
    public static function numbers(): array
    {
        return [
            'moroccan mobile with spaces' => ['06 12 34 56 78', '212612345678'],
            'moroccan landline' => ['0536 12 34 56', '212536123456'],
            'international with plus' => ['+212 6 12 34 56 78', '212612345678'],
            'international with 00 prefix' => ['00212612345678', '212612345678'],
            'already normalized' => ['212612345678', '212612345678'],
            'empty string' => ['', null],
            'null' => [null, null],
            'letters only' => ['pas de numéro', null],
        ];
    }

    #[DataProvider('numbers')]
    public function test_normalizes_numbers_to_international_digits(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, WhatsApp::normalizeNumber($input));
    }

    public function test_url_targets_the_normalized_number_with_encoded_message(): void
    {
        $url = WhatsApp::url('06 12 34 56 78', 'Bonjour & merci');

        $this->assertSame('https://wa.me/212612345678?text=Bonjour%20%26%20merci', $url);
    }

    public function test_url_without_number_lets_the_visitor_choose_a_contact(): void
    {
        $this->assertSame('https://wa.me/?text=Bonjour', WhatsApp::url(null, 'Bonjour'));
    }

    public function test_displays_moroccan_numbers_in_the_national_format(): void
    {
        $this->assertSame('06 05 09 34 74', WhatsApp::displayNumber('212605093474'));
        $this->assertSame('+33612345678', WhatsApp::displayNumber('0033612345678'));
        $this->assertNull(WhatsApp::displayNumber(null));
    }
}
