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

class Board implements \ArrayAccess {
    /** @var array<?Mark> */
    private array $data;

    public function __construct(?Board $board = null) {
        if ($board) {
            $this->data = [];
            for ($i = 0; $i < BOARD_SIZE; $i++) {
                $this->data[$i] = $board->data[$i];
            }
        } else {
            $this->data = array_fill(0, BOARD_SIZE, null);
        }
    }

    public static function fromPattern(string $pattern): Board {
        $result = new Board();
        for ($i = 0; $i < BOARD_SIZE; $i++) {
            $result->data[$i] = match ($pattern[$i]) {
                'X' => Mark::X,
                'O' => Mark::O,
                default => null,
            };
        }
        return $result;
    }

    public function isMarkedWith(int $position, ?Mark $mark): bool {
        if ($position < 0 || $position >= BOARD_SIZE) {
            return false;
        }
        return $this->data[$position] === $mark;
    }

    public function canMark(int $position): bool {
        return $this->isMarkedWith($position, null);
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

    private static function assertOffsetExists(mixed $offset): void {
        if (!is_int($offset))
            throw new \InvalidArgumentException('This is not an integer!');

        if ($offset < 0 || $offset >= BOARD_SIZE)
            throw new \OutOfBoundsException('This position is out of range!');
    }

    public function offsetExists(mixed $offset): bool {
        return is_int($offset) && $offset >= 0 && $offset < BOARD_SIZE;
    }

    public function offsetGet(mixed $offset): ?Mark {
        self::assertOffsetExists($offset);
        return $this->data[$offset];
    }

    public function offsetSet(mixed $offset, mixed $value): void {
        self::assertOffsetExists($offset);
        if (!$this->canMark($offset) && $value !== null)
            throw new \InvalidArgumentException('This space is already filled!');

        $this->data[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void {
        self::assertOffsetExists($offset);
        unset($this->data[$offset]);
    }
}
