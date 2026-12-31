=== EveryComment ===
Contributors: kjinhan
Tags: comments, comment system, community, discussion, disqus alternative
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a modern comment thread to every post with one setting. No API keys, no theme edits.

== Description ==

EveryComment adds a comment thread to your posts without touching theme code. Readers can comment without creating a WordPress account, and the same thread is visible on everycomment.site, so the discussion stays in one place wherever people read.

**One setting, no API keys**

Pick a style on the settings screen and the widget appears on every post. There is no script to paste, no key to generate and no per-post configuration.

**Built to fit your site**

* **Six widget styles** — Live Margin, Ink, Newsroom, Midnight, Cobalt and Forest.
* **Two display modes** — a full Disqus-style thread, or a compact preview with a "more" link.
* **Your accent color** — one hex value and the widget matches your brand.
* **Place it anywhere** — insert the `[everycomment]` shortcode in any builder.
* **Lazy loading** — the widget loads in a lazy iframe, so it stays out of your Core Web Vitals.
* **Multilingual** — the widget follows your site language (11 languages) and the settings screen is translatable.

**Who it is for**

Blogs and publishers who want an active comment section without maintaining comment infrastructure, and sites that want the same conversation to be visible on everycomment.site.

== External services ==

This plugin is an interface to the EveryComment service. It loads the comment widget script from https://everycomment.site/ec-widget.js and the widget itself runs in an iframe on everycomment.site, so comments, votes and profiles are stored and served by that service.

* Service: https://everycomment.site
* Terms of Use: https://everycomment.site/ko/terms
* Privacy Policy: https://everycomment.site/ko/privacy

No data is sent to the service until the plugin is activated and the widget is displayed on a post. The plugin itself does not collect analytics.

== Installation ==

1. Upload the `everycomment` folder to `/wp-content/plugins/`, or install the zip from Plugins > Add New > Upload Plugin.
2. Activate the plugin.
3. Go to Settings > EveryComment and pick a style.
4. Open any post and confirm the widget appears.

== Frequently Asked Questions ==

= Does it slow my site down? =

The widget loads in an iframe with `loading="lazy"`, so it does not block your page render or your Core Web Vitals.

= Do readers need an account to comment? =

No. Readers can read without an account, then sign in to post, reply, vote or report.

= Can I hide the "Comments by EveryComment" link? =

Yes. Turn on "Hide branding" on the settings screen. The credit link is drawn by the EveryComment service script, not by this plugin.

= How do I place the widget manually? =

Choose "Manual placement" under Position, then insert the `[everycomment]` shortcode wherever you want the thread.

= Does it work with page builders? =

Yes. The `[everycomment]` shortcode works in the block editor and in page builders that render shortcodes.

= Is the plugin translated? =

Yes. The settings screen uses WordPress translation functions, with English source strings and a Korean translation included. The comment widget itself supports 11 languages and follows your site language automatically.

== Screenshots ==

1. Six widget styles: Live Margin, Ink, Newsroom, Midnight, Cobalt and Forest.

== Changelog ==

= 1.1.0 =

* Added translation support: English source strings and a Korean translation.
* The widget now follows the site language automatically.
* Added plugin banner, icon and screenshots.

= 1.0.0 =

* First release.

== Upgrade Notice ==

= 1.1.0 =

Adds translation support and matches the widget language to your site.
