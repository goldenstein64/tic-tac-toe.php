<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Board;

require_once 'lib/data/Board.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

use TicTacToe\Data\Board;

#[CoversMethod(Board::class, 'empty')]
final class BoardEmptyTest extends TestCase {
    public function testDetectsEmpty() {
        $this->assertTrue(new Board()->empty());
        $this->assertTrue(Board::fromPattern(',,,,,,,,,')->empty());
    }

    #[TestWith(["XO,XO,XO,"])]
    #[TestWith(["XXXXXXXX,"])]
    #[TestWith([",XXXXXXXX"])]
    #[TestWith(["X,,,,,,,,"])]
    #[TestWith([",,,,,,,,X"])]
    public function testDetectsNonEmpty(string $pattern) {
        $this->assertFalse(Board::fromPattern($pattern)->empty());
    }
}