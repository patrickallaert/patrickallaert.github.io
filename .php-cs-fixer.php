<?php

return (new PhpCsFixer\Config())
    ->registerCustomFixers(new ErickSkrauch\PhpCsFixer\Fixers())
    ->setParallelConfig(PhpCsFixer\Runner\Parallel\ParallelConfigFactory::detect())
    ->setRiskyAllowed(true)
    ->setRules([
        "@Symfony" => true,
        "@Symfony:risky" => true,
        "array_syntax" => false,
        "blank_line_after_opening_tag" => true,
        "blank_line_before_statement" => [
            "statements" => [
                "if", "for", "foreach", "while", "do", "switch", "try",
            ],
        ],
        "blank_lines_before_namespace" => false,
        "cast_spaces" => false,
        "concat_space" => ["spacing" => "one"],
        "declare_strict_types" => true,
        "native_function_invocation" => ["include" => ["@internal"], "scope" => "namespaced", "strict" => true],
        "no_break_comment" => false,
        "no_extra_blank_lines" => [
            "tokens" => ["curly_brace_block", "extra"],
        ],
        "phpdoc_align" => false,
        "phpdoc_annotation_without_dot" => false,
        "phpdoc_no_alias_tag" => false,
        "phpdoc_separation" => false,
        "phpdoc_to_comment" => false,
        "simplified_null_return" => false,
        "single_line_throw" => false,
        "single_quote" => false,
        "space_after_semicolon" => false,
        "yoda_style" => false,
        "ErickSkrauch/line_break_after_statements" => true,
    ])
    ->setFinder(
        PhpCsFixer\Finder::create()
            ->files()
            ->ignoreVCS(true)
            ->name("*.php")
            ->notPath("View/Pages")
            ->in([
                "docs/GET",
                "src",
            ])
            ->append([__DIR__ . "/bootstrap.php"])
    );
