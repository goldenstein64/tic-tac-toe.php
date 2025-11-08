<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use PHPUnit\Framework\TestCase;

final class BoardIsMarkedWithTest extends TestCase {
    /** @var array<array{int, bool}> */
    private static $positionChecks = [
        [-1, false],
        [0, true],
        [1, true],
        [7, true],
        [8, true],
        [9, false],
    ];

    public function testFalseOnBadPosition() {
        foreach (self::$positionChecks as [$pos, $expected]) {
            $this->assertEquals($expected, new Board()->isMarkedWith($pos, null));
        }
    }

    /** @var array<array{int, Mark, bool}> */
    private static $patternMatches = [
        [0, Mark::X, true],
        [0, Mark::O, false],
        [0, null, false],
        [1, Mark::X, false],
        [1, Mark::O, true],
        [1, null, false],
        [2, Mark::X, false],
        [2, Mark::O, false],
        [2, null, true],
    ];

    public function testMatchesOnMark() {
        $pass = fn(mixed $v) => $v;
        $strBool = fn(bool $b) => $b ? 'true' : 'false';
        foreach (self::$patternMatches as [$pos, $mark, $expected]) {
            $board = Board::fromPattern('XO,XO,XO,');
            $this->assertEquals(
                $expected,
                $board->isMarkedWith($pos, $mark),
                "[$pos, {$pass($mark?->toString() ?? 'null')}, {$strBool($expected)}]"
            );
        }
    }
}