<?php

namespace App\Http\Controllers\Vacancies;

use App\Domain\Categories\Repositories\CategoryRepository;
use App\Domain\Vacancies\Actions\StoreVacancyAction;
use App\Domain\Vacancies\Actions\UpdateVacancyAction;
use App\Domain\Vacancies\DTO\StoreVacancyDTO;
use App\Domain\Vacancies\DTO\UpdateVacancyDTO;
use App\Domain\Vacancies\Models\Vacancy;
use App\Domain\Vacancies\Repositories\VacancyRepository;
use App\Filters\VacancyFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Filters\VacancyFilterRequest;
use Exception;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    /**
     * @var mixed|VacancyRepository
     */
    public mixed $vacancies;

    /**
     * @var mixed
     */
    public mixed $categories;

    /**
     * @param VacancyRepository $vacancyRepository
     * @param CategoryRepository $categoryRepository
     */
    public function __construct(VacancyRepository $vacancyRepository, CategoryRepository $categoryRepository)
    {
        $this->vacancies = $vacancyRepository;
        $this->categories = $categoryRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(VacancyFilterRequest $request)
    {
        $filter = app()->make(VacancyFilter::class, ['queryParams' => array_filter($request->validated())]);
        return view('dashboard.vacancies.index', [
            'vacancies' => $this->vacancies->paginate($filter),
            'categories' => $this->categories->getAll()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.vacancies.create',[
            'categories' => $this->categories->getAll()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, StoreVacancyAction $action)
    {
//        dd($request->all());
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'short_text' => 'required',
            'job_experience' => 'required',
            'job_type' => 'required',
            'requirements' => 'nullable',
            'tasks' => 'nullable',
            'contract_type' => 'nullable',
            'work_trip' => 'nullable',
            'trial_period' => 'nullable',
            'working_time' => 'nullable',
            'amount' => 'nullable',
        ]);

        try {
            $dto = StoreVacancyDTO::fromArray($request->all());
            $action->execute($dto);
        } catch (Exception $exception) {
            return redirect()->back();
        }

        return redirect()->route('dashboard.vacancies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vacancy $vacancy)
    {
        return view('dashboard.vacancies.edit',[
            'vacancy' => $vacancy,
            'categories' => $this->categories->getAll()
        ]);
    }

    public function updateStatus(Request $request, Vacancy $vacancy)
    {
        $vacancy->status = $vacancy->status == 0 ? 1 : 0;
        $vacancy->save();

        return redirect()->back()->with('success', 'Vakansiya statusi yangilandi!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacancy $vacancy, UpdateVacancyAction $action)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'short_text' => 'required',
            'job_experience' => 'required',
            'job_type' => 'required',
            'requirements' => 'nullable',
            'tasks' => 'nullable',
            'contract_type' => 'nullable',
            'work_trip' => 'nullable',
            'trial_period' => 'nullable',
            'working_time' => 'nullable',
            'amount' => 'nullable',
        ]);

        try {
            $request->merge([
                'vacancy' => $vacancy
            ]);
            $dto = UpdateVacancyDTO::fromArray($request->all());
            $action->execute($dto);
        } catch (Exception $exception) {
            return redirect()->back();
        }

        return redirect()->route('dashboard.vacancies.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return redirect()->back();
    }

    //    ----------------------------------------------------------------------    API     --------------------------------------------------------------------------

    public function getAllVacancyPaginate(VacancyFilterRequest $request)
    {
        $filter = app()->make(VacancyFilter::class, ['queryParams' => array_filter($request->validated())]);
        return response()
            ->json([
                'status' => true,
                'count_vacancies' => $this->vacancies->countVacancies($filter),
                'data' => $this->vacancies->paginateData($filter)
            ]);
    }

    public function getAllVacancyForCategory($category_id)
    {
        return response()
            ->json([
                'status' => true,
                'data' => $this->vacancies->getAllVacancyForCategory($category_id)
            ]);
    }

//    ----------------------------------------------------------------------    API     --------------------------------------------------------------------------
}
