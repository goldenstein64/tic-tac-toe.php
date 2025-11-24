<?php declare(strict_types=1);

use TicTacToe\Application;
use TicTacToe\Data\Message\ERR_InvalidComputer;
use TicTacToe\Data\Message\ERR_InvalidPlayer;
use TicTacToe\Data\Message\ERR_NotANumber;
use TicTacToe\Data\Message\ERR_Occupied;
use TicTacToe\Data\Message\ERR_OutOfRange;
use TicTacToe\Data\Message\MSG_Board;
use TicTacToe\Data\Message\MSG_PickComputer;
use TicTacToe\Data\Message\MSG_PickMove;
use TicTacToe\Data\Message\MSG_PickPlayer;
use TicTacToe\Data\Message\MSG_PlayerWon;

require_once 'src/Application.php';
require_once 'src/data/Board.php';
require_once 'src/data/Mark.php';
require 'console/ConsoleConnection.php';

/**
 * @template T
 * @param array<T> $array
 * @return Generator<mixed, array{int, T}, mixed, void>
 */
function arrayIndexedValues(array $array) {
    $i = 0;
    foreach ($array as $v) {
        yield [$i++, $v];
    }
}

/**
 * @template T
 * @param array<T> $array
 * @return array<array{int, T}>
 */
function arrayIndexed(array $array) {
    return [...arrayIndexedValues($array)];
}

/**
 * @template T
 * @template U
 * @param callable(T): array<U> $callback
 * @param array<T> $array
 * @return array<U>
 */
function arrayFlatMap(callable $callback, array $array) {
    return array_merge(...array_map($callback, $array));
}

function formatBoard(string $board) {
    $values /** @var array<array{int, string}> */ = arrayIndexed(str_split($board));
    $marks /** @var array<string> */ = array_map(fn($e) => $e[1] == 'X' || $e[1] == 'O' ? $e[1] : strval($e[0] + 1), $values);
    $rows /** @var string[] */ = arrayFlatMap(
        fn($r) => [" {$r[0]} | {$r[1]} | {$r[2]} ", '-----------'],
        array_chunk($marks, 3),
    );
    unset($rows[count($rows) - 1]);
    return implode("\n", $rows) . "\n";
}

$conn = new ConsoleConnection([
    MSG_PickPlayer::class => fn(MSG_PickPlayer $msg) => "Is Player {$msg->mark->toString()} a player or computer? [H/C]: ",
    MSG_PickComputer::class => fn(MSG_PickComputer $msg) => "What is Computer {$msg->mark->toString()}'s difficulty? [E/M/H]: ",
    MSG_PlayerWon::class => fn(MSG_PlayerWon $msg) => "Player {$msg->mark->toString()} won!",
    MSG_Tied->name => fn($_) => 'There was a tie!',
    MSG_Board::class => fn(MSG_Board $msg) => formatBoard($msg->board),
    ERR_InvalidPlayer::class => fn(ERR_InvalidPlayer $msg) => "'{$msg->input}' is not 'H' or 'C'!",
    ERR_InvalidComputer::class => fn(ERR_InvalidComputer $msg) => "'{$msg->input}' is not 'E', 'M' or 'H'!",
    MSG_PickMove::class => fn(MSG_PickMove $msg) => "Pick a move, Player {$msg->mark->toString()}. [1-9]: ",
    ERR_NotANumber::class => fn(ERR_NotANumber $msg) => "'{$msg->input}' is not a number!",
    ERR_OutOfRange::class => fn(ERR_OutOfRange $msg) => "Slot {$msg->choice} is not within the range of 1-9!",
    ERR_Occupied::class => fn(ERR_Occupied $msg) => "Slot {$msg->choice} is occupied!",
]);

$app = new Application($conn);

$players = $app->choosePlayers();
$winner = $app->playGame($players);
$app->displayWinner($winner);