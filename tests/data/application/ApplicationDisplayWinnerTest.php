<?php declare(strict_types=1);

namespace TicTacToe\Tests\Application;

require_once 'tests/util/MockConnection.php';

require_once 'lib/data/Message.php';

require_once 'lib/player/Human.php';
require_once 'lib/Application.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;
use TicTacToe\Application;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message;
use TicTacToe\Tests\Util\MockConnection;

#[CoversMethod(Application::class, 'displayWinner')]
class ApplicationDisplayWinnerTest extends TestCase {
    public function testTieOnNull() {
        $conn = new MockConnection([]);
        $app = new Application($conn);

        $app->displayWinner(null);

        $this->assertEquals([MSG_Tied], $conn->outputs);
    }

    public function testWinXOnMarkX() {
        $conn = new MockConnection([]);
        $app = new Application($conn);

        $app->displayWinner(Mark::X);

        $this->assertEquals([new Message\MSG_PlayerWon(Mark::X)], $conn->outputs);
    }

    public function testWinOOnMarkO() {
        $conn = new MockConnection([]);
        $app = new Application($conn);

        $app->displayWinner(Mark::O);

        $this->assertEquals([new Message\MSG_PlayerWon(Mark::O)], $conn->outputs);
    }
}