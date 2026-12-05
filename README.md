# Harbor for Adminer

A standalone light and dark Adminer theme by [Mini Panel](https://mpanel.biz), a lightweight VPS control panel. Mini Panel is not required.

**[Demo URL — deployment pending](https://pdm.mpanel.biz/adminer/)** · [Light screenshot](screenshot-light.png) · [Dark screenshot](screenshot-dark.png)

The prepared demo is configured to sign in automatically to read-only sample data. Deployment is awaiting temporary file access to the demo site. Use the sun/moon button beside **Logout** to switch palettes. Demo authentication and the notice at the bottom belong to the demonstration site and are not part of this theme.

## Install

1. Download Adminer from [adminer.org](https://www.adminer.org/) and place it in a directory served by PHP.
2. Copy `adminer.css` from this repository into that same directory. Keep that filename: Adminer discovers it automatically.
3. Open Adminer as usual. The CSS-only installation follows your operating system's light/dark preference.

For a manual light/dark switch, also copy `harbor.php` beside Adminer and create `adminer-plugins.php` in that directory:

```php
<?php
return [require __DIR__ . '/harbor.php'];
```

If you already have `adminer-plugins.php`, add `require __DIR__ . '/harbor.php'` to its returned plugin array. Plugins that also override `head()` or `css()` may need to be combined: verify their hook order. Do not replace a configuration containing your authentication plugins.

The optional switcher remembers the palette in browser local storage under `harbor-adminer-theme`. It does not collect or send that preference anywhere. The stylesheet uses system font fallbacks and embedded SVG icon masks; no CDN or font download is needed.

## Scope and compatibility

- Version **1.0.0**, targeted and integration-tested against **Adminer 6.3.2** with PHP 8.4 and MySQL-compatible sample data.
- Styles the navigation, database/table views, forms, SQL editor, messages and login screen.
- Includes responsive navigation and light/dark palettes. Uses modern CSS such as custom properties, `:has()` and CSS masks; use a current browser.
- The theme changes presentation only. It preserves Adminer's branding and normal database login. It contains no database credentials, Mini Panel ticket exchange, panel socket access, installer or access-control policy.
- Adminer itself and the public demo's configuration are not distributed in this repository. Install and secure Adminer independently; the theme is not a security boundary.
- Older Adminer releases, every database driver and full RTL behavior have not been tested.

## Screenshots

### Light

![Harbor light on Adminer](screenshot-light.png)

### Dark

![Harbor dark on Adminer](screenshot-dark.png)

## Origin and license

Extracted from [Mini Panel](https://github.com/marixdev/mini-panel/tree/8cd3ff55304cd0f107b82d9a0a637b1a349dda94/internal/installer/adminer), then adapted to work independently. The panel-specific login gate, logo replacement and backend integration have been removed.

Theme CSS and optional switcher: **GPL-3.0-only**, see [LICENSE](LICENSE). Embedded Lucide/Feather-style icon artwork: ISC/MIT notices in [LICENSE-ICONS.txt](LICENSE-ICONS.txt). Adminer is a separate project with its own license.

Maintained by Mini Panel, not by the Adminer team. Report theme issues in this repository; report Adminer application issues to its upstream project.
