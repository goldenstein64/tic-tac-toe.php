<?php declare(strict_types=1);

namespace TicTacToe\Tests\Util;

require_once 'lib/data/Message.php';

use TicTacToe\Data\Message\Connection;
use TicTacToe\Data\Message\Message;

class MockConnection implements Connection {
    private int $inputIndex = 0;

    /** @var array<Message> */
    public array $outputs = [];

    public function __construct(
        /** @var array<string> */
        public array $inputs
    ) {
    }

    public function print(Message $msg): void {
        $this->outputs[] = $msg;
    }

    public function prompt(Message $msg): string {
        $this->outputs[] = $msg;
        if ($this->inputIndex >= count($this->inputs)) {
            throw new \OutOfBoundsException('Reached end of input stream!');
        }
        return $this->inputs[$this->inputIndex++];
    }
}