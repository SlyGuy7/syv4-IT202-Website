<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    public function testEscapesHtml(): void
    {
        self::assertSame('&lt;script&gt;&quot;x&quot; &amp; &#039;y&#039;', e('<script>"x" & \'y\''));
        self::assertSame('', e(null));
    }

    public function testMoney(): void
    {
        self::assertSame('$1,234.50', money('1234.5'));
        self::assertSame('-$1.51', money(-1.51));
        self::assertSame('$0.00', money(null));
    }

    public function testMargin(): void
    {
        self::assertEqualsWithDelta(0.375, margin('80.00', '50.00'), 0.0001);
        self::assertSame(0.0, margin('0', '10'));
        self::assertSame('danger', margin_tone(margin('4.99', '6.50')));
        self::assertSame('warning', margin_tone(0.1));
        self::assertSame('success', margin_tone(0.4));
    }

    public function testUrlWithDropsEmptyParameters(): void
    {
        self::assertSame('/products?q=chef&page=2', url_with('/products', ['q' => 'chef', 'category' => null, 'sort' => '', 'page' => 2]));
        self::assertSame('/products', url_with('/products', []));
    }

    public function testInitials(): void
    {
        self::assertSame('AM', initials('Alex Morgan'));
        self::assertSame('S', initials('Steven'));
    }

    public function testIconsAreDecorative(): void
    {
        self::assertStringContainsString('aria-hidden="true"', icon('package'));
    }
}
