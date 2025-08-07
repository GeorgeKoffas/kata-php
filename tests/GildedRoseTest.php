<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const AGED_BRIE = 'Aged Brie';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED = 'Conjured';

    public function testFoo(): void
    {
        $items = [new Item('foo', 0, 0)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertSame('foo', $items[0]->name);
    }

    //Test which checks that IN GENERAL, quality never goes below 0

    /**
     * @dataProvider genericItemProvider
     */
    public function testThatGeneralItemQualityDoesNotGoBelowZero(Item $inputItem): void
    {
        //Arrange
        $items = [$inputItem];
        $gildedRose = new GildedRose($items);
        //Act
        $gildedRose->updateQuality();
        //Assert
        $this->assertEquals(0, $items[0]->quality);
        //Cleanup (optional)
    }

    //Test which checks that increased quality items cannot go above 50 in quality

    /**
     * @dataProvider itemIncreasesQualityProvider
     */
    public function testItemsQualityDoesNotGoAbove50(Item $item): void
    {
        $items = [$item];
        $gildRose = new GildedRose($items);
        $gildRose->updateQuality();
        $this->assertEquals(50, $items[0]->quality);
    }

    //Test which checks that IN GENERAL, quality decreases by 1 for normal items
    public function testGeneralItemQualityDecreasesByOneBeforeSellInDate(): void
    {
        $items = [new Item('foo', sellIn: 3, quality: 5)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(4, $items[0]->quality);
    }

    //Test which checks that IN GENERAL, if sell-in < 0 (after sell-in date) -> quality goes down by 2
    public function testGeneralItemQualityDecreasesByTwoAfterSellInDate(): void
    {
        $items = [new Item(name: 'foo', sellIn: 0, quality: 5)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(3, $items[0]->quality);
    }

    //Test which checks that AGED BRIE increases in quality after update
    public function testAgedBrieQualityIncreasesByOneBeforeSellInDate(): void
    {
        $items = [new Item(name: self::AGED_BRIE, sellIn: 5, quality: 5)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(6, $items[0]->quality);
    }

    //Test which checks that AGED BRIE increases in quality by 2 after sell date
    public function testAgedBrieQualityIncreasesByTwoAfterSellInDate(): void
    {
        $items = [new Item(name: self::AGED_BRIE, sellIn: -5, quality: 5)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(7, $items[0]->quality);
    }

    //Test which checks that BACKSTAGE PASSES quality increases by 2 if sell-in date <= 10
    public function testBackstagePassesQualityIncreasesByTwoWhenSellInDateLessOrEqualThan10(): void
    {
        $items = [new Item(name: self::BACKSTAGE_PASS, sellIn: 10, quality: 8)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(10, $items[0]->quality);
    }

    //Test which checks that BACKSTAGE PASSES quality increases by 3 sell-in date <= 5
    public function testBackstagePassesQualityIncreasesByThreeWhenSellInDateLessOrEqualThan5(): void
    {
        $items = [new Item(name: self::BACKSTAGE_PASS, sellIn: 5, quality: 8)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(11, $items[0]->quality);
    }

    //Test which checks that BACKSTAGE PASSES quality drops to 0 after sell-in date
    public function testBackstagePassesQualityDropsToZeroWhenSellInDateLessOrEqualThan0(): void
    {
        $items = [new Item(name: self::BACKSTAGE_PASS, sellIn: 0, quality: 8)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(0, $items[0]->quality);
    }

    //Test which checks that Sulfuras' quality and sellIn date never drops from its initial value
    public function testSulfurasQualityNeverDropsFromInitialValue(): void
    {
        $items = [new Item(name: self::SULFURAS, sellIn: 3, quality: 80)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(80, $items[0]->quality);
        $this->assertEquals(3, $items[0]->sellIn);
    }

    //Test which checks that Conjured items' quality decreases by 2 before sell date
    public function testConjuredQualityDegradesTwiceAsFastBeforeSellInDate(): void
    {
        $items = [new Item(name: self::CONJURED, sellIn: 3, quality: 40)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(38, $items[0]->quality);
    }

    //Test which checks that Conjured items' quality decreases by 4 after sell date
    public function testConjuredQualityDegradesTwiceAsFastAfterSellInDate(): void
    {
        $items = [new Item(name: self::CONJURED, sellIn: 0, quality: 40)];
        $gildedRose = new GildedRose($items);
        $gildedRose->updateQuality();
        $this->assertEquals(36, $items[0]->quality);
    }

    public function genericItemProvider(): array
    {
        return [
            [new Item(name: 'foo', sellIn: 30, quality: 0)],
            [new Item(name: self::CONJURED, sellIn: 30, quality: 0)],
            [new Item(name: self::BACKSTAGE_PASS, sellIn: 0, quality: 0)]
        ];
    }

    public function itemIncreasesQualityProvider(): array
    {
        return [
            [new Item(self::AGED_BRIE, sellIn: 5, quality: 50)],
            [new Item(name: self::BACKSTAGE_PASS, sellIn: 10, quality: 50)]
        ];
    }
}
