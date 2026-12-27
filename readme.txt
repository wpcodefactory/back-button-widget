=== Back Button Widget ===
Contributors: wpcodefactory, anbinder, karzin, omardabbas
Tags: back button, go back, back button block, previous page, back button widget
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.0.1
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Add a back button that takes visitors to the page they came from, with a block, a widget or a shortcode.

== Description ==

Add a "Back" button to any page of your site. Visitors click it and return to the page they came from: search results, a product list, a category, a blog.

[Main Page](https://wpfactory.com/item/back-button-widget-wordpress-plugin/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "Main Page") | [Support Forum](https://wpfactory.com/support/item/back-button-widget-wordpress-plugin/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "Support Forum") | [Documentation & How to](https://wpfactory.com/docs/back-button-widget-wordpress-plugin/?utm_source=wporg&utm_medium=organic&utm_campaign=readme "Documentation & How to")

= Free version =

* **Block:** add the "Back Button" block in the block editor or the Site Editor. Set the label, the alignment and the colors.
* **Widget:** add the button to a sidebar, header or footer, with a title and text before and after it.
* **Shortcode:** `[alg_back_button label="Go back"]` anywhere on your site, or `echo alg_back_button( 'Back' );` in PHP.
* **Button or simple text,** with your own CSS class and style.
* **Visitors with no earlier page:** visitors who come from a search engine, an email or a new tab have nothing to go back to on your site. Choose the page the button opens for them.
* **Icons:** `[alg_back_button fa="fas fa-angle-double-left"]`. Font Awesome can be loaded from your own site.
* **Languages:** another label for each language, for sites with WPML or Polylang.

= Pro version =

[Back Button Widget Pro](https://wpfactory.com/item/back-button-widget-wordpress-plugin/?utm_source=wporg&utm_medium=organic&utm_campaign=readme) adds:

* **Menus:** add the button to your menu locations or to selected menus.
* **Floating button:** a button that stays in view on every page. Choose the corner and the distance from the edges.
* **Hide rules:** hide the button on the front page, for visitors with no earlier page, or by a parameter in the page address.

= What users say =

> "GREAT! WORKS PERFECT AND WONDERFUL SUPPORT: I needed a simple way to allow my clients to go back (BACK TO RESULTS) using my IDX real estate pages. The Back Button worked perfect and was easy to use." [norwood451](https://wordpress.org/support/topic/great-works-perfect-and-wonderful-support/)

> "This is a "must have" plugin for every WordPress site, thanks to the developer for creating this plugin, and for providing excellent and fast support." [carsten-lund](https://wordpress.org/support/topic/great-plugin-with-excellent-support-93/)

== Frequently Asked Questions ==

= I use a block theme. Where is the widget? =

Block themes have no widget areas. Add the "Back Button" block instead, on a page or in a template in the Site Editor.

= What happens when a visitor comes from Google? =

The button works like the back button of the browser, so it returns to Google. To keep visitors on your site, go to "WPFactory > Back Button" and fill in "Open this page instead".

= How do I change the color? =

In the block, use the color settings. In the shortcode, use the style: `[alg_back_button style="color:white;background-color:black;"]`.

= My icon shows as an empty box =

Go to "WPFactory > Back Button" and turn on "Font Awesome > Load".

= Can I use an arrow without Font Awesome? =

Yes: `[alg_back_button label="&larr; Back"]`.

== Screenshots ==

1. The settings page.
2. The Back Button block in the editor.

== Installation ==

**Follow these simplified steps to get your plugin up and running:**

**From the WordPress Admin Panel:**
1. Navigate to "Plugins" > "Add New".
2. Use the search bar and find the plugin using the exact name.
3. Click "Install Now" for the desired plugin.
4. Once the installation is finished, and click "Activate".

**Manual Installation Using FTP:**
1. Download the desired plugin from WordPress.org.
2. Using your preferred FTP client, upload the entire plugin folder to the /wp-content/plugins/ directory of your WordPress installation.
3. Go to "Plugins" > "Installed Plugins" in your dashboard and click "Activate".

**Manual download & upload from the WordPress Admin Panel:**
1. Download the desired plugin in a ZIP format.
2. On your site, navigate to "Plugins" > "Add New" and click the "Upload Plugin" button.
3. Choose the downloaded plugin file and click "Install Now."
4. After the installation is complete, click "Activate".

**Post-Activation:**
Go to "WPFactory > Back Button" for the settings, or add the "Back Button" block, widget or shortcode to a page.

== Changelog ==

= 2.0.1 - 28/12/2026 =
* Fix - Links with `[alg_back_button type="href"]` in page content opened a page that does not exist.
* Fix - Block - Theme colors that are not hex values (for example `rgb()`, `var()` or `color-mix()`) were ignored.
* Fix - "No earlier page" - Addresses like `/` now stay inside WordPress when it is installed in a subfolder.
* Fix - Pro - Menu button - The default menu item now lines up with the other items (for example in Astra).
* Dev - WPFactory Key Manager - Library updated (to v1.1.3).

= 2.0.0 - 26/12/2026 =
* Fix - Icons were shown as an empty box on sites whose theme has no icon font of its own.
* Fix - Settings - A message now confirms that the settings were saved.
* Fix - Settings - Users who can open the settings page can now also save it.
* Fix - Widget - No title is left alone when the button is hidden.
* Fix - Pro - Menu button - Menus called by ID, slug or name are now recognized.
* Fix - Pro - Menu button - No empty menu item when the button is hidden.
* Fix - Pro - Floating button - Margin of 0 is respected; quotes in the label are handled.
* Feature - "Back Button" block.
* Feature - "No earlier page" - Send visitors to an address you choose. `fallback` shortcode attribute added.
* Feature - Pro - "No earlier page" - Hide the button for visitors who land directly on the page.
* Dev - Settings page restyled.
* Dev - Readme rewritten.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* Dev - WPFactory Cross-Selling - Library updated (to v1.2.4).
* Dev - WPFactory Key Manager - Library updated (to v1.1.2).
* WordPress 5.6 or newer is required.
* Tested up to: 7.2.

= 1.8.0 - 05/10/2026 =
* Dev - Output escaped.
* Dev - Font Awesome - Load locally.
* Dev - Settings - Plugin icon added.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.2).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.6).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* Tested up to: 7.1.

= 1.7.2 - 23/05/2026 =
* Tested up to: 7.0.

= 1.7.1 - 03/10/2025 =
* Dev - WPFactory Admin Menu - Library updated.
* Dev - WPFactory Key Manager - Library updated.

= 1.7.0 - 10/05/2025 =
* Dev - Security - Escape output.
* Dev - Plugin settings moved to the "WPFactory" menu.
* Dev - "Recommendations" added.
* Dev - "Key Manager" added.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* Tested up to: 6.8.

= 1.6.8 - 05/09/2024 =
* Tested up to: 6.6.

= 1.6.7 - 09/05/2024 =
* Dev - PHP 8.2 compatibility - "Creation of dynamic property is deprecated" notice fixed.
* Dev - Admin settings descriptions updated.
* Readme.txt - Minor fixes.

= 1.6.6 - 08/05/2024 =
* Fix - `ALG_BACK_BUTTON_WIDGET_VERSION` constant updated.

= 1.6.5 - 08/05/2024 =
* Tested up to: 6.5.
* Readme.txt - Plugin description, tags updated.

= 1.6.4 - 28/09/2023 =
* Dev - Escaping output.

= 1.6.3 - 23/09/2023 =
* Tested up to: 6.3.
* WP plugin logo, banner updated.

= 1.6.2 - 08/08/2023 =
* Contributors updated.

= 1.6.1 - 13/04/2023 =
* Dev - Shortcode - `fa_template` attribute added (defaults to `%icon%`).
* Dev - Shortcode - Optional `before` and `after` attributes added.
* Tested up to: 6.2.

= 1.6.0 - 03/11/2022 =
* Dev - Plugin is initialized on the `plugins_loaded` action now.
* Tested up to: 6.1.
* Readme.txt updated.
* Deploy script added.

= 1.5.3 - 02/02/2022 =
* Dev - "Font Awesome" options added ("Load" and "URL").
* Tested up to: 5.9.

= 1.5.2 - 14/07/2021 =
* Dev - Shortcode - `show_on_url_param` and `show_on_url_param_value` attributes added.

= 1.5.1 - 12/07/2021 =
* Dev - Floating Button - "Set as shortcode" options added.

= 1.5.0 - 12/07/2021 =
* Dev - Widget - "Hide on URL param" options added.
* Dev - Shortcode - `hide_on_url_param` and `hide_on_url_param_value` attributes added.
* Dev - Code refactoring.

= 1.4.0 - 19/04/2021 =
* Fix - Menu Options - Replace URL - Option fixed.
* Dev - "Floating Button Options" added.
* Dev - Settings - Major code refactoring.
* Tested up to: 5.7.

= 1.3.0 - 01/03/2021 =
* Dev - "Menu Options" added.
* Dev - `type` - `href` option added.
* Dev - Localisation - `load_plugin_textdomain` moved to the `init` action.

= 1.2.4 - 11/12/2020 =
* Dev - Shortcodes - `[alg_back_button]` - `fa` (Font Awesome) attribute added.
* Tested up to: 5.6.

= 1.2.3 - 31/08/2020 =
* Tested up to: 5.5.

= 1.2.2 - 20/03/2020 =
* Dev - Shortcodes - `[alg_back_button]` - Language (i.e., translation) attributes (`lang` and `not_lang_text`) added.
* Dev - Admin action links text updated.

= 1.2.1 - 03/03/2020 =
* Dev - Admin action links added.
* Dev - Plugin version is saved in site options now.

= 1.2.0 - 20/02/2020 =
* Dev - "Hide on front page" option added.
* Dev - Code refactoring.
* Link to Pro version added.

= 1.1.2 - 26/11/2019 =
* Dev - Minor code refactoring.
* Tested up to: 5.3.

= 1.1.1 - 21/06/2019 =
* Dev - "Button JS function" option added.

= 1.1.0 - 05/06/2019 =
* Dev - Shortcodes are now applied on button label (and `[alg_back_button_translate]` shortcode added).
* Tested up to: 5.2.

= 1.0.1 - 01/03/2019 =
* Dev - Widget descriptions updated.
* Dev - Standard classes added to buttons.
* Dev - POT file added.
* Dev - readme.txt updated.

= 1.0.0 - 02/08/2017 =
* Initial Release.

== Upgrade Notice ==

= 2.0.1 =
Fixes dead links, block colors, addresses in a subfolder and the look of the menu item.

= 2.0.0 =
Fixes missing icons, adds a block and a choice for visitors with no earlier page. Your settings are kept.

= 1.0.0 =
This is the first release of the plugin.
