@extends('dashboard.layouts.master')
@section('content')
    <div class="card">
        <div class="card-header d-flex align-content-center justify-content-between">
            <h5 class="mb-0">Emaillar ro'yxati</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Email</th>
{{--                        <th>Harakat</th>--}}
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($emails as $email)
                        <tr>
                            <td>{{ ($emails->currentPage() - 1)*$emails->perPage() + ($loop->index + 1) }}</td>
                            <td>{{ $email->email }}</td>
{{--                            <td>--}}
{{--                                <div class="d-flex align-items-center">--}}

{{--                                    <a href="{{ route('dashboard.categories.edit',$category) }}" class="btn btn-sm btn-info"--}}
{{--                                       style="margin-right: 10px;"><i class="ph-pencil"></i></a>--}}
{{--                                    <form action="{{ route('dashboard.categories.destroy',$category) }}" method="post">--}}
{{--                                        @csrf--}}
{{--                                        @method('DELETE')--}}
{{--                                        <button--}}
{{--                                            onclick="return confirm('Siz ushbu categoriyani o\'chirmoqchimisiz?');"--}}
{{--                                            type="submit" class="btn btn-sm btn-danger"><i class="ph-trash"></i>--}}
{{--                                        </button>--}}
{{--                                    </form>--}}
{{--                                </div>--}}
{{--                            </td>--}}
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $emails->links() }}
        </div>
    </div>
@endsection
