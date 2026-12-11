<?php

namespace App\Application\Customer\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class RegisterRequest
{
    #[Assert\NotBlank(message: 'Name is required.')]
    #[Assert\Length(min: 3, max: 255, minMessage: 'Name must be at least 3 characters long.')]
    public ?string $name = null;

    #[Assert\NotBlank(message: 'Password is required.')]
    #[Assert\Length(min: 12, max: 72, minMessage: 'Password must be at least 12 characters long.', maxMessage: 'Password must not exceed 72 characters.')]
    public ?string $password = null;

    #[Assert\Callback]
    public function validatePasswordByteLength(\Symfony\Component\Validator\Context\ExecutionContextInterface $context): void
    {
        if ($this->password !== null && strlen($this->password) > 72) {
            $context->buildViolation('Password must not exceed 72 bytes with the configured password hasher.')
                ->atPath('password')
                ->addViolation();
        }
    }
}
