<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Utils;

use h4kuna\Format\Utils\Percentage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PercentageTest extends TestCase
{

	#[DataProvider('providePercentage')]
	public function testPercentage(
		float $result,
		float $part,
		float $total,
	): void
	{
		self::assertSame($result, Percentage::calculate($part, $total));
	}

	/**
	 * @return array<mixed>
	 */
	public static function providePercentage(): array
	{
		return [
			[0.0, 1.0, 0.0],
			[0.0, 0.0, 1.0],
			[-100.0, 1.0, -1.0],
			[120, 108, 90],
			[120, 120, 100],
			[120, -120, -100],
		];
	}

	#[DataProvider('provideCalculateRemainder')]
	public function testCalculateRemainder(
		float $result,
		float $part,
		float $total,
	): void
	{
		self::assertSame($result, Percentage::calculateRemainder($part, $total));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideCalculateRemainder(): array
	{
		return [
			[100.0, 1.0, 0.0],
			[100.0, 0.0, 1.0],
			[200.0, 1.0, -1.0],
			[20, 80, 100],
			[-20, 120, 100],
			[-20, -120, -100],
		];
	}

	#[DataProvider('provideSmallRatio')]
	public function testSmallRatio(
		float $expected,
		float $percentage,
	): void
	{
		self::assertSame($expected, Percentage::smallRatio($percentage));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideSmallRatio(): array
	{
		return [
			[0, 0],
			[0.2, 20],
			[-0.2, -20],
		];
	}

	#[DataProvider('provideRatio')]
	public function testRatio(
		float $expected,
		float $percentage,
	): void
	{
		self::assertSame($expected, Percentage::ratio($percentage));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideRatio(): array
	{
		return [
			[1.2, 0.2],
			[1.0, 0.0],
			[0.8, -0.2],
		];
	}

	#[DataProvider('provideDeduct')]
	public function testDeduct(
		float $expected,
		float $percentage,
		float $number,
	): void
	{
		self::assertSame($expected, Percentage::deduct($number, $percentage));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideDeduct(): array
	{
		return [
			[80, 0.2, 100],
			[96, 0.2, 120],
			[0, 0.2, 0],
		];
	}

	#[DataProvider('provideWithout')]
	public function testWithout(
		float $expected,
		float $ratio,
		float $number,
	): void
	{
		self::assertSame($expected, Percentage::without($number, $ratio));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideWithout(): array
	{
		return [
			[100, 1.2, 120],
			[0, 1.2, 0],
		];
	}

}
