<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number\Units;

use h4kuna\Format\Number\Units\Byte;
use PHPUnit\Framework\TestCase;

final class ByteTest extends TestCase
{

	public function testConvert(): void
	{
		$byte = new Byte();

		self::assertSame(1.0, $byte->convert(1024)->value);
		self::assertSame(1_073_741_824.0, $byte->convertFrom(1, Byte::GIGA, Byte::BASE)->value);
	}

	public function testFromString(): void
	{
		self::assertSame(134_217_728.0, (new Byte())->fromString('128M')->value);
	}

}
