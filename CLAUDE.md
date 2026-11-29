# mod_qlcopyright – notes for Claude

Site module: copyright line with company, `&copy;` and current year. User documentation: `README.md`,
history: `CHANGELOG.md`.

## Structure

- Joomla 6 module, namespace `Hoochicken\Module\Qlcopyright` (+ `\Site`), `services/provider.php`
  (dispatcher factory only).
- `src/Parameter/ParameterBag.php`: **the only code that reads the params.** One typed getter per param
  (`getCompany()`, `getYear()`, `getPosition1..3()`, plus `getPositions()`, `getYearFormat()`), defaults of the
  manifest, invalid values → default, constants `PART_*`, `YEAR_*`. New param → new getter
  (`PackageTest::testEveryParamHasAGetterInTheParameterBag`).
- `src/Dispatcher/Dispatcher.php`: `getLayoutData()` adds `parameters` and `parts`.
- `src/Helper/CopyrightParts.php`: builds the parts from the ParameterBag (`company`, `&copy;`, year as
  `Y`/`y`); only non-empty parts, `html` already escaped.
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
