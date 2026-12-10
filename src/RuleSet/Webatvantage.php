<?php

namespace Webatvantage\PhpCsFixer\Config\RuleSet;

use PhpCsFixer\Fixer\LanguageConstruct\SingleSpaceAroundConstructFixer;
use Webatvantage\PhpCsFixer\Config\Fixer\ChainedCallArgumentIndentationFixer;
use Webatvantage\PhpCsFixer\Config\Fixer\PropertyHookBracesFixer;
use Webatvantage\PhpCsFixer\Config\RuleSet;

final class Webatvantage
{
	/**
	 * @param int $targetPhpVersion Target PHP version in PHP_VERSION_ID format. Defaults to the runtime version; gates PHP 8.0+ style (e.g. trailing commas in parameter lists).
	 */
	public static function make(int $targetPhpVersion = \PHP_VERSION_ID): RuleSet
	{
		$trailingCommaElements = [
			'arguments',
			'array_destructuring',
			'arrays',
			'match',
		];

		// Trailing commas in parameter lists are PHP 8.0 syntax and fatal on 7.4, so only
		// enforce them once the project's floor is PHP 8.0 or newer.
		if ($targetPhpVersion >= 80000)
		{
			$trailingCommaElements[] = 'parameters';
		}

		return RuleSet::make(
			'webatvantage',
			[
				'@PSR12' => true, // PSR 12 Rule set
				'array_syntax' => ['syntax' => 'short'], // PHP arrays should be declared using the configured syntax
				'ordered_imports' => ['sort_algorithm' => 'alpha'], // Ordering use statements.
				'no_unused_imports' => true, // Unused use statements must be removed.
				'not_operator_with_successor_space' => false, // Disable: Logical NOT operators (!) should have one trailing whitespace.
				'trailing_comma_in_multiline' => [ // Argument lists, array destructuring lists, multi-line arrays and match arms must have a trailing comma.
					'elements' => $trailingCommaElements,
				],
				'phpdoc_scalar' => true, // Scalar types should always be written in the same form. int not integer, bool not boolean, float not real or double.
				'unary_operator_spaces' => true, // Unary operators should be placed adjacent to their operands.
				'binary_operator_spaces' => true, // Binary operators should be surrounded by space as configured.
				'control_structure_continuation_position' => [ // Control structure continuation keyword must be on the configured line.
					'position' => 'next_line',
				],
				'braces_position' => [ // Braces must be placed as configured.
					'functions_opening_brace' => 'next_line_unless_newline_at_signature_end', // The position of the opening brace of functions‘ body.
					'control_structures_opening_brace' => 'next_line_unless_newline_at_signature_end', // The position of the opening brace of control structures‘ body.
				],
				'blank_line_before_statement' => [ // An empty line feed must precede any configured statement.
					'statements' => ['break', 'continue', 'declare', 'return', 'throw', 'try', 'if'],
				],
				'phpdoc_single_line_var_spacing' => true, // Single line @var PHPDoc should have proper spacing.
				'phpdoc_var_without_name' => true, // @var and @type annotations of classy properties should not contain the name.
				'general_phpdoc_annotation_remove' => [ // Removes configured annotations from PHPDoc.
					'annotations' => ['version', 'author', 'package', 'subpackage'],
				],
				'phpdoc_param_order' => true, // Orders all @param annotations in DocBlocks according to method signature.
				'phpdoc_trim_consecutive_blank_line_separation' => true, // Removes extra blank lines after summary and after description in PHPDoc.
				'phpdoc_separation' => [ // Annotations in PHPDoc should be grouped together so that annotations of the same type immediately follow each other. Annotations of a different type are separated by a single blank line.
					'groups' => [
						['param'],
						['return'],
						['throws'],
					],
				],
				'class_attributes_separation' => [ // Class, trait and interface elements must be separated with one or none blank line.
					'elements' => [
						'method' => 'one',
					],
				],
				'method_argument_space' => [ // In method arguments and method call, there MUST NOT be a space before each comma, and there MUST be one space after each comma. Argument lists MAY be split across multiple lines, where each subsequent line is indented once. When doing so, the first item in the list MUST be on the next line, and there MUST be only one argument per line.
					'on_multiline' => 'ensure_fully_multiline', // Defines how to handle function arguments lists that contain newlines.
					'keep_multiple_spaces_after_comma' => true, // Whether keep multiple spaces after comma.
				],
				'single_trait_insert_per_statement' => true, // Each trait use must be done as a single statement.
				'concat_space' => [ // Concatenation should be spaced according to configuration.
					'spacing' => 'one',
				],
				'array_indentation' => true, // Each element of an array must be indented exactly once. Required by Webatvantage/chained_call_argument_indentation, which has nothing to re-indent arrays against otherwise.
				'method_chaining_indentation' => true, // Method chaining MUST be properly indented. Method chaining with different levels of indentation is not supported.
				'no_extra_blank_lines' => true, // Removes extra blank lines and/or blank lines following configuration.
				'multiline_promoted_properties' => [ // Promoted properties must be on separate lines.
					'minimum_number_of_parameters' => 3, // Minimum number of parameters in the constructor to fix.
				],
				'no_trailing_comma_in_singleline' => true, // Single-line arguments, parameters, arrays and destructuring must not have a trailing comma.
				'single_line_empty_body' => true, // The empty body of class, interface, trait, enum or function must be abbreviated as {} and placed on the same line as the previous symbol, separated by a single space.
				'type_declaration_spaces' => [ // Ensure a single space between a variable and its type declaration in function arguments and properties.
					'elements' => [
						'constant',
						'function',
						'property',
					],
				],
				'explicit_string_variable' => true, // Explicitly declare string variables.
				'simple_to_complex_string_variable' => true, // Use simple string variables when possible.
				'single_space_around_construct' => [ // Ensures a single space after language constructs, so a named argument reads `handler: $handler`.
					'constructs_followed_by_a_single_space' => self::defaultConstructsWithoutClone(),
				],

				'Webatvantage/property_hook_braces' => true, // Keep PHP 8.4 property hook braces on the signature line — works around braces_position mangling them (PHP-CS-Fixer #9657).
				'Webatvantage/chained_call_argument_indentation' => true, // When a multi-line call's closing parenthesis is followed by a chained `->` line, line the parenthesis up with the chain instead of leaving it a level below as PSR-12 does, and pull it up onto a last argument that ends in a block.
			],
			[
				new PropertyHookBracesFixer(),
				new ChainedCallArgumentIndentationFixer(),
			],
		);
	}

	/**
	 * Every construct the fixer spaces by default, minus clone, whose PHP 8.5 call-style clone-with syntax it would break.
	 *
	 * @return array<string>
	 */
	private static function defaultConstructsWithoutClone(): array
	{
		$options = (new SingleSpaceAroundConstructFixer())->getConfigurationDefinition()->getOptions();

		foreach ($options as $option)
		{
			if ($option->getName() === 'constructs_followed_by_a_single_space')
			{
				return array_values(array_diff($option->getDefault(), ['clone']));
			}
		}

		return [];
	}
}
