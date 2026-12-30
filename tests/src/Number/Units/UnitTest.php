<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number\Units;

use Closure;
use h4kuna\Format\Exceptions\InvalidArgumentException;
use h4kuna\Format\Number\Units\Unit;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class UnitTest extends TestCase
{

	public function testConvert(): void
	{
		$unit = new Unit();
		$unitValue = $unit->convert(1.0, $unit::BASE);
		self::assertSame(1.0, $unitValue->value);
		self::assertSame($unit::BASE, $unitValue->unit);

		$unitValue = $unit->convert(100_000.0, $unit::KILO);
		self::assertSame(100.0, $unitValue->value);
		self::assertSame($unit::KILO, $unitValue->unit);

		$unitValue = $unit->convert(1, $unit::MILI);
		self::assertSame(1000.0, $unitValue->value);
		self::assertSame($unit::MILI, $unitValue->unit);

		$unitValue = $unit->convert(0);
		self::assertSame(0.0, $unitValue->value);
		self::assertSame($unit::BASE, $unitValue->unit);
		self::assertSame(0.0, $unit->convert(0.0)->value);
	}

	public function testGetter(): void
	{
		$unit = new Unit();
		self::assertSame($unit::UNITS, $unit->getUnits());
		self::assertSame($unit::BASE, $unit->getFrom());
	}

	/**
	 * @param Closure(): object $callback
	 */
	#[DataProvider('provideNotAllowedUnit')]
	public function testNotAllowedUnit(Closure $callback): void
	{
		$this->expectException(InvalidArgumentException::class);
		$callback();
	}

	/**
	 * @return array<string, array{Closure(): object}>
	 */
	public static function provideNotAllowedUnit(): array
	{
		$allowedUnits = [Unit::BASE => 0, Unit::KILO => 3];

		return [
			'constructor' => [static fn () => new Unit('foo')],
			'convert to' => [static fn () => (new Unit())->convert(0, 'foo')],
			'convertFrom to' => [static fn () => (new Unit())->convertFrom(0, null, 'foo')],
			'convertFrom from' => [static fn () => (new Unit())->convertFrom(0, 'foo')],
			'constructor, own units' => [static fn () => new Unit(Unit::MEGA, $allowedUnits)],
			'convert to, own units' => [static fn () => (new Unit(Unit::BASE, $allowedUnits))->convert(1.0, Unit::MEGA)],
		];
	}

	public function testAllowedUnits(): void
	{
		$allowedUnits = [Unit::BASE => 0, Unit::KILO => 3];
		$unit = new Unit(Unit::BASE, $allowedUnits);
		self::assertSame($allowedUnits, $unit->getUnits());

		$unitValue = $unit->convert(5_000_000.0);
		self::assertSame(5000.0, $unitValue->value);
		self::assertSame(Unit::KILO, $unitValue->unit);
	}

	public function testDiffBase(): void
	{
		$unit = new Unit(Unit::KILO);
		$unitValue = $unit->convert(1, $unit::KILO);
		self::assertSame(1.0, $unitValue->value);
		self::assertSame($unit::KILO, $unitValue->unit);

		$unitValue = $unit->convert(1, $unit::BASE);
		self::assertSame(1000.0, $unitValue->value);
		self::assertSame($unit::BASE, $unitValue->unit);

		$unitValue = $unit->convert(1, $unit::MEGA);
		self::assertSame(0.001, $unitValue->value);
		self::assertSame($unit::MEGA, $unitValue->unit);
		self::assertSame('0.001 M', (string) $unitValue);
	}

	public function testConvertAuto(): void
	{
		$unit = new Unit();
		$unitValue = $unit->convert(10.0);
		self::assertSame(10.0, $unitValue->value);
		self::assertSame($unit::BASE, $unitValue->unit);

		$unitValue = $unit->convert(100_000.0);
		self::assertSame(100.0, $unitValue->value);
		self::assertSame($unit::KILO, $unitValue->unit);

		$unitValue = $unit->convert(1e18);
		self::assertEqualsWithDelta(1000.0, $unitValue->value, 1e-9);
		self::assertSame($unit::PETA, $unitValue->unit);

		$unitValue = $unit->convert(1e-15);
		self::assertSame(0.001, $unitValue->value);
		self::assertSame($unit::PICO, $unitValue->unit);
	}

	public function testConvertAutoNegative(): void
	{
		$unit = new Unit();
		$unitValue = $unit->convert(-5000.0);
		self::assertSame(-5.0, $unitValue->value);
		self::assertSame($unit::KILO, $unitValue->unit);

		$unitValue = $unit->convert(-10.0);
		self::assertSame(-10.0, $unitValue->value);
		self::assertSame($unit::BASE, $unitValue->unit);
	}

	public function testFromString(): void
	{
		$unit = new Unit();
		$unitValue = $unit->fromString('128M');
		self::assertSame(128_000_000.0, $unitValue->value);
		self::assertSame($unit::BASE, $unitValue->unit);

		$unitValue = $unit->fromString('+128M');
		self::assertSame(128_000_000.0, $unitValue->value);

		$unitValue = $unit->fromString('-128M');
		self::assertSame(-128_000_000.0, $unitValue->value);

		$unitValue = $unit->fromString('128.M');
		self::assertSame(128_000_000.0, $unitValue->value);

		$unitValue = $unit->fromString('128,M');
		self::assertSame(128_000_000.0, $unitValue->value);

		$unitValue = $unit->fromString('128.12M');
		self::assertSame(128_120_000.0, $unitValue->value);

		$unitValue = $unit->fromString('128,12M');
		self::assertSame(128_120_000.0, $unitValue->value);

		$unitValue = $unit->fromString('0.12M');
		self::assertSame(120_000.0, $unitValue->value);

		$unitValue = $unit->fromString(',12M');
		self::assertSame(120_000.0, $unitValue->value);

		$unitValue = $unit->fromString('5µ', Unit::MICRO);
		self::assertSame(5.0, $unitValue->value);
		self::assertSame(Unit::MICRO, $unitValue->unit);

		$unitValue = $unit->fromString('1 000 M');
		self::assertSame(1_000_000_000.0, $unitValue->value);
	}

	#[DataProvider('provideFromStringInvalid')]
	public function testFromStringInvalid(string $value): void
	{
		$this->expectException(InvalidArgumentException::class);
		(new Unit())->fromString($value);
	}

	/**
	 * @return list<array{string}>
	 */
	public static function provideFromStringInvalid(): array
	{
		return [
			['M'],
			['128'],
		];
	}

}
