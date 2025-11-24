<?php declare(strict_types=1);

namespace TicTacToe;

use Random\Randomizer;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message\ERR_InvalidPlayer;
use TicTacToe\Data\Message\Message;
use TicTacToe\Data\Message\Connection;
use TicTacToe\Data\Message\ERR_InvalidComputer;
use TicTacToe\Data\Message\MSG_Board;
use TicTacToe\Data\Message\MSG_PickComputer;
use TicTacToe\Data\Message\MSG_PickPlayer;
use TicTacToe\Data\Message\MSG_PlayerWon;
use TicTacToe\Player\Computer;
use TicTacToe\Player\EasyComputer;
use TicTacToe\Player\HardComputer;
use TicTacToe\Player\Human;
use TicTacToe\Player\MediumComputer;
use TicTacToe\Player\Player;

require_once 'lib/player/Player.php';
require_once 'lib/player/Human.php';
require_once 'lib/player/Computer.php';
require_once 'lib/player/EasyComputer.php';
require_once 'lib/player/MediumComputer.php';
require_once 'lib/player/HardComputer.php';
require_once 'lib/data/Message.php';

class MessageException extends \Exception {
    public Message $connMsg;

    public function __construct(Message $connMsg, string $message = "", int $code = 0, \Throwable $previous = null) {
        parent::__construct($message, $code, $previous);
        $this->connMsg = $connMsg;
    }
}

class Application {
    public function __construct(private Connection $conn) {
    }

    private static function getRng(): Randomizer {
        return new Randomizer(new \Random\Engine\Xoshiro256StarStar());
    }

    private function printAndNull(Message $msg) {
        $this->conn->print($msg);
        return null;
    }

    private function chooseComputerOnce(Mark $mark): Computer {
        $input = $this->conn->prompt(new MSG_PickComputer($mark));
        return match ($input) {
            'E' => new EasyComputer(self::getRng()),
            'M' => new MediumComputer(self::getRng()),
            'H' => new HardComputer(self::getRng()),
            default => throw new MessageException(new ERR_InvalidComputer($input)),
        };
    }

    public function choosePlayerOnce(Mark $mark): Player {
        $input = $this->conn->prompt(new MSG_PickPlayer($mark));
        return match ($input) {
            'H' => new Human($this->conn),
            'C' => $this->chooseComputerOnce($mark),
            default => throw new MessageException(new ERR_InvalidPlayer($input)),
        };
    }

    public function choosePlayer(Mark $mark): Player {
        while (true) {
            try {
                return $this->choosePlayerOnce($mark);
            } catch (MessageException $e) {
                $this->conn->print($e->connMsg);
            }
        }
    }

    /** @return array<Player> */
    public function choosePlayers(): array {
        return [$this->choosePlayer(Mark::X), $this->choosePlayer(Mark::O)];
    }

    /** @param array<Player> $players */
    public function playGame(array $players): ?Mark {
        $board = new Board();
        $index = 0;
        $marks = Mark::cases();

        $this->conn->print(new MSG_Board(strval($board)));
        while (true) {
            $player = $players[$index];
            $mark = $marks[$index];
            $move = $player->getMove($board, $mark);
            $board[$move] = $mark;
            $this->conn->print(new MSG_Board(strval($board)));
            if ($board->won($mark)) {
                return $mark;
            } elseif ($board->full()) {
                return null;
            }

            $index = ($index + 1) % 2;
        }
    }

    public function displayWinner(?Mark $winner): void {
        if ($winner === null) {
            $this->conn->print(MSG_Tied);
        } else {
            $this->conn->print(new MSG_PlayerWon($winner));
        }
    }
}