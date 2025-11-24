<?php declare(strict_types=1);

namespace TicTacToe\Tests\Application;

require_once 'tests/util/MockConnection.php';

require_once 'src/data/Message.php';

require_once 'src/player/Human.php';
require_once 'src/Application.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use TicTacToe\Application;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message;
use TicTacToe\Player\EasyComputer;
use TicTacToe\Player\HardComputer;
use TicTacToe\Player\Human;
use TicTacToe\Player\MediumComputer;
use TicTacToe\Tests\Util\MockConnection;

#[CoversMethod(Application::class, 'choosePlayers')]
class ApplicationChoosePlayersTest extends TestCase {
    public function testRetriesOnInvalidPlayer() {
        $conn = new MockConnection(['#', 'C', 'H', '@', '$', 'H']);
        $app = new Application($conn);

        $players = $app->choosePlayers();

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\ERR_InvalidPlayer('#'),
            new Message\MSG_PickPlayer(Mark::X),
            new Message\MSG_PickComputer(Mark::X),
            new Message\MSG_PickPlayer(Mark::O),
            new Message\ERR_InvalidPlayer('@'),
            new Message\MSG_PickPlayer(Mark::O),
            new Message\ERR_InvalidPlayer('$'),
            new Message\MSG_PickPlayer(Mark::O),
        ], $conn->outputs);

        $this->assertEquals(2, count($players));
        $this->assertInstanceOf(HardComputer::class, $players[0]);
        $this->assertInstanceOf(Human::class, $players[1]);
    }

    public function testRetriesOnInvalidComputer() {
        $conn = new MockConnection(['C', '@', 'C', 'M', '$', 'C', '%', 'C', 'E']);
        $app = new Application($conn);

        $players = $app->choosePlayers();

        $this->assertEquals(
            [
                new Message\MSG_PickPlayer(Mark::X), // "C"
                new Message\MSG_PickComputer(Mark::X), // "@"
                new Message\ERR_InvalidComputer('@'),
                new Message\MSG_PickPlayer(Mark::X), // "C"
                new Message\MSG_PickComputer(Mark::X), // "M"
                new Message\MSG_PickPlayer(Mark::O), // "@"
                new Message\ERR_InvalidPlayer('$'),
                new Message\MSG_PickPlayer(Mark::O), // "C"
                new Message\MSG_PickComputer(Mark::O), // "@"
                new Message\ERR_InvalidComputer('%'),
                new Message\MSG_PickPlayer(Mark::O), // "C"
                new Message\MSG_PickComputer(Mark::O), // "E"
            ],
            $conn->outputs
        );

        $this->assertEquals(2, count($players));
        $this->assertInstanceOf(MediumComputer::class, $players[0]);
        $this->assertInstanceOf(EasyComputer::class, $players[1]);
    }
}