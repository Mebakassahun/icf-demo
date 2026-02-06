<?php

namespace Drupal\Tests\memory_game\Unit;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\ImmutableConfig;
use Drupal\memory_game\Service\MemoryGameGenerator;
use PHPUnit\Framework\TestCase;

class MemoryGameGeneratorTest extends TestCase {
    private function createGeneratorWithItems($items):MemoryGameGenerator {
        $config = $this->createMock(ImmutableConfig::class);
        $config->method('get')
            ->with('items')
            ->willReturn($items);

        $configFacotry = $this->createMock(ConfigFactoryInterface::class);
        $configFacotry->method('get')
            ->with('memory_game.settings')
            ->willReturn($config);
        return new MemoryGameGenerator($configFacotry);
    }
    public function testGeneratesCorrectArray() {
        // $gen = new MemoryGameGenerator();
        $gen = $this->createGeneratorWithItems(range('A', 'Z'));
        $rows = 4;
        $columns  = 2;
        $card_count = $rows * $columns;
        $unique_card_count = $card_count / 2;

        $result = $gen->generate($rows, $columns);

        // Meta
        $this->assertArrayHasKey('meta', $result);
        $this->assertTrue($result['meta']['success']);
        $this->assertSame($card_count, $result['meta']['cardCount']);
        $this->assertSame($unique_card_count, $result['meta']['uniqueCardCount']);

        // Data
        $this->assertCount($rows, $result['data']['cards']);
        $this->assertArrayHasKey('data', $result);
        foreach ($result['data']['cards'] as $row) {
            $this->assertCount($columns, $row);
        }

        $flat_cards = array_merge(...$result['data']['cards']);
        $this->assertCount($card_count, $flat_cards);
        $counts = array_count_values($flat_cards);
        foreach ($result['meta']['uniqueCards'] as $card) {
            $this->assertArrayHasKey($card, $counts);
            $this->assertSame(
                2,
                $counts[$card],
                sprintf("Card '%s' should appear exactly twice", $card)
            );
        }
    }

    public function testValidationRejectsOdd() {
        $this->expectException(\InvalidArgumentException::class);
        $gen = $this->createGeneratorWithItems(range('A', 'Z'));
        $gen->generate(3,3);
    }

    public function testValidationRejectsLarge() {
        $this->expectException(\InvalidArgumentException::class);
        $gen = $this->createGeneratorWithItems(range('A', 'Z'));
        $gen->generate(7,3);
    }
}