<?php declare(strict_types=1);

namespace TicTacToe\Player;


use NumberFormatter;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use TicTacToe\Data\Message\Connection;
use TicTacToe\Data\Message\ERR_NotANumber;
use TicTacToe\Data\Message\ERR_Occupied;
use TicTacToe\Data\Message\ERR_OutOfRange;
use TicTacToe\Data\Message\MSG_PickMove;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';
require_once 'src/data/Message.php';


class Human implements Player {
    private static NumberFormatter $parser =
        NumberFormatter::create('en_US', NumberFormatter::PATTERN_DECIMAL);

    private static function parse_int(string $input): ?int {
        $result = self::$parser->parse($input, NumberFormatter::TYPE_INT32);
        return is_bool($result) || is_float($result) ? null : $result;
    }

    public function __construct(private Connection $conn) {
    }

    public function getMoveOnce(Board $board, Mark $mark): ?int {
        $input = $this->conn->prompt(new MSG_PickMove($mark));
        $choice = $this->parse_int($input);

        if ($choice === null) {
            $this->conn->print(new ERR_NotANumber($input));
            return null;
        }

        if ($choice < 0 || $choice >= BOARD_SIZE) {
            $this->conn->print(new ERR_OutOfRange($choice));
            return null;
        }

        if (!$board->canMark($choice)) {
            $this->conn->print(new ERR_Occupied($choice));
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