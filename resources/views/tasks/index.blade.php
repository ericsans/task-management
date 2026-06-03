@extends('layouts.default')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
                <h4 class="mb-sm-0">Tasks</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Tasks</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">
                                <i class="ri-list-check align-bottom me-1"></i> Task List
                            </h5>
                        </div>
                        <div class="col-sm-auto">
                            <div class="d-flex gap-1 flex-wrap">
                                 <a href="{{ route('tasks.create', request()->query()) }}" class="btn btn-success add-btn">
                                    <i class="ri-add-line align-bottom me-1"></i> Add Task
                                 </a>

                                <a href="{{ route('home') }}" class="btn btn-danger w-sm">Home</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div>
                        <div class="table-responsive table-card mb-1">
                            <table class="table table-nowrap align-middle">
                                <thead class="text-muted table-light">
                                    <tr class="text-uppercase">
                                        <th width="1%"></th>
                                        <th>Project</th>
                                        <th>Name</th>
                                        <th>
                                            @php
                                                $sortDirection = request('sortDirection') === 'asc' ? 'desc' : 'asc';
                                            @endphp
                                            @if ($tasks->isEmpty())
                                                Priority
                                            @else
                                                <a href="{{ route('tasks.index', array_merge(request()->except(['sort', 'sortDirection']), ['sort' => 'priority', 'sortDirection' => $sortDirection])) }}">
                                                    Priority
                                                    @if(request('sort') === 'priority' && request('sortDirection'))
                                                        {{ $sortDirection === 'desc' ? '▼' : '▲' }}
                                                    @endif
                                                </a>
                                            @endif
                                        </th>
                                        <th>Timestamp</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <form method="GET" action="{{ route('tasks.index') }}">
                                        <tr>
                                            <td></td>
                                            <td>
                                                <select name="projectId" id="projectId" class="form-control" required>
                                                    <option value="">-- Select Project --</option>
                                                    @foreach($projects as $project)
                                                        <option value="{{ $project->id }}" {{ request('projectId') == $project->id ? 'selected' : '' }}>
                                                            {{ $project->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <button type="submit" class="btn btn-soft-info btn-icon waves-effect waves-light material-shadow-none">
                                                    <i class="ri-filter-line fs-16"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </form>
                                    @forelse($tasks as $task)
                                        <tr class="sortable" id="{{ $task->id }}" style="cursor: move">
                                            <td><span class="ri-drag-move-2-fill"></td>
                                            <td>{{ $task->project->name }}</td>
                                            <td>{{ $task->name }}</td>
                                            <td class="task-priority">{{ $task->priority }}</td>
                                            <td>{{ $task->created_at->format('d M, Y') }}</td>
                                            <td>
                                                <ul class="list-inline hstack gap-2 mb-0">
                                                    <li>
                                                        <a href="{{ route('tasks.edit', [$task->id] + request()->query()) }}" class="text-primary d-inline-block edit-item-btn">
                                                            <i class="ri-pencil-fill fs-16"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class="text-danger d-inline-block remove-item-btn" onclick="event.preventDefault(); if (confirm('Are you sure you want to delete this task?')) { document.getElementById('delete-form-{{ $task->id }}').submit(); }">
                                                            <i class="ri-delete-bin-5-fill fs-16"></i>
                                                        </a>

                                                        <form id="delete-form-{{ $task->id }}" action="{{ route('tasks.delete', [$task->id] + request()->query()) }}" method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Please Select Project</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js-script')
    <script>
        $(function() {
            $('.table > tbody').sortable({
                items: 'tr.sortable',
                helper: fixWidthHelper,
                update: function(event, ui) {
                    var orderedIds = $(this).sortable("toArray");
                    $.ajax({
                        url: "{{ route('tasks.reorder') }}",
                        type: "POST",
                        data: { ids: orderedIds },
                        success: function (xhr) {
                            $('.table > tbody > tr.sortable').each(function(index) {
                                $(this).find('.task-priority').text(index + 1);
                            });
                        },
                        error: function (xhr) {
                            alert('error');
                        }
                    });
                }
            });

            function fixWidthHelper(e, ui) {
                ui.children().each(function() {
                    $(this).width($(this).width());
                });
                return ui;
            }
        });
    </script>
@endsection
