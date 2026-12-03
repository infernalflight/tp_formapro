<?php
namespace App\Dto;

use App\Enum\SessionStatus;
use Symfony\Component\Validator\Constraints as Assert;

final class SessionFilterDto
{
    public function __construct(
        public readonly ?string $category = null,

        public readonly ?SessionStatus $status = null,

    ) {
    }
}
