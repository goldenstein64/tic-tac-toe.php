<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Board;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

#[CoversMethod(Board::class, 'won')]
final class BoardWonTest extends TestCase {
    #[TestWith(["XXX,,,,,,"])]
    #[TestWith([",,,XXX,,,"])]
    #[TestWith([",,,,,,XXX"])]
    #[TestWith(["X,,X,,X,,"])]
    #[TestWith([",X,,X,,X,"])]
    #[TestWith([",,X,,X,,X"])]
    #[TestWith(["X,,,X,,,X"])]
    #[TestWith([",,X,X,X,,"])]
    public function testDetectsAllLegalMatches(string $pattern) {
        $oPattern = str_replace('X', 'O', $pattern);
        $xBoard = Board::fromPattern($pattern);
        $oBoard = Board::fromPattern($oPattern);

        $this->assertTrue($xBoard->won(Mark::X));
        $this->assertTrue($oBoard->won(Mark::O));
        $this->assertFalse($xBoard->won(Mark::O));
        $this->assertFalse($oBoard->won(Mark::X));
    }

    #[TestWith(["XXOOOXXXO"])]
    #[TestWith(["XXOOOXXOX"])]
    #[TestWith(["XXOOXXXOO"])]
    public function testDetectsNoMatches(string $pattern) {
        $board = Board::fromPattern($pattern);
        $this->assertFalse($board->won(Mark::X));
        $this->assertFalse($board->won(Mark::O));
    }
}