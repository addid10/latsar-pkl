<div class="card">
    <h6 class="card-header">{{ $tableName }}</h6>
    <div class="table-responsive {{ $tableWrap ?? 'text-nowrap' }} m-3">
        <table class="table table-hover small" id="{{ $tableId }}">
            <thead>
                <tr>
                    @foreach($columns as $column)
                    <th scope="col" data-priority="{{$loop->iteration}}}">
                        {{$column}}
                    </th>
                    @endforeach
                </tr>
            </thead>
        </table>
    </div>
</div>
