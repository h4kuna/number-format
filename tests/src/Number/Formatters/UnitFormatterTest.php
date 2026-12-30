<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number\Formatters;

use h4kuna\Format\Number\Formatters\NumberFormatter;
use h4kuna\Format\Number\Formatters\UnitFormatter;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\TestCase;

final class UnitFormatterTest extends TestCase
{

	public function testInvoke(): void
	{
		$formatter = new UnitFormatter(new NumberFormatter(), 'kg');

		self::assertSame(Space::nbsp('1 000,50 kg'), $formatter(1000.5));
	}

	public function testFormat(): void
	{
		self::assertSame(Space::nbsp('5,00 kg'), (new UnitFormatter(new NumberFormatter(), 'kg'))->format(5));
		self::assertSame('5,00', (new UnitFormatter(new NumberFormatter(), ''))->format(5));
	}

}
