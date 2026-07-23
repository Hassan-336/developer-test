Shopify Assignment

Theme Used
-----------
Dawn Theme (OS 2.0)

Files
-----
sections/product-guide.liquid

Metaobjects
-----------

1. Product Guide

Fields

- Title
- Guide Sections (guide_sections_list)

2. Guide Section

Fields

- Heading
- Guide Items

3. Guide Item

Fields

- Title
- Description
- Image

Product Metafield
-----------------

Namespace

custom

Key

product_guide

Type

Metaobject Reference

Relationship
------------

Product

↓

Product Guide

↓

Guide Sections

↓

Guide Items

Features
--------

- Nested Metaobject rendering
- Liquid-only implementation
- Show First Section Only setting
- Responsive layout
- Graceful handling of empty values
- Optional images
- Rich text support

Testing
-------

Tested on Dawn Theme.

Notes
-----

No JavaScript was used for filtering.

The section uses Shopify Liquid only.

AI was used as a development assistant for debugging and improving implementation while the solution was configured, tested, and integrated manually.