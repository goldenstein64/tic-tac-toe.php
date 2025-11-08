<?php declare(strict_types=1);

namespace TicTacToe\Data\Message;

require_once 'src/data/Mark.php';

use TicTacToe\Data\Mark;

interface Message {
}

readonly class MSG_PickPlayer implements Message {
    public function __construct(public Mark $mark) {
    }
}

readonly class MSG_PickComputer implements Message {
    public function __construct(public Mark $mark) {
    }
}

readonly class MSG_Board implements Message {
    public function __construct(public string $board) {
    }
}

readonly class MSG_PlayerWon implements Message {
    public function __construct(public Mark $mark) {
    }
}

enum ConstMessages implements Message {
    case MSG_Tied;
}

define('MSG_Tied', ConstMessages::MSG_Tied);

readonly class ERR_InvalidPlayer implements Message {
    public function __construct(public string $input) {
    }
}

readonly class ERR_InvalidComputer implements Message {
    public function __construct(public string $input) {
    }
}

readonly class MSG_PickMove implements Message {
    public function __construct(public Mark $mark) {
    }
}

readonly class ERR_NotANumber implements Message {
    public function __construct(public string $input) {
    }
}

readonly class ERR_OutOfRange implements Message {
    public function __construct(public int $choice) {
    }
}

readonly class ERR_Occupied implements Message {
    public function __construct(public int $choice) {
    }
}

interface Connection {
    public function print(Message $msg): void;
    public function prompt(Message $msg): string;
}