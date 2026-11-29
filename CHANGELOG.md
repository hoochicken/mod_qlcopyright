# Changelog

## 3.0.1 – 2026-11-29

- New `src/Parameter/ParameterBag.php`: typed getter per param (`getCompany()`, `getYear()`, `getPosition1()` …),
  defaults of the manifest, invalid values fall back to the default. No other code reads the params.

## 3.0.0 – 2026-11-29

Joomla 6 only, PHP 8.3+.

- Rewritten as a native Joomla 6 module: `services/provider.php`, namespace `Hoochicken\Module\Qlcopyright`,
  `src/Dispatcher/Dispatcher.php`, logic in `src/Helper/CopyrightParts.php`. Legacy `mod_qlcopyright.php`
  and `index.html` files removed.
- Language files without tag prefix (`mod_qlcopyright.ini`).
- Fixed: the first part got the CSS class of the *second* position (`position2` param).
- Fixed: a "year" part without year format called `date(false)` (TypeError in PHP 8); it now shows the four-digit year.
- Fixed: the company name is escaped.
- Fixed: the update server never offered updates (`<element>` must be `mod_qlcopyright`), target platform Joomla 6.
- Positions are selected from a list instead of radio buttons with the labels "J1", "J2", "J3".
- All param names are kept, existing settings stay.
- Tests (phpunit) and php-cs-fixer.

## 2.1.0 – 2026-03-13

- Joomla 6 compatibility: `JModuleHelper` → `ModuleHelper`.
