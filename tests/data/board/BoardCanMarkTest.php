<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Board;

require_once 'lib/data/Board.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

use TicTacToe\Data\Board;

#[CoversMethod(Board::class, 'canMark')]
final class BoardCanMarkTest extends TestCase {
    #[TestWith([0, false])]
    #[TestWith([1, false])]
    #[TestWith([2, true])]
    #[TestWith([3, false])]
    #[TestWith([4, false])]
    #[TestWith([5, true])]
    #[TestWith([6, false])]
    #[TestWith([7, false])]
    #[TestWith([8, true])]
    public function testMatchesOnNull(int $pos, bool $expected) {
        $board = Board::fromPattern("XO,XO,XO,");
        $this->assertEquals($expected, $board->canMark($pos));
    }
}