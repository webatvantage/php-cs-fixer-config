# Custom rules and fixers

This package adds two fixers of its own and configures a few php-cs-fixer rules in a way that
needs explaining. For the full list of rules, see [Applied rules](applied-rules.md).

## Custom fixers

Both fixers are registered by `Config::default()`. Nothing needs to be set up in your project's
`.php-cs-fixer.php`.

### `Webatvantage/chained_call_argument_indentation`

Source: [`src/Fixer/ChainedCallArgumentIndentationFixer.php`](../src/Fixer/ChainedCallArgumentIndentationFixer.php)

PSR-12 puts a multi-line call's closing parenthesis at the indentation of the statement. When a
chained `->` follows on the next line, the parenthesis is left hanging a level below the chain.
This fixer lines the closing parenthesis up with the chain and indents the arguments one level
further.

```php
// Before
return $this->query(
	$request->filters(),
	$request->sort(),
)
->paginate(25);

// After
return $this->query(
		$request->filters(),
		$request->sort(),
	)
	->paginate(25);
```

When the last argument is an array, a closure or a nested call that closes on a line of its own,
the closing parenthesis is pulled up onto it, so the call ends `])` or `})` instead of giving
the parenthesis a line of its own. The last argument's closing bracket then lines up with the
chain, for an array and a closure alike:

```php
// Before
return $this->view('invoice.show', [
	'invoice' => $invoice,
])
->withTitle($invoice->number());

// After
return $this->view('invoice.show', [
		'invoice' => $invoice,
	])
	->withTitle($invoice->number());
```

```php
// Before
$this->when($condition, function () {
	$this->addSelect('invoices.number');
})
->addSelect('invoices.total');

// After
$this->when($condition, function () {
		$this->addSelect('invoices.number');
	})
	->addSelect('invoices.total');
```

A comment between the last argument and the closing parenthesis, such as `], // note`, keeps the
parenthesis on its own line, so the comment is never removed.

The fixer runs after `method_argument_space` and `statement_indentation`, and re-indents heredoc
bodies together with their closing marker so their string value does not change. It relies on
`array_indentation`, which is enabled in the rule set, to re-indent array elements.

### `Webatvantage/property_hook_braces`

Source: [`src/Fixer/PropertyHookBracesFixer.php`](../src/Fixer/PropertyHookBracesFixer.php)

With `braces_position` set to `next_line_unless_newline_at_signature_end`, php-cs-fixer also
moves the opening brace of a PHP 8.4 property hook onto a line of its own and indents it (see
PHP-CS-Fixer discussion #9657). This fixer runs afterwards and keeps the brace on the property's
line.

```php
// braces_position alone
public string $number
	{
	get => strtoupper($this->number);
}

// With this fixer
public string $number {
	get => strtoupper($this->number);
}
```

## Rules configured on purpose

### Trailing commas in parameter lists

`trailing_comma_in_multiline` always adds a trailing comma to multi-line arguments, arrays,
array destructuring and `match` arms. In parameter lists a trailing comma is PHP 8.0 syntax and a
parse error on PHP 7.4, so `parameters` is only added when the target PHP version is 8.0 or
newer.

The target version is the argument of `Config::default()` and defaults to the PHP version the
formatter runs on. A project that supports an older PHP than the one it is formatted on should
pass its lowest version, as shown in the [README](../README.md#target-php-version).

### `clone` is left out of `single_space_around_construct`

`single_space_around_construct` is enabled with every construct it spaces by default, except
`clone`. PHP 8.5 adds a call-style `clone($object, [...])`, and the fixer would rewrite it to
`clone ($object, [...])`.

### `not_operator_with_successor_space` is disabled

`!` is written against its operand: `!$valid`.

### Multi-line argument lists and chains

`method_argument_space` uses `ensure_fully_multiline`: once an argument list spans several lines,
every argument starts on a line of its own, the first one included. `method_chaining_indentation`
then indents a chain that follows such an argument one level deeper. Together with the chained
call fixer above, this gives chains a consistent indentation whether they follow a closing
parenthesis or an argument.
