@extends('dashboard.layouts.master')
@section('content')
    <div class="card">
        <form action="{{ route('dashboard.vacancies.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card-header">
                <h5 class="mb-0">Vakansiya qo'shish</h5>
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
                        <option value="">Categoriyani tanlang!</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="title" class="form-label">Vakansiya nomi</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="amount" class="form-label">Vakansiya ish haqi (minimum)</label>
                    <input type="number" class="form-control" name="amount" id="amount" value="{{ old('amount') }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="amount_max" class="form-label">Vakansiya ish haqi (maximum)</label>
                    <input type="number" class="form-control" name="amount_max" id="amount_max" value="{{ old('amount_max') }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="contract_type" class="form-label">Shartnoma turi</label>
                    <input type="text" class="form-control" name="contract_type" id="contract_type"
                           value="{{ old('contract_type') }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="work_trip" class="form-label">Ish safari</label>
                    <input type="text" class="form-control" name="work_trip" id="work_trip"
                           value="{{ old('work_trip') }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="trial_period" class="form-label">Sinov muddati</label>
                    <input type="text" class="form-control" name="trial_period" id="trial_period"
                           value="{{ old('trial_period') }}"/>
                </div>
                <div class="mb-3 col-md-3">
                    <label for="working_time" class="form-label">Ish vaqti</label>
                    <input type="text" class="form-control" name="working_time" id="working_time"
                           placeholder="09:00 - 18:00"
                           value="{{ old('working_time') }}"/>
                </div>

                <div class="mb-3 col-md-4">
                    <label for="short_text" class="form-label">Vakansiya haqida qisqacha</label>
                    <textarea class="form-control" rows="18" cols="6" name="short_text"
                              id="short_text">{{ old('short_text') }}</textarea>
                </div>

                <div class="mb-3 col-md-4">
                    <label for="requirements" class="form-label">Talablar</label>
                    <textarea class="form-control" rows="18" cols="6" name="requirements"
                              id="requirements">
                        - Oliy iqtisodiy/moliyaviy ta'lim;<br>
- Bank sohasida kamida 3 yil ish tajribasi;<br>
- Menejment, moliyaviy tahlil, ma'lumotlarni yig'ish va qayta ishlash sohasida kuchli rivojlangan Hard-ko'nikmalar;<br>
- Analitik fikrlash, jamoada ishlash, muloqot qilish qobiliyati, samimiylik, intizom, moslashuvchanlik. Etakchilik fazilatlariga ustunlik beriladi.<br>
                    </textarea>
                </div>

                <div class="mb-3 col-md-4">
                    <label for="tasks" class="form-label">Takliflar</label>
                    <textarea class="form-control" rows="18" cols="6" name="tasks"
                              id="tasks">- Hisobot tizimlarini ishlab chiqish va boshqarish. <br>
- Ma'lumotlar tahlili: tendentsiyalarni aniqlash, kelajakdagi voqealarni bashorat qilish va biznes jarayonlarini takomillashtirish bo'yicha tavsiyalar berish uchun katta hajmdagi ma'lumotlarni tahlil qiling.<br>
- Hisobot: hisobotlarni tayyorlash va ichki va tashqi tomonlarga taqdim etish, shu jumladan moliyaviy hisobotlar, natijalar to'g'risidagi hisobotlar, tahliliy sharhlar va boshqalar.<br></textarea>

                </div>


                <div class="mb-3 col-md-6">
                    <h3>Ish tajribasi</h3>
                    <div class=" d-flex align-items-center justify-content-start">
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
                    </div>
                </div>

                <div class="mb-3 col-md-6">
                    <h3>Banlik turi</h3>
                    <div class=" d-flex align-items-center justify-content-start">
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
@push('scripts')

@endpush
