<?php

declare(strict_types=1);

namespace ContaoBootstrap\Navbar\Tests\Helper;

use ContaoBootstrap\Navbar\Helper\NavItemHelper;
use PHPUnit\Framework\TestCase;

final class NavItemHelperTest extends TestCase
{
    public function testRendersPrerenderedTargetAndRelOfContao(): void
    {
        $helper = new NavItemHelper(
            $this->createItem(['target' => ' target="_blank"', 'rel' => ' rel="noreferrer noopener"']),
        );

        self::assertSame('_blank', $helper->getAttribute('target'));
        self::assertSame('noreferrer noopener', $helper->getAttribute('rel'));
        self::assertStringContainsString(' target="_blank"', ' ' . $helper);
        self::assertStringContainsString(' rel="noreferrer noopener"', ' ' . $helper);
    }

    public function testRendersAttributesPassedInRelByChangeLanguage(): void
    {
        $helper = new NavItemHelper(
            $this->createItem([
                'href'   => '/en/page.html?foo=1&amp;bar=2',
                'title'  => 'Tom &amp; Jerry',
                'rel'    => ' hreflang="en" aria-label="Switch to &quot;English&quot;"',
                'target' => '',
            ]),
        );

        self::assertSame('en', $helper->getAttribute('hreflang'));
        self::assertSame('Switch to "English"', $helper->getAttribute('aria-label'));
        self::assertFalse($helper->hasAttribute('rel'));
        self::assertFalse($helper->hasAttribute('target'));

        $rendered = ' ' . $helper;
        self::assertStringContainsString(' href="/en/page.html?foo=1&amp;bar=2"', $rendered);
        self::assertStringContainsString(' title="Tom &amp; Jerry"', $rendered);
        self::assertStringContainsString(' aria-label="Switch to &quot;English&quot;"', $rendered);
        self::assertStringNotContainsString('&amp;amp;', $rendered);
    }

    public function testUsesPlainTargetValue(): void
    {
        $helper = new NavItemHelper($this->createItem(['target' => '_blank']));

        self::assertSame('_blank', $helper->getAttribute('target'));
    }

    public function testRendersAccessKey(): void
    {
        $helper = new NavItemHelper($this->createItem(['accesskey' => 'h']));

        self::assertSame('h', $helper->getAttribute('accesskey'));
        self::assertFalse($helper->hasAttribute('tabindex'));
    }

    public function testDoesNotRenderLinkAttributesForActiveItem(): void
    {
        $helper = new NavItemHelper(
            $this->createItem([
                'isActive' => true,
                'target'   => ' target="_blank"',
                'rel'      => ' hreflang="en"',
            ]),
        );

        self::assertSame('strong', $helper->getTag());
        self::assertSame('name', $helper->getAttribute('itemprop'));
        self::assertFalse($helper->hasAttribute('href'));
        self::assertFalse($helper->hasAttribute('target'));
        self::assertFalse($helper->hasAttribute('hreflang'));
    }

    /**
     * @param array<string,mixed> $item
     *
     * @return array<string,mixed>
     */
    private function createItem(array $item): array
    {
        return $item + [
            'isActive'  => false,
            'class'     => '',
            'href'      => '/page.html',
            'title'     => 'Page',
            'pageTitle' => '',
            'accesskey' => '',
            'tabindex'  => '',
            'target'    => '',
            'rel'       => '',
            'subitems'  => '',
        ];
    }
}
