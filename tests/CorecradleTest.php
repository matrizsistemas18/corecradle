<?php
/**
 * Tests for corecradle
 */

use PHPUnit\Framework\TestCase;
use Corecradle\Corecradle;

class CorecradleTest extends TestCase {
    private Corecradle $instance;

    protected function setUp(): void {
        $this->instance = new Corecradle(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Corecradle::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
