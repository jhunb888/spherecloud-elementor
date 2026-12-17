# SphereCloud 3D for Elementor

A WordPress plugin that adds an interactive, rotating 3D sphere of letters, icons or images to any Elementor page.

## Features

- **Elementor widget** ("SphereCloud 3D") with a repeater for items: label, icon HTML, link and open-in-new-tab.
- **Controls** for radius, font size, rotation speed, text color and hover color.
- **Custom sphere script** (`assets/js/sc-magic-sphere.js`), no third-party animation library.
- **Settings page** (Settings → SphereCloud) for global defaults, with JSON import and export of the item list.
- **Security check** class and input sanitization on all saved options.
- **Self-hosted update checker** that reads a JSON manifest, so sites can be updated without the WordPress.org directory.
- Clean **uninstall** that removes its options.

## Install

1. Copy `spherecloud-elementor/` to `wp-content/plugins/`.
2. Activate **SphereCloud Elementor** (Elementor must be active).
3. In Elementor, add the **SphereCloud 3D** widget from the General panel.

## Author

Jhun Barredo, [jhunb.com](https://jhunb.com)
