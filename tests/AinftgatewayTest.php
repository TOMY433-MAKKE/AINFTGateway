<?php
/**
 * Tests for AINFTGateway
 */

use PHPUnit\Framework\TestCase;
use Ainftgateway\Ainftgateway;

class AinftgatewayTest extends TestCase {
    private Ainftgateway $instance;

    protected function setUp(): void {
        $this->instance = new Ainftgateway(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftgateway::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
