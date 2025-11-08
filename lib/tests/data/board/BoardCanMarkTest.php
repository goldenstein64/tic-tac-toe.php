<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Board.php';

use TicTacToe\Data\Board;
use PHPUnit\Framework\TestCase;

final class BoardCanMarkTest extends TestCase {
    /** @var array<array{int, bool}> */
    private static $cases = [
        [0, false],
        [1, false],
        [2, true],
        [3, false],
        [4, false],
        [5, true],
        [6, false],
        [7, false],
        [8, true],
    ];

    public function testMatchesOnNull() {
        foreach (self::$cases as [$pos, $expected]) {
            $board = Board::fromPattern("XO,XO,XO,");
            $this->assertEquals($expected, $board->canMark($pos));
        }
    }
}