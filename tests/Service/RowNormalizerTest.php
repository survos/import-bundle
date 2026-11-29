<?php

declare(strict_types=1);

namespace Survos\ImportBundle\Tests\Service;

use PHPUnit\Framework\TestCase;
use Survos\ImportBundle\Service\RowNormalizer;

final class RowNormalizerTest extends TestCase
{
    public function testOptInPreservesTheEntireSourceRowOnlyForNormalization(): void
    {
        $source = ['source_id' => '000123', 'year' => '1935', 'nested' => ['id' => '000045']];
        $legacy = ['sourceId' => 123, 'year' => 1935, 'nested' => ['id' => '000045']];
        $normalizer = new RowNormalizer(['provider/typed']);
        self::assertSame($source, $normalizer->normalizeRow($source, 'provider/typed'));
        self::assertSame($legacy, $normalizer->normalizeRow($source, 'provider/other'));
        self::assertSame($legacy, $normalizer->normalizeRow($source, 'provider/typed', 'raw'));
        self::assertSame($legacy, $normalizer->normalizeRow($source));
        self::assertSame($legacy, (new RowNormalizer())->normalizeRow($source, 'provider/typed'));
    }
}
