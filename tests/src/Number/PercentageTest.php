<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number;

use h4kuna\Format\Number\Formatter;
use h4kuna\Format\Number\Formatters\NumberFormatter;
use h4kuna\Format\Number\Percentage;
use PHPUnit\Framework\TestCase;

final class PercentageTest extends TestCase
{

	public function testBasic(): void
	{
		$percentage = new Percentage(20, new NumberFormatter(nbsp: false, unit: '%'));
		self::assertSame(120.0, $percentage->with(100));
		self::assertSame(20.0, $percentage->withDiff(100));
		self::assertSame(100.0, $percentage->without(120));
		self::assertSame(20.0, $percentage->withoutDiff(120));
		self::assertSame(96.0, $percentage->deduct(120));
		self::assertSame(24.0, $percentage->diff(120));
		self::assertSame(20.0, $percentage->diff(100));
		self::assertSame(20.0, $percentage->percentage);
		self::assertSame(1.20, $percentage->ratio);
		self::assertSame(0.20, $percentage->smallRatio);
		self::assertSame('21,50 %', $percentage->modify(21.5)->toString());
		self::assertSame('20,00 %', (string) $percentage);
		self::assertInstanceOf(Formatter::class, $percentage->format);

		self::assertSame('20', (string) new Percentage(20));
	}

}
