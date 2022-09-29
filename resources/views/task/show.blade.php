@extends('layouts.admin')

@section('title', 'Show Task')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('tasks.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Task Details</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Task Details
                        </h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">User</span>
                                            </td>
                                            <td>
                                                {{ $task->user->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Title</span>
                                            </td>
                                            <td>
                                                {{ $task->title }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Due Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($task->due_date)->format('F j, Y') }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">State</span>
                                            </td>
                                            <td>
                                                {{ $task->state }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Notes</span>
                                            </td>
                                            <td>
                                                {{ $task->notes }}
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12">
            @livewire('task.task-items', ['taskId' => $task->id], key(now()))
        </div>
    </div>
@endsection
