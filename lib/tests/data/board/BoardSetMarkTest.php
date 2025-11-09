<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

use InvalidArgumentException;
use OutOfBoundsException;

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

#[CoversMethod(Board::class, 'setMark')]
final class BoardSetMarkTest extends TestCase {
    public function testThrowsOnOccupied() {
        $board = Board::fromPattern(",,X,,,,,,");

        $this->expectException(InvalidArgumentException::class);
        $board->setMark(2, Mark::O);
    }

    public function testThrowsOnBadPosition() {
        $board = Board::fromPattern(",,,,,,,,,");

        $board->setMark(0, Mark::X);
        $this->expectException(OutOfBoundsException::class);
        $board->setMark(-1, Mark::X);
    }

    public static function changesStateProvider() {
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            yield [$i];
        }
    }

    #[DataProvider('changesStateProvider')]
    public function testChangesState(int $pos) {
        $board = new Board();
        $this->assertTrue($board->canMark($pos));
        $board->setMark($pos, Mark::X);
        $this->assertFalse($board->canMark($pos));
    }
}