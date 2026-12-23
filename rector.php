<?php declare(strict_types=1);

use Rector\CodeQuality\Rector\Attribute\SortAttributeNamedArgsRector;
use Rector\CodeQuality\Rector\FuncCall\SortCallLikeNamedArgsRector;
use Rector\Config\RectorConfig;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;
use Rector\PHPUnit\CodeQuality\Rector\Class_\AddSeeTestAnnotationRector;

return RectorConfig::configure()
    ->withCache(cacheDirectory: __DIR__ . '/.cache/rector', containerCacheDirectory: __DIR__ . '/vendor')
    ->withSkipPath(__DIR__ . '/tests/Fixtures')
    ->withSkip([
        // reorders the named arguments of swagger-php attributes, which decides the order
        // of the generated specifications
        SortAttributeNamedArgsRector::class,
        SortCallLikeNamedArgsRector::class,
        // the public classes stay open to subclasses with properties of their own
        ReadOnlyClassRector::class,
        AddSeeTestAnnotationRector::class,
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        typeDeclarationDocblocks: true,
        privatization: true,
        phpunitCodeQuality: true,
        phpunitNarrowAsserts: true,
        phpunitMockToStub: true,
        rectorPreset: true,
    )
    ->withComposerBased()
    ->withPhpSets();
