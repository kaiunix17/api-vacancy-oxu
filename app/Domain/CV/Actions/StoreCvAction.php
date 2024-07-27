<?php

namespace App\Domain\CV\Actions;

use App\Domain\CV\DTO\StoreCvDTO;
use App\Domain\CV\Models\Cv;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreCvAction
{
    /**
     * @param StoreCvDTO $dto
     * @return Cv
     * @throws Exception
     */
    public function execute(StoreCvDTO $dto): Cv
    {
        DB::beginTransaction();
        try {
            $cv = new Cv();
            $cv->vacancy_id = $dto->getVacancyId();
            $cv->fio = $dto->getFio();
            $cv->email = $dto->getEmail();
            $cv->phone = $dto->getPhone();
            $cv->whatsapp = $dto->getWhatsapp();
            $cv->birthday = $dto->getBirthday();
            $cv->sex = $dto->getSex();
            $cv->description = $dto->getDescription();
            if ($dto->getFile() !== null) {
                $file = $dto->getFile();
                $filename = Str::random(4) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/files/cvs', $filename);
                $files = $filename;
                $paths = url('storage/files/cvs/' . $filename);
            }
            $cv->file = $files;
            $cv->path = $paths;
            $cv->save();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return $cv;
    }
}
