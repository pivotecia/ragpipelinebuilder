<?php
/**
 * Tests for ragpipelinebuilder
 */

use PHPUnit\Framework\TestCase;
use Ragpipelinebuilder\Ragpipelinebuilder;

class RagpipelinebuilderTest extends TestCase {
    private Ragpipelinebuilder $instance;

    protected function setUp(): void {
        $this->instance = new Ragpipelinebuilder(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ragpipelinebuilder::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
