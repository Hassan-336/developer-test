My Custom Theme - Readme
=========================

This is my submission for Task 1 (Custom WordPress Theme with Elementor
Integration). Below I've explained what I built, how I built it, and
where everything is in case someone else needs to check or extend it
later.

What this theme is
-------------------
I built this theme completely from scratch. I did not start from
Twenty Twenty, Astra, or any other existing theme and edit it - all
the files here (style.css, functions.php, header.php, footer.php,
page.php, index.php) were written by me for this project specifically.

Framework / CSS approach
-------------------------
I used Bootstrap 5 for this theme, loaded through the jsdelivr CDN
(I added the enqueue calls inside functions.php, in the
mct_enqueue_assets() function). I used it mainly for the grid/flex
utilities and for spacing classes in the header and footer. On top of
that I wrote my own custom.css (inside assets/css/) for anything
Bootstrap didn't cover - mainly the footer layout and the Feature Card
widget styling, since those needed more specific control than plain
Bootstrap classes would give me.

I picked Bootstrap over Tailwind mainly because I didn't want to set
up a build step (Tailwind normally needs a compiler/CLI to purge
unused classes) and a CDN-loaded framework was simpler to get running
quickly for this assignment.

How the theme is structured
----------------------------
my-custom-theme/
  style.css                - theme header info + all my custom CSS
                              (header styling, footer styling, Feature
                              Card widget styling, responsive rules)
  functions.php             - theme setup: nav menus, custom logo
                              support, Elementor support, enqueuing
                              Bootstrap + my CSS/JS, sidebar/widget area
                              registration
  header.php                - site header: logo on one side, primary
                              nav menu
  footer.php                - site footer: logo/tagline, footer menu,
                              a newsletter signup box, optional widget
                              area, and the copyright line
  index.php                 - fallback template (needed by every WP
                              theme even if not directly used much)
  page.php                  - the actual page template used to display
                              normal WordPress Pages
  inc/widgets/widget-loader.php
                             - this is the single place where every
                               widget (Elementor or classic WP widget)
                               gets registered. I explain this more
                               below.
  inc/elementor/widgets/feature-card-widget.php
                             - the Feature Card Elementor widget class
  assets/js/custom.js        - empty placeholder for now, kept for any
                               future JS needs

How I added Elementor support
-------------------------------
Elementor support is added inside functions.php, inside the
mct_theme_setup() function, using:

    add_theme_support( 'elementor' );

I also added a couple of extra theme supports that Elementor
recognises (align-wide, elementor-default-colors,
elementor-default-fonts) since they're commonly recommended alongside
the main one, but the line above is the one that actually matters.

One thing worth noting - the Elementor plugin itself is NOT part of
this theme. It has to be installed separately from Plugins > Add New
on the WordPress site. Themes aren't supposed to bundle full plugins
inside them, so add_theme_support() is really just telling WordPress
"this theme knows how to work with Elementor if it's installed" - it
doesn't install Elementor for you.

Where new widgets get registered
-----------------------------------
Everything goes through one file: inc/widgets/widget-loader.php

I set it up this way on purpose so that if more widgets get added
later, nobody has to go back and edit functions.php again - they just
add a new widget file and register it inside widget-loader.php.

Inside that file there are two separate registration functions:

1. mct_register_elementor_widgets() - this runs on the
   elementor/widgets/register hook (this is the current hook for
   Elementor 3.5 and above). This is where the Feature Card widget
   gets registered right now, and it's where any future Elementor
   widget would get added too - just require the widget file at the
   top and call $widgets_manager->register() with a new instance of
   it.

2. mct_register_wp_widgets() - this runs on widgets_init, for normal
   classic WP_Widget widgets if any get added later. Right now it's
   empty since I only needed an Elementor widget for this task, but
   the function is there ready to use.

I also registered a separate Elementor widget category called "My
Custom Theme" so that when there are more widgets, they'll all show
up grouped together in the Elementor panel instead of mixed in with
the default ones.

The Feature Card widget
--------------------------
This is the main widget for this task. It shows up in the Elementor
panel under the "My Custom Theme" category, named "Feature Card".

Controls I added, matching what was asked:
- Layout (a dropdown - Layout 1 = image on top, Layout 2 = image on
  the left)
- Image (Elementor's Media control - this covers both "icon or
  image" since you can upload any image/icon file through it)
- Title (text field)
- Description (textarea)
- Button Text (text field)
- Button Link (Elementor's URL control, so it supports opening in a
  new tab / nofollow too)
- Background Colour (colour picker)
- Text Alignment (left/center/right, and this one is responsive so it
  can be set differently per device)
- Padding (also responsive, in px/em/%)

Layouts and mobile behaviour
--------------------------------
Layout 1 stacks everything vertically - image, then title,
description, and button underneath.

Layout 2 puts the image on the left and the text content (title,
description, button) on the right side of it.

For mobile, I didn't make a separate "mobile layout" option in the
Elementor panel - instead I used a CSS media query (max-width: 767px)
in custom.css that automatically forces Layout 2 to collapse into the
same stacked style as Layout 1 once the screen gets small. This felt
like the more reliable way to do it since it happens automatically
regardless of which layout was picked, rather than relying on the
user to manually switch it for mobile.

Assumptions and limitations
-------------------------------
- Elementor plugin has to be installed manually, it's not bundled.
- I used the free version of Elementor for testing, not Elementor
  Pro, so I haven't tested this against Pro-only features like the
  Theme Builder.
- Bootstrap is loaded from a CDN, so if the site needs to work
  completely offline, someone would need to download Bootstrap and
  enqueue it locally instead of the CDN link in functions.php.
- The newsletter signup form in the footer is just front-end markup
  right now - it doesn't actually send the email anywhere. It would
  need a plugin (like Mailchimp for WordPress) or a custom PHP handler
  to actually collect and store submissions.
- I only built the one Feature Card widget for this task since that's
  what was asked for - the widget-loader file is ready to take more,
  but no other widgets are included yet.
- No classic WP_Widget is included either, just the registration
  function sitting empty and ready in widget-loader.php.

WordPress and PHP versions used
-----------------------------------
I tested this on WordPress 6.6 with PHP 8.1, and it should work fine
down to WordPress 6.0 and PHP 7.4 as well since I didn't use any
newer-only functions.
Elementor version used for testing: 3.22 (free version).
