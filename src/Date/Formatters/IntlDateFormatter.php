<?php declare(strict_types = 1);

namespace h4kuna\Format\Date\Formatters;

use DateTimeInterface;
use h4kuna\Format\Date\Formatter;
use h4kuna\Format\Utils\Space;
use IntlDateFormatter as PhpIntlDateFormatter;
use Override;
use function assert;
use function is_string;

final readonly class IntlDateFormatter implements Formatter
{

	private string $emptyValueSpace;


	public function __construct(
		private PhpIntlDateFormatter $formatter,
		public bool $nbsp = true,
		public string $emptyValue = '',
	)
	{
		$this->emptyValueSpace = $this->replaceSpaces($this->emptyValue);
	}

	#[Override]
	public function __invoke(?DateTimeInterface $dateTime): string
	{
		return $this->format($dateTime);
	}

	private function replaceSpaces(string $value): string
	{
		if ($this->nbsp) {
			return Space::nbsp($value);
		}

		return $value;
	}

	public function modify(
		?bool $nbsp = null,
		?string $emptyValue = null,
	): self
	{
		return new self($this->formatter, $nbsp ?? $this->nbsp, $emptyValue ?? $this->emptyValue);
	}

	#[Override]
	public function format(?DateTimeInterface $dateTime): string
	{
		if ($dateTime === null) {
			return $this->emptyValueSpace;
		}

		$result = $this->formatter->format($dateTime);
		assert(is_string($result));

		return $this->replaceSpaces($result);
	}

}
