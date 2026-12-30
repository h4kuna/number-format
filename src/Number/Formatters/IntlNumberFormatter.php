<?php declare(strict_types = 1);

namespace h4kuna\Format\Number\Formatters;

use h4kuna\Format\Number\Formatter;
use h4kuna\Format\Utils\Space;
use NumberFormatter;
use Override;
use function assert;
use function is_numeric;
use function is_string;

/**
 * NumberFormatter default settings:
 *  - zeroClear: ZeroClear::DECIMALS
 *  - nbsp: true
 */
final readonly class IntlNumberFormatter implements Formatter
{

	public string $emptyValue;

	public function __construct(
		private NumberFormatter $formatter,
		string $emptyValue = '',
		public bool $zeroIsEmpty = false,
	)
	{
		$this->emptyValue = Space::nbsp($emptyValue);
	}

	#[Override]
	public function __invoke(float|int|string|null $number): string
	{
		return $this->format($number);
	}

	public function modify(
		?string $emptyValue = null,
		?bool $zeroIsEmpty = null,
	): self
	{
		return new self(
			$this->formatter,
			$emptyValue ?? $this->emptyValue,
			$zeroIsEmpty ?? $this->zeroIsEmpty,
		);
	}

	#[Override]
	public function format(string|int|float|null $number): string
	{
		if (is_numeric($number) === false || ($this->zeroIsEmpty && (float) $number === 0.0)) {
			return $this->emptyValue;
		}

		$result = $this->formatter->format(is_string($number) ? (float) $number : $number);
		assert(is_string($result));

		return $result;
	}

}
