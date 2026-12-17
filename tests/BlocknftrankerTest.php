<?php
/**
 * Tests for BlockNFTRanker
 */

use PHPUnit\Framework\TestCase;
use Blocknftranker\Blocknftranker;

class BlocknftrankerTest extends TestCase {
    private Blocknftranker $instance;

    protected function setUp(): void {
        $this->instance = new Blocknftranker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknftranker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
