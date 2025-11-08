<?php

namespace TicTacToe\Player;

require_once "../data/board.php";
require_once "../data/mark.php";

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

interface Player {
    public function getMove(Board $board, Mark $mark): int;
}