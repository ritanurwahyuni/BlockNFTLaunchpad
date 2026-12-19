<?php
/**
 * Tests for BlockNFTLaunchpad
 */

use PHPUnit\Framework\TestCase;
use Blocknftlaunchpad\Blocknftlaunchpad;

class BlocknftlaunchpadTest extends TestCase {
    private Blocknftlaunchpad $instance;

    protected function setUp(): void {
        $this->instance = new Blocknftlaunchpad(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blocknftlaunchpad::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
