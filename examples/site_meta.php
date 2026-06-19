<?php

/**
 * Site metadata utility providing structured configuration and description generation.
 * Designed for content hubs and landing pages.
 */

class SiteMeta
{
    private array $meta;

    public function __construct(array $meta = [])
    {
        $defaults = [
            'title'       => '麻将胡了 — 经典雀局在线体验',
            'description' => '了解麻将胡了的玩法、策略与最新动态。汇集多种胡牌类型和计分方式，助你快速上手。',
            'url'         => 'https://home-portal-mahjong.com',
            'keywords'    => ['麻将胡了', '麻将规则', '胡牌技巧', '在线麻将'],
            'author'      => 'Mahjong Portal Team',
            'language'    => 'zh-CN',
            'charset'     => 'UTF-8',
            'version'     => '1.3.0',
        ];

        $this->meta = array_merge($defaults, $meta);
    }

    /**
     * Get all metadata as associative array.
     */
    public function all(): array
    {
        return $this->meta;
    }

    /**
     * Get a single metadata value by key, with optional fallback.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->meta[$key] ?? $default;
    }

    /**
     * Generate a concise site description string for meta tags or previews.
     * Uses title, description, and first few keywords.
     *
     * @param int $maxLength Maximum character length for the description.
     * @return string
     */
    public function makeDescriptionText(int $maxLength = 160): string
    {
        $title = $this->get('title', '');
        $desc  = $this->get('description', '');
        $kw    = $this->get('keywords', []);

        $parts = array_filter([$title, $desc]);
        $base  = implode(' — ', $parts);

        // Append up to 3 keywords if room permits
        if (!empty($kw)) {
            $extra = implode('、', array_slice($kw, 0, 3));
            if (mb_strlen($base . ' ' . $extra) <= $maxLength) {
                $base .= ' ' . $extra;
            }
        }

        if (mb_strlen($base) > $maxLength) {
            $base = mb_substr($base, 0, $maxLength - 3) . '...';
        }

        return $base;
    }

    /**
     * Return a simple HTML meta snippet for embedding in <head>.
     */
    public function toMetaTags(): string
    {
        $charset = htmlspecialchars($this->get('charset', 'UTF-8'), ENT_QUOTES);
        $title   = htmlspecialchars($this->get('title', ''), ENT_QUOTES);
        $desc    = htmlspecialchars($this->makeDescriptionText(), ENT_QUOTES);
        $url     = htmlspecialchars($this->get('url', ''), ENT_QUOTES);
        $lang    = htmlspecialchars($this->get('language', 'zh-CN'), ENT_QUOTES);

        $tags = [];
        $tags[] = '<meta charset="' . $charset . '">';
        $tags[] = '<meta name="description" content="' . $desc . '">';
        $tags[] = '<meta name="keywords" content="' . htmlspecialchars(implode(',', $this->get('keywords', [])), ENT_QUOTES) . '">';
        $tags[] = '<meta property="og:title" content="' . $title . '">';
        $tags[] = '<meta property="og:description" content="' . $desc . '">';
        $tags[] = '<meta property="og:url" content="' . $url . '">';

        return implode("\n", $tags) . "\n";
    }

    /**
     * Generate a structured JSON-LD snippet for search engines.
     */
    public function toJsonLd(): string
    {
        $data = [
            '@context'    => 'https://schema.org',
            '@type'       => 'WebSite',
            'name'        => $this->get('title'),
            'description' => $this->makeDescriptionText(200),
            'url'         => $this->get('url'),
            'author'      => $this->get('author'),
            'inLanguage'  => $this->get('language'),
        ];

        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * Simple example usage — can be called directly or via CLI.
     */
    public static function demo(): void
    {
        $meta = new self([
            'url'      => 'https://home-portal-mahjong.com',
            'keywords' => ['麻将胡了', '胡牌', '麻将技巧', '在线对战'],
        ]);

        echo "=== Meta Tags ===\n";
        echo $meta->toMetaTags();

        echo "\n=== Description ===\n";
        echo $meta->makeDescriptionText() . "\n";

        echo "\n=== JSON-LD ===\n";
        echo $meta->toJsonLd() . "\n";
    }
}

// Uncomment to run demo:
// SiteMeta::demo();