<?php

namespace App\Domain\Emails\Actions;

use App\Domain\Emails\DTO\StoreEmailDTO;
use App\Domain\Emails\Models\Email;
use App\Mail\SendMessageEmail;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class StoreEmailAction
{
    /**
     * @param StoreEmailDTO $dto
     * @return Email
     * @throws Exception
     */
    public function execute(StoreEmailDTO $dto): Email
    {
        DB::beginTransaction();
        try {
            $email = new Email();
            $email->email = $dto->getEmail();
            $email->save();

            $data = [
                'email' => $dto->getEmail()
            ];
            Mail::to($dto->getEmail())->send(new SendMessageEmail($data));
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        DB::commit();
        return $email;
    }
}
