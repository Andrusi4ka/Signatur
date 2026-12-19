=== Signatures ===
Contributors: andrusi4ka
Tags: email signature, signature, gmail, outlook
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.12.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Build email signatures in WordPress, let visitors fill in their details and copy the signature into Gmail or Outlook.

== Description ==

Signatures adds a "Signatures" menu (for administrators, and the roles they allow under Signatures → Settings) where you build reusable email signature templates and show them anywhere with `[signatur id="123"]` or the "Signatures" WPBakery element.

* A visual grid builder: columns and rows, merged cells (colspan / rowspan), column widths, row padding, borders and background.
* Elements for a cell: text (with link), image (with link), social icon (Facebook, Instagram, LinkedIn, Telegram or your own icon) and fillable fields.
* Fillable fields (text, email, phone, photo) that visitors fill in on the page; required fields are checked before copying.
* A "Copy signature" button with its own look; the copied signature is a plain table with inline styles, made to paste into Gmail and Outlook.
* `[signatur id="123" copy="no"]` shows the signature without the button.
* Languages: English and Norwegian (Bokmål).

Reports to Relevant: once a day, and when one of Relevant's plugins is installed, updated, switched on or off or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version and the newer one WordPress offers, how many users of each role have access, and the role (never the name) of the user behind the change; also what the plugin says of itself: its description, author, requirements, latest changes and the pictures of its README. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install the zip under Plugins → Add New → Upload Plugin.
2. Activate it. Updates then come from the plugin's GitHub releases under Plugins, like any other update.

== Changelog ==

= 1.12.0 =
* Reports to Relevant: the site tells Relevant AS which version of Signatures it has and when it is installed, updated, switched on or off or deleted, so Relevant knows where an update is needed, and can update it from afar. No signatures and nothing visitors type in are sent; what is sent is listed in the plugin's description. The signatures work as before.
* Updates: the site reads one small file of the latest release instead of asking GitHub's API, which allows few requests from one server. No more "Could not determine if updates are available" (HTTP status code: 403) where many sites or plugins share a server. This update itself may still meet it once: try again an hour later.
* Deleting the plugin also removes its stored update check.

= 1.11.0 =
* The WPBakery element: "Copy message" (Show / Hide) instead of hiding the copy button; after a copy, "Copied" shows at the right of the button for a moment.
* The editor: the "Add column" button at the right of the table, centred on its height.
* The preview: no screen buttons any more, only Developer and Update (a desktop width).
* An SVG address typed in for an image or a social icon is not kept (email clients do not show SVG); the network's own icon shows instead.
* A visitor's photo: only PNG, JPG, GIF or WebP; another file is refused with a message.

= 1.10.0 =
* A preview at the right of the editor, as WP Swiper's (without the devices' frames): the signature as on the site, unsaved changes included, at Desktop (1280), Tablet (820) or Phone (390) width; it changes on Update.
* Developer mode in the preview: each cell's size, its padding (green) and the copy button's margin (orange), in px, and the signature's width.
* Help buttons: the icon centred beside the text.
* The buttons on the plugin's screens in #2271b1, whatever the admin colour scheme.

= 1.9.0 =
* Help for whoever builds a signature: an "i" beside the fields of every window with what it does, and a fuller tip on the editor's icon buttons.
* Two buttons under the editor's title: "Instructions for admins" (how to build a signature) and "Instructions for the site" (how visitors put it into Gmail / Outlook), each in a window with a Copy button.
* Languages: English and Norwegian only (Ukrainian and Russian removed). Padding and Margin keep these names in Norwegian.

= 1.8.0 =
* The built-in Facebook, Instagram, LinkedIn and Telegram icons are PNG: email clients do not show SVG.
* SVG can no longer be uploaded for images and icons; one uploaded before is pointed out in its window.
* With a "Profile photo" field, the page notes that some email programs (Gmail) may not show the photo after pasting.

= 1.7.0 =
* Padding and Margin in a box as WP Banner's: a field on each side, the link in the middle sets the four sides together.
* Colours with a picker as WP Banner's: the theme's colours, black, white and greys, Default and an eyedropper.
* The "Copy signature" button as WP Banner's Button: Background (Filled, Border, Underline), Corners, preset Size, its colour and Text color. Buttons saved before keep their colours.

= 1.6.0 =
* Signatures → Settings: what each role may do with the signatures (edit, add, delete, the WPBakery element). Administrators may always do all of it.
* A "Signatures" element for WPBakery (in WoodMart's "Theme elements"): choose a signature, edit or add one in a new tab, show or hide the "Copy signature" button.
* The menu icon takes the admin menu's colours and size.
* Missing translations of "Type" and "Placeholder" added.

= 1.5.0 =
* First release on GitHub: updates from GitHub releases right in the WordPress admin ("View details", "Check for updates").
