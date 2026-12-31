=== EveryComment ===
Contributors: kjinhan
Tags: comments, comment system, community, discussion
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds the EveryComment comment widget to your posts. One setting, no API keys.

== Description ==

EveryComment adds a comment thread to every post without touching theme code.
Readers can comment without creating an account, and the same thread is visible
on everycomment.site so discussions stay in one place.

* Script tag only, no API key or per-post configuration
* Six widget styles that follow your theme
* Full thread (Disqus-style) or compact preview
* Optional accent color
* Shortcode `[everycomment]` for manual placement in any builder

== External services ==

This plugin is an interface to the EveryComment service. It loads the comment
widget script from https://everycomment.site/ec-widget.js and the widget itself
runs in an iframe on everycomment.site, so comments, votes and profiles are
stored and served by that service.

* Service: https://everycomment.site
* Terms of Use: https://everycomment.site/ko/terms
* Privacy Policy: https://everycomment.site/ko/privacy

No data is sent to the service until the plugin is activated and the widget is
displayed on a post. The plugin itself does not collect analytics.

== Installation ==

1. Upload the `everycomment` folder to `/wp-content/plugins/` or install the zip from Plugins > Add New > Upload.
2. Activate the plugin.
3. Go to Settings > EveryComment and pick a style.
4. Open any post and confirm the widget appears.

== Frequently Asked Questions ==

= Does it slow my site down? =

The widget loads in an iframe with `loading="lazy"`, so it does not block your
page render or your Core Web Vitals.

= Can I hide the "Comments by EveryComment" link? =

Yes. The credit link is drawn by the EveryComment service script, not by this
plugin. Turn on "브랜드 표시 제거" in the settings screen to hide it.

== Changelog ==

= 1.0.0 =
* First release.
