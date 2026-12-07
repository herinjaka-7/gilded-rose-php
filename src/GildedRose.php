<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED = 'Conjured';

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
            } elseif (str_starts_with($item->name, self::CONJURED)) {
                $this->updateConjuredItem($item);
            } else {
                $this->updateNormalItem($item);
            }
        }
    }

    private function updateNormalItem(Item $item): void
    {
        $this->decreaseQuality($item);
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $this->decreaseQuality($item);
        }
    }

    private function updateAgedBrie(Item $item): void
    {
        $this->increaseQuality($item);
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $this->increaseQuality($item);
        }
    }

    private function updateBackstagePasses(Item $item): void
    {
        $this->increaseQuality($item);
        if ($item->sellIn < 11) {
            $this->increaseQuality($item);
        }
        if ($item->sellIn < 6) {
            $this->increaseQuality($item);
        }
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $item->quality = 0;
        }
    }

    private function updateConjuredItem(Item $item): void
    {
        $this->decreaseQuality($item);
        $this->decreaseQuality($item);
        $item->sellIn = $item->sellIn - 1;
        if ($item->sellIn < 0) {
            $this->decreaseQuality($item);
            $this->decreaseQuality($item);
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > 0) {
            $item->quality = $item->quality - 1;
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < 50) {
            $item->quality = $item->quality + 1;
        }
    }
}
