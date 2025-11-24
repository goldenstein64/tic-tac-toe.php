<?php declare(strict_types=1);

namespace TicTacToe\Tests\Player;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Xoshiro256StarStar;
use Random\Randomizer;
use TicTacToe\Data\Board;
use TicTacToe\Data\Mark;
use TicTacToe\Player\Computer;
use TicTacToe\Player\MediumComputer;
use TicTacToe\Player\HardComputer;

require_once 'lib/data/Board.php';
require_once 'lib/data/Mark.php';
require_once 'lib/player/MediumComputer.php';
require_once 'lib/player/HardComputer.php';

#[CoversClass(MediumComputer::class)]
#[CoversClass(HardComputer::class)]
class CommonTacticsTest extends TestCase {
    /** @return array<array{string, Mark, array<int>}> */
    public static function dataCases() {
        return [
            'X winning move' => [",XX,OO,,,", Mark::X, [0]],
            'O winning move' => [",OO,XX,,X", Mark::O, [0]],
            'X blocking move' => ["O,,O,X,X,", Mark::X, [6]],
            'O blocking move' => [",O,X,,XXO", Mark::O, [0]],
            'X trapping move' => [",X,O,X,O,", Mark::X, [2]],
            'O trapping move' => [",X,OXX,O,", Mark::O, [6]],
            'edge case' => [",XXXOOOX,", Mark::O, [0]],
        ];
    }

    /** @return array<array{Computer}> */
    public static function dataComputers() {
        return [
            [new MediumComputer(new Randomizer(new Xoshiro256StarStar()))],
            [new HardComputer(new Randomizer(new Xoshiro256StarStar()))],
        ];
    }

    /** @return array<array{Computer, string, Mark, array<int>}> */
    public static function dataProduct() {
        $result = [];
        foreach (self::dataCases() as $key => $case) {
            foreach (self::dataComputers() as $computer) {
                $result[$key] = [...$computer, ...$case];
            }
        }
        return $result;
    }

    #[DataProvider('dataProduct')]
    public function testAllCases(Computer $computer, string $pattern, Mark $mark, array $expected) {
        $board = Board::fromPattern($pattern);

        $move = $computer->getMoves($board, $mark);

        $this->assertEquals($expected, $move);
    }
}