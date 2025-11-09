<?php declare(strict_types=1);

namespace TicTacToe\Player;

use Random\Randomizer;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;

require_once 'src/player/Computer.php';
require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';

class MediumComputer extends Computer {
    /** @var array<array{int, int}> */
    private static array $WIN_PATTERN_MAP;

    private static function getWinPatternMap() {
        if (!isset(self::$WIN_PATTERN_MAP)) {
            self::$WIN_PATTERN_MAP = array_map(
                function ($i) {
                    $result /** @var array<int> */ = [];
                    for ($j = 0; $j < count(WIN_PATTERNS); $j++) {
                        $pattern = WIN_PATTERNS[$j];
                        if (array_search($i, $pattern) !== null) {
                            $result[] = $j;
                        }
                    }
                    return $result;
                },
                range(0, BOARD_SIZE),
            );
        }
        return self::$WIN_PATTERN_MAP;
    }

    public function __construct(Randomizer $rng) {
        parent::__construct($rng);
    }

    /** @return ?array<int> */
    private static function getWinningMoves(Board $board, Mark $mark): ?array {
        $result /** @var array<int> */ = [];
        foreach (WIN_PATTERNS as $pattern) {
            $markCount = 0;
            $emptyIndex /** @var ?int */ = null;

            foreach ($pattern as $i) {
                $found = $board[$i];
                if ($found === $mark) {
                    $markCount++;
                } elseif ($found === null) {
                    $emptyIndex = $i;
                } else {
                    continue 2;
                }
            }

            if ($markCount === 2 && $emptyIndex !== null) {
                $result[] = $i;
            }
        }
        return count($result) > 0 ? $result : null;
    }

    /** @return ?array<int> */
    private static function getBlockingMoves(Board $board, Mark $mark): ?array {
        return self::getWinningMoves($board, $mark->other());
    }

    /** @return ?array<int> */
    private static function getTrappingMoves(Board $board, Mark $mark): ?array {
        $result /** @var array<int> */ = [];
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            if ($board[$i] !== null) {
                continue;
            }

            $trapCount = 0;
            foreach (self::getWinPatternMap()[$i] as $patternIndex) {
                $pattern = WIN_PATTERNS[$patternIndex];

                $hasEmpty = false;
                $hasMark = false;
                foreach ($pattern as $j) {
                    if ($j === $i) {
                        continue;
                    }

                    $found = $board[$j];
                    if ($found === $mark) {
                        $hasMark = true;
                    } elseif ($found === null) {
                        $hasEmpty = true;
                    } else {
                        continue 2;
                    }
                }

                if ($hasEmpty && $hasMark) {
                    $trapCount += 1;
                }
            }

            if ($trapCount > 1) {
                $result[] = $i;
            }
        }

        return count($result) > 0 ? $result : null;
    }

    private const int CENTER = 4;

    /** @return ?array<int> */
    private static function getCenterMove(Board $board, Mark $mark): ?array {
        return $board->canMark(self::CENTER) ? [self::CENTER] : null;
    }

    /** @var array<int> */
    private const array CORNERS = [0, 2, 6, 8];

    /** @return ?array<int> */
    private static function getCornerMoves(Board $board, Mark $mark): ?array {
        $result = [];
        foreach (self::CORNERS as $i) {
            if ($board->canMark($i)) {
                $result[] = $i;
            }
        }
        return count($result) > 0 ? $result : null;
    }

    /** @var array<int> */
    private const array SIDES = [1, 3, 5, 7];

    /** @return ?array<int> */
    private static function getSideMoves(Board $board, Mark $mark): ?array {
        $result = [];
        foreach (self::SIDES as $i) {
            if ($board->canMark($i)) {
                $result[] = $i;
            }
        }
        return count($result) > 0 ? $result : null;
    }

    #[\Override]
    /** @return  array<int> */
    public function getMoves(Board $board, Mark $mark): array {
        return self::getWinningMoves($board, $mark)
            ?? self::getBlockingMoves($board, $mark)
            ?? self::getTrappingMoves($board, $mark)
            ?? self::getCenterMove($board, $mark)
            ?? self::getCornerMoves($board, $mark)
            ?? self::getSideMoves($board, $mark)
            ?? throw new \InvalidArgumentException('no moves to take! ');
    }
}