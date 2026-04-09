<?php

namespace App\Services\SocialPurpose;

final class SocialPurposeGenerationOutcome
{
    public const OK = 0;

    public const FAILED_OPENAI = 1;

    public const FAILED_EMPTY = 2;

    public function __construct(
        public readonly ?string $socialPurpose,
        public readonly int $status = self::OK,
    ) {}

    public static function success(string $socialPurpose): self
    {
        return new self($socialPurpose, self::OK);
    }

    public static function openAiFailed(): self
    {
        return new self(null, self::FAILED_OPENAI);
    }

    public static function emptyResult(): self
    {
        return new self(null, self::FAILED_EMPTY);
    }
}
