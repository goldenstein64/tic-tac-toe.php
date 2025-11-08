<?php declare(strict_types=1);

namespace TicTacToe\Player;

require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

interface Player {
    public function getMove(Board $board, Mark $mark): int;
}