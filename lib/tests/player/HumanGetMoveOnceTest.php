<?php declare(strict_types=1);

namespace TicTacToe\Tests\Human;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';
require_once 'src/player/Human.php';
require_once 'tests/util/MockConnection.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\TestWith;

use TicTacToe\Data\Message\Message;
use TicTacToe\Data\Message\ERR_NotANumber;
use TicTacToe\Data\Message\ERR_Occupied;
use TicTacToe\Data\Message\ERR_OutOfRange;
use TicTacToe\Tests\Util\MockConnection;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message\MSG_PickMove;
use TicTacToe\Player\Human;

#[CoversMethod(Human::class, 'getMoveOnce')]
class HumanGetMoveOnceTest extends TestCase {

    /**
     * @param string $pattern
     * @param array<string> $input
     * @param ?int $move
     * @param array<Message> $output
     */
    #[TestWith([",,,,,,,,,", ["2"], 1, [new MSG_PickMove(Mark::X)]])]
    #[TestWith([",XO,,,,,,", ["3"], null, [new MSG_PickMove(Mark::X), new ERR_Occupied(3)]])]
    #[TestWith([",,,,,,,,,", ["0"], null, [new MSG_PickMove(Mark::X), new ERR_OutOfRange(0)]])]
    #[TestWith([",,,,,,,,,", ["@"], null, [new MSG_PickMove(Mark::X), new ERR_NotANumber("@")]])]
    #[TestWith([",,,,,,,,,", ["999999999999999999999999"], null, [new MSG_PickMove(Mark::X), new ERR_NotANumber("999999999999999999999999")]])]
    public function testWorks(string $pattern, array $input, ?int $expected, array $output) {
        $board = Board::fromPattern($pattern);
        $conn = new MockConnection($input);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertEquals($output, $conn->outputs);
        $this->assertEquals($expected, $move);
    }

    public function testPrintsPositionIsOccupied() {
        $board = Board::fromPattern(',XO,,,,,,');
        $conn = new MockConnection(["3"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new MSG_PickMove(Mark::X), new ERR_Occupied(3)], $conn->outputs);
    }

    public function testPrintsPositionOutOfRange() {
        $board = new Board();
        $conn = new MockConnection(["0"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new MSG_PickMove(Mark::X), new ERR_OutOfRange(0)], $conn->outputs);
    }

    public function testPrintsNotANumberOnNonInt() {
        $board = new Board();
        $conn = new MockConnection(["@"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new MSG_PickMove(Mark::X), new ERR_NotANumber("@")], $conn->outputs);
    }

    public function testPrintsNotANumberOnHugeInt() {
        $board = new Board();
        $conn = new MockConnection(["999999999999999999999999"]);
        $human = new Human($conn);

        $move = $human->getMoveOnce($board, Mark::X);

        $this->assertNull($move);
        $this->assertEquals([new MSG_PickMove(Mark::X), new ERR_NotANumber("999999999999999999999999")], $conn->outputs);
    }
}