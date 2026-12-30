<?php declare(strict_types = 1);

namespace h4kuna\Format\Utils;

use function strtr;

final class Space
{

	/**
	 * utf-8 &nbsp;
	 */
	public const string NBSP = "\xc2\xa0";

	public const string AS_NULL = "\x00";


	public static function nbsp(string $value): string
	{
		return strtr($value, [' ' => self::NBSP]);
	}

	public static function white(string $value): string
	{
		return strtr($value, [self::NBSP => ' ']);
	}

}
