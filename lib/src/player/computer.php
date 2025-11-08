<?php

namespace TicTacToe\Player;

require_once "player.php";
require_once '../data/board.php';
require_once '../data/mark.php';

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use Random\Randomizer;

abstract class Computer implements Player {
    public function __construct(private Randomizer $rng) {
    }

    /** @return array<int> */
    abstract public function getMoves(Board $board, Mark $mark): array;

    public function getMove(Board $board, Mark $mark): int {
        $moves = $this->getMoves($board, $mark);
        $choice = $this->rng->getInt(0, count($moves) - 1);
        return $moves[$choice];
    }
}