# Changelog

All notable changes to `b13/listelements` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Versions before 2.0.0 are not listed, except the migration notes for 0.2.0 below.

## [Unreleased]

## [2.0.3] — 2026-12-31

### Changed

- **Links to the extension page.** Packagist and the TYPO3 Extension Repository
  now link to the List Elements page on b13.com, the source code, and the issue
  tracker.
- Extension icon file updated; it looks the same.

### Documentation

- **README restructured.** It explains how to add the list field to a content
  element type with `overrideChildTca`, recommends record-transformation for
  rendering, and describes the backend preview separately for TYPO3 v13 and v14.
- Link to the current TYPO3 extensions page on b13.com.

## [2.0.2] — 2026-12-03

### Fixed

- **Extension icon no longer recolours other icons.** The backend renders SVG
  icons inline, so the icon's `<style>` block changed the colours of other icons
  on the page. The icon now carries its colours as attributes and looks the same.

### Documentation

- **Correct TypoScript path in the README.** The README now describes the site
  set `b13/listelements` as the default and
  `Configuration/Sets/listelements/setup.typoscript` for a plain `@import`.
  The old path `Configuration/TypoScript/setup.typoscript` no longer exists.
- README credits and links updated.

## [2.0.1] — 2026-10-14

### Changed

- **TYPO3 v14 requires 14.3 or later.** Supported are TYPO3 v13.4 LTS and v14.3.
- New extension icon.

## [2.0.0] — 2026-02-13

### Added

- **Support for TYPO3 v14.**
- README section on using the list items with the `record-transformation` data
  processor instead of the site set.

### Removed

- **[!!!] Support for TYPO3 v11 and v12.** Supported are TYPO3 v13.4 LTS and v14.
- **[!!!] Static TypoScript template and `Configuration/TypoScript/setup.typoscript`.**
  Add the site set `b13/listelements` to your site, or import
  `EXT:listelements/Configuration/Sets/listelements/setup.typoscript`.
- **[!!!] The `tt_content_drawItem` hook class `B13\Listelements\Hooks\DrawItem`.**
  The backend preview uses the `PageContentPreviewRenderingEvent` listener.

## [0.2.0]

### Renaming of database tables and fields

Database fields and tables have been renamed to comply with 
[TYPO3 best practices](https://docs.typo3.org/m/typo3/reference-coreapi/master/en-us/ExtensionArchitecture/NamingConventions/Index.html#database-table-name).

* The default database field for holding a list for content elements has been renamed to `tx_listelements_list`.
* The database table for list items has been renamed to `tx_listelements_item`.
* LLL-keys have updated identifiers according to new field names/table names.

After updating, make sure to update your project files as follows:

#### Update database

*After* adding new fields and tables to your database using the install tool/TYPO3 console, prepare a database backup 
just in case. Assuming the table `tx_listelements_item` is empty, run the following commands:

```
# remove empty new table
DROP TABLE tx_listelements_item;
# rename old listitems table
ALTER TABLE listitems RENAME TO tx_listelements_item;

# update references 
UPDATE tt_content SET tx_listelements_list = list WHERE list != '';
UPDATE tx_listelements_item SET fieldname = 'tx_listelements_list' WHERE fieldname = 'list';
UPDATE sys_file_reference SET tablenames = 'tx_listelements_item' WHERE tablenames = 'listitems';

# rename/update references due to changed fieldname "images" (instead of "image")
ALTER TABLE tx_listelements_item RENAME COLUMN image TO images;
UPDATE sys_file_reference SET fieldname = "images" WHERE fieldname="image" and tablenames = "tx_listelements_item";
```

#### Update your TCA of custom elements created

* Update all references for content elements using the old field `list` to now use `tx_listelements_list`. This also 
  applies to palettes created.
* Update custom fields added to the table `listelements` to now be added to `tx_listelements_list`.
* Update references to LLL labels taken from `EXT:listelements` (if you re-used labels in your TCA/PageTSConfig).
* Update all references to field `image` of listelements, this field has been renamed to `images` to be more precise 
  (and in line with `assets`).\
  Note that this also applies to all `showitem` configurations as well as `columnsOverrides` 
  configuration.
  
#### Update backend preview templates

The arrays for images and assets file references have been renamed 
* from `allAssets` to `processedAssets`
* from `allImage` to `processedImages`
Update your Fluid templates accordingly.

