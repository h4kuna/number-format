<?php declare(strict_types = 1);

namespace h4kuna\Format\Tests\Number;

use h4kuna\Format\Number\Round;
use h4kuna\Format\Tests\TestCase;
use Tester\Assert;

require __DIR__ . '/../../bootstrap.php';

/**
 * @testCase
 */
final class RoundTest extends TestCase
{

	/**
	 * @dataProvider provideCeil
	 */
	public function testCeil(
		float $expected,
		float $number,
		int $precision,
	): void
	{
		Assert::same($expected, Round::create(Round::BY_CEIL)($number, $precision));
	}

	/**
	 * @return list<array{float, float, int}>
	 */
	protected function provideCeil(): array
	{
		return [
			[1.1, 1.1, 2],
			[2.2, 2.2, 2],
			[-1.1, -1.1, 2],
			[3.3, 1.1 + 2.2, 2],
			[1.11, 1.101, 2],
			[1.11, 1.1000001, 2],
			[-1.1, -1.109, 2],
			[1_234_567_890.12, 1_234_567_890.12, 2],
			[1240.0, 1231.0, -1],
			[1230.0, 1230.0, -1],
			[0.0, 0.0, 2],
		];
	}

	/**
	 * @dataProvider provideFloor
	 */
	public function testFloor(
		float $expected,
		float $number,
		int $precision,
	): void
	{
		Assert::same($expected, Round::create(Round::BY_FLOOR)($number, $precision));
	}

	/**
	 * @return list<array{float, float, int}>
	 */
	protected function provideFloor(): array
	{
		return [
			[0.29, 0.29, 2],
			[1.15, 1.15, 2],
			[8.2, 8.2, 2],
			[-0.29, -0.29, 2],
			[0.28, 0.2899999, 2],
			[-1.11, -1.101, 2],
			[1_234_567_890.12, 1_234_567_890.12, 2],
			[1230.0, 1239.0, -1],
			[0.0, 0.0, 2],
		];
	}

}

(new RoundTest())->run();
