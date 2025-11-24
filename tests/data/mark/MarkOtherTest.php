<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Mark;

require_once 'lib/data/Mark.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;

use TicTacToe\Data\Mark;

#[CoversMethod(Mark::class, 'other')]
class MarkOtherTest extends TestCase {
    public function testWorks() {
        $this->assertEquals(Mark::O, Mark::X->other());
        $this->assertEquals(Mark::X, Mark::O->other());
    }
}