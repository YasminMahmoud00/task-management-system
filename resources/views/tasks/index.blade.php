@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-list-check me-2 text-primary"></i>My Tasks
                    </h1>
                    <p class="text-muted">Manage and track all your tasks in one place</p>
                </div>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg shadow-sm">
                    <i class="fas fa-plus me-2"></i>New Task
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    <!-- Tasks Table -->
    <div class="row" data-aos="fade-up">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    @if($tasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Task</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        <th>Priority</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tasks as $task)
                                    <tr class="task-row" data-aos="fade-right" data-aos-delay="{{ $loop->index * 100 }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="task-icon me-3">
                                                    <i class="fas fa-tasks text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1 task-title">{{ $task->title }}</h6>
                                                    <small class="text-muted task-desc">
                                                        {{ Str::limit($task->description, 60) }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge status-badge
                                                @if($task->status == 'completed') bg-success
                                                @elseif($task->status == 'in progress') bg-warning
                                                @else bg-secondary @endif">
                                                <i class="fas
                                                    @if($task->status == 'completed') fa-check-circle
                                                    @elseif($task->status == 'in progress') fa-spinner
                                                    @else fa-clock @endif me-1"></i>
                                                {{ ucfirst($task->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="due-date @if($task->due_date->isPast() && $task->status != 'completed') text-danger font-weight-bold @endif">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $task->due_date->format('M d, Y') }}
                                                @if($task->due_date->isPast() && $task->status != 'completed')
                                                    <br><small class="badge bg-danger animate__animated animate__heartBeat animate__infinite">Overdue</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $daysUntilDue = now()->diffInDays($task->due_date, false);
                                                if($daysUntilDue < 0) {
                                                    $priority = 'High';
                                                    $priorityClass = 'danger';
                                                } elseif($daysUntilDue <= 2) {
                                                    $priority = 'Medium';
                                                    $priorityClass = 'warning';
                                                } else {
                                                    $priority = 'Low';
                                                    $priorityClass = 'success';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $priorityClass }}">
                                                {{ $priority }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('tasks.show', $task) }}"
                                                   class="btn btn-info btn-action"
                                                   title="View"
                                                   data-bs-toggle="tooltip">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('tasks.edit', $task) }}"
                                                   class="btn btn-warning btn-action"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-danger btn-action"
                                                            title="Delete"
                                                            data-bs-toggle="tooltip"
                                                            onclick="return confirm('Are you sure you want to delete this task?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5" data-aos="zoom-in">
                            <div class="empty-state">
                                <i class="fas fa-tasks fa-4x text-muted mb-4"></i>
                                <h4 class="text-muted">No tasks found</h4>
                                <p class="text-muted mb-4">You haven't created any tasks yet. Start by creating your first task!</p>
                                <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fas fa-plus me-2"></i>Create Your First Task
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.task-row {
    transition: all 0.3s ease;
}

.task-row:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
}

.task-title {
    transition: color 0.3s ease;
}

.task-row:hover .task-title {
    color: #007bff;
}

.btn-action {
    transition: all 0.3s ease;
}

.btn-action:hover {
    transform: scale(1.1);
}

.status-badge, .due-date {
    transition: all 0.3s ease;
}

.task-row:hover .status-badge {
    transform: scale(1.05);
}

.empty-state {
    padding: 3rem 0;
}

.table-responsive {
    border-radius: 10px;
}

.thead-light {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
</style>

<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Add click animation to buttons
    const buttons = document.querySelectorAll('.btn-action');
    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            this.classList.add('animate__animated', 'animate__bounce');
            setTimeout(() => {
                this.classList.remove('animate__animated', 'animate__bounce');
            }, 1000);
        });
    });
});
</script>
@endsection
