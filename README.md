# tsvlint

Experimental. Catch broken rows in tab-separated exports before they reach a database: wrong column count, empty required cells, numbers that are not numbers.

Status: experimental, written as a small learning project. The API may change; pin a version if you use it.

## Install

```
composer require gomyx/tsvlint
```

Requires PHP 8.1 or newer. No other dependencies.

## Usage

```php
use TsvLint\Linter;

$errors = (new Linter(['id' => ['type' => 'int', 'required' => true]]))->lintString(file_get_contents('export.tsv'));
```

## Tests

```
composer test
```

The test script exits non-zero on failure, so it can run in CI as is.

## License

MIT
