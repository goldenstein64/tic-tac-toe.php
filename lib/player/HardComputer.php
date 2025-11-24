<?php declare(strict_types=1);

namespace TicTacToe\Player;

use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

require_once 'lib/player/Computer.php';
require_once 'lib/data/Board.php';
require_once 'lib/data/Mark.php';

class Symmetry {
    public function __construct(
        /** @var array<int> */
        public array $equalities,
        /** @var array<int> */
        public array $image,
    ) {
    }
}

class HardComputer extends Computer {
    /** @var array<array{int, int}> */
    private const array EQUALITIES = [
        [0, 2],
        [3, 5],
        [6, 8],
        [0, 6],
        [1, 7],
        [2, 8],
        [1, 3],
        [2, 6],
        [5, 7],
        [3, 7],
        [0, 8],
        [1, 5],
    ];

    /** @var array<Symmetry> */
    private static array $SYMMETRIES;

    private static function getSymmetries() {
        if (!isset(self::$SYMMETRIES)) {
            self::$SYMMETRIES = [
                new Symmetry( // rotate 90
                    equalities: [0, 1, 2, 6, 7, 8],
                    image: [0, 1, 4],
                ),
                new Symmetry( // rotate 180
                    equalities: [1, 4, 7, 10],
                    image: [0, 1, 2, 3, 4],
                ),
                new Symmetry( // vertical
                    equalities: [0, 1, 2],
                    image: [0, 1, 3, 4, 6, 7],
                ),
                new Symmetry( // horizontal
                    equalities: [3, 4, 5],
                    image: [0, 1, 2, 3, 4, 5],
                ),
                new Symmetry( // diagonal down
                    equalities: [6, 7, 8],
                    image: [0, 1, 2, 3, 4, 6],
                ),
                new Symmetry( // diagonal up
                    equalities: [9, 10, 11],
                    image: [0, 1, 2, 4, 5, 8],
                ),
            ];
        }
        return self::$SYMMETRIES;
    }

    private static function controls(Mark $mark): int {
        return match ($mark) {
            Mark::X => -1,
            Mark::O => 1,
            default => throw new \InvalidArgumentException(),
        };
    }

    /** @return callable(int, int): int */
    private static function reconcilers(Mark $mark): callable {
        return match ($mark) {
            Mark::X => max(...),
            Mark::O => min(...),
        };
    }

    private static function symmetryMatches(array $equalSet, array $symmetry): bool {
        return array_all($symmetry, fn($i) => isset($equalSet[$i]));
    }

    private static function getEqualitySet(Board $board): array {
        /** @var array<bool> */
        $result = [];
        foreach (self::EQUALITIES as $i => $eq) {
            if ($board[$eq[0]] === $board[$eq[1]]) {
                $result[$i] = true;
            }
        }
        return $result;
    }

    /** @return ?array<int> */
    private static function symmetricActions(Board $board): ?array {
        $equalitySet = self::getEqualitySet($board);
        /** @var ?Symmetry */
        $maybeMatchedSymmetry = array_find(
            self::getSymmetries(),
            fn($sym) => array_all(
                $sym->equalities,
                fn($pos) => isset($equalitySet[$pos]),
            ),
        );

        if ($maybeMatchedSymmetry === null)
            return null;

        $result = [];
        foreach ($maybeMatchedSymmetry->image as $pos) {
            if ($board->canMark($pos)) {
                $result[] = $pos;
            }
        }
        return $result;
    }

    /** @return array<int> */
    private static function simpleActions(Board $board): array {
        $result = [];
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            if ($board->canMark($i)) {
                $result[] = $i;
            }
        }
        return $result;
    }

    /** @return array<int> */
    private static function actions(Board $board): array {
        return self::symmetricActions($board) ?? self::simpleActions($board);
    }

    public static function terminal(Board $board): ?int {
        if ($board->won(Mark::X)) {
            return 1;
        } elseif ($board->won(Mark::O)) {
            return -1;
        } elseif ($board->full()) {
            return 0;
        } else {
            return null;
        }
    }

    private static function judge(Board $board, Mark $mark): int {
        $terminal = self::terminal($board);
        if ($terminal !== null) {
            return $terminal;
        }

        $otherMark = $mark->other();
        $result = self::controls($mark);
        $reconcile = self::reconcilers($mark);
        foreach (self::actions($board) as $action) {
            $board[$action] = $mark;
            $result = $reconcile($result, self::judge($board, $otherMark));
            $board[$action] = null;
        }

        return $result;
    }

    public function getMoves(Board $board, Mark $mark): array {
        $otherMark = $mark->other();

        $actions = self::simpleActions($board);
        $scores /** @var array<int> */ = [];
        foreach ($actions as $action) {
            $board[$action] = $mark;
            $scores[] = self::judge($board, $otherMark);
            $board[$action] = null;
        }

        $bestScore = array_reduce($scores, self::reconcilers($mark), self::controls($mark));
        $result /** @var array<int> */ = [];
        $len = count($actions);
        for ($i = 0; $i < $len; $i++) {
            assert(isset($actions[$i]), new \OutOfBoundsException("\$actions[$i] is not set"));
            $action = $actions[$i];
            $score = $scores[$i];
            if ($score === $bestScore) {
                $result[] = $action;
            }
        }

        return $result;
    }
}