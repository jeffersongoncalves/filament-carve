# Changelog

All notable changes to this project will be documented in this file.

## 1.2.0 - 2026-12-10

### What's changed

- Require `markup-carve/laravel-carve` ^0.2, which renders with the Carve 0.2 engine (#29 by @dereuromark, backported to 1.x in #33 and to 2.x in #34).
- Docs: laravel-carve 0.2 upgrade notes in the README (#33, #34, #35).

The plugin API did not change.

### ⚠️ Upgrade notes

- If you published `config/carve.php`, republish it with `php artisan vendor:publish --tag="carve-config" --force` and reapply your changes. laravel-carve 0.2 throws an `InvalidArgumentException` for the 0.1 profile keys: `safe_mode` becomes `raw_html` (inverted) and `url_policy`, `preset` becomes `profile`, `on_disallowed` and `xhtml` are gone.
- `CarveEditor::strict()` now fails the same sources as `lint()`, because warnings such as undefined references are lint findings in laravel-carve 0.2.
- Extension options and existing Carve documents may need changes, see the [laravel-carve 0.2 migration guide](https://github.com/markup-carve/laravel-carve/blob/0.2.1/docs/guide/migration.md).
- To stay on laravel-carve 0.1, require `markup-carve/laravel-carve:^0.1.7` in your app; Composer then keeps the previous plugin release.

See the README section "Upgrading to laravel-carve 0.2".

## 1.1.0 - 2026-10-04

### What's changed

- Fix: `AsCarve` model values are now handled as source in `CarveEditor`, `CarveEntry` and `CarveColumn` (backport of #8 by @dereuromark, adapted for Filament v3).
- Switch dependency from the abandoned `jeffersongoncalves/laravel-carve` to the official bridge `markup-carve/laravel-carve` ^0.1.7 (#9).

### ⚠️ Upgrade notes

- If your app uses the Carve package directly, rename imports from `JeffersonGoncalves\Carve.
- If you published `config/carve.php`, republish it: render profiles now live under the `converters` key instead of `profiles`.

See the README section "Upgrading from jeffersongoncalves/laravel-carve".

## [Unreleased]
