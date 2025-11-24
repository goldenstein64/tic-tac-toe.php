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
use TicTacToe\Player\Human;
use TicTacToe\Tests\Util\MockConnection;

#[CoversMethod(Application::class, 'choosePlayer')]
class ApplicationChoosePlayerTest extends TestCase {
    public function testRetriesOnInvalidPlayer() {
        $conn = new MockConnection(['#', 'H']);
        $app = new Application($conn);

        $player = $app->choosePlayer(Mark::X);

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\ERR_InvalidPlayer('#'),
            new Message\MSG_PickPlayer(Mark::X),
        ], $conn->outputs);
        $this->assertInstanceOf(Human::class, $player);
    }

    public function testRetriesOnInvalidComputer() {
        $conn = new MockConnection(['C', '#', 'H']);
        $app = new Application($conn);

        $player = $app->choosePlayer(Mark::X);

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\MSG_PickComputer(Mark::X),
            new Message\ERR_InvalidComputer('#'),
            new Message\MSG_PickPlayer(Mark::X),
        ], $conn->outputs);
        $this->assertInstanceOf(Human::class, $player);
    }
}