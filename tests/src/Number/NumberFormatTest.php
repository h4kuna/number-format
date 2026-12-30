<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number;

use h4kuna\Format\Number\NumberFormat;
use h4kuna\Format\Number\Parameters\ZeroClear;
use h4kuna\Format\Number\Round;
use h4kuna\Format\Utils\Space;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @phpstan-type TUnit array{number: string|int|float|null, decimals?: int, nbsp?: bool, emptyValue?: string, zeroIsEmpty?: bool, zeroClear?: ZeroClear, mask?: string, showUnitIfEmpty?: bool, unit?: string}
 */
final class NumberFormatTest extends TestCase
{

	/**
	 * @return list<array{string, TUnit}>
	 */
	public static function provideUnit(): array
	{
		return [
			[
				'0,00',
				['number' => 0],
			],
			[
				'',
				['number' => null],
			],
			[
				'',
				['number' => ''],
			],
			[
				'kg1,00',
				[
					'number' => '1',
					'mask' => 'kg1',
				],
			],
			[
				'1 655 kg',
				[
					'number' => 1655,
					'mask' => '1 kg',
					'decimals' => 0,
					'nbsp' => false,
				],
			],
			[
				Space::nbsp('1 655 kg'),
				[
					'number' => 1655,
					'mask' => '1 kg',
					'decimals' => 0,
					'nbsp' => true,
				],
			],
			[
				'1 655',
				[
					'number' => 1655,
					'decimals' => 0,
					'nbsp' => false,
				],
			],
			[
				Space::nbsp('1 655'),
				[
					'number' => 1655,
					'decimals' => 0,
					'nbsp' => true,
				],
			],
			[
				Space::nbsp('25,00 Kč/100 g'),
				[
					'number' => 25,
					'mask' => '1 ⎵',
					'unit' => 'Kč/100 g',
				],
			],
			[
				'm 1: 25,00',
				[
					'number' => 25,
					'mask' => '⎵: 1',
					'nbsp' => false,
					'unit' => 'm 1',
				],
			],
			[
				'-kg',
				[
					'number' => 0,
					'emptyValue' => '-',
					'zeroIsEmpty' => true,
					'mask' => '1kg',
				],
			],
			[
				'1,00',
				[
					'number' => 1,
					'zeroIsEmpty' => true,
				],
			],
			[
				'-',
				[
					'number' => 0,
					'emptyValue' => '-',
					'zeroIsEmpty' => true,
					'showUnitIfEmpty' => false,
					'mask' => '1kg',
				],
			],
			[
				'-',
				[
					'number' => 0,
					'emptyValue' => '-',
					'zeroIsEmpty' => true,
				],
			],
			[
				'-',
				[
					'number' => null,
					'emptyValue' => '-',
				],
			],
			[
				'-',
				[
					'number' => '',
					'emptyValue' => '-',
				],
			],
			[
				'0,00',
				[
					'number' => 0,
				],
			],
			[
				'0,00',
				[
					'number' => 0,
					'emptyValue' => '',
				],
			],

			// zeroIsEmpty
			[
				'',
				[
					'number' => 0,
					'zeroIsEmpty' => true,
				],
			],
			// zero clear
			[
				'1,005',
				[
					'number' => 1.005,
					'decimals' => 3,
					'nbsp' => false,
					'zeroClear' => ZeroClear::DECIMALS,
				],
			],
			[
				'1,05',
				[
					'number' => 1.05,
					'decimals' => 3,
					'nbsp' => false,
					'zeroClear' => ZeroClear::DECIMALS,
				],
			],
			[
				'1,05 kg',
				[
					'number' => '1.050',
					'decimals' => 3,
					'mask' => '1 kg',
					'nbsp' => false,
					'zeroClear' => ZeroClear::DECIMALS,
				],
			],
			[
				'0',
				[
					'number' => 0.0,
					'decimals' => 3,
					'zeroClear' => ZeroClear::DECIMALS_EMPTY,
				],
			],
			[
				'1',
				[
					'number' => 1.0,
					'decimals' => 3,
					'zeroClear' => ZeroClear::DECIMALS_EMPTY,
				],
			],
			[
				'1,010',
				[
					'number' => 1.01,
					'decimals' => 3,
					'zeroClear' => ZeroClear::DECIMALS_EMPTY,
				],
			],
			[
				'1',
				[
					'number' => 1.0,
					'decimals' => 0,
					'zeroClear' => ZeroClear::DECIMALS_EMPTY,
				],
			],
			[
				'1,50',
				[
					'number' => 1.5,
					'zeroClear' => ZeroClear::DECIMALS_EMPTY,
				],
			],
			[
				'1,40',
				[
					'number' => 1.4,
					'zeroClear' => ZeroClear::DECIMALS_EMPTY,
				],
			],
		];
	}

	/**
	 * @param array<float> $input
	 */
	#[DataProvider('provideBase')]
	public function testBase(
		string $expected,
		array $input,
	): void
	{
		self::assertSame($expected, NumberFormat::base(...$input));
	}

	/**
	 * @param TUnit $input
	 */
	#[DataProvider('provideUnit')]
	public function testUnit(
		string $expected,
		array $input,
	): void
	{
		self::assertSame($expected, NumberFormat::unit(...$input));
	}

	/**
	 * @return array<int, array<mixed>>
	 */
	public static function provideBase(): array
	{
		return [
			[
				'0,00',
				[0],
			],
			[
				'0,0',
				[0, 1],
			],
			[
				'0.0',
				[0, 1, '.'],
			],
			[
				'1,000.0',
				[1000, 1, '.', ','],
			],
			[
				'1 230',
				[1234, -1],
			],
			[
				'1 240',
				[1234, -1, ',', ' ', Round::BY_CEIL],
			],
			[
				'1 230',
				[1234, -1, ',', ' ', Round::BY_FLOOR],
			],
			[
				'1 240',
				[1235, -1],
			],
			[
				'1 240',
				[1235, -1, ',', ' ', Round::BY_CEIL],
			],
			[
				'1 230',
				[1235, -1, ',', ' ', Round::BY_FLOOR],
			],
			[
				'0,568',
				[0.5678, 3, ',', ' ', Round::BY_CEIL],
			],
			[
				'0,567',
				[0.5678, 3, ',', ' ', Round::BY_FLOOR],
			],
			[
				'0,568',
				[0.5671, 3, ',', ' ', Round::BY_CEIL],
			],
			[
				'0,567',
				[0.5671, 3, ',', ' ', Round::BY_FLOOR],
			],
		];
	}

}
