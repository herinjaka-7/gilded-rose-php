<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testNormalItemDecreasesQualityAndSellInEachDay(): void
    {
        $item = $this->nextDay(new Item('+5 Dexterity Vest', 10, 20));
        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemNeverLetsQualityDropBelowZero(): void
    {
        $this->assertSame(0, $this->nextDay(new Item('Elixir of the Mongoose', 5, 0))->quality);
        $this->assertSame(0, $this->nextDay(new Item('Elixir of the Mongoose', -1, 1))->quality);
    }

    public function testNormalItemDegradesTwiceAsFastOnceSellInHasPassed(): void
    {
        $item = $this->nextDay(new Item('+5 Dexterity Vest', 0, 10));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }

    public function testAgedBrieIncreasesInQualityAsItAges(): void
    {
        $item = $this->nextDay(new Item('Aged Brie', 2, 0));
        $this->assertSame(1, $item->sellIn);
        $this->assertSame(1, $item->quality);
    }

    public function testAgedBrieIncreasesTwiceAsFastOnceSellInHasPassed(): void
    {
        $item = $this->nextDay(new Item('Aged Brie', 0, 10));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(12, $item->quality);
    }

    public function testAgedBrieNeverLetsQualityRiseAbove50(): void
    {
        $this->assertSame(50, $this->nextDay(new Item('Aged Brie', 10, 50))->quality);
        $this->assertSame(50, $this->nextDay(new Item('Aged Brie', 0, 49))->quality);
    }

    public function testSulfurasNeverChangesQualityOrSellIn(): void
    {
        $fresh = $this->nextDay(new Item('Sulfuras, Hand of Ragnaros', 0, 80));
        $this->assertSame(0, $fresh->sellIn);
        $this->assertSame(80, $fresh->quality);

        $expired = $this->nextDay(new Item('Sulfuras, Hand of Ragnaros', -1, 80));
        $this->assertSame(-1, $expired->sellIn);
        $this->assertSame(80, $expired->quality);
    }

    public function testBackstagePassesIncreaseQualityByOneWhenMoreThan10DaysRemain(): void
    {
        $item = $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20));
        $this->assertSame(14, $item->sellIn);
        $this->assertSame(21, $item->quality);
    }

    public function testBackstagePassesIncreaseQualityByTwoWhen10DaysOrFewerRemain(): void
    {
        $this->assertSame(22, $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 20))->quality);
        $this->assertSame(22, $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 6, 20))->quality);
    }

    public function testBackstagePassesIncreaseQualityByThreeWhen5DaysOrFewerRemain(): void
    {
        $this->assertSame(23, $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 5, 20))->quality);
        $this->assertSame(23, $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 1, 20))->quality);
    }

    public function testBackstagePassesDropQualityToZeroAfterTheConcert(): void
    {
        $concertDay = $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 0, 49));
        $this->assertSame(-1, $concertDay->sellIn);
        $this->assertSame(0, $concertDay->quality);

        $afterConcert = $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', -1, 30));
        $this->assertSame(0, $afterConcert->quality);
    }

    public function testBackstagePassesNeverLetQualityRiseAbove50(): void
    {
        $this->assertSame(50, $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49))->quality);
        $this->assertSame(50, $this->nextDay(new Item('Backstage passes to a TAFKAL80ETC concert', 10, 50))->quality);
    }

    public function testMultiDaySimulationMatchesExpectedStatesAfter5Days(): void
    {
        $items = $this->runDays([
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            new Item('Conjured Mana Cake', 3, 6),
        ], 5);

        $states = array_map(
            static fn (Item $item): array => [$item->name, $item->sellIn, $item->quality],
            $items
        );

        $this->assertSame([
            ['+5 Dexterity Vest', 5, 15],
            ['Aged Brie', -3, 8],
            ['Sulfuras, Hand of Ragnaros', 0, 80],
            ['Backstage passes to a TAFKAL80ETC concert', 10, 25],
            ['Backstage passes to a TAFKAL80ETC concert', 0, 50],
            ['Conjured Mana Cake', -2, 0],
        ], $states);
    }

    private function nextDay(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();

        return $item;
    }

    /**
     * @param Item[] $items
     * @return Item[]
     */
    private function runDays(array $items, int $days): array
    {
        $gildedRose = new GildedRose($items);
        for ($i = 0; $i < $days; $i++) {
            $gildedRose->updateQuality();
        }

        return $items;
    }
}
