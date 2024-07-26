@extends('dashboard.layouts.master')
@section('content')
    <form action="{{ route('dashboard.cv.index') }}" id="filtr_card"
          @if(count(request()->all()) == 0) style="display:none" @endif method="GET">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Filtr</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <label for="vacancy">Vakansiya nomi</label><br>
                        <input type="search" value="{{ request()->vacancy }}" class="form-control" name="vacancy" id="vacancy"
                               placeholder="Search..."/>
                    </div>
                    <div class="col-lg-6">
                        <label for="fio">FIO</label><br>
                        <input type="search" value="{{ request()->fio }}" class="form-control" name="fio" id="fio"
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
            <h5 class="mb-0">Cvlar ro'yxati</h5>
            <div>
                <button id="filtr" type="button" class="btn btn-primary btn-sm">Filter</button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Vakansiya</th>
                        <th>FIO</th>
                        <th>Telegram username</th>
                        <th>Phone</th>
                        <th>Birthday</th>
                        <th>Jinsi</th>
                        <th>Qisqacha ma'lumot</th>
                        <th>Kelib tushgan vaqti</th>
                        <th>Status</th>
                        <th>CV fayl</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cvs as $cv)
                        <tr>
                            <td>{{ ($cvs->currentPage() - 1)*$cvs->perPage() + ($loop->index + 1) }}</td>
                            <td>{{ $cv->vacancy->title }}</td>
                            <td>{{ $cv->fio }}</td>
                            <td>{{ $cv->email }}</td>
                            <td>{{ $cv->phone }}</td>
                            <td>{{ $cv->birthday }}</td>
                            <td>{{ $cv->sex }}</td>
                            <td>{{ $cv->description ?? 'Bo\'sh' }}</td>
                            <td>{{ $cv->created_at }}</td>
                            @if($cv->status == 0)
                                <td class="text-warning fw-bold">
                                    <a href="{{ route('dashboard.cv.check',$cv->id) }}" class="btn btn-info rounded-pill p-2 mx-2"><i class="ph-eye"></i></a>
                                </td>
                            @else
                                <td class="text-success fw-bold">Ko'rildi <i class="ph-checks"></i></td>
                            @endif
                            @if($cv->file != null)
                                <td>
                                    <a href="{{ route('dashboard.cv.download',$cv->id) }}"
                                       class="btn-sm btn-flat-danger rounded-pill p-2 mx-2">
                                        <i class="ph-download-simple ph-2x m-1"></i>
                                    </a>
                                </td>
                            @else
                                <td class="text-warning">Biriktirilmagan!</td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $cvs->links() }}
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
