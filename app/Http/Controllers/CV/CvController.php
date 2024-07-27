<?php

namespace App\Http\Controllers\CV;

use App\Domain\CV\Actions\StoreCvAction;
use App\Domain\CV\DTO\StoreCvDTO;
use App\Domain\CV\Models\Cv;
use App\Domain\CV\Repositories\CvRepository;
use App\Filters\CvFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Filters\CvFilterRequest;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CvController extends Controller
{
    /**
     * @var mixed|CvRepository
     */
    public mixed $cvs;

    /**
     * @param CvRepository $cvRepository
     */
    public function __construct(CvRepository $cvRepository)
    {
        $this->cvs = $cvRepository;
    }


//    -------------------------------------------------------------------------     API     --------------------------------------------------------------------------

    /**
     * @param Request $request
     * @param StoreCvAction $action
     * @return JsonResponse
     */
    public function store(Request $request, StoreCvAction $action)
    {
        try {
            $request->validate([
                'vacancy_id' => 'required',
                'email' => 'required|unique:cvs,email',
                'whatsapp' => 'nullable|unique:cvs,whatsapp',
                'fio' => 'required|string',
                'phone' => 'required',
                'birthday' => 'required',
                'sex' => 'required',
                'description' => 'nullable',
                'file' => 'nullable|mimes:pdf,jpeg,jpg,png|max:10240',
                'path' => 'nullable',
            ]);
        } catch (ValidationException $validationException) {
            return response()
                ->json([
                    'status' => false,
                    'message' => $validationException->validator->errors()
                ]);
        }

        try {
            $dto = StoreCvDTO::fromArray($request->all());
            $response = $action->execute($dto);

            return response()
                ->json([
                    'status' => true,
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
//    -------------------------------------------------------------------------     API     --------------------------------------------------------------------------
//    -------------------------------------------------------------------------     DASHBOARD     --------------------------------------------------------------------------

    public function index(CvFilterRequest $request)
    {
        $filter = app()->make(CvFilter::class, ['queryParams' => array_filter($request->validated())]);
        return view('dashboard.cv.index',[
            'cvs' => $this->cvs->paginate($filter)
        ]);
    }

    public function downloadFile($cv_id){
        $file = Cv::find($cv_id);
        $path = public_path('storage/files/cvs/' . $file->file);


        return response()->download($path, $file->url);
    }

    public function checkedCv($cv_id)
    {
        $cv = Cv::find($cv_id);
        $cv->status = 1;
        $cv->update();

        return redirect()->back();
    }

//    -------------------------------------------------------------------------     DASHBOARD     --------------------------------------------------------------------------

}
