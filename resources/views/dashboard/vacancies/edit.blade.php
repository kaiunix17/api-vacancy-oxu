@extends('dashboard.layouts.master')
@section('content')
    <div class="card">
        <form action="{{ route('dashboard.vacancies.update',$vacancy) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-header">
                <h5 class="mb-0">Vakansiyani tahrirlash</h5>
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger">{{$error}}</div>
                    @endforeach
                @endif
            </div>

            <div class="card-body row">
                <div class="mb-3 col-md-3">
                    <label for="category_id" class="form-label">Categoriyani tanlang</label>
                    <select name="category_id" id="category_id" class="form-control">
                        @foreach($categories as $category)
                            @if($category->id == $vacancy->category_id)
                                <option selected value="{{ $category->id }}">{{ $category->title }}</option>
                            @else
                                <option value="{{ $category->id }}">{{ $category->title }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="title" class="form-label">Vakansiya nomi</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ $vacancy->title }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="amount" class="form-label">Vakansiya ish haqi (minimum)</label>
                    <input type="number" class="form-control" name="amount" id="amount" value="{{ $vacancy->amount }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="amount_max" class="form-label">Vakansiya ish haqi (maximum)</label>
                    <input type="number" class="form-control" name="amount_max" id="amount_max" value="{{ $vacancy->amount_max }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="contract_type" class="form-label">Shartnoma turi</label>
                    <input type="text" class="form-control" name="contract_type" id="contract_type"
                           value="{{ $vacancy->contract_type }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="work_trip" class="form-label">Ish safari</label>
                    <input type="text" class="form-control" name="work_trip" id="work_trip"
                           value="{{ $vacancy->work_trip }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="trial_period" class="form-label">Sinov muddati</label>
                    <input type="text" class="form-control" name="trial_period" id="trial_period"
                           value="{{ $vacancy->trial_period }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="working_time" class="form-label">Ish vaqti</label>
                    <input type="text" class="form-control" name="working_time" id="working_time"
                           placeholder="09:00 - 18:00"
                           value="{{ $vacancy->working_time }}"/>
                </div>

                <div class="mb-3 col-md-4">
                    <label for="short_text" class="form-label">Vakansiya haqida qisqacha</label>
                    <textarea class="form-control" rows="10" cols="3" name="short_text"
                              id="short_text">{{ $vacancy->short_text }}</textarea>
                </div>

                <div class="mb-3 col-md-4">
                    <label for="requirements" class="form-label">Talablar</label>
                    <textarea class="form-control" rows="10" cols="3" name="requirements"
                              id="requirements">{{ $vacancy->requirements }}</textarea>
                </div>

                <div class="mb-3 col-md-4">
                    <label for="tasks" class="form-label">Takliflar</label>
                    <textarea class="form-control" rows="10" cols="3" name="tasks"
                              id="tasks">{{ $vacancy->tasks }}</textarea>
                </div>


                <div class="mb-3 col-md-6">
                    <h3>Banlik turi</h3>
                    <div class=" d-flex align-items-center justify-content-start">
                        @if($vacancy->job_type == 1)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="full_work" checked>
                                <label class="form-check-label" for="full_work">To'liq kunlik ish</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="temporary">
                                <label class="form-check-label" for="temporary">Vaqtinchalik</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="half_day">
                                <label class="form-check-label" for="half_day">Yarim kunlik</label>
                            </div>
                        @elseif($vacancy->job_type == 2)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="full_work" checked="">
                                <label class="form-check-label" for="full_work">To'liq kunlik ish</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="temporary" checked>
                                <label class="form-check-label" for="temporary">Vaqtinchalik</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="half_day">
                                <label class="form-check-label" for="half_day">Yarim kunlik</label>
                            </div>
                        @elseif($vacancy->job_type == 3)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="full_work" checked="">
                                <label class="form-check-label" for="full_work">To'liq kunlik ish</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="temporary">
                                <label class="form-check-label" for="temporary">Vaqtinchalik</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="half_day" checked>
                                <label class="form-check-label" for="half_day">Yarim kunlik</label>
                            </div>
                        @else
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="full_work" checked="">
                                <label class="form-check-label" for="full_work">To'liq kunlik ish</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="temporary">
                                <label class="form-check-label" for="temporary">Vaqtinchalik</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_type" type="radio"
                                       class="form-check-input form-check-input-success" id="half_day">
                                <label class="form-check-label" for="half_day">Yarim kunlik</label>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mb-3 col-md-6">
                    <h3>Ish tajribasi</h3>
                    <div class=" d-flex align-items-center justify-content-start">
                        @if($vacancy->job_experience == 1)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_stage" checked="">
                                <label class="form-check-label" for="another_stage">Har qanday tajriba</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="practica">
                                <label class="form-check-label" for="practica">Amaliyot</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="remote">
                                <label class="form-check-label" for="remote">Masofadan ishlash</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="4" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_pedagogy">
                                <label class="form-check-label" for="another_pedagogy">Pedagogik ish staji</label>
                            </div>
                        @elseif($vacancy->job_experience == 2)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_stage" checked="">
                                <label class="form-check-label" for="another_stage">Har qanday tajriba</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="practica" checked>
                                <label class="form-check-label" for="practica">Amaliyot</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="remote">
                                <label class="form-check-label" for="remote">Masofadan ishlash</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="4" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_pedagogy">
                                <label class="form-check-label" for="another_pedagogy">Pedagogik ish staji</label>
                            </div>
                        @elseif($vacancy->job_experience == 3)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_stage">
                                <label class="form-check-label" for="another_stage">Har qanday tajriba</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="practica">
                                <label class="form-check-label" for="practica">Amaliyot</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="remote" checked>
                                <label class="form-check-label" for="remote">Masofadan ishlash</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="4" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_pedagogy">
                                <label class="form-check-label" for="another_pedagogy">Pedagogik ish staji</label>
                            </div>
                        @elseif($vacancy->job_experience == 4)
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_stage">
                                <label class="form-check-label" for="another_stage">Har qanday tajriba</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="practica">
                                <label class="form-check-label" for="practica">Amaliyot</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="remote">
                                <label class="form-check-label" for="remote">Masofadan ishlash</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="4" name="job_experience" type="radio" checked=""
                                       class="form-check-input form-check-input-success" id="another_pedagogy">
                                <label class="form-check-label" for="another_pedagogy">Pedagogik ish staji</label>
                            </div>
                        @else
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="1" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_stage">
                                <label class="form-check-label" for="another_stage">Har qanday tajriba</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="2" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="practica">
                                <label class="form-check-label" for="practica">Amaliyot</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="3" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="remote">
                                <label class="form-check-label" for="remote">Masofadan ishlash</label>
                            </div>
                            <div class="form-check form-switch mb-2" style="margin-right: 30px">
                                <input value="4" name="job_experience" type="radio"
                                       class="form-check-input form-check-input-success" id="another_pedagogy">
                                <label class="form-check-label" for="another_pedagogy">Pedagogik ish staji</label>
                            </div>
                        @endif
                    </div>
                </div>


            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">Saqlash <i class="ph-paper-plane-tilt ms-2"></i>
                </button>
            </div>
        </form>
    </div>
@endsection
