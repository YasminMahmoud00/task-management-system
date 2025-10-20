@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Task Details</span>
                    <div>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Title:</div>
                        <div class="col-md-8">{{ $task->title }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Description:</div>
                        <div class="col-md-8">{{ $task->description }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Status:</div>
                        <div class="col-md-8">
                            <span class="badge
                                @if($task->status == 'completed') bg-success
                                @elseif($task->status == 'in progress') bg-warning
                                @else bg-secondary @endif">
                                {{ ucfirst($task->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Due Date:</div>
                        <div class="col-md-8">
                            {{ $task->due_date->format('F d, Y') }}
                            @if($task->due_date->isPast() && $task->status != 'completed')
                                <span class="badge bg-danger">Overdue</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Created:</div>
                        <div class="col-md-8">{{ $task->created_at->format('M d, Y H:i') }}</div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 fw-bold">Last Updated:</div>
                        <div class="col-md-8">{{ $task->updated_at->format('M d, Y H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
