<?php

namespace App\Domain\Emails\DTO;

class StoreEmailDTO
{
    /**
     * @var string
     */
    private string $email;

    /**
     * @param array $data
     * @return StoreEmailDTO
     */
    public static function fromArray(array $data): StoreEmailDTO
    {
        $dto = new self();
        $dto->setEmail($data['email']);
        return $dto;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
}
