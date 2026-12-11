<?php

namespace App\Application\Transaction\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final class FilterTransactionRequest
{
    public function __construct(
        public readonly ?\DateTimeImmutable $date,

        #[Assert\Positive]
        #[Assert\LessThanOrEqual(999999999999.99)]
        public readonly ?float $amount,

        #[Assert\Positive]
        #[Assert\LessThanOrEqual(100000)]
        public readonly int $page = 1,

        #[Assert\Positive]
        #[Assert\LessThanOrEqual(100)]
        public readonly int $limit = 10,
    ) {}

    #[Assert\Callback]
    public function validateAmountScale(\Symfony\Component\Validator\Context\ExecutionContextInterface $context): void
    {
        if ($this->amount !== null && abs($this->amount - round($this->amount, 2)) > 0.00000001) {
            $context->buildViolation('Amount must have no more than two decimal places.')
                ->atPath('amount')
                ->addViolation();
        }
    }
}
