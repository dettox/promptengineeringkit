<?php
/**
 * Tests for promptengineeringkit
 */

use PHPUnit\Framework\TestCase;
use Promptengineeringkit\Promptengineeringkit;

class PromptengineeringkitTest extends TestCase {
    private Promptengineeringkit $instance;

    protected function setUp(): void {
        $this->instance = new Promptengineeringkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Promptengineeringkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
