<?php

namespace Drupal\memory_game\Service;

use Drupal\Core\Config\ConfigFactoryInterface;

class MemoryGameGenerator {
    public function __construct(
        private readonly ConfigFactoryInterface $configFactory
    ) {}

    public function generate(int $rows, int $columns, string $deck = 'Letters'): array {
        $this->validate($rows, $columns);

        // $items = range('A', 'Z');
        $items = $this->getItemsFromConfig();
        $total = $rows * $columns;
        $pairs = intdiv($total, 2);

        if($pairs > count($items)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "requesting %d unique pairs but %d items are available",
                    $pairs,
                    count($items)
                )
            );
        }

        $deck = [];
        $grid = [];
        $i = 0;

        shuffle($items);
        $selected_items = array_slice($items, 0, $pairs);
        $deck = array_merge($selected_items, $selected_items);
        shuffle($deck);

        for ($r = 0; $r < $rows; $r++) {
            $row = [];
            for($c=0; $c < $columns; $c++) {
                $row[] = $deck[$i++];
            }
            $grid[] = $row;
        }

        return [
            "meta" => [
                "success" => true,
                "cardCount" => $total,
                "uniqueCardCount" => $pairs,
                "uniqueCards" => $selected_items
            ],
            "data" => [
                "cards" => $grid
            ]
        ];
    }

    private function getItemsFromConfig() {
        $config = $this->configFactory->get('memory_game.settings');
        $items = $config->get('items') ?? [];
        $clean_items = array_values(array_filter(array_map('strval', $items)));

        if(count($clean_items) === 0) {
            throw new \InvalidArgumentException("No Items are configured");
        }

        return $items;
    }

    private function validate (int $rows, int $columns): void { 
        if(!is_int($rows) || !is_int($columns)) {
            throw new \InvalidArgumentException("rows and columns must an integer");
        }
        if($rows <=0 || $columns <= 0 ) {
            throw new \InvalidArgumentException("rows and columns must be greater than 0");
        }
        if($rows > 6 || $columns > 6) {
            throw new \InvalidArgumentException("rows and columns must be less than 6");
        }
        if(($rows % 2 !== 0) && ($rows % 2 !== 0)) {
            throw new \InvalidArgumentException("rows or columns must be even");
        }
    }
}
