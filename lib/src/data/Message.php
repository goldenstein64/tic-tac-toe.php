<?php declare(strict_types=1);

namespace TicTacToe\Data\Message;

require_once 'src/data/Mark.php';

use TicTacToe\Data\Mark;

trait StaticName {
    public function name(): string {
        return static::class;
    }
}

interface Message {
    public function name(): string;
}

readonly class MSG_PickPlayer implements Message {
    use StaticName;
    public function __construct(public Mark $mark) {
    }
}

readonly class MSG_PickComputer implements Message {
    use StaticName;
    public function __construct(public Mark $mark) {
    }
}

readonly class MSG_Board implements Message {
    use StaticName;
    public function __construct(public string $board) {
    }
}

readonly class MSG_PlayerWon implements Message {
    use StaticName;
    public function __construct(public Mark $mark) {
    }
}

enum ConstMessages implements Message {
    case MSG_Tied;

    public function name(): string {
        return $this->name;
    }
}

define('MSG_Tied', ConstMessages::MSG_Tied);

readonly class ERR_InvalidPlayer implements Message {
    use StaticName;
    public function __construct(public string $input) {
    }
}

readonly class ERR_InvalidComputer implements Message {
    use StaticName;
    public function __construct(public string $input) {
    }
}

readonly class MSG_PickMove implements Message {
    use StaticName;
    public function __construct(public Mark $mark) {
    }
}

readonly class ERR_NotANumber implements Message {
    use StaticName;
    public function __construct(public string $input) {
    }
}

readonly class ERR_OutOfRange implements Message {
    use StaticName;
    public function __construct(public int $choice) {
    }
}

readonly class ERR_Occupied implements Message {
    use StaticName;
    public function __construct(public int $choice) {
    }
}

interface Connection {
    public function print(Message $msg): void;
    public function prompt(Message $msg): string;
}