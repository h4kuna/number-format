<?php declare(strict_types = 1);

namespace h4kuna\Format\Number;

use Closure;
use h4kuna\Format\Number\Parameters\ZeroClear;
use h4kuna\Format\Utils\Space;
use function floor;
use function is_numeric;
use function max;
use function number_format;
use function rtrim;
use function strtr;

/**
 * @phpstan-type TRoundCallback Closure(float, int): float
 */
final class NumberFormat
{

	/**
	 * @param Round|TRoundCallback $round
	 */
	public static function unit(
		string|int|float|null $number,
		int $decimals = 2,
		string $decimalPoint = ',',
		string $thousandsSeparator = ' ',
		bool $nbsp = true,
		string $emptyValue = Space::AS_NULL, // must be a string, for immutable behavior of NumberFormat
		bool $zeroIsEmpty = false,
		ZeroClear $zeroClear = ZeroClear::NO,
		string $mask = '',
		bool $showUnitIfEmpty = true,
		Round|Closure $round = Round::DEFAULT,
		string $unit = '',
	): string
	{
		$isNumeric = is_numeric($number);
		$castNumber = $isNumeric ? (float) $number : 0.0;
		$isZero = $castNumber === 0.0;

		if ($isZero && ($isNumeric === false || $zeroIsEmpty === true)) {
			$formatted = $emptyValue === Space::AS_NULL ? '' : $emptyValue;
		} else {
			$castNumber = $round($castNumber, $decimals);
			if (($zeroClear === ZeroClear::DECIMALS_EMPTY && $decimals > 0 && floor($castNumber) === $castNumber) || $decimals < 0) {
				$decimals = 0;
			}

			$formatted = self::base($castNumber, $decimals, $decimalPoint, $thousandsSeparator);

			if ($zeroClear === ZeroClear::DECIMALS && $decimals > 0) {
				$formatted = self::zeroClear($formatted, $decimalPoint);
			}
		}

		return self::replace(
			$nbsp,
			$formatted,
			$isZero && $showUnitIfEmpty === false ? '' : $mask,
			$unit,
		);
	}

	/**
	 * @param Round|TRoundCallback $round
	 */
	public static function base(
		float $number,
		int $decimals = 2,
		string $decimalPoint = ',',
		string $thousandsSeparator = ' ',
		Round|Closure $round = Round::DEFAULT,
	): string
	{
		return number_format($round($number, $decimals), max($decimals, 0), $decimalPoint, $thousandsSeparator);
	}

	private static function zeroClear(
		string $formattedNumber,
		string $decimalPoint,
	): string
	{
		return rtrim(rtrim($formattedNumber, '0'), $decimalPoint);
	}

	private static function replace(
		bool $nbsp,
		string $formattedNumber,
		string $mask,
		string $unit,
	): string
	{
		$result = $formattedNumber;
		if ($mask !== '') {
			// must be done at once, the unit can contain number 1
			$result = strtr($mask, ['1' => $formattedNumber, '⎵' => $unit]);
		}

		if ($nbsp) {
			return Space::nbsp($result);
		}

		return $result;
	}

}
