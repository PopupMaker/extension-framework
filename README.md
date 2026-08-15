# popupmaker/extension-framework

Shared PHP framework for Popup Maker standalone Pro-tier extensions.

## Install

```bash
composer require popupmaker/extension-framework
```

Requires [Popup Maker](https://wordpress.org/plugins/popup-maker/) core as the runtime host.

## Packagist

Published as [`popupmaker/extension-framework`](https://packagist.org/packages/popupmaker/extension-framework).

To register or update the package index, submit the GitHub repository URL on [Packagist](https://packagist.org/packages/submit):

```
https://github.com/PopupMaker/extension-framework
```

## Repository

Source: [github.com/PopupMaker/extension-framework](https://github.com/PopupMaker/extension-framework)

Releases are tagged semver (`v1.0.0`, etc.).

## Included

- `Plugin\Core` — container bootstrap, `$this->core`, extension registration, license init
- `Services\License` — wraps `PUM_Extension_License`
- `Controllers\Assets` — DEWP/webpack asset registration from config
- local Pro-feature metadata registration for Core-owned legacy guidance
- `Plugin\Controller` — controller base

## Extension config keys

| Key | Purpose |
|-----|---------|
| `asset_packages` | Webpack package definitions for `Assets` controller |
| `pro_feature.slug` | Stable Core legacy-catalog key; defaults to the extension slug |
| `pro_feature.feature_name` | Customer-facing feature name registered with Core |
| `pro_feature.priority` | Optional aggregation order |
| `pro_feature.plugin_basenames` | Optional historical basenames in addition to the current basename |
| `pro_feature.license_shortnames` | Optional historical local license option prefixes |
| `pro_feature.classes` / `constants` | Optional stable identifiers for active old versions |

The framework does not render offers or fetch offer data. Popup Maker Core owns
the bundled backwards-compatibility catalog, local state decisions, rendering,
and dismissal storage. The old `pro_upsell` config key is intentionally ignored.

Standard plugin keys (`slug`, `edd_id`, `name`, `version`, `text_domain`, `basename`, etc.) are required.

## Development

This directory in the Popup Maker monorepo mirrors the canonical GitHub repository. Changes should be committed and pushed to [PopupMaker/extension-framework](https://github.com/PopupMaker/extension-framework), then tagged for release.
