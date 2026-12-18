=== Dr.Slon Map ===
Contributors: alekseyweb
Tags: map, yandex maps, google maps, embed, gdpr
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A map that loads only after a click. Until then no third-party cookies are set and no IP address is shared.

== Description ==

Dr.Slon Map embeds a map on a page or post without contacting the map provider until the visitor agrees. The placeholder shows a short consent line, a button, and an optional privacy note. Only when the button is pressed does the plugin build the iframe and load the map. This keeps third-party cookies and the visitor IP address away from the page until there is consent.

The plugin works with any map that offers an embed link: Yandex Maps, Google Maps, OpenStreetMap, and others. Paste the iframe source into the block, the shortcode, or the default setting.

= Features =

* A block for the editor and a shortcode for anywhere else.
* The map loads on a click, so the provider sets no cookies before consent.
* The visitor IP address is not sent to the provider until the map is loaded.
* A privacy note under the button, editable on the settings screen.
* A keyboard reachable button with a visible focus ring. A `noscript` link opens the map in a new tab when JavaScript is off.
* Only http and https sources are accepted. Any other scheme is dropped.
* The legacy alias is `[dr_slon_map_legacy]`.

= Privacy-friendly by default =

Before the button is pressed the page contains no iframe and no provider script. The map provider is contacted only after the click. Because of this, a cookie banner that blocks scripts until consent does not need special handling for the map.

When the map does load, the provider of that map receives the usual browser data, including the visitor IP address, under its own terms and privacy policy. That is why the placeholder carries a privacy note. The plugin author receives nothing.

= Block and shortcode =

Add the Dr.Slon Map block in the editor and paste the map URL.

Or use the shortcode:

`[dr_slon_map src="https://yandex.ru/map-widget/v1/?um=..." height="400"]`

Attributes:

* `src`: the iframe source. Falls back to the default URL from the settings.
* `height`: height in pixels, from 120 to 1600.
* `consent_text`: the heading on the placeholder.
* `button_label`: the text on the button.
* `privacy_note`: the small line under the button.
* `title`: the iframe title for screen readers.

Any attribute you leave out uses the value from the settings screen.

= Legacy shortcode =

`[dr_slon_map_legacy]` is the legacy alias of `[dr_slon_map]`. It reads the map URL from an `iframe` string or a `src` attribute and renders the same consent placeholder:

`[dr_slon_map_legacy iframe="<iframe src='https://yandex.ru/map-widget/v1/?um=...'></iframe>"]`

= Filters =

* `dr_slon_map_args`: change the arguments before a map is rendered.
* `dr_slon_map_safe_url`: change or reject the final iframe URL. Return an empty string to block it.

== External services ==

The plugin itself does not contact any external service. It loads no remote scripts, styles, or fonts, and it sends nothing to the plugin author.

A map appears only after the visitor presses the button on the placeholder. The iframe then loads the map URL that the site owner entered in the block, the shortcode, or the settings. At that moment the visitor's browser connects to the map provider behind that URL and sends the usual request data, including the visitor's IP address and browser information. The provider handles this data under its own terms and privacy policy.

The provider depends on the URL the site owner chose. Common ones:

* Yandex Maps: [terms of use](https://yandex.ru/legal/maps_termsofuse/), [privacy policy](https://yandex.ru/legal/confidential/)
* Google Maps: [terms of service](https://www.google.com/help/terms_maps/), [privacy policy](https://policies.google.com/privacy)
* OpenStreetMap: [copyright and terms](https://www.openstreetmap.org/copyright), [privacy policy](https://osmfoundation.org/wiki/Privacy_Policy)

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the zip from the Plugins screen.
2. Activate Dr.Slon Map.
3. Open Settings, Dr.Slon Map, and paste a default map URL.
4. Add the block to a page, or use the shortcode.

== Frequently Asked Questions ==

= Does this plugin slow the site down? =

No. It loads one small stylesheet and one small script, and only on pages that actually contain a map. The map itself loads only after a click.

= Which map providers work? =

Any provider that gives an embed link or an iframe source. Yandex Maps, Google Maps, and OpenStreetMap are the common ones. The plugin treats them all the same.

= Does it work with a cookie consent plugin? =

Yes. Before consent there is no iframe, so there is nothing for the consent tool to block. After the visitor loads the map here, that map is shown immediately; if you want to gate it behind your consent tool as well, leave the click on your consent plugin.

= What about visitors without JavaScript? =

A `noscript` link opens the map in a new tab.

= Where are the settings? =

Settings, Dr.Slon Map.

== Screenshots ==

1. The consent placeholder on a page.
2. The loaded map after a click.
3. The block in the editor.
4. The settings screen.

== Changelog ==

= 1.0.0 =
* First release. Block, shortcode, settings screen, and the legacy shortcode `[dr_slon_map_legacy]`.

== Upgrade Notice ==

= 1.0.0 =
First release.
