<?php declare(strict_types=1);

namespace TicTacToe\Data;

enum Mark {
    case X;
    case O;

    public function other(): Mark {
        return match ($this) {
            Mark::X => Mark::O,
            Mark::O => Mark::X,
        };
    }

    public function toString() {
        return match ($this) {
            Mark::X => 'X',
            Mark::O => 'O',
        };
    }
}
