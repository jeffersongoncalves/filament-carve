---
name: carve-development
description: Build and work with the Filament Carve plugin, including the CarveEditor form field, CarveEntry infolist entry, CarveColumn table column, laravel-carve render profiles and Carve validation.
---

# Filament Carve Development

## When to use this skill

Use this skill when:
- Editing Carve markup in a Filament form
- Showing rendered Carve content in an infolist or a table
- Restricting or validating the markup users may write
- Choosing a laravel-carve render profile for trusted or user generated content

## Editor

```php
use JeffersonGoncalves\Filament\Carve\Forms\Components\CarveEditor;

CarveEditor::make('body')
    ->profile('comment')  // profile used by the preview modal
    ->preset('comment')   // disallowed markup fails validation
    ->strict()            // warnings, such as undefined references, fail validation
    ->lint()              // lint findings fail validation
    ->previewable(false); // hide the "Preview" hint action
```

The source is always validated with `MarkupCarve\LaravelCarve\Rules\ValidCarve`. `getCarveRule()` returns the configured rule.

## Infolist entry

```php
use JeffersonGoncalves\Filament\Carve\Infolists\Components\CarveEntry;

CarveEntry::make('body')->profile('trusted');
```

Renders the state as HTML inside prose styling. Blank state renders nothing.

## Table column

```php
use JeffersonGoncalves\Filament\Carve\Tables\Columns\CarveColumn;

CarveColumn::make('body')->limit(80); // plain text via Carve::toText()
CarveColumn::make('body')->html();    // HTML via Carve::toHtml()
```

## Profiles

Profiles live under `converters` in laravel-carve's `config/carve.php` (`php artisan vendor:publish --tag="carve-config"`). The published config ships `default` (raw HTML escaped), `comment` (raw HTML escaped, comment preset) and `trusted` (raw HTML allowed). On laravel-carve 0.2 raw HTML is controlled by `raw_html`, on 0.1 by `safe_mode`.

On laravel-carve 0.2, warnings such as undefined references are lint findings, so `strict()` fails the same sources as `lint()`.

## Troubleshooting

### `Carve converter "x" not found`

**Cause**: `profile()` names a profile missing from `carve.converters`.

**Solution**: Add the profile to `config/carve.php` or use an existing one.

### Raw HTML shows up in rendered output

**Cause**: The profile allows raw HTML (`raw_html => true` on laravel-carve 0.2, `safe_mode => false` on 0.1).

**Solution**: Use a safe profile (`default`, `comment`) for anything users can write.
