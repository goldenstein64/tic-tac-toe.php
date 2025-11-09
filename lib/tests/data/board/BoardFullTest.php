<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Board;

require_once 'src/data/Board.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

use TicTacToe\Data\Board;

#[CoversMethod(Board::class, 'full')]
final class BoardFullTest extends TestCase {
    #[TestWith(["XXOOOXXXO"])]
    #[TestWith(["XXOOOXXOX"])]
    #[TestWith(["XXOOXXXOO"])]
    public function testDetectsFull(string $pattern) {
        $this->assertTrue(Board::fromPattern($pattern)->full());
    }

    #[TestWith(["XO,XO,XO,"])]
    #[TestWith(["XXXXXXXX,"])]
    #[TestWith([",XXXXXXXX"])]
    #[TestWith(["X,,,,,,,,"])]
    #[TestWith([",,,,,,,,X"])]
    public function testDetectsNonFull(string $pattern) {
        $this->assertFalse(Board::fromPattern($pattern)->full());
    }
}