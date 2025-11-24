<?php declare(strict_types=1);

use TicTacToe\Data\Message\Message;
use TicTacToe\Data\Message\Connection;

require_once 'src/data/Message.php';

class ConsoleConnection implements Connection {
    /** @param array<string, callable(Message): string> $formatters */
    public function __construct(private array $formatters) {
    }

    public function print(Message $msg): void {
        $formatter = $this->formatters[$msg->name()];
        if ($formatter === null) {
            $msgStr = strval($msg);
            throw new \UnexpectedValueException("Unknown message '$msgStr'");
        }
        $str = $this->formatters[$msg->name()]($msg);
        echo "$str\n";
    }

    public function prompt(Message $msg): string {
        $str = $this->formatters[$msg->name()]($msg);
        return readline($str);
    }
}