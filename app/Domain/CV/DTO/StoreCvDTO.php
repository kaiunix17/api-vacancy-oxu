<?php

namespace App\Domain\CV\DTO;

use Illuminate\Http\UploadedFile;

class StoreCvDTO
{
    /**
     * @var int
     */
    private int $vacancy_id;

    /**
     * @var string
     */
    private string $fio;

    /**
     * @var string
     */
    private string $email;

    /**
     * @var string
     */
    private string $phone;

    /**
     * @var string|null
     */
    private ?string $whatsapp = null;

    /**
     * @var string
     */
    private string $birthday;

    /**
     * @var string
     */
    private string $sex;

    /**
     * @var string|null
     */
    private ?string $description;

    /**
     * @var UploadedFile|null
     */
    private ?UploadedFile $file;

    /**
     * @param array $data
     * @return StoreCvDTO
     */
    public static function fromArray(array $data): StoreCvDTO
    {
        $dto = new self();
        $dto->setVacancyId($data['vacancy_id']);
        $dto->setFio($data['fio']);
        $dto->setEmail($data['email']);
        $dto->setPhone($data['phone']);
        $dto->setWhatsapp($data['whatsapp'] ?? null);
        $dto->setBirthday($data['birthday']);
        $dto->setSex($data['sex']);
        $dto->setDescription($data['description'] ?? null);
        $dto->setFile($data['file'] ?? null);

        return $dto;
    }

    /**
     * @return int
     */
    public function getVacancyId(): int
    {
        return $this->vacancy_id;
    }

    /**
     * @param int $vacancy_id
     */
    public function setVacancyId(int $vacancy_id): void
    {
        $this->vacancy_id = $vacancy_id;
    }

    /**
     * @return string
     */
    public function getFio(): string
    {
        return $this->fio;
    }

    /**
     * @param string $fio
     */
    public function setFio(string $fio): void
    {
        $this->fio = $fio;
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

    /**
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }

    /**
     * @param string $phone
     */
    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    /**
     * @return string
     */
    public function getBirthday(): string
    {
        return $this->birthday;
    }

    /**
     * @param string $birthday
     */
    public function setBirthday(string $birthday): void
    {
        $this->birthday = $birthday;
    }

    /**
     * @return string
     */
    public function getSex(): string
    {
        return $this->sex;
    }

    /**
     * @param string $sex
     */
    public function setSex(string $sex): void
    {
        $this->sex = $sex;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * @return UploadedFile|null
     */
    public function getFile(): ?UploadedFile
    {
        return $this->file;
    }

    /**
     * @param UploadedFile|null $file
     */
    public function setFile(?UploadedFile $file): void
    {
        $this->file = $file;
    }

    /**
     * @return string|null
     */
    public function getWhatsapp(): ?string
    {
        return $this->whatsapp;
    }

    /**
     * @param string|null $whatsapp
     */
    public function setWhatsapp(?string $whatsapp): void
    {
        $this->whatsapp = $whatsapp;
    }
}
