<?php

namespace Tests\Unit\Support;

use App\Support\PlainTextBlocks;
use PHPUnit\Framework\TestCase;

class PlainTextBlocksTest extends TestCase
{
    public function test_empty_text_has_no_blocks(): void
    {
        $this->assertSame([], PlainTextBlocks::parse(null));
        $this->assertSame([], PlainTextBlocks::parse("  \n\n  "));
    }

    public function test_blank_lines_separate_paragraphs_and_single_line_breaks_are_kept(): void
    {
        $blocks = PlainTextBlocks::parse("Première ligne\r\nsuite du paragraphe\r\n\r\n\r\nDeuxième paragraphe");

        $this->assertSame([
            ['type' => 'paragraph', 'text' => "Première ligne\nsuite du paragraphe"],
            ['type' => 'paragraph', 'text' => 'Deuxième paragraphe'],
        ], $blocks);
    }

    public function test_a_block_of_dash_or_bullet_lines_becomes_a_list(): void
    {
        $blocks = PlainTextBlocks::parse("Conseils :\n\n- Buvez de l’eau\n• Évitez le soleil\n-   Reposez-vous");

        $this->assertSame([
            ['type' => 'paragraph', 'text' => 'Conseils :'],
            ['type' => 'list', 'items' => ['Buvez de l’eau', 'Évitez le soleil', 'Reposez-vous']],
        ], $blocks);
    }

    public function test_a_block_mixing_text_and_dash_lines_stays_a_paragraph(): void
    {
        $blocks = PlainTextBlocks::parse("- Un point\nUne phrase normale");

        $this->assertSame([['type' => 'paragraph', 'text' => "- Un point\nUne phrase normale"]], $blocks);
    }

    public function test_a_dash_without_a_following_space_is_not_a_bullet(): void
    {
        $this->assertSame([['type' => 'paragraph', 'text' => '-5 °C la nuit']], PlainTextBlocks::parse('-5 °C la nuit'));
    }
}
