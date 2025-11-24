<?php declare(strict_types=1);

namespace TicTacToe\Tests\Application;

require_once 'tests/util/MockConnection.php';

require_once 'src/data/Message.php';

require_once 'src/player/Human.php';
require_once 'src/Application.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use Random\Randomizer;
use TicTacToe\Application;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message;
use TicTacToe\Player\EasyComputer;
use TicTacToe\Player\HardComputer;
use TicTacToe\Player\Human;
use TicTacToe\Player\MediumComputer;
use TicTacToe\Tests\Util\MockConnection;

#[CoversMethod(Application::class, 'playGame')]
class ApplicationPlayGameTest extends TestCase {
    public function testCanRunBetweenHumans() {
        $conn = new MockConnection(['1', '2', '7', '4', '9', '5', '8']);
        $app = new Application($conn);

        $human1 = new Human($conn);
        $human2 = new Human($conn);

        $winner = $app->playGame([$human1, $human2]);

        $this->assertEquals(Mark::X, $winner);
        $this->assertEquals(
            [
                new Message\MSG_Board(',,,,,,,,,'),
                new Message\MSG_PickMove(Mark::X), // "1"
                new Message\MSG_Board('X,,,,,,,,'),
                new Message\MSG_PickMove(Mark::O), // "2"
                new Message\MSG_Board('XO,,,,,,,'),
                new Message\MSG_PickMove(Mark::X), // "7"
                new Message\MSG_Board('XO,,,,X,,'),
                new Message\MSG_PickMove(Mark::O), // "4"
                new Message\MSG_Board('XO,O,,X,,'),
                new Message\MSG_PickMove(Mark::X), // "9"
                new Message\MSG_Board('XO,O,,X,X'),
                new Message\MSG_PickMove(Mark::O), // "5"
                new Message\MSG_Board('XO,OO,X,X'),
                new Message\MSG_PickMove(Mark::X), // "8"
                new Message\MSG_Board('XO,OO,XXX'),
            ],
            $conn->outputs,
        );
    }

    private static function getRng(): Randomizer {
        return new Randomizer(new \Random\Engine\Xoshiro256StarStar());
    }

    public function testCanRunBetweenComputers() {
        $conn = new MockConnection([]);
        $app = new Application($conn);

        $app->playGame([new MediumComputer($this->getRng()), new MediumComputer($this->getRng())]);

        // only testing whether the above function doesn't error
        $this->expectNotToPerformAssertions();
    }
}