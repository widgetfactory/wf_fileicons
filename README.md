# File Icons
A Joomla plugin that adds a file type icon to links inserted with the JCE File Manager.

## Requirements
Joomla 4.x, 5.x, 6.x

## Installation
Install using the Joomla Extensions Installer

https://docs.joomla.org/Installing_an_extension

The plugin is enabled when it is first installed.

## What it does
JCE Pro 3.0.2 and later no longer inserts an icon image into file links. This plugin adds the icon with CSS instead. A link inserted with the File Manager, eg:

```html
<a class="wf_file" href="images/report.pdf"><span class="wf_file_text">Annual Report</span></a>
```

is shown with a PDF icon before the link text. The icon is selected from the file extension in the link `href`. The article content is not changed, so if the plugin is disabled or removed, the links are still shown, but without the icon.

By default every file link shows an icon. To show icons only on the links you select, set **Show Icons** to **Selected Links**.

Icons are available for these file types:

| Icon | Extensions |
| --- | --- |
| PDF | pdf |
| Word | doc, docx, docm, dot, dotx, odt, rtf, pages |
| Excel | xls, xlsx, xlsm, xlt, xltx, ods, numbers |
| CSV | csv, tsv |
| PowerPoint | ppt, pptx, pps, ppsx, pot, potx, odp, key |
| Archive | zip, rar, 7z, gz, tgz, tar, bz2, xz |
| Image | jpg, jpeg, png, gif, webp, avif, svg, bmp, tif, tiff, heic, ico |
| Audio | mp3, wav, ogg, oga, m4a, aac, flac, wma |
| Video | mp4, m4v, webm, ogv, mov, avi, wmv, mkv, mpg, mpeg |
| Text | txt, md, log, odf, epub |
| Code | html, htm, xml, json, css, js |

Other file types use a generic file icon. A link to a file with a query string or anchor, eg: `report.pdf?v=2` or `report.pdf#page=3`, uses the icon for the file type.

The plugin styles links with a `wf_file` class, and links with a `jce_file` class created with older versions of JCE.

### Plugin Options

#### Show Icons
**All File Links** shows an icon on every file link, except links with a `wf_file_noicon` class. **Selected Links** shows an icon only on links with a `wf_file_showicon` class, and on links that already have an icon image from an earlier version of JCE. In JCE Pro 3.1.0 and later, the File Manager **Icon** option adds the right class for the selected mode.

#### Load Stylesheet
**When Needed** loads the stylesheet only on pages with a file link. **Always** loads it on every page. Use **Always** if icons are missing from content that is added to the page after it is rendered.

#### Icon Colour
**File Type** uses a colour for each file type, eg: red for PDF, blue for Word. **Link Colour** uses the colour of the link text.

#### Existing Icons
Links created with JCE 2.9 or JCE Pro 3.0.0 and 3.0.1 may already have an icon image. **Keep** shows the image and does not add a second icon. **Replace** hides the image and uses the new icon, so all file links look the same.

#### Show in Editor
Show the icons in the JCE editor.

### Customising the icons
The icon size, spacing and colour can be changed with CSS variables in your template stylesheet, eg: `user.css` in Cassiopeia:

```css
:root {
    --wf-file-icon-size: 1em;       /* default 1.25em */
    --wf-file-icon-spacing: 0.5em;  /* space between the icon and the link text, default 0.35em */
    --wf-file-icon-color: #333;     /* one colour for all icons */
}
```

## Building
The icon stylesheets in `media/plg_system_wf_fileicons/css` are generated from the [Font Awesome Free 6](https://github.com/FortAwesome/Font-Awesome) SVG icons. To change the file types or colours, edit the table at the top of `build-css.js`, then run:

```sh
node build-css.js path/to/Font-Awesome-6/svgs/solid
```

## Credits
File icons are from [Font Awesome Free](https://fontawesome.com) by Fonticons, Inc., licensed under [CC BY 4.0](https://fontawesome.com/license/free).

## Bug Reports / Support / Issues
Please use the GitHub Issue tracker to report any issues found.
