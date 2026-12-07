<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class ConjuredTest extends TestCase
{
    private function nextDay(Item $item): Item
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();

        return $item;
    }

    private function runDays(Item $item, int $days): Item
    {
        $gildedRose = new GildedRose([$item]);
        for ($i = 0; $i < $days; $i++) {
            $gildedRose->updateQuality();
        }

        return $item;
    }

    public function testConjuredItemDegradesTwiceAsFastAsANormalItem(): void
    {
        $conjured = $this->nextDay(new Item('Conjured Mana Cake', 3, 6));
        $normal = $this->nextDay(new Item('+5 Dexterity Vest', 3, 6));

        $this->assertSame(4, $conjured->quality);
        $this->assertSame(5, $normal->quality);
        $this->assertSame(2, $conjured->sellIn);
    }

    public function testConjuredItemDegradesFourPointsInADayOnceSellInHasPassed(): void
    {
        $item = $this->nextDay(new Item('Conjured Mana Cake', 0, 10));
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(6, $item->quality);
    }

    public function testConjuredItemNeverLetsQualityDropBelowZero(): void
    {
        $this->assertSame(0, $this->nextDay(new Item('Conjured Mana Cake', 5, 1))->quality);
        $this->assertSame(0, $this->nextDay(new Item('Conjured Mana Cake', 0, 1))->quality);
    }

    public function testConjuredRuleAppliesToAnyItemWhoseNameStartsWithConjured(): void
    {
        $item = $this->nextDay(new Item('Conjured Cupcake', 10, 10));
        $this->assertSame(8, $item->quality);
    }

    public function testConjuredItemMatchesExpectedStateAfter3Days(): void
    {
        $item = $this->runDays(new Item('Conjured Mana Cake', 3, 6), 3);
        $this->assertSame(0, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }
}
