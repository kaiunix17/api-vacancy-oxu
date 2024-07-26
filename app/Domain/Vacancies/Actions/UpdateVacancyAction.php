<?php

namespace App\Domain\Vacancies\Actions;

use App\Domain\Vacancies\DTO\StoreVacancyDTO;
use App\Domain\Vacancies\DTO\UpdateVacancyDTO;
use App\Domain\Vacancies\Models\Vacancy;
use Exception;
use Illuminate\Support\Facades\DB;

class UpdateVacancyAction
{
    /**
     * @param UpdateVacancyDTO $dto
     * @return Vacancy
     * @throws Exception
     */
    public function execute(UpdateVacancyDTO $dto): Vacancy
    {
        DB::beginTransaction();
        try {
            $vacancy = $dto->getVacancy();
            $vacancy->category_id = $dto->getCategoryId();
            $vacancy->title = $dto->getTitle();
            $vacancy->short_text = $dto->getShortText();
            $vacancy->job_experience = $dto->getJobExperience();
            $vacancy->job_type = $dto->getJobType();
            $vacancy->requirements = $dto->getRequirements();
            $vacancy->tasks = $dto->getTasks();
            $vacancy->contract_type = $dto->getContractType();
            $vacancy->work_trip = $dto->getWorkTrip();
            $vacancy->trial_period = $dto->getTrialPeriod();
            $vacancy->working_time = $dto->getWorkingTime();
            $vacancy->amount = $dto->getAmount();
            $vacancy->amount_max = $dto->getAmountMax();
            $vacancy->update();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return $vacancy;
    }
}
