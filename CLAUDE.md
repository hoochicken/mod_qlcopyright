# mod_qlcopyright – notes for Claude

Site module: copyright line with company, `&copy;` and current year. User documentation: `README.md`,
history: `CHANGELOG.md`.

## Structure

- Joomla 6 module, namespace `Hoochicken\Module\Qlcopyright` (+ `\Site`), `services/provider.php`
  (dispatcher factory only).
- `src/Dispatcher/Dispatcher.php`: `getLayoutData()` adds `parts`.
- `src/Helper/CopyrightParts.php`: pure logic; params `position1..3` (`company`|`copy`|`year`|empty),
  `company`, `year` (`year0000` → `Y`, `year00` → `y`, anything else → `Y`). Returns only non-empty parts,
  `html` already escaped.
- `tmpl/default.php`: `<div class="qlcopyright">` with one `<span class="position<n> <type>">` per part
  (templates style these classes – keep them).
- Param names must stay (`PackageTest::testParamNamesAreKept`).

## Tests

From `ql-extensions/`: `scripts/test.sh mod_qlcopyright` (runs composer + phpunit in a container with a
Joomla 6 site as `JOOMLA_ROOT`).

- `Helper/CopyrightPartsTest`, `Template/TemplateTest`, `Package/PackageTest` (manifest ↔ files, version =
  `_jupdate`, Joomla 6 only, update element, language keys, legacy files gone, PHP lint).

## Release

Version in `mod_qlcopyright.xml` and `_jupdate/mod_qlcopyright.xml` (skill `joomla-version`), CHANGELOG,
then `scripts/release.sh mod_qlcopyright <version>` in `ql-extensions/`.
