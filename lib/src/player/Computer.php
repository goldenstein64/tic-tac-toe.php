<?php declare(strict_types=1);

namespace TicTacToe\Player;

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use Random\Randomizer;

require_once 'src/player/Player.php';
require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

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