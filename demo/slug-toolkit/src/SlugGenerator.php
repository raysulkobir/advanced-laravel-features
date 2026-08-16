<?php

namespace Vendor\SlugToolkit;

class SlugGenerator
{
    protected string $separator;

    public function __construct(string $separator = '-')
    {
        $this->separator = $separator;
    }

    public function generate(string $text): string
    {
        $text = trim($text);
        $text = preg_replace('/[^\p{L}\p{N}]+/u', $this->separator, $text);
        return trim(strtolower($text), $this->separator);
    }
}
