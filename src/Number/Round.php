<?php declare(strict_types = 1);

namespace h4kuna\Format\Number;

use function abs;
use function ceil;
use function floor;
use function round;
use const PHP_FLOAT_EPSILON;

enum Round
{

	case DEFAULT;
	case BY_CEIL;
	case BY_FLOOR;

	public function __invoke(
		float $number,
		int $precision,
	): float
	{
		$move = 10 ** $precision;

		return match ($this) {
			self::DEFAULT => round($number, $precision),
			self::BY_CEIL => ceil(self::fixFloatError($number * $move)) / $move,
			self::BY_FLOOR => floor(self::fixFloatError($number * $move)) / $move,
		};
	}

	/**
	 * 1.1 * 100 is 110.00000000000001, without the fix ceil() returns 111
	 */
	private static function fixFloatError(float $number): float
	{
		$nearest = round($number);
		if (abs($number - $nearest) <= abs($number) * 2 * PHP_FLOAT_EPSILON) {
			return $nearest;
		}

		return $number;
	}

}
