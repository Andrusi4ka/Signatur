<img src="docs/icon.svg" width="96" alt="" align="right">

# Signatures

A WordPress plugin for email signatures: build a template in a visual editor, show it on a page, let visitors fill in their details and copy the finished signature into Gmail or Outlook.

![On a page: a signature with the visitor's details filled in, and the Copy signature button](docs/screenshot-site.png)

- **Visual grid:** columns and rows, merged cells, column widths, row padding, borders and background.
- **Elements:** text and images (with a link), social icons (Facebook, Instagram, LinkedIn, Telegram or your own) and fields to fill in: text, email, phone, photo. Required fields are checked before copying.
- **Copy signature button** with its own look. The copied signature is a plain table with inline styles, made to paste into Gmail and Outlook.
- **Preview** beside the editor, unsaved changes included, with a Developer mode that shows sizes and spacing.
- **Shortcode or WPBakery element.** Languages: English and Norwegian (Bokmål).

![The editor: the grid on the left, the preview on the right](docs/screenshot-editor.png)

## Install

Download `signatur.zip` from the [latest release](https://github.com/Andrusi4ka/Signatur/releases/latest) and upload it under **Plugins > Add New > Upload Plugin**. Newer releases then show up under **Plugins** like any other update. Requires WordPress 6.0+ and PHP 7.4+.

## Use

1. **Signatures > Add signature**: build the signature and save it. *Instructions for admins* above the editor explains each step.
2. Put its shortcode, `[signatur id="123"]`, on a page, or add the **Signatures** element in WPBakery. `[signatur id="123" copy="no"]` shows it without the button.

![All signatures, each with its shortcode](docs/screenshot-list.png)

**Signatures > Settings** (administrators): what each role may do with the signatures. Administrators may always do all of it.

![Settings: what each role may do](docs/screenshot-roles.png)

Deleting the plugin removes the signatures, the settings and the images uploaded for them (`uploads/signatur/`).

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).

## Development

Tests, without WordPress: `php tests/run.php`. GitHub runs them on every push and before a release. Guidelines for AI assistants are in `AGENTS.md`.

To publish a version: raise `Version` and `SIGNATUR_VERSION` in `signatur.php`, `Stable tag` and the changelog in `readme.txt`, commit, then push a tag `vX.Y.Z`. The release workflow builds `signatur.zip` and `update.json` (`.github/update-json.php`) and publishes both. Sites read `update.json`, not GitHub's API, which allows only 60 requests an hour from one server. A git working copy is never offered updates.

Bundles [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) (MIT) and [Pickr](https://github.com/Simonwep/pickr) (MIT).
