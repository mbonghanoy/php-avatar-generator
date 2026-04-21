<?php

namespace Markb\Avatar;

use Markb\Avatar\Support\Initials;
use Markb\Avatar\Support\Color;

class Avatar
{
    protected string $text;
    protected int $size = 100;
    protected string $bgColor;
    protected string $textColor = '#ffffff';
    protected string $shape = 'circle';

    public static function make(string $text): self
    {
        $instance = new self();
        $instance->text = trim($text);
        $instance->bgColor = Color::generate($text);

        return $instance;
    }

    public function size(int $size): self
    {
        if ($size < 1) {
            throw new \InvalidArgumentException('Avatar size must be greater than 0.');
        }

        $this->size = $size;

        return $this;
    }

    public function background(string $color): self
    {
        $this->bgColor = $this->normalizeColor($color);

        return $this;
    }

    public function color(string $color): self
    {
        $this->textColor = $this->normalizeColor($color);

        return $this;
    }

    public function circle(): self
    {
        $this->shape = 'circle';
        return $this;
    }

    public function square(): self
    {
        $this->shape = 'square';
        return $this;
    }

    public function svg(): string
    {
        $initials = Initials::make($this->text);
        $radius = $this->shape === 'circle' ? (string) ($this->size / 2) : '0';
        $fontSize = max(12, (int) round($this->size / 2.5));
        $escapedBgColor = $this->escape($this->bgColor);
        $escapedTextColor = $this->escape($this->textColor);
        $escapedInitials = $this->escape($initials);

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 %1$d %1$d" role="img" aria-label="Avatar for %2$s"><rect width="%1$d" height="%1$d" rx="%3$s" fill="%4$s" /><text x="50%%" y="50%%" dominant-baseline="middle" text-anchor="middle" fill="%5$s" font-size="%6$d" font-family="Arial, sans-serif">%7$s</text></svg>',
            $this->size,
            $this->escape($this->text === '' ? 'unknown' : $this->text),
            $radius,
            $escapedBgColor,
            $escapedTextColor,
            $fontSize,
            $escapedInitials
        );
    }

    public function toDataUri(): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode($this->svg());
    }

    private function normalizeColor(string $color): string
    {
        $normalized = trim($color);

        if (! preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $normalized)) {
            throw new \InvalidArgumentException('Color must be a valid hex value like #fff or #ffffff.');
        }

        return strtolower($normalized);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
