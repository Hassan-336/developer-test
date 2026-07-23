# Developer Test Submission

This repository contains my submission for the development assignment.

## Repository Structure



# Task 1 - WordPress

A custom WordPress theme was created from scratch with Elementor support.

## Features

- Custom Header
- Custom Footer
- Basic Page Template
- Elementor Support
- Entry point for future Elementor widgets
- Custom Elementor Widget (Feature Card)

The Feature Card widget includes:

- Title
- Description
- Image / Icon
- Button Text
- Button Link
- Background Color
- Text Alignment
- Padding Control
- Two Layouts
  - Image Above
  - Image Left
- Responsive Mobile Layout

---

# Task 2 - Shopify

A custom Shopify Product Guide section was developed using Nested Metaobjects.

Hierarchy:

Product

↓

Product Guide

↓

Guide Sections

↓

Guide Items

Features:

- Product metafield support
- Nested Metaobject rendering
- Liquid loops
- Graceful handling of empty values
- Show First Section Only setting
- Fully implemented without JavaScript

---

# Setup

## WordPress

1. Copy the theme into:

```
wp-content/themes/
```

2. Activate the theme.

3. Install and activate Elementor.

---

## Shopify

1. Copy the Product Guide section into

```
sections/product-guide.liquid
```

2. Create the required Metaobjects.

3. Create the Product Metafield.

4. Assign Product Guide to a Product.

5. Add the section to the Product template.

---

# Screenshots

Please refer to the attached screenshots included with the submission.

---

# Note

To complete the assignment within the requested timeframe, I used AI as a development assistant for guidance, debugging, and code refinement. The implementation, testing, customization, and understanding of the solution were completed by me.