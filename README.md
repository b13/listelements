# EXT:listelements

Adds flexible list items to any content element. The extension adds the field `tx_listelements_list` to
`tt_content`, and editors add the items as inline (IRRE) records of the table `tx_listelements_item`, right inside
the content element.

Each item can use these fields: `header`, `subheader`, `layout`, `text`, `bodytext`, `images`, `assets`, `link`,
`linklabel`, and `linkconfig`. You decide per content element type which of them editors see.

## Requirements

- TYPO3 v13.4 LTS or v14.3
- PHP as required by your TYPO3 version

## Installation

```bash
composer require b13/listelements
```

Then update the database schema to create the table `tx_listelements_item` and the field
`tt_content.tx_listelements_list`.

## Add a List to a Content Element Type

The field is not shown anywhere until you add it to a content element type. The item records have no fields of
their own either: you choose them per type with `overrideChildTca`. Always include the palette `hiddenpalette`; it
holds the hidden flag and the language fields, and without it translated items are not saved correctly.

```php
// Configuration/TCA/Overrides/tt_content.php of your site extension
$GLOBALS['TCA']['tt_content']['types']['my_teaser_list']['showitem'] .= ',tx_listelements_list';
$GLOBALS['TCA']['tt_content']['types']['my_teaser_list']['columnsOverrides']['tx_listelements_list'] = [
    'config' => [
        'overrideChildTca' => [
            'types' => [
                '0' => [
                    'showitem' => 'header,bodytext,images,--palette--;;linklabel,--palette--;;hiddenpalette',
                ],
            ],
        ],
    ],
];
```

The palettes `linklabel` (link and link label) and `linklabelconfig` (link, label, and link configuration) are
available for the link fields.

## Render the List Items

### With `record-transformation` (Recommended)

If your content element type uses the `record-transformation` data processor, TYPO3 resolves the items for you and
the site set of this extension is not needed:

```typoscript
tt_content.my_teaser_list.dataProcessing.10 = record-transformation
```

The items are available as `{record.tx_listelements_list}`, with their fields and file references as properties:

```html
<f:for each="{record.tx_listelements_list}" as="item">
    <h3>{item.header}</h3>
    <f:for each="{item.images}" as="image">
        <f:image image="{image}" />
    </f:for>
</f:for>
```

See the [RecordTransformationProcessor](https://docs.typo3.org/m/typo3/reference-typoscript/main/en-us/DataProcessing/RecordTransformationProcessor.html)
in the TypoScript reference.

### With the Site Set

For content element types that build on `lib.contentElement`, for example Fluid Styled Content, add the site set
`b13/listelements` as a dependency of your site set (or select it in the site configuration):

```yaml
dependencies:
  - b13/listelements
```

If you do not use site sets, import the TypoScript setup in your site extension instead:

```typoscript
@import 'EXT:listelements/Configuration/Sets/listelements/setup.typoscript'
```

The site set adds a data processor to `lib.contentElement`. Every content element with list items then gets the
variable `{listitems}`. Each entry holds the raw record in `data` and the processed file references in `listimages`
and `listassets`:

```html
<f:for each="{listitems}" as="item">
    <h3>{item.data.header}</h3>
    <f:for each="{item.listimages}" as="image">
        <f:image image="{image}" />
    </f:for>
</f:for>
```

## Backend Preview

The extension does not ship preview templates. It makes the items available to the Fluid template you configure
for the page module preview, and how depends on the TYPO3 version.

**TYPO3 v14:** The page module uses the Record API, so the items are available as
`{record.tx_listelements_list}`, just like with `record-transformation` in the frontend. The extension's listener
is not used ([Breaking change #92434](https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/14.0/Breaking-92434-UseRecordAPIInPageModulePreviewRendering.html)).

**TYPO3 v13:** A listener on `PageContentPreviewRenderingEvent` resolves the items into `{listitems}`. Each item is
the raw record, with its file references in `processedImages` and `processedAssets`.

A preview template for both versions:

```html
<!-- TYPO3 v14 -->
<ul>
    <f:for each="{record.tx_listelements_list}" as="item">
        <li>
            {item.header}
            <f:for each="{item.images}" as="image">
                <f:image image="{image}" />
            </f:for>
        </li>
    </f:for>
</ul>

<!-- TYPO3 v13 -->
<ul>
    <f:for each="{listitems}" as="item">
        <li>
            {item.header}
            <f:for each="{item.processedImages}" as="image">
                <f:image image="{image}" />
            </f:for>
        </li>
    </f:for>
</ul>
```

When you update from TYPO3 v13 to v14, move your preview templates from `{listitems}` and `processedImages` to
`{record.tx_listelements_list}` and `images`.

## Credits

List Elements was created by David Steeb and is maintained by
[b13 GmbH](https://b13.com/?utm_source=readme&utm_medium=referral&utm_campaign=listelements), Stuttgart, Germany.

[Find more TYPO3 extensions we have developed](https://b13.com/typo3-extensions?utm_source=readme&utm_medium=referral&utm_campaign=listelements)
that help us deliver value in client projects. As part of our work, we focus on
testing and best practices to ensure long-term performance, reliability, and
results in all our code.
