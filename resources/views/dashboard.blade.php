@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4" data-aos="fade-down">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white shadow-lg border-0">
                <div class="card-body py-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-3">
                                <i class="fas fa-user-circle me-3"></i>Welcome back, {{ Auth::user()->name }}!
                            </h2>
                            <p class="card-text mb-4">Ready to conquer your tasks today? Let's make progress together! 🚀</p>
                            <a href="{{ route('tasks.create') }}" class="btn btn-light btn-lg shadow-sm">
                                <i class="fas fa-plus me-2"></i>Create New Task
                            </a>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-tasks fa-5x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Tasks
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->tasks->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Tasks
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->tasks->where('status', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                In Progress
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->tasks->where('status', 'in progress')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-spinner fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Completed
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ Auth::user()->tasks->where('status', 'completed')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Section -->
    @if(Auth::user()->tasks->count() > 0)
    <div class="row mb-4" data-aos="fade-right">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-line me-2"></i>Progress Overview
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $totalTasks = Auth::user()->tasks->count();
                        $completedTasks = Auth::user()->tasks->where('status', 'completed')->count();
                        $progressPercentage = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
                    @endphp

                    <div class="mb-3 d-flex justify-content-between">
                        <span class="font-weight-bold">Overall Progress</span>
                        <span class="font-weight-bold text-primary">{{ number_format($progressPercentage, 1) }}%</span>
                    </div>

                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                             role="progressbar"
                             style="width: {{ $progressPercentage }}%"
                             aria-valuenow="{{ $progressPercentage }}"
                             aria-valuemin="0"
                             aria-valuemax="100">
                            {{ number_format($progressPercentage, 1) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Tasks -->
    <div class="row">
        <div class="col-12" data-aos="fade-left">
            <div class="card shadow">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>Recent Tasks
                    </h5>
                    <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-eye me-1"></i>View All
                    </a>
                </div>
                <div class="card-body">
                    @php
                        $recentTasks = Auth::user()->tasks()->latest()->take(6)->get();
                    @endphp

                    @if($recentTasks->count() > 0)
                        <div class="row">
                            @foreach($recentTasks as $task)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card task-card h-100 shadow-sm border-hover"
                                     onclick="window.location='{{ route('tasks.show', $task) }}'"
                                     style="cursor: pointer; transition: all 0.3s ease;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title text-truncate">{{ $task->title }}</h6>
                                            <span class="badge
                                                @if($task->status == 'completed') bg-success
                                                @elseif($task->status == 'in progress') bg-warning
                                                @else bg-secondary @endif">
                                                {{ ucfirst($task->status) }}
                                            </span>
                                        </div>
                                        <p class="card-text text-muted small">
                                            {{ Str::limit($task->description, 80) }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $task->due_date->format('M d, Y') }}
                                            </small>
                                            @if($task->due_date->isPast() && $task->status != 'completed')
                                                <span class="badge bg-danger animate__animated animate__pulse animate__infinite">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Overdue
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-tasks fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No tasks yet</h4>
                            <p class="text-muted mb-4">Start organizing your work by creating your first task!</p>
                            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-plus me-2"></i>Create First Task
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.border-hover:hover {
    border-color: #007bff !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.progress-bar-animated {
    animation: progress-bar-stripes 1s linear infinite;
}

@keyframes progress-bar-stripes {
    0% { background-position: 1rem 0; }
    100% { background-position: 0 0; }
}

.task-card:hover .card-title {
    color: #007bff;
}

.border-left-primary { border-left: 4px solid #007bff !important; }
.border-left-warning { border-left: 4px solid #ffc107 !important; }
.border-left-info { border-left: 4px solid #17a2b8 !important; }
.border-left-success { border-left: 4px solid #28a745 !important; }
</style>
@endsection
