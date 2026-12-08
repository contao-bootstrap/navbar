<?php

declare(strict_types=1);

namespace ContaoBootstrap\Navbar\Helper;

use Contao\StringUtil;
use Netzmacht\Html\Attributes;
use Netzmacht\Html\Exception\InvalidArgumentException;
use Override;

use function html_entity_decode;
use function implode;
use function in_array;
use function preg_match_all;
use function str_contains;
use function trim;

use const ENT_HTML5;
use const ENT_QUOTES;
use const PREG_SET_ORDER;

abstract class AbstractItemHelper extends Attributes implements ItemHelper
{
    /**
     * Item classes.
     *
     * @var list<string>
     */
    protected array $itemClass = [];

    /**
     * @param array<string,mixed> $item Navigation item.
     *
     * @throws InvalidArgumentException If a broken html attribute is created.
     */
    public function __construct(protected readonly array $item)
    {
        parent::__construct();

        if ($this->getTag() === 'a') {
            $this->setAttribute('href', $this->decode((string) $item['href']));
            $this->setAttribute('itemprop', 'url');

            // The target and rel keys contain prerendered attributes, e.g. ' target="_blank"' or ' rel="noopener"'.
            // Extensions like terminal42/contao-changelanguage pass other attributes like ' hreflang="de"' as well.
            foreach (['target', 'rel'] as $key) {
                foreach ($this->parseAttributes($key, (string) ($item[$key] ?? '')) as $name => $value) {
                    $this->setAttribute($name, $value);
                }
            }
        } else {
            $this->setAttribute('itemprop', 'name');
        }

        if ($item['isActive']) {
            $this->addClass('active');
        }

        foreach (['accesskey', 'tabindex'] as $attribute) {
            $value = (string) ($item[$attribute] ?? '');
            if ($value === '') {
                continue;
            }

            $this->setAttribute($attribute, $this->decode($value));
        }

        $title = $this->item['pageTitle'] ?: $this->item['title'];
        $this->setAttribute('title', $this->decode((string) $title));

        $this->initializeItemClasses();
    }

    #[Override]
    public function getItemClass(): string
    {
        return implode(' ', $this->itemClass);
    }

    /** {@inheritDoc}*/
    #[Override]
    public function getItemClassAsArray(): array
    {
        return $this->itemClass;
    }

    #[Override]
    public function getTag(): string
    {
        return $this->item['isActive'] ? 'strong' : 'a';
    }

    /**
     * Parse prerendered attributes like ' target="_blank" rel="noopener"'.
     *
     * A value without any attribute markup is used as value of the attribute named by the key.
     *
     * @return array<string,string>
     */
    private function parseAttributes(string $key, string $value): array
    {
        $value = trim($value);
        if ($value === '') {
            return [];
        }

        if (! str_contains($value, '="')) {
            return [$key => $this->decode($value)];
        }

        $attributes = [];
        preg_match_all('/([^\s="]+)="([^"]*)"/', $value, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $attributes[$match[1]] = $this->decode($match[2]);
        }

        return $attributes;
    }

    /**
     * Decode html entities as the attributes are encoded when being rendered.
     */
    private function decode(string $value): string
    {
        return html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Initialize the item classes.
     */
    private function initializeItemClasses(): void
    {
        $classes = StringUtil::trimsplit(' ', $this->item['class']);
        foreach ($classes as $class) {
            $this->itemClass[] = $class;
        }

        if (! in_array('trail', $this->itemClass)) {
            return;
        }

        $this->addClass('active');
    }
}
