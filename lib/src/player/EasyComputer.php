<?php declare(strict_types=1);

namespace TicTacToe\Player;

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

require_once 'src/player/Computer.php';
require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

class EasyComputer extends Computer {
    /** @return array<int> */
    #[\Override]
    public function getMoves(Board $board, Mark $mark): array {
        $result = [];
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            if ($board->canMark($i)) {
                $result[] = $i;
            }
        }
        return $result;
    }
}