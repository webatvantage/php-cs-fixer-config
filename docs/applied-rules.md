# Applied rules

Every rule `Config::default()` applies, as defined in
[`src/RuleSet/Webatvantage.php`](../src/RuleSet/Webatvantage.php). That file is the source of
truth; this page explains it. For the two fixers written for this package, and the rules that
are configured differently from php-cs-fixer's defaults on purpose, see
[Custom rules and fixers](custom-rules-and-fixers.md).

## Config settings

`Config::default()` sets these on the `PhpCsFixer\Config` it returns:

| Setting | Value |
|---|---|
| Indentation | tabs |
| Line endings | `\n` (LF) |
| Risky rules | allowed |
| Cache | enabled |
| Parallel runner | auto-detected from the machine |

## Base rule set

| Rule | What it does |
|---|---|
| `@PSR12` | The PSR-12 rule set. Every rule below adds to or overrides it. |

## Syntax

| Rule | Configuration | What it does |
|---|---|---|
| `array_syntax` | `syntax: short` | Arrays use `[]`, not `array()`. |
| `trailing_comma_in_multiline` | `elements: arguments, array_destructuring, arrays, match` + `parameters` on PHP 8.0+ | Multi-line lists end with a trailing comma. See [the PHP version gate](custom-rules-and-fixers.md#trailing-commas-in-parameter-lists). |
| `no_trailing_comma_in_singleline` | – | Single-line arguments, parameters, arrays and destructuring have no trailing comma. |
| `explicit_string_variable` | – | Variables in double-quoted strings are wrapped in braces: `"Hello {$name}"`. |
| `simple_to_complex_string_variable` | – | `"${name}"` becomes `"{$name}"`. |

## Imports

| Rule | Configuration | What it does |
|---|---|---|
| `ordered_imports` | `sort_algorithm: alpha` | `use` statements are sorted alphabetically. |
| `no_unused_imports` | – | Unused `use` statements are removed. |

## Operators and spacing

| Rule | Configuration | What it does |
|---|---|---|
| `not_operator_with_successor_space` | disabled | No space after `!`: `!$valid`, not `! $valid`. |
| `unary_operator_spaces` | – | Unary operators sit against their operand. |
| `binary_operator_spaces` | – | Binary operators have one space on each side. |
| `concat_space` | `spacing: one` | `.` has one space on each side: `$a . $b`. |
| `type_declaration_spaces` | `elements: constant, function, property` | One space between a type and the variable or constant it declares. |
| `single_space_around_construct` | every default construct except `clone` | One space after language constructs, so a named argument reads `handler: $handler`. See [why `clone` is left out](custom-rules-and-fixers.md#clone-is-left-out-of-single_space_around_construct). |

## Braces and control structures

| Rule | Configuration | What it does |
|---|---|---|
| `braces_position` | functions and control structures: `next_line_unless_newline_at_signature_end` | The opening brace of a function or control structure goes on the next line, unless the signature already ends with a line break. |
| `control_structure_continuation_position` | `position: next_line` | `else`, `elseif`, `catch` and `finally` start on a new line after `}`. |
| `single_line_empty_body` | – | An empty class or function body is written `{}` on the signature line. |

## Blank lines

| Rule | Configuration | What it does |
|---|---|---|
| `blank_line_before_statement` | `statements: break, continue, declare, return, throw, try, if` | A blank line precedes these statements. |
| `class_attributes_separation` | `elements: method: one` | Methods are separated by exactly one blank line. |
| `no_extra_blank_lines` | – | Consecutive blank lines are collapsed. |

## Method calls and arguments

| Rule | Configuration | What it does |
|---|---|---|
| `method_argument_space` | `on_multiline: ensure_fully_multiline`, `keep_multiple_spaces_after_comma: true` | No space before a comma, one after. An argument list that spans several lines has every argument, including the first, on its own line. |
| `method_chaining_indentation` | – | Every `->` line of a chain is indented one level past the line the chain starts on. |
| `array_indentation` | – | Each array element is indented exactly one level. The custom chained call fixer relies on this. |

For example, an arrow function whose body is a chain:

```php
return $this->withTimeout(fn () => $this
	->validate($order)
	->reserveStock($order)
	->send($order),
);
```

becomes:

```php
return $this->withTimeout(
	fn () => $this
		->validate($order)
		->reserveStock($order)
		->send($order),
);
```

## Classes

| Rule | Configuration | What it does |
|---|---|---|
| `single_trait_insert_per_statement` | – | One trait per `use` statement inside a class. |
| `multiline_promoted_properties` | `minimum_number_of_parameters: 3` | A constructor with three or more promoted properties has one per line. |

## PHPDoc

| Rule | Configuration | What it does |
|---|---|---|
| `phpdoc_scalar` | – | `int`, `bool`, `float`, not `integer`, `boolean`, `real` or `double`. |
| `phpdoc_single_line_var_spacing` | – | Single-line `@var` docblocks are spaced consistently. |
| `phpdoc_var_without_name` | – | `@var` on a property does not repeat the property's name. |
| `general_phpdoc_annotation_remove` | `annotations: version, author, package, subpackage` | These annotations are removed. |
| `phpdoc_param_order` | – | `@param` tags follow the order of the signature. |
| `phpdoc_trim_consecutive_blank_line_separation` | – | Extra blank lines after the summary and description are removed. |
| `phpdoc_separation` | `groups: [param], [return], [throws]` | Tags of the same kind are grouped, and groups are separated by one blank line. |

## Custom fixers

| Rule | What it does |
|---|---|
| `Webatvantage/property_hook_braces` | Keeps PHP 8.4 property hook braces on the property's line. |
| `Webatvantage/chained_call_argument_indentation` | Lines up a call's closing parenthesis with the chain that follows it. |

Both are described in [Custom rules and fixers](custom-rules-and-fixers.md).
