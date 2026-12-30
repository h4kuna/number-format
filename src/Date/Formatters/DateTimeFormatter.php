<?php declare(strict_types = 1);

namespace h4kuna\Format\Date\Formatters;

use DateTimeInterface;
use h4kuna\Format\Date\Formatter;
use h4kuna\Format\Utils\Space;

final readonly class DateTimeFormatter implements Formatter
{

	private string $emptyValueSpace;

	private string $formatSpace;


	public function __construct(
		public string $format,
		public bool $nbsp = true,
		public string $emptyValue = '',
	)
	{
		$this->emptyValueSpace = $this->replaceSpaces($this->emptyValue);
		$this->formatSpace = $this->replaceSpaces($this->format);
	}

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
		return new self($this->format, $nbsp ?? $this->nbsp, $emptyValue ?? $this->emptyValue);
	}

	public function format(?DateTimeInterface $dateTime): string
	{
		return $dateTime === null ? $this->emptyValueSpace : $dateTime->format($this->formatSpace);
	}

}
