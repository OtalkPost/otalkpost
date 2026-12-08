<?php

declare(strict_types=1);

use App\Enums\User\Locale;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Symfony\Component\Finder\Finder;

const UPSTREAM_BRAND_MARKS = ['TryPost', 'trypost.it', 'trypostit'];

test('locale translations never show the upstream brand', function (string $locale) {
    $leftovers = [];

    foreach (glob(lang_path("{$locale}/*.php")) as $path) {
        $file = basename($path, '.php');

        foreach (Arr::dot(require $path) as $key => $value) {
            if ($file === 'auth' && Str::startsWith($key, 'reviews.')) {
                continue;
            }

            if (is_string($value) && Str::contains($value, UPSTREAM_BRAND_MARKS)) {
                $leftovers[] = "{$file}.{$key}";
            }
        }
    }

    expect($leftovers)->toBe([], "{$locale} still shows the upstream brand in: ".implode(', ', $leftovers));
})->with(Locale::values());

test('email templates never show the upstream brand', function () {
    $leftovers = [];

    $templates = Finder::create()->files()->name('*.html')->in([base_path('maizzle/components'), base_path('maizzle/templates')]);

    foreach ($templates as $template) {
        foreach (explode("\n", $template->getContents()) as $index => $line) {
            if (Str::contains($line, UPSTREAM_BRAND_MARKS)) {
                $leftovers[] = "{$template->getRelativePathname()}:".($index + 1);
            }
        }
    }

    expect($leftovers)->toBe([], 'Email templates still show the upstream brand at: '.implode(', ', $leftovers));
});

test('strings the MCP server sends to AI apps never show the upstream brand', function () {
    $stringTokens = [T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE];
    $leftovers = [];

    foreach (Finder::create()->files()->name('*.php')->in(app_path('Mcp')) as $file) {
        foreach (PhpToken::tokenize($file->getContents()) as $token) {
            if ($token->is($stringTokens) && Str::contains($token->text, UPSTREAM_BRAND_MARKS)) {
                $leftovers[] = "app/Mcp/{$file->getRelativePathname()}:{$token->line}";
            }
        }
    }

    expect($leftovers)->toBe([], 'MCP strings still show the upstream brand at: '.implode(', ', $leftovers));
});
