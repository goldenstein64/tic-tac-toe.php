<?php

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
}
