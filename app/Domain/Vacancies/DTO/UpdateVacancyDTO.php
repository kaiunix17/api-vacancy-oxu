<?php

namespace App\Domain\Vacancies\DTO;

use App\Domain\Vacancies\Models\Vacancy;

class UpdateVacancyDTO
{
    /**
     * @var int
     */
    private int $category_id;

    /**
     * @var string
     */
    private string $title;

    /**
     * @var string
     */
    private string $short_text;

    /**
     * @var int
     */
    private int $job_experience;

    /**
     * @var int
     */
    private int $job_type;

    /**
     * @var string|null
     */
    private ?string $requirements = null;

    /**
     * @var string|null
     */
    private ?string $tasks = null;

    /**
     * @var string|null
     */
    private ?string $contract_type = null;

    /**
     * @var string|null
     */
    private ?string $work_trip = null;

    /**
     * @var string|null
     */
    private ?string $trial_period = null;

    /**
     * @var string|null
     */
    private ?string $working_time = null;

    /**
     * @var float|null
     */
    private ?float $amount = 0;

    /**
     * @var float|int|null
     */
    private ?float $amount_max = 0;

    /**
     * @var Vacancy
     */
    private Vacancy $vacancy;

    /**
     * @param array $data
     * @return UpdateVacancyDTO
     */
    public static function fromArray(array $data): UpdateVacancyDTO
    {
        $dto = new self();
        $dto->setCategoryId($data['category_id']);
        $dto->setTitle($data['title']);
        $dto->setShortText($data['short_text']);
        $dto->setJobExperience($data['job_experience']);
        $dto->setJobType($data['job_type']);
        $dto->setRequirements($data['requirements'] ?? null);
        $dto->setTasks($data['tasks'] ?? null);
        $dto->setContractType($data['contract_type'] ?? null);
        $dto->setWorkTrip($data['work_trip'] ?? null);
        $dto->setTrialPeriod($data['trial_period'] ?? null);
        $dto->setWorkingTime($data['working_time'] ?? null);
        $dto->setAmount($data['amount'] ?? 0);
        $dto->setAmountMax($data['amount_max'] ?? 0);
        $dto->setVacancy($data['vacancy']);

        return $dto;
    }

    /**
     * @return float|int|null
     */
    public function getAmountMax(): float|int|null
    {
        return $this->amount_max;
    }

    /**
     * @param float|int|null $amount_max
     */
    public function setAmountMax(float|int|null $amount_max): void
    {
        $this->amount_max = $amount_max;
    }

    /**
     * @return float|null
     */
    public function getAmount(): ?float
    {
        return $this->amount;
    }

    /**
     * @param float|null $amount
     */
    public function setAmount(?float $amount): void
    {
        $this->amount = $amount;
    }

    /**
     * @return int
     */
    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    /**
     * @param int $category_id
     */
    public function setCategoryId(int $category_id): void
    {
        $this->category_id = $category_id;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $title
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    /**
     * @return string
     */
    public function getShortText(): string
    {
        return $this->short_text;
    }

    /**
     * @param string $short_text
     */
    public function setShortText(string $short_text): void
    {
        $this->short_text = $short_text;
    }

    /**
     * @return int
     */
    public function getJobExperience(): int
    {
        return $this->job_experience;
    }

    /**
     * @param int $job_experience
     */
    public function setJobExperience(int $job_experience): void
    {
        $this->job_experience = $job_experience;
    }

    /**
     * @return int
     */
    public function getJobType(): int
    {
        return $this->job_type;
    }

    /**
     * @param int $job_type
     */
    public function setJobType(int $job_type): void
    {
        $this->job_type = $job_type;
    }

    /**
     * @return string|null
     */
    public function getRequirements(): ?string
    {
        return $this->requirements;
    }

    /**
     * @param string|null $requirements
     */
    public function setRequirements(?string $requirements): void
    {
        $this->requirements = $requirements;
    }

    /**
     * @return string|null
     */
    public function getTasks(): ?string
    {
        return $this->tasks;
    }

    /**
     * @param string|null $tasks
     */
    public function setTasks(?string $tasks): void
    {
        $this->tasks = $tasks;
    }

    /**
     * @return string|null
     */
    public function getContractType(): ?string
    {
        return $this->contract_type;
    }

    /**
     * @param string|null $contract_type
     */
    public function setContractType(?string $contract_type): void
    {
        $this->contract_type = $contract_type;
    }

    /**
     * @return string|null
     */
    public function getWorkTrip(): ?string
    {
        return $this->work_trip;
    }

    /**
     * @param string|null $work_trip
     */
    public function setWorkTrip(?string $work_trip): void
    {
        $this->work_trip = $work_trip;
    }

    /**
     * @return string|null
     */
    public function getTrialPeriod(): ?string
    {
        return $this->trial_period;
    }

    /**
     * @param string|null $trial_period
     */
    public function setTrialPeriod(?string $trial_period): void
    {
        $this->trial_period = $trial_period;
    }

    /**
     * @return string|null
     */
    public function getWorkingTime(): ?string
    {
        return $this->working_time;
    }

    /**
     * @param string|null $working_time
     */
    public function setWorkingTime(?string $working_time): void
    {
        $this->working_time = $working_time;
    }

    /**
     * @return Vacancy
     */
    public function getVacancy(): Vacancy
    {
        return $this->vacancy;
    }

    /**
     * @param Vacancy $vacancy
     */
    public function setVacancy(Vacancy $vacancy): void
    {
        $this->vacancy = $vacancy;
    }
}
