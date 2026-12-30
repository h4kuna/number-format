<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number\Formatters;

use h4kuna\Format\Number\Formatters\NumberFormatter;
use h4kuna\Format\Number\Parameters\ZeroClear;
use h4kuna\Format\Number\Round;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use function round;

final class NumberFormatterTest extends TestCase
{

	public function testInvoke(): void
	{
		$formatter = new NumberFormatter(nbsp: false, unit: 'kg');

		self::assertSame('1 000,50 kg', $formatter(1000.5));
	}

	/**
	 * @param array{decimals?: int} $parameters
	 */
	#[DataProvider('provideFormat')]
	public function testFormat(
		array $parameters,
		string $expected,
		float|int|string|null $number,
	): void
	{
		$numberFormat = new NumberFormatter(...$parameters);
		self::assertSame($expected, $numberFormat->format($number));
	}

	/**
	 * @param array{decimals?: int} $parameters
	 */
	#[DataProvider('provideFormat')]
	public function testModify(
		array $parameters,
		string $expected,
		float|int|string|null $number,
	): void
	{
		$nf = new NumberFormatter();
		$numberFormat = $nf->modify(...$parameters);
		self::assertSame($expected, $numberFormat->format($number));
	}

	public function testRoundCallback(): void
	{
		$numberFormat = new NumberFormatter(round: static fn (float $number, int $precision) => round($number, $precision));
		self::assertSame('1,01', $numberFormat->format('1.005'));
	}

	/**
	 * @return array<mixed>
	 */
	public static function provideFormat(): array
	{
		return [
			[
				['decimals' => 3],
				'1,000',
				1,
			],
			[
				['decimals' => -1],
				'120',
				123,
			],
			[
				['decimalPoint' => '.'],
				Space::nbsp('1 000.00'),
				1000,
			],
			[
				['thousandsSeparator' => '.'],
				'1.000,00',
				1000,
			],
			[
				['nbsp' => false],
				'1 000,00',
				1000,
			],
			[
				['zeroClear' => ZeroClear::DECIMALS],
				'1',
				'1.00',
			],
			[
				['emptyValue' => '-'],
				'-',
				null,
			],
			[
				['unit' => 'g'],
				Space::nbsp('1 000,00 g'),
				1000,
			],
			[
				['unit' => 'g', 'showUnitIfEmpty' => false],
				Space::nbsp('0,00'),
				0,
			],
			[
				['unit' => '$', 'mask' => '⎵1'],
				Space::nbsp('$1 000,00'),
				1000,
			],
			[
				['unit' => 'Kč/100 g'],
				Space::nbsp('25,00 Kč/100 g'),
				25,
			],
			[
				['unit' => 'm 1', 'mask' => '⎵: 1', 'nbsp' => false],
				'm 1: 25,00',
				25,
			],
			[
				['round' => Round::BY_FLOOR],
				Space::nbsp('1,00'),
				1.005,
			],
			[
				['zeroIsEmpty' => true],
				'',
				0,
			],
			[
				['zeroIsEmpty' => false],
				'0,00',
				0,
			],
			[
				['zeroClear' => ZeroClear::DECIMALS_EMPTY],
				'0',
				0,
			],
			[
				['zeroClear' => ZeroClear::DECIMALS_EMPTY],
				'0,10',
				0.1,
			],
			[
				['zeroClear' => ZeroClear::DECIMALS_EMPTY, 'decimals' => 1],
				'1',
				0.99,
			],
		];
	}

}
