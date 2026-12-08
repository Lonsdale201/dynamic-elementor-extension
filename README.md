# Dynamic Elementor extension

Stable tag: 2.4.6

This plugin adds dynamic tags for WordPress, WooCommerce, WooCommerce Memberships, WooCommerce Subscriptions and LearnDash. Version 2.4.6 also provides selected tags, element visibility conditions and template placement rules to CrocoBuilder.
In addition to tags, it extends JetEngine's dynamic visibility conditions and introduces several new macros. It also registers new Elementor theme conditions, mostly focused on WooCommerce product specifics, with some more general conditions included as well. As a bonus, it enhances the Elementor Finder with new quick-access features.

## Github updates

We've updated the full source codes of the plugin on github, so you can now always download the latest version directly from there, but we've also started to introduce the release system, also on github.

> [!IMPORTANT]
> Minimum PHP version: 8.0

> [!IMPORTANT]
> The Elementor integration requires Elementor 3.22.0 or later.

> [!Note]
> The plugin supports Woo membership, Subscription, JetEngine, LearnDash, Name Your Price, WooCommerce Tab manager (by SkyVerge) and Product Bundles for WooCommerce.

> [!Note]
> Most of functions, like dynamic tags work without Elementor Pro

---

> [!NOTE]
> CrocoBuilder can use dynamic tags, element visibility conditions and Theme Builder placement rules independently of Elementor and JetEngine. The corresponding WooCommerce and LearnDash rules require their respective plugins.

---

## INSTRUCTIONS

### How to use

- Install and activate the plugin as you would any other WordPress plugin.
- In **Dynamic Elements → Settings → Builder integrations**, Elementor starts enabled and CrocoBuilder starts disabled. Turn on **Enable CrocoBuilder** to register the selected tags and conditions for your installed integrations.
- Open **Dynamic Tags** to find every available tag on one screen. Search by label, integration or tag identifier. Select the tags you need and save. Both builders share these selections.
- Open an element’s **Conditions** in CrocoBuilder to select a Dynamic Elements visibility rule. For membership plans, select the plans and choose whether to include **Free Trial**. In the CrocoBuilder Theme Builder, use **Singular** for product placement rules and **Advanced** for user rules.
- In the CrocoBuilder editor, open **Insert dynamic content → Tokens → Dynamic Elements**. Choose a token, set its arguments, and insert it. For example, `{{ dee:woo_extras_product_height(convert_from="cm", convert_to="mm") }}` converts the height of the product in the current context. Image tags return an attachment ID and URL for native image bindings. Customer-specific tags use the signed-in customer.
- Choose a tag marked **(HTML)** in a rich-text field to keep links, lists, tables or price formatting. CrocoBuilder offers these variants to authors with the `unfiltered_html` capability. The HTML cart totals support cart-event refresh. The regular variants return values at render time. The Post Content token reads the selected post’s stored content without running its shortcodes.
- After activation open the **Dynamic Elements** menu in the WordPress admin. Here you can enable the dynamic tags you actually want to use. If a related integration (e.g. WooCommerce or LearnDash) is not active, the specific tag group simply will not appear.
- All widgets are enabled by default. In **Dynamic Elements → Widgets**, you can turn individual widgets off or on. Disabled widgets are hidden in the editor and on pages that use them. Re-enabling a widget restores its saved content. The cart and membership widgets also require their respective WooCommerce plugins.
- JetEngine Dynamic Visibility handlers and macros are enabled automatically.

---

## Tutorials, How to & help

Full help and descriptions can be found here: https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/

---

#### Widgets

- Dynamic Checkbox
- Dynamic Bulk Add to cart
- Dynamic Calculation
- Dynamic Opening Hours
- Dynamic Add To Calendar
- Dynamic Text Edtior

WooCommerce / Membership specific

- Membership Plan Card

---

### Global dynamic tags

_You can use anywhere on your site_

- Dynamic Calculation
- Dynamic Author URL (use in user listing)
- Post content (post listing, post loop, single post templates)

### Woo Product specific dynamic tags

_You can use with Loop / Listing, or single product templates_

- Advanced Sale Badge
- Advanced Product Category _(dont use product single template or loop!)_
- Advanced Stock
- Advanced Price
- Featured Badge
- Product Attributes
- Product Gallery Image
- Product Dimension
- Purchased Badge
- Product Height
- Product Shipping Class
- Product Tabs (Default / WooCommerce Tab Manager plugin (By SkyVerge))
- Product Weight
- Product Width
- Sale Time
- Special Badge
- Stock Quantity
- Stock Quantity Extra
- Next Product
- Next Product Image
- Previous Product
- Previous Product Image
- Variable price
- ACF Taxonomy Meta

### Woo Cart specific dynamic tags

_You can use it anywhere in your site_

- Cart Values _(AJAX refresh)_
- Cart Tax Values _(AJAX refresh)_
- Free Shipping Amount _(Advanced Mode with macros & AJAX refresh)_

### Woo Customer specific Dynamic tags

_You can use it anywhere in your site_

- Completed Order
- Customer Details (include shipping and billing selectable user meta)
- Total Spent
- Last order (include selectable data)
- My Account menu links
- Purchased Products
- User Role
- Customer logout (link)

### Woo Order specific Dynamic tags

_You can use with JetEngine Listing, + WC Order HPOS Query (Jetengine query builder)_

- Order ID
- Order Date
- Order Status
- Order Link
- Total Price
- Order Items Count
- Ordered Items
- Order Customer
- Order Payment Method

### Woo membership

_You can use it anywhere in your site_

- Active Membership
- Active Membership Data
- Membership Plan count
- Current Membership Data
- Restricted Products View (beta)
- Membership Myaccount link

### Woo Subscriptions

_You can use it anywhere in your site_

- Active Subscription
- Active Subscription Data
- Subscriptions myaccount link

### LearnDash (Course)

_You can use with Loop / Listing, or single post/course templates_

- Access Expires
- Awarded on Completion
- Course Access Type
- Certificates Link
- Course Materials
- Course Prerequisites List
- Course Price
- Progress Percentage
- Course Resume URL
- Course Resume Text
- Course Start Date
- Course Status
- Students Number
- Last Activity
- Lessons Number
- Quiz Numbers
- Required Points for Access
- Student Limit
- Topics Numbers
- Course Content
- Course Part of Groups

### LearnDash Global

_You can use it anywhere in your site_

- User Achieved Certificates Count
- User Enrolled Courses Count
- User Completed Courses Count
- User Course Points
- User Groups Count

---

### JetEngine Additions

#### Dynamic Visibility

**WooCommerce specific**

- Product tab empty
- Purchased Products _(new)_

_You can use it anywhere in your site_

- Access Memberships (Woo Membership) checks active memberships. Turn on **Include Free Trial memberships** to count a membership during its subscription trial as well.
- Current Membership Expired (Woo Membership) (only for JetEngine listing)
- Has Active Subscriptions With Selected Statuses (Woo Subscriptions)
- Has Selected Subscription Active (Woo Subscriptions) _(new)_
- User Membership Access Can View (Woo Membership)
- User Reviewed Product
- User Registration Time Elapsed

**LeanrDash specific**

- Course Access Type
- Course Certificates Available (not for user)
- Course Not Enrolled
- Course Enrolled
- Not Have Enough Points
- Course Reached Student Limit
- Course Completed
- Course Not started
- Course Part of Any Group
- Course part of group (selectable)
- Lessons Completed
- Quizes completed

**Memberpress specific**

- Access memberships

**WordPress specific**

- Check URL PATH
- Is Front Page
- Current User Role

---

### Callbacks (for dynamic field widget)

- Convert Units

---

### Macros

- Current User Role

- WC Current User Purchased Products
- WC Membership Access Posts
- WC Membership Access All Posts
- WC Membership Discounted Products
- WC Membership Access All Products
- WC Current User Active Memberships

- WC Loop Products (Use Wc Product Query -> useful to build a complete archive query)

**LearnDash specific**

- LD Course Access Type Query
- LD Course Prerequisites Query
- LD User Courses
- User groups (Will return all groups, that associated to the current user)

---

### Query Builder

Query Type:

- WC Order HPOS Query _(Include/Exclude Products, Categories & Brands; Payment & Shipping Methods filters; macro support for all include/exclude fields)_

### Lisitng Grid widget

- Skeleton loader (loadmore, infinite scorll, jetsmartfilter filters)

### Elementor Finder

_Press CMD + E or CTRL + E to open Finder_

Type WooCommerce, and you will see a new WooCommerce management category with new actions like create new product, category, shipping zone, class etc. Also type Shipping, or Payment, and you will see all your available shipping and payment methods with status, and instance id

JetEngine & LearnDash specific finder elements:

For jetEngine

- New Query
- New CPT
- New Taxonomy
- New Meta Boxes
- Shortcode generator
- Macro generator

For LearnDash

- New course
- New Lesson
- New Topics
- New quiz
- New group
- Submitted Essays

---

### Wp Toolbar product info

This is a small addition that can be useful for development and testing. You can get more important information about a product without having to enter the editor or admin (obviously you have to be logged in to the toolbar)

### Wp Toolbar Learndash info

This feature is enabled by default, but you can customize which elements appear in the WP top bar for LearnDash. The top bar items only show up when you’re viewing course content on the frontend. You can choose to display lessons, topics, and quizzes — each link takes you directly to the related editor page for quick access.

---

### Elementor Theme Conditions

**For product type template**

- Is Product Out Of Stock
- Is Product Virtual
- Is Product Downloadable
- Is Product External
- Is Product Featured
- Is Name Your Price (only if you are using name Your price plugin)
- Is Product On Sale
- Is Product Individually Sold
- Is Purchased By User
- Is Product Subscription (Only if you are using the Woo Subscriptions official plugin)
- Is product Bundle (Product Bundles for WooCommerce plugin)
- Is Product Variable

**Other Theme Conditions**

- Current User Not Have Active Subscriptions
- User Logged In
- User Logged Out
- By User role types

### ROADMAP

- [x] v2.0.0 version will migrate the previously created plugin functions: _Elementor Extra Theme Conditions_
- [x] v2.1.0 will add many new Woo Membership and subscriptions dynamic tags and settings page
- [x] v2.2.0 Merge to exiting Leanrdash Extension
- [x] v2.3.0 Removed the WooCommerce dependency
- [x] v2.4.0 New Widgets

## WP-CLI (for developers)

The plugin registers a `wp dynamic-ext` command namespace, available only when WP-CLI is running (no effect on normal web requests). Handy for staging↔production parity, provisioning many sites, CI, and support diagnostics.

| Command | Description |
| --- | --- |
| `wp dynamic-ext widgets list [--enabled] [--available]` | Show the seven widget IDs, their saved switches and dependency availability. All start enabled. |
| `wp dynamic-ext widgets enable` / `disable` | Toggle one or more widget IDs, or use `--all`. Supports `--dry-run`. Saved Elementor documents keep their widget settings. |
| `wp dynamic-ext builders list [--enabled] [--available]` | Show the Elementor tag switch and the CrocoBuilder integration switch. |
| `wp dynamic-ext builders enable` / `disable` | Toggle one or more builder IDs, or use `--all`. Supports `--dry-run`. Widget switches and shared tag selections are independent. |
| `wp dynamic-ext settings list [--group=<group>]` | Discover all admin field keys with their labels, types, defaults and current values, including fields for inactive integrations. All three new list commands support table, CSV, JSON, YAML and count. |
| `wp dynamic-ext settings get <key>` | Print text as stored or a switch as `true` / `false`. |
| `wp dynamic-ext settings set <key> <value>` | Save one field using the same rules as the admin. Toggle values accept `yes/no`, `true/false` and `1/0`. Supports `--dry-run`. |
| `wp dynamic-ext settings reset <key>` | Restore one field to its default. Supports `--dry-run`. |
| `wp dynamic-ext status` | Show loaded integrations, builder switches, tag and widget counts, CrocoBuilder visibility and template condition counts, and toolbar selections. Supports `--format=table\|csv\|json\|yaml`. |
| `wp dynamic-ext tags list` | List the dynamic tags in the catalog with their enabled / available state. Flags: `--enabled`, `--available`, `--group=<section>`, `--format=table\|csv\|json\|yaml\|count`. |
| `wp dynamic-ext tags enable <tag>... [--all]` | Enable one or more tags (same switches as the settings page). Supports `--dry-run`. |
| `wp dynamic-ext tags disable <tag>... [--all]` | Disable one or more tags. Supports `--dry-run`. |
| `wp dynamic-ext settings export [--file=<path>]` | Export the plugin settings as JSON (stdout or a file). |
| `wp dynamic-ext settings import <file> [--yes] [--dry-run]` | Import a full export or apply a partial JSON object. Supplied tag and widget maps replace their respective maps. Omitted fields keep their current values, including builder and widget switches missing from older files. |

Tag identifiers are the values shown in the `tag` column of `wp dynamic-ext tags list` (e.g. `woo_extras_product_attributes`). For compatibility, this command also includes the eight existing toolbar switches. The status command counts those separately and reports effective tags per builder, CrocoBuilder HTML variants and effective widgets. Commands run with the shell operator's access to the selected WordPress site.

```bash
wp dynamic-ext status
wp dynamic-ext tags list --enabled --format=table
wp dynamic-ext tags enable global_tags_global_post_content woo_extras_advanced-price
wp dynamic-ext widgets disable dynamic-checkbox
wp dynamic-ext builders enable crocobuilder
wp dynamic-ext settings set orders_before_table '<p>Orders for your account</p>'
wp dynamic-ext settings reset enable_crocobuilder --dry-run
wp dynamic-ext settings export --file=dynamic-ext.json
```

---

## CHANGELOG

### 2.4.6 _2026-12-08_

**Admin and settings**

- All available dynamic tags now share one searchable tab, grouped by integration. Builder switches, toolbar options and My Account content are under **Settings**. The admin uses the available WordPress content width, including on 4K displays.

- The Dynamic Elements admin now uses native WordPress React controls. Changes are saved per field, including when some integrations are inactive. The Resources tab groups documentation and related projects.
- Each of the seven Elementor widgets can be switched on or off. All start enabled, including on upgrade. Re-enabling a widget restores its saved content. Fixed duplicate widget registration during initialization.

**Builders and JetEngine**

- **Enable CrocoBuilder** adds the plugin’s 24 JetEngine visibility conditions and 16 Elementor theme predicates to element visibility. The 16 theme predicates are also available as CrocoBuilder template placement rules. Optional integrations appear when their plugins are active. Existing JetEngine and Elementor condition IDs and saved rules are preserved.
- The JetEngine purchased-product and active-subscription product selectors now also work with Elementor Free. Elementor Pro keeps its searchable product control.
- The product tab visibility condition in JetEngine and CrocoBuilder now checks the WooCommerce Tab Manager layout for the current product, including inherited tabs and category restrictions.

- Dynamic tags have independent **Enable Elementor** (on by default) and **Enable CrocoBuilder** (off by default) switches. Both use the existing tag selections. CrocoBuilder supports native image values and optional formatted HTML for links, lists, prices and live cart totals.
- The existing JetEngine **Access Memberships** visibility condition can include **Free Trial** memberships. Existing rules keep their active-only setting until the new switch is enabled.
- Fixed blank **Convert units** output in JetEngine Dynamic Fields. Existing listings keep the same callback ID. Conversion supports signed values, decimal MB/GB units and chaining formatted results. Custom precision accepts 0–100 decimal places.

**Developers**

- The bundled Plugin Update Checker is now version 5.7. The existing update channel accepts packages hosted on the plugin’s HTTPS update server.
- WP-CLI can list, read, change and reset individual admin fields. Dedicated widget and builder commands support bulk changes and dry runs. Status reports effective counts per builder.
- The plugin PHP namespace is now `DynamicElementorExtension`. Update custom snippets that refer directly to a plugin class, for example `DynamicElementorExtension\Modules\SettingsStore`. Elementor widget and tag IDs, CrocoBuilder tokens, WP-CLI commands and saved option keys keep their existing names.

### 2.4.5.3 _2026-06-17_

- New: **WP-CLI support** — manage the plugin from the terminal via `wp dynamic-ext` (status diagnostics, enable/disable dynamic tags, export/import settings). See the **WP-CLI (for developers)** section above.
- **WC Order HPOS Query Builder**: new Include/Exclude **Brands** filters, and a **Shipping Methods** filter in the General tab.
- Improved dynamic tag registration — migrated to Elementor's modern `elementor/dynamic_tags/register` API and `register_controls()`, away from the deprecated `register_tags` hook.

---

### 2.4.5.2 _2026-04-10_

- Cart Values and Cart Tax Values dynamic tags now refresh via AJAX on cart events (no page reload needed).
- New JetEngine Dynamic Visibility condition: Purchased Products (WooCommerce) — checks if the current user has purchased any of the selected products.
- New JetEngine Dynamic Visibility condition: Has Selected Subscription Active (Woo Subscriptions) — checks if the user has an active subscription for the selected products.
- Free Shipping Amount tag: new Advanced Mode with `{freeamount}` and `{remainingamount}` macros, and AJAX refresh support.
- WC Order HPOS Query Builder: added Include/Exclude Categories filters and macro support for all include/exclude fields.

---

### 2.4.5.1 _2025-12-11_

- Fixed the Check URL Path JetEngine Dynamic Visibility, now can handle multiple values with (,)

### 2.4.5 _2025-12-08_

- Fixed a bug that occurred when Elementor Pro was not installed, causing an infinite editor loading error.
- New widget: Dynamic text Editor

---

### 2.4.4.2 _2025-11-06_

- New Auto Apply skeleton loader for Listing Grid.
- Improved class handling and expanded widget-specific skeleton displays.
- Fixed Listing Grid ID handling so multiple grids on the same page work reliably with skeletons.
- Advanced Stock and Stock Quantity Extra dynamic tags received enhancements.

---

### V 2.4.4.1 _2025.11.05_

- Added new options for the Skeleton loader (skeleton-off-bg, skeleton-z-bg).
- Disabled the standard Lisitng grid opacity effect if skeleton systems are used with loadmore and infinitescroll
- More informations: https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/jetengine-listing-skeleton-loading

---

### V 2.4.4 _2025.11.05_

- JetEngine Listing Grid: full skeleton loading mechanism implemented with support for JetSmartFilters, pagination, load more, and infinite scroll.
- Added a new Dynamic Tag: Post Content.
- Added a new Query Filter for JetEngine Query Builder `WC Order HPOS`: include or exclude products based on their presence in an order.

---

### V 2.4.3 _2025.10.28_

- JetEngine Query Builder: new `WC Order HPOS` Query Type with payment-method filtering and improved date handling.
- Added WooCommerce order dynamic tags for JetEngine listings: Order ID (linkable), Order Date, Order Status, Order Link, Total Price, Order Items Count, Ordered Items (enhanced variation output), Order Customer, Order Payment Method.

---

### V 2.4.2.1 _2025.10.10_

- Fixed the Author archive elementor template condition issue

---

### V 2.4.2 _2025.10.09_

- Added two new LearnDash JetEngine Dynamic Visibility conditions: `Lessons Completed` and `Quizzes Completed`.
- Fixed text-domain loading to support WordPress 6.7+ locale handling changes.
- Fixed the Plugins updater issue
- Added a new global Elementor dynamic tag `Author URL`.
- Membership card widget now offers a “Linkable Card” option and uses localized WooCommerce Membership status labels.
- Introduced a new Dynamic Add to Calendar widget.
- Current User Role JetEngine macro now returns all roles assigned to the user.
- Added the Dynamic Opening Hours widget.

### V 2.4.1 _2025.07.10_

Small hotfix.
Download the plugin from github to get new updates automatically again.

---

### V 2.4.0 _2025.06.08_

- New Widgets:
  - Dynamic Checkbox (For jetengine, and acf)
  - Dynamic Bulk add to cart (jetengine relation compatibility)
  - Woo Membership Plan card
  - Dynamic Calculation

- New Dynmic tags:
  - Dynamic Calculation
  - Woo Membership - Plan count
  - Woo - Product Dimension

Improving existing tags:

- Active membership
- Product Attributes
- Product height, Lenght, Weight, Width (Converter functions)
- Product Shipping Class
- Course resume link (selectable link behavior)

FIX:
Php code escape fixes

---

### V 2.3.3.1 _2025.05.11_

- Fixed the critical issue cause a missing file

---

### V 2.3.3 _2025.05.09_

- New update server implmentation, and fallback to the old server.
- Preparing for the next major update **(2.4.0)**

---

### V 2.3.2 _2025.03.21_

- Fixed the **Course Resume** and **Course Resume Text** problems, now they work correctly even if the course has not started yet
- Improved the **Lessons Number** dynamic tag (learndash), now it can be set to take into account topics and aggregate them with lessons
- New JetEngine Macro: Current User Role
- New JetEngine Dynamic Visibility for Learndash: Course Not started
- New JetEngine Dynamic Visibility for global usage: User Registration Time Elapsed

---

### V 2.3.1 _2025.02.14_

- Fixed the Advanced price dynamic tag WC_Tax::calc_tax issue

---

### V 2.3 _2025.02.12_

- **Removed the WooCommerce dependency**

- New Dynamic tag for woocommerce: Advanced price
- New Dynamic Visibility - **Memberpress** - Access memberships
- New Elementor Theme conditions for woocommerce: **Is Product Individually Sold**
- New elementor Theme Conditions for woocommerce: **Is product Bundle** _(Product Bundles for WooCommerce plugin)_

- Improvements _Spec badge dynamic tag_ support: Woo Subs, Woo Bundle, and Sale product

- New JetEngine dynamic field callback: **Convert Units**

- Backend updates
  New badge if new functions avaliable
  New Settings design

---

### V 2.2.5 _2025.01.30_

- New jetengine Dynamic Visibility for Learndash: Course part of group
- New Learndash Wp toolbar option. You can enable it in the Plugins settings page.

---

### V 2.2.4 _2024.12.10_

New JetEngine Macros

- WC Membership Access All Posts
    <details>
    <summary>Details</summary>
    
    This macro considers all active memberships of the current user and returns the posts configured within those memberships. It is not limited by post type; all posts specified in the membership rules are returned.
    
    </details>
- WC Membership Access All Products
    <details>
    <summary>Details</summary>
    
    This macro returns all products available to the user, based on their active memberships. You can configure it to return only purchasable products, view-only products, or both types.
    
    </details>
- WC Membership Discounted Products
    <details>
    <summary>Details</summary>
    
    This macro similarly returns all products from the user's active memberships that are eligible for membership discounts. It only includes products that are actively enabled within the memberships.
    
    </details>

**improvments**

**Learndash Course Access Type Dynamic tag**

if the design was done that way, the status indicator could be confusing, because it only gives you the access mode of the course. essentially, if you turn on the custom format option, you have the option to display a different message if someone already has access to the course, for example: "you have already purchased" or "you already have access". So this label can be used in both ways.

**Better LoadtextDomain**

---

### V 2.2.3 _2024.11.14._

- Fixed php 8.3 compatibility issue

---

### V 2.2.2 _2024.11.02._

**New Plugin Support: WooCommerce Tab Manager (By Skyverge)**

New Dynamic Tags, JetEngine Macros, JetEngine Dynamic Visibility, and improvements

**LearDash related:**
New Dynamic tag

- User Groups Count
- Course Part of Groups

**Course Content dynamic tag new improvments:**

New Trim function, output format option

**WooCommerce related:**
New Dynamic tag

- Product Tabs (Support defaults, and the WooCommerce Tab Manager plugin (By: SkyVerge))

**JetEngine related:**
New Dynamic Visibility

- Check URL PATH
- Is Front Page

**JetEngine & LearnDash related:**
New Dynamic Visibility

- Course Part of Any Group

New Macro

- User groups

**Improvments**

Renamed some Elements

| Old Names                         |          New Names           |                Plugin / Type |
| --------------------------------- | :--------------------------: | ---------------------------: |
| User Completed Current Course     |       Course Completed       | JetEngine Dynamic Visibility |
| Current user enrolled course      |       Course Enrolled        | JetEngine Dynamic Visibility |
| User Has Not Enrolled this Course |     Course Not Enrolled      | JetEngine Dynamic Visibility |
| Reached Student Limit             | Course Reached Student Limit | JetEngine Dynamic Visibility |
| Awarded Points                    |    Awarded on Completion     |     Elementor / Dynamic Tags |
| Required Points                   |  Required Points for Access  |     Elementor / Dynamic Tags |

**Fixed**

- Fixed the Wikipedia links, and added new for each sections in the settings page.
- Fixed the Learndash Global section

---

### V 2.2.1 _2024.11.01._

New Learndash dynamic tag

Course Content - This dynamic tag retrive a raw course content, without other course informations

---

### V 2.2.0 _2024.10.28._

#### Major UPDATE!

We merged a previous plugin **(Dynamic Learndash for Elementor),** so now this plugin provides dynamic tags and other add-ons related to Learndash

New Dynamic tags for WooCommerce

- Variable price

**Brand new Dynamic tags for Learndash:**

- Access Expires
- Awarded Points
- Course Access Type
- Certificates Link
- Course Materials
- Course Prerequisites List
- Course Price
- Progress Percentage
- Course Resume URL
- Course Resume Text
- Course Start Date
- Course Status
- Students Number
- Last Activity
- Lessons Number
- Quiz Numbers
- Required Points
- Student Limit
- Topics Numbers

- User Achieved Certificates Count
- User Enrolled Courses Count
- User Completed Courses Count
- User Course Points

**New Learndash specific JetEngine Macros:** (useful for the Query Builder)

- LD Course Access Type Query
- LD Course Prerequisites Query
- LD User Courses

**New WooCommerce specific JetEngine Macros:**

- WC Loop Products (Use Wc Product Query -> useful to build a complete archive query)

**New Learndash specific JetEngine Dynamic Visibility conditions:**

- Course Access Type
- Course Certificates Available (not for user)
- User Has Not Enrolled this Course
- Current user enrolled course
- Not Have Enough Points
- Reached Student Limit
- User Completed Current Course

**New WooCOmmerce Theme Conditions with Name Your price plugin**

- Is Name Your Price

New JetEngine & LearnDash specific finder elements:

For jetEngine

- New Query
- New CPT
- New Taxonomy
- New Meta Boxes
- Shortcode generator
- Macro generator

For LearnDash

- New course
- New Lesson
- New Topics
- New quiz
- New group
- Submitted Essays

**Improvments**

Lots of code refactored

-- Product attributes dynamic tag
Removed the ":" colon, and added two new function:
_ Now you can add your own separator after the label (when using Label/value output) default set to : for the backward compatibility
_ New linkable switcher added

-- Advanced Product Category dynamic tag

- New option: Hide the default uncategorized category from the list
- New Back to shop text option added

**FIXES**

Fixed the ACF Taxonomy Meta dynamic tag issue if acf no exist

**Other**

- New Required Elementor version: 3.17.0 to -> 3.22.0
- New Required Woo version: 7.0.0 to -> 9.0.0
- No longer Support php 7.4. Only up to 8.0+
- New wp 6.0+ textdomain loading method
- Plugin settings page renamed from **Dynamic Extension** to **Dynamic Elements**
- Changed the manage_cap to Admin role checker (upon request) for the Settings page

---

### V 2.1.2 _2024.04.30._

- Improved the Advanced product Category dynamic tag now supporting multi level display
- Added new product status option in the wp toolbar (I.e. post status) display.

---

### V 2.1.1 _2024.04.26._

- New features: In the settings, now you can insert html, text or shortcode and append to the woo myaccount dashboard (before, or after), and Orders (before or after)
- Added new dynamic tag: Customer logout (link)
- Imporved: Added a New items count option in the Last order dynamic tag

---

### V 2.1.0 _2024.04.16._

**New features**

- Complete new Settings page to enable disable dynamic tags & others
- Added one new theme conditions: Current User Not Have Active Subscriptions
- Added new jetengine macros: WC Current User Active Memberships

**Improved exiting Dynamic visibility:** prev name: Current user any active subscriptions | New name: Has Active Subscriptions With Selected Statuses (Woo subs with selectable status)

**New Dynamic Visibility:** Current Membership Expired (Use with jetengine listing + Query builder)

**Extend Elementor finder:**
Added WooCommerce management direct actions: Create new - Products, categories, tags, attributes, coupon, shipping zone, shipping class, order

- Shipping method list and link (with marking of active / inactive status, and id)
- Payment methods (with marking of active / inactive status and id)

**New Dynamic tags:** Current user role, Next product, Prev product, Next product image, prev product image, Active Membership data (selectable Plans), Current membership datas, Current subscriptions data, Restricted Products View

**Improved**
Added WooCommerce, and Elementor Dependency
Added settings link, and documentation link in the plugin meta.

Bugfix:
Fixed the Missing elementor plugin issue

---

### V 2.0.1 _2024.03.31._

- Added total of 12 Elementor Theme conditions were included:
- User roles, user status (logged in, logged out), Product is on sale, Product is out of stock, product is featured, product is variable, product is external, Product is virtual, product is downloadable, product is subscription, Product is purchased by current user.
- New Dynamic Tags: **My Account menu links** (works with the link types like button etc) - work with the custom my account endpoints too (if added via the wc api), **Membership Myaccount link** (need Woo Membership), **Subscriptons myaccount link** (Need Woo Subscriptions plugin), **Advanced Product Category**
- New JetEngine Macros (you can use it with the query builder etc): **WC Current User Purchased Products**, **WC Membership Access Posts**

- Improved **Advanced Sale Badge Dynamic tag**: Now can handle if the product is discounted via Woo membership, and can handle if the product is variable
- Improved **Special badge Dynamic tag** added new External option
- Plugin folder better structure
- Bug fixed: Stock Quantity Extra dynamic tag - If the product is external no longer return the In Stock text value.
- Bug fixed: Advanced Sale Badge fixed the issue cause if the product is variable.

---

### V 1.04 _2024.03.23_

- New Dynamic tags: Product Shipping Class
- New JE Dynamic Visibility condition: User Reviewed Product

---

### V 1.03 - _2024.03.21_

- New Dynamic tags: Purchased Products (can output the titles, linkable titles, or the ids -> ideal for shortcodes
- New Dynamic tags: Purchased Badge

---

### V 1.02 - _2024.03.21_

- Added missing index
- New Dynamic Tag: Product lenght

---

### V 1.01 - _2024.03.20_

- NEW Dynamic Visibility (User Membership Access Can View), New Dynamic tag (Active Subscription)

---

### V 1.0 - _2024.03.20_

- Release the kraken
