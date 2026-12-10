# Web fundamentals

Introductory HTML and PHP exercises from `HTML_Laps`, preserved in `exercises/html-php/`.

- `page01A.html`–`page01C.html`: POST and GET form examples with a local `process.php` handler.
- `page01D.html`: HTML tables.
- `php02A.php`: strings, type conversion and arithmetic-error demonstrations.
- `php02B.php`: floating-point arithmetic and comparisons.
- `php02C.php`: scalar types and casting.
- `php02D.php`: loose and strict comparison tables.

## Preview and check

Requires PHP and a browser. From this repository:

```sh
sh test.sh
php -S 127.0.0.1:8000 -t exercises/html-php
```

Open http://127.0.0.1:8000/page01A.html or a PHP filename. Use a made-up ID such as `demo-user` in the first form. The local PHP handler displays the method and submitted fields as JSON. Stop the server with Ctrl-C.

The checks lint the PHP files and execute exercises B, C and D. `php02A.php` intentionally divides by zero, so modern PHP raises `DivisionByZeroError` and stops that exercise. PHP versions can differ in their string increment and comparison behavior.

`MathLibraryExample.java` lives in the companion `java-programming` collection's `exercises/math-library/`. The active form examples were adapted to use a local handler in place of the historical teaching service.

See [provenance](PROVENANCE.md) and [file mapping](PROVENANCE.json) for original source commits and hashes. No replacement license has been added.
