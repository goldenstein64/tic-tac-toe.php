<?php declare(strict_types=1);

namespace TicTacToe\Tests\Data\Mark;

require_once 'src/data/Mark.php';

use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\TestCase;

use TicTacToe\Data\Mark;

#[CoversMethod(Mark::class, 'toString')]
class MarkToStringTest extends TestCase {
    public function testWorks() {
        $this->assertEquals('X', Mark::X->toString());
        $this->assertEquals('O', Mark::O->toString());
    }
}