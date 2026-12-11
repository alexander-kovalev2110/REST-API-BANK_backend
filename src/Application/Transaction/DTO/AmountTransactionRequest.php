<?php

namespace App\Application\Transaction\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class AmountTransactionRequest
{
    #[Assert\NotBlank(message: 'Amount is required.')]
    #[Assert\Type(type: 'numeric', message: 'Amount must be a numeric.')]
    #[Assert\Positive(message: 'Amount must be greater than zero.')]
    #[Assert\LessThanOrEqual(999999999999.99, message: 'Amount exceeds the supported maximum.')]
    public ?float $amount = null;

    #[Assert\Callback]
    public function validateScale(\Symfony\Component\Validator\Context\ExecutionContextInterface $context): void
    {
        if ($this->amount !== null && abs($this->amount - round($this->amount, 2)) > 0.00000001) {
            $context->buildViolation('Amount must have no more than two decimal places.')
                ->atPath('amount')
                ->addViolation();
        }
    }
}
