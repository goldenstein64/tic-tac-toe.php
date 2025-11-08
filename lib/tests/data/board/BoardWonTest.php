<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

use PHPUnit\Framework\TestCase;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

final class BoardWonTest extends TestCase {
    /** @var array<string> */
    private static $winPatterns = [
        "XXX,,,,,,",
        ",,,XXX,,,",
        ",,,,,,XXX",
        "X,,X,,X,,",
        ",X,,X,,X,",
        ",,X,,X,,X",
        "X,,,X,,,X",
        ",,X,X,X,,",
    ];

    /** @var array<string> */
    private static $tiePatterns = [
        "XXOOOXXXO",
        "XXOOOXXOX",
        "XXOOXXXOO",
    ];

    public function testDetectsAllLegalMatches() {
        foreach (self::$winPatterns as $pattern) {
            $oPattern = str_replace('X', 'O', $pattern);
            $xBoard = Board::fromPattern($pattern);
            $oBoard = Board::fromPattern($oPattern);

            $this->assertTrue($xBoard->won(Mark::X));
            $this->assertTrue($oBoard->won(Mark::O));
            $this->assertFalse($xBoard->won(Mark::O));
            $this->assertFalse($oBoard->won(Mark::X));
        }
    }

    public function testDetectsNoMatches() {
        foreach (self::$tiePatterns as $pattern) {
            $board = Board::fromPattern($pattern);
            $this->assertFalse($board->won(Mark::X));
            $this->assertFalse($board->won(Mark::O));
        }
    }
}