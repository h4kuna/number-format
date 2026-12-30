<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number\Units;

use h4kuna\Format\Number\Formatters\IntlNumberFormatter;
use h4kuna\Format\Number\NativePhp\NumberFormatterFactory;
use h4kuna\Format\Number\Units\Unit;
use h4kuna\Format\Number\Units\UnitFormat;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\TestCase;

final class UnitFormatTest extends TestCase
{

	public function testConvert(): void
	{
		$unitFormat = new UnitFormat('g', new Unit());

		self::assertSame(Space::nbsp('968,88 Mg'), $unitFormat->convert(968_884_224));
		self::assertSame(Space::nbsp('1,02 kg'), $unitFormat->convert(1024));
	}

	public function testFromString(): void
	{
		$unitFormat = new UnitFormat('g', new Unit());

		self::assertSame(Space::nbsp('30 000 000,00 g'), $unitFormat->fromString('30M'));
		self::assertSame(Space::nbsp('30 000,00 kg'), $unitFormat->fromString('30M', Unit::KILO));
	}

	public function testIntlFormatter(): void
	{
		$intlFormatter = new IntlNumberFormatter((new NumberFormatterFactory('cs_CZ'))->create());
		$unitFormat = new UnitFormat('g', new Unit(), $intlFormatter);

		self::assertSame(Space::nbsp('1,024 kg'), $unitFormat->convert(1024));
		self::assertSame(Space::nbsp('30 000 000 g'), $unitFormat->fromString('30M'));
	}

}
