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

            if ($item->name === self::AGED_BRIE || $item->name === self::BACKSTAGE_PASSES) {
                if ($item->quality < 50) {
                    $item->quality = $item->quality + 1;
                    if ($item->name === self::BACKSTAGE_PASSES && $item->sellIn < 11 && $item->quality < 50) {
                        $item->quality = $item->quality + 1;
                    }
                    if ($item->name === self::BACKSTAGE_PASSES && $item->sellIn < 6 && $item->quality < 50) {
                        $item->quality = $item->quality + 1;
                    }
                }
            } elseif ($item->quality > 0) {
                $item->quality = $item->quality - 1;
            }

            $item->sellIn = $item->sellIn - 1;

            if ($item->sellIn < 0) {
                if ($item->name === self::AGED_BRIE) {
                    if ($item->quality < 50) {
                        $item->quality = $item->quality + 1;
                    }
                } elseif ($item->name === self::BACKSTAGE_PASSES) {
                    $item->quality = 0;
                } elseif ($item->quality > 0) {
                    $item->quality = $item->quality - 1;
                }
            }
        }
    }
}
