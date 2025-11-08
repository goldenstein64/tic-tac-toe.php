<?php declare(strict_types=1);

namespace TicTacToe\Tests\Board;

require_once 'src/data/Mark.php';

use PHPUnit\Framework\TestCase;

use TicTacToe\Data\Mark;

class MarkOtherTest extends TestCase {
    public function testWorks() {
        $this->assertEquals(Mark::O, Mark::X->other());
        $this->assertEquals(Mark::X, Mark::O->other());
    }
}