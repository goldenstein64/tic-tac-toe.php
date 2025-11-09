<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Board;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

#[CoversMethod(Board::class, 'isMarkedWith')]
final class BoardIsMarkedWithTest extends TestCase {
    #[TestWith([-1, false])]
    #[TestWith([0, true])]
    #[TestWith([1, true])]
    #[TestWith([7, true])]
    #[TestWith([8, true])]
    #[TestWith([9, false])]
    public function testFalseOnBadPosition(int $pos, bool $expected) {
        $this->assertEquals($expected, new Board()->isMarkedWith($pos, null));
    }

    #[TestWith([0, Mark::X, true])]
    #[TestWith([0, Mark::O, false])]
    #[TestWith([0, null, false])]
    #[TestWith([1, Mark::X, false])]
    #[TestWith([1, Mark::O, true])]
    #[TestWith([1, null, false])]
    #[TestWith([2, Mark::X, false])]
    #[TestWith([2, Mark::O, false])]
    #[TestWith([2, null, true])]
    public function testMatchesOnMark(int $pos, ?Mark $mark, bool $expected) {
        $pass = fn(mixed $v) => $v;
        $strBool = fn(bool $b) => $b ? 'true' : 'false';
        $board = Board::fromPattern('XO,XO,XO,');
        $this->assertEquals(
            $expected,
            $board->isMarkedWith($pos, $mark),
            "[$pos, {$pass($mark?->toString() ?? 'null')}, {$strBool($expected)}]"
        );
    }
}