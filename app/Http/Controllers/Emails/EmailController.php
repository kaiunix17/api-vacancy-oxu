<?php

namespace App\Http\Controllers\Emails;

use App\Domain\Emails\Actions\StoreEmailAction;
use App\Domain\Emails\DTO\StoreEmailDTO;
use App\Domain\Emails\Repositories\EmailRepository;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmailController extends Controller
{
    /**
     * @var mixed|EmailRepository
     */
    public mixed $emails;

    /**
     * @param EmailRepository $emailRepository
     */
    public function __construct(EmailRepository $emailRepository)
    {
        $this->emails = $emailRepository;
    }

    /**
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function index()
    {
        return view('dashboard.emails.index', [
            'emails' => $this->emails->paginate()
        ]);
    }

    public function store(Request $request, StoreEmailAction $action)
    {
        try {
            $request->validate([
                'email' => 'required|email|unique:emails,email'
            ]);
        } catch (ValidationException $validationException) {
            return response()
                ->json([
                    'status' => false,
                    'message' => $validationException->validator->errors()
                ]);
        }

        try {
            $dto = StoreEmailDTO::fromArray($request->all());
            $response = $action->execute($dto);
            return response()
                ->json([
                    'status' => true,
                    'message' => 'Email saved.',
                    'data' => $response
                ]);
        } catch (Exception $exception) {
            return response()
                ->json([
                    'status' => false,
                    'message' => $exception->getMessage()
                ]);
        }
    }
}
