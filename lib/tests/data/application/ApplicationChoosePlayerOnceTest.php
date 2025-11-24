<?php declare(strict_types=1);

namespace TicTacToe\Tests\Application;

require_once 'tests/util/MockConnection.php';

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';
require_once 'src/data/Message.php';

require_once 'src/player/Human.php';
require_once 'src/player/Computer.php';
require_once 'src/player/EasyComputer.php';
require_once 'src/player/MediumComputer.php';
require_once 'src/player/HardComputer.php';
require_once 'src/Application.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use TicTacToe\Application;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message;
use TicTacToe\MessageException;
use TicTacToe\Player\EasyComputer;
use TicTacToe\Player\HardComputer;
use TicTacToe\Player\Human;
use TicTacToe\Player\MediumComputer;
use TicTacToe\Tests\Util\MockConnection;

#[CoversMethod(Application::class, 'choosePlayerOnce')]
class ApplicationChoosePlayerOnceTest extends TestCase {
    public function testReturnsComputerOnCH() {
        $conn = new MockConnection(['C', 'H']);
        $app = new Application($conn);

        $player = $app->choosePlayerOnce(Mark::X);

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\MSG_PickComputer(Mark::X),
        ], $conn->outputs);
        $this->assertInstanceOf(HardComputer::class, $player);
    }

    public function testReturnsComputerOnCM() {
        $conn = new MockConnection(['C', 'M']);
        $app = new Application($conn);

        $player = $app->choosePlayerOnce(Mark::X);

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\MSG_PickComputer(Mark::X),
        ], $conn->outputs);
        $this->assertInstanceOf(MediumComputer::class, $player);
    }

    public function testReturnsComputerOnCE() {
        $conn = new MockConnection(['C', 'E']);
        $app = new Application($conn);

        $player = $app->choosePlayerOnce(Mark::X);

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\MSG_PickComputer(Mark::X),
        ], $conn->outputs);
        $this->assertInstanceOf(EasyComputer::class, $player);
    }

    public function testReturnsHumanOnH() {
        $conn = new MockConnection(['H']);
        $app = new Application($conn);

        $player = $app->choosePlayerOnce(Mark::X);

        $this->assertEquals([new Message\MSG_PickPlayer(Mark::X)], $conn->outputs);
        $this->assertInstanceOf(Human::class, $player);
    }

    public function testThrowsOnInvalidComputer() {
        $conn = new MockConnection(['C', '@']);
        $app = new Application($conn);

        try {
            $app->choosePlayerOnce(Mark::X);
            throw new \RuntimeException('should have thrown');
        } catch (MessageException $e) {
            $this->assertEquals(new MessageException(new Message\ERR_InvalidComputer('@')), $e);
        }

        $this->assertEquals([
            new Message\MSG_PickPlayer(Mark::X),
            new Message\MSG_PickComputer(Mark::X)
        ], $conn->outputs);
    }

    public function testThrowsOnInvalidPlayer() {
        $conn = new MockConnection(['#']);
        $app = new Application($conn);

        try {
            $app->choosePlayerOnce(Mark::X);
            $this->fail('should have thrown');
        } catch (MessageException $e) {
            $this->assertEquals(new MessageException(new Message\ERR_InvalidPlayer('#')), $e);
        }

        $this->assertEquals([new Message\MSG_PickPlayer(Mark::X)], $conn->outputs);
    }
}