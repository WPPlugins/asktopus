=== Asktopus – AI Chatbot ===
Contributors: unevenbits
Tags: chatbot, ai chatbot, customer service, live chat, faq
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An AI assistant for your WordPress site that answers visitors' questions from your own pages, documents and products.

== Description ==

Asktopus adds an AI chat to your website. It reads your pages, the documents you upload and, if you run a shop, your product catalogue, and answers your visitors' questions from that content, in the visitor's own language. When your content does not cover a question it says so, and offers the visitor a way to reach you.

This plugin puts the Asktopus chat on your WordPress site without editing your theme. You paste your site ID once; everything else (what the assistant knows, how the chat looks, where messages to your team go) is set in the Asktopus dashboard.

What the assistant does:

* Answers from your own website, PDF and Word documents, questions and answers you write, and products synced from WooCommerce and other shop systems.
* Answers in the language the visitor writes in.
* Offers "Talk to a person": the visitor leaves a message that goes to your e-mail, Slack or a webhook.
* Shows you the questions it could not answer, so you can add what is missing.

You need an Asktopus account. New accounts start with a free trial, and there is a free plan. Plans and prices: https://asktopus.com/en/pricing

== Installation ==

1. Install and activate the plugin.
2. Create an account at https://app.asktopus.com/register and add your website. Asktopus reads your pages; this takes a few minutes.
3. In the Asktopus dashboard, open your site and copy the code under Embed code.
4. In WordPress, go to Settings → Asktopus, paste the embed code (or just the site ID) and save.

The chat now shows on every page of your site.

== Frequently Asked Questions ==

= Do I need an Asktopus account? =

Yes. The plugin only adds the chat to your site; the assistant itself runs at Asktopus.

= Does it work with WooCommerce? =

Yes. Asktopus finds a WooCommerce shop when it reads your site and keeps its products, prices and stock up to date, so the assistant can answer product questions and show the product.

= Does it slow my site down? =

The chat is one small script that loads after your page, without holding it back.

= How do I remove the chat? =

Empty the field under Settings → Asktopus and save, or deactivate the plugin.

= Does the chat set cookies? =

No. The chat sets no cookies.

== Screenshots ==

1. The assistant answers a visitor from the shop's own pages and links to the page the answer comes from.
2. With WooCommerce or another shop system, a product answer comes with the product's card: price, sale price and stock.
3. A visitor who writes in German gets the answer in German, from the shop's English pages.
4. When your pages don't cover a question, the assistant says so and offers the visitor a way to reach you.
5. Settings → Asktopus: paste the embed code, or just the site ID, and save.

== External services ==

This plugin loads the Asktopus chat from Asktopus, a service of Uneven Bits ApS, Denmark. Without it the plugin does nothing.

* On every public page of your site, the visitor's browser loads the chat script from cdn.asktopus.com. As with any file a browser loads, that request carries the visitor's IP address and browser details.
* When a visitor opens the chat and writes, their messages, the address of your website and their IP address are sent to api.asktopus.com, so the assistant can answer and misuse can be limited.
* When a visitor uses "Talk to a person", the contact details and message they enter are sent to Asktopus and passed on to you.

Nothing is sent from your WordPress admin, and the plugin sends no data about your WordPress installation.

Terms of service: https://asktopus.com/en/terms
Privacy policy: https://asktopus.com/en/privacy
Data processing agreement: https://asktopus.com/en/dpa

== Changelog ==

= 1.0.0 =
* First release.
