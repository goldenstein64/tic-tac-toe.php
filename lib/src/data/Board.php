<?php declare(strict_types=1);

namespace TicTacToe\Data;

require_once 'src/data/Mark.php';

define('BOARD_SIZE', 9);
define('WIN_PATTERNS', [
    [0, 1, 2],
    [3, 4, 5],
    [6, 7, 8],
    [0, 3, 6],
    [1, 4, 7],
    [2, 5, 8],
    [2, 4, 6],
    [0, 4, 8],
]);

class Board {
    /** @var array<?Mark> */
    private array $data = [];

    public function __construct(?Board $board = null) {
        if ($board) {
            for ($i = 0; $i < BOARD_SIZE; $i++) {
                $this->data[$i] = $board->data[$i];
            }
        }
    }

    public static function fromPattern(string $pattern): Board {
        $result = new Board();
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            $result->data[$i] = match ($pattern[$i]) {
                "X" => Mark::X,
                "O" => Mark::O,
                default => null,
            };
        }
        return $result;
    }

    public function isMarkedWith(int $position, ?Mark $mark): bool {
        if ($position < 0 || $position >= BOARD_SIZE) {
            return false;
        } elseif (!array_key_exists($position, $this->data)) {
            return $mark === null;
        } else {
            return $this->data[$position] === $mark;
        }

    }

    public function canMark(int $position): bool {
        return $this->isMarkedWith($position, null);
    }

    public function setMark(int $position, ?Mark $mark): void {
        if ($position < 0 || $position >= BOARD_SIZE) {
            throw new \OutOfBoundsException('This position is out of range!');
        } elseif (!$this->canMark($position) && $mark !== null) {
            throw new \InvalidArgumentException('This space is already filled!');
        } else {
            $this->data[$position] = $mark;
        }
    }

    public function getMark(int $position): ?Mark {
        if ($position < 0 || $position >= BOARD_SIZE) {
            throw new \InvalidArgumentException('This is not a valid position!');
        } else if (!array_key_exists($position, $this->data)) {
            return null;
        } else {
            return $this->data[$position];
        }
    }

    public function won(Mark $mark): bool {
        return array_any(WIN_PATTERNS,
            fn($pattern) => array_all($pattern, fn($i) => $this->data[$i] === $mark)
        );
    }

    public function full(): bool {
        return array_all($this->data, fn($value) => $value !== null);
    }

    public function empty(): bool {
        return array_all($this->data, fn($value) => $value === null);
    }

    public function __toString(): string {
        /** @var array<string> */
        $result = [];
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            $mark = $this->data[$i];
            $result[] = match ($mark) {
                Mark::X => "X",
                Mark::O => "O",
                null => strval($i + 1),
            };
        }
        return implode("", $result);
    }
}
