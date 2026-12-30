<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number\Units;

use h4kuna\Format\Number\Formatters\NumberFormatter;
use h4kuna\Format\Number\Units\ByteFormat;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\TestCase;

final class ByteFormatTest extends TestCase
{

	public function testConvert(): void
	{
		$byteFormat = new ByteFormat(new NumberFormatter(0));

		self::assertSame(Space::nbsp('924 MB'), $byteFormat->convert(968_884_224));
		self::assertSame(Space::nbsp('1 kB'), $byteFormat->convert(1024));
	}

	public function testFromString(): void
	{
		$byteFormat = new ByteFormat(new NumberFormatter(0));

		self::assertSame(Space::nbsp('31 457 280 B'), $byteFormat->fromString('30M'));
	}

}
