@extends('dashboard.layouts.master')
@section('content')
    <form action="{{ route('dashboard.vacancies.index') }}" id="filtr_card"
          @if(count(request()->all()) == 0) style="display:none" @endif method="GET">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Filtr</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <label for="category_id">Yo'nalish</label><br>
                        <select id="category_id" name="category_id"
                                class="form-control">
                            <option value="">Kategoriyani tanlang!</option>
                            @foreach($categories as $category)
                                @if(request()->category_id == $category->id)
                                    <option selected value="{{$category->id}}">{{ $category->title }}</option>
                                @endif
                                <option value="{{$category->id}}">{{ $category->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="title">Vakansiya nomi</label><br>
                        <input type="search" value="{{ request()->title }}" class="form-control" name="title" id="title"
                               placeholder="Search..."/>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">Qidirish <i class="ph-arrows-clockwise ms-2"></i>
                </button>
            </div>
        </div>
    </form>
    <div class="card">
        <div class="card-header d-flex align-content-center justify-content-between">
            <h5 class="mb-0">Vakansiyalar ro'yxati</h5>
            <div>
                <a href="{{ route('dashboard.vacancies.create') }}" class="btn btn-sm btn-success">Qo'shish</a>
                <button id="filtr" type="button" class="btn btn-primary btn-sm">Filter</button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Categoriya</th>
                        <th>Vakansiya nomi</th>
                        <th>Qisqa ma'lumot</th>
                        <th>Ish tajribasi</th>
                        <th>Bandlik turi</th>
                        <th>Talablar</th>
                        <th>Vazifalar</th>
                        {{--                        <th>Shartnoma turi</th>--}}
                        {{--                        <th>Ish safari</th>--}}
                        <th>Sinov muddati</th>
                        <th>Ish vaqti</th>
                        <th>Harakat</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($vacancies as $key => $vacancy)
                        <tr>
                            <td>{{ ($vacancies->currentPage() - 1)*$vacancies->perPage() + ($loop->index + 1) }}</td>
                            <td>{{ $vacancy->category->title }}</td>
                            <td>{{ $vacancy->title }}</td>
                            <td data-bs-toggle="modal" data-bs-target="#modal_short_text_{{ $key }}"
                                style="cursor: pointer; font-weight: bold">
                                {!! \Illuminate\Support\Str::limit($vacancy->short_text, 80, $end='...') !!}
                                <div id="modal_short_text_{{ $key }}" class="modal fade" tabindex="-1"
                                     aria-hidden="true"
                                     style="display: none;">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Qisqa ma'lumot</h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <p>{!! $vacancy->short_text !!}</p>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link" data-bs-dismiss="modal">
                                                    Yopish
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($vacancy->job_experience == 1)
                                    Har qanday tajriba
                                @elseif($vacancy->job_experience == 2)
                                    Amaliyot
                                @elseif($vacancy->job_experience == 3)
                                    Masofadan ishlash
                                @elseif($vacancy->job_experience == 4)
                                    Pedagogik ish staji
                                @endif
                            </td>
                            <td>
                                @if($vacancy->type == 1)
                                    To'liq kunlik ish
                                @elseif($vacancy->type == 2)
                                    Vaqtinchalik
                                @elseif($vacancy->type == 3)
                                    Yarim kunlik
                                @endif
                            </td>
                            <td data-bs-toggle="modal" data-bs-target="#modal_requirements_{{ $key }}"
                                style="cursor: pointer; font-weight: bold">
                                {!! \Illuminate\Support\Str::limit($vacancy->requirements, 80, $end='...') !!}
                                <div id="modal_requirements_{{ $key }}" class="modal fade" tabindex="-1"
                                     aria-hidden="true"
                                     style="display: none;">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Talablar</h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <p>{!! $vacancy->requirements !!}</p>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link" data-bs-dismiss="modal">
                                                    Yopish
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td data-bs-toggle="modal" data-bs-target="#modal_tasks_{{ $key }}"
                                style="cursor: pointer; font-weight: bold">
                                {!! \Illuminate\Support\Str::limit($vacancy->tasks, 80, $end='...') !!}
                                <div id="modal_tasks_{{ $key }}" class="modal fade" tabindex="-1" aria-hidden="true"
                                     style="display: none;">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Vazifalar</h5>
                                                <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <p>{!! $vacancy->tasks !!}</p>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-link" data-bs-dismiss="modal">
                                                    Yopish
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            {{--                            <td>{{ $vacancy->contract_type }}</td>--}}
                            {{--                            <td>{{ $vacancy->work_trip }}</td>--}}
                            <td>{{ $vacancy->trial_period }}</td>
                            <td>{{ $vacancy->working_time }}</td>
                            <td>
                                <div class="d-flex align-items-center">

                                    <a href="{{ route('dashboard.vacancies.edit',$vacancy) }}"
                                       class="btn btn-sm btn-info"
                                       style="margin-right: 10px;"><i class="ph-pencil"></i></a>
                                    <form action="{{ route('dashboard.vacancies.destroy',$vacancy) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            onclick="return confirm('Siz ushbu vakansiyani o\'chirmoqchimisiz?');"
                                            type="submit" class="btn btn-sm btn-danger"><i class="ph-trash"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('dashboard.vacancies.updateStatus',$vacancy) }}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="btn btn-sm {{ $vacancy->status == 0 ? 'btn-success' : 'btn-warning' }}"
                                                style="margin-left:7px;">

                                            @if($vacancy->status == 0)
                                                <i class="ph-eye"></i>
                                            @else
                                                <i class="ph-eye-slash"></i>
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $vacancies->links() }}
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        $(document).ready(function () {
            $("#filtr").click(function () {
                $("#filtr_card").slideToggle("slow");
            });
        });

    </script>
@endpush
