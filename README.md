# mod_qlcopyright

Joomla module that displays a copyright line, e.g. `St. Carolushaus © 2026`: company name, copyright sign
and the current year in an order of your choice.

## Requirements

Joomla 6, PHP 8.3 or newer. Version 2.x is the last one for Joomla 4/5.

## Options

- **Company**: name shown for the part "Company".
- **Year**: current year with four (`2026`) or two (`26`) digits.
- **Position 1–3**: what is shown at which place – nothing, company, copyright sign or year.

Output:

```html
<div class="qlcopyright">
    <span class="position1 company">St. Carolushaus</span>
    <span class="position2 copy">&copy;</span>
    <span class="position3 year">2026</span>
</div>
```

## Development

```sh
composer install && vendor/bin/phpunit   # needs JOOMLA_ROOT=<a Joomla 6 root>
```

## What about a coffee ..

I love coding. My extensions are for free. Wanna say thanks? You're welcome!
<https://www.buymeacoffee.com/mareikeRiegel>
