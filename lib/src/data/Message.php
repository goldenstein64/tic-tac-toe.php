<?php declare(strict_types=1);

namespace TicTacToe\Data\Message;

require_once 'src/data/Mark.php';

use TicTacToe\Data\Mark;

class Message {
}

readonly class MSG_PickPlayer extends Message {
    public function __construct(public Mark $mark) {
    }
}

readonly class MSG_PickComputer extends Message {
    public function __construct(public Mark $mark) {
    }
}

readonly class MSG_Board extends Message {
    public function __construct(public string $board) {
    }
}

readonly class MSG_PlayerWon extends Message {
    public function __construct(public Mark $mark) {
    }
}

enum ConstMessages extends Message {
    case MSG_Tied;
}

define('MSG_Tied', ConstMessages::MSG_Tied);

readonly class ERR_InvalidPlayer extends Message {
    public function __construct(public string $input) {
    }
}

readonly class ERR_InvalidComputer extends Message {
    public function __construct(public string $input) {
    }
}

readonly class MSG_PickMove extends Message {
    public function __construct(public Mark $mark) {
    }
}

readonly class ERR_NotANumber extends Message {
    public function __construct(public string $input) {
    }
}

readonly class ERR_OutOfRange extends Message {
    public function __construct(public int $choice) {
    }
}

readonly class ERR_Occupied extends Message {
    public function __construct(public int $choice) {
    }
}

interface Connection {
    public function print(Message $msg): void;
    public function prompt(Message $msg): string;
}