<?php declare(strict_types=1);

namespace TicTacToe\Tests\Player;

require_once 'lib/data/Board.php';
require_once 'lib/data/Mark.php';
require_once 'lib/player/Human.php';
require_once 'tests/util/MockConnection.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;

use TicTacToe\Data\Message;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use TicTacToe\Player\Human;

use TicTacToe\Tests\Util\MockConnection;

#[CoversMethod(Human::class, 'getMoveOnce')]
class HumanGetMoveOnceTest extends TestCase {
    public function testWorks() {
        $board = new Board();
        $conn = new MockConnection(["2"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertEquals([new Message\MSG_PickMove(Mark::X)], $conn->outputs);
        $this->assertEquals(1, $move);
    }

    public function testPrintsPositionIsOccupied() {
        $board = Board::fromPattern(',XO,,,,,,');
        $conn = new MockConnection(["3"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new Message\MSG_PickMove(Mark::X), new Message\ERR_Occupied(3)], $conn->outputs);
    }

    public function testPrintsPositionOutOfRange() {
        $board = new Board();
        $conn = new MockConnection(["0"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new Message\MSG_PickMove(Mark::X), new Message\ERR_OutOfRange(0)], $conn->outputs);
    }

    public function testPrintsNotANumberOnNonInt() {
        $board = new Board();
        $conn = new MockConnection(["@"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new Message\MSG_PickMove(Mark::X), new Message\ERR_NotANumber("@")], $conn->outputs);
    }

    public function testPrintsOutOfRangeOnHugeInt() {
        $board = new Board();
        $conn = new MockConnection(["999999999999999999999999"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new Message\MSG_PickMove(Mark::X), new Message\ERR_OutOfRange(PHP_INT_MAX)], $conn->outputs);
    }
}