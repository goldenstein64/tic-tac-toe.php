<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Board.php';

use TicTacToe\Data\Board;
use PHPUnit\Framework\TestCase;

final class BoardEmptyTest extends TestCase {
    /** @var array<string> */
    private static $nonEmptyPatterns = [
        "XO,XO,XO,",
        "XXXXXXXX,",
        ",XXXXXXXX",
        "X,,,,,,,,",
        ",,,,,,,,X",
    ];

    public function testDetectsEmpty() {
        $this->assertTrue(new Board()->empty());
        $this->assertTrue(Board::fromPattern(',,,,,,,,,')->empty());
    }

    public function testDetectsNonEmpty() {
        foreach (self::$nonEmptyPatterns as $pattern) {
            $this->assertFalse(Board::fromPattern($pattern)->empty());
        }
    }
}