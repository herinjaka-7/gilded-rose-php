<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if ($item->name === self::SULFURAS) {
                continue;
            }
            if ($item->name === self::AGED_BRIE) {
                $this->updateAgedBrie($item);
            } elseif ($item->name === self::BACKSTAGE_PASSES) {
                $this->updateBackstagePasses($item);
            } else {
                $this->updateNormalItem($item);
            }
        }
    }

    private function updateNormalItem(Item $item): void
    {
        if ($item->quality > 0) {
            $item->quality = $item->quality - 1;
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0 && $item->quality > 0) {
            $item->quality = $item->quality - 1;
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        if ($item->quality < 50) {
            $item->quality = $item->quality + 1;
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0 && $item->quality < 50) {
            $item->quality = $item->quality + 1;
        }
    }

    private function updateBackstagePasses(Item $item): void
    {
        if ($item->quality < 50) {
            $item->quality = $item->quality + 1;
            if ($item->sellIn < 11 && $item->quality < 50) {
                $item->quality = $item->quality + 1;
            }
            if ($item->sellIn < 6 && $item->quality < 50) {
                $item->quality = $item->quality + 1;
            }
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }
}
