<?php declare(strict_types=1);

namespace TicTacToe\Player;


use NumberFormatter;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message\Connection;
use TicTacToe\Data\Message;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';
require_once 'src/data/Message.php';
require_once 'src/player/Player.php';


class Human implements Player {
    private NumberFormatter $parser;

    public function __construct(private Connection $conn) {
        $this->parser = NumberFormatter::create('en_US', NumberFormatter::PATTERN_DECIMAL);
    }

    private function parse_int(string $input): ?int {
        $result = $this->parser->parse($input, NumberFormatter::TYPE_INT32);
        return $result === false || is_float($result) ? null : $result;
    }


    public function getMoveOnce(Board $board, Mark $mark): ?int {
        $input = $this->conn->prompt(new Message\MSG_PickMove($mark));
        if (!preg_match(pattern: '/^\d+$/', subject: $input)) {
            $this->conn->print(new Message\ERR_NotANumber($input));
            return null;
        }

        $choice = intval($input, base: 10);

        if ($choice <= 0 || $choice > BOARD_SIZE) {
            $this->conn->print(new Message\ERR_OutOfRange($choice));
            return null;
        }

        $choice--;

        if (!$board->canMark($choice)) {
            $this->conn->print(new Message\ERR_Occupied($choice + 1));
            return null;
        }

        return $choice;
    }

    public function getMove(Board $board, Mark $mark): int {

        $choice /** @var ?int */ = null;
        while ($choice === null) {
            $choice = $this->getMoveOnce($board, $mark);
        }
        return $choice;
    }
}