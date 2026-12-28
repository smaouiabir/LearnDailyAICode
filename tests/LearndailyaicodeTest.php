<?php
/**
 * Tests for LearnDailyAICode
 */

use PHPUnit\Framework\TestCase;
use Learndailyaicode\Learndailyaicode;

class LearndailyaicodeTest extends TestCase {
    private Learndailyaicode $instance;

    protected function setUp(): void {
        $this->instance = new Learndailyaicode(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Learndailyaicode::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
