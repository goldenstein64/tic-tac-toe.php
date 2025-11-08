<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Board.php';

use TicTacToe\Data\Board;
use PHPUnit\Framework\TestCase;

final class BoardFullTest extends TestCase {
    private static $fullPatterns = [
        "XXOOOXXXO",
        "XXOOOXXOX",
        "XXOOXXXOO",
    ];

    private static $nonFullPatterns = [
        "XO,XO,XO,",
        "XXXXXXXX,",
        ",XXXXXXXX",
        "X,,,,,,,,",
        ",,,,,,,,X",
    ];

    public function testDetectsFull() {
        foreach (self::$fullPatterns as $pattern) {
            $this->assertTrue(Board::fromPattern($pattern)->full());
        }
    }

    public function testDetectsNonFull() {
        foreach (self::$nonFullPatterns as $pattern) {
            $this->assertFalse(Board::fromPattern($pattern)->full());
        }
    }
}