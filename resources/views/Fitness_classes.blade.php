@extends('layout')

@section('title', 'Manage Gym Classes')

@section('content')
<div class="container-fluid">

    <div class="row align-items-center g-3 mb-4">
        <div class="col-12 col-md-4">
            <h4 class="mb-1 text-dark fw-bold">Gym Classes</h4>
            <p class="text-muted small mb-0">Manage your fitness classes, view their details, and schedule information.</p>
        </div>
        
        <div class="col-12 col-md-8">
            <div class="d-flex flex-column flex-sm-row justify-content-md-end align-items-sm-center gap-3">
                
                <form action="{{ route('fitness_classes.search') }}" method="GET" class="mb-0 flex-grow-1 flex-sm-grow-0" style="max-width: 350px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted px-3" style="border-radius: 10px 0 0 10px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control border-start-0 ps-0 py-2 bg-white" 
                               placeholder="Search classes..." 
                               value="{{ request('search') }}"
                               style="border-radius: 0 10px 10px 0; font-size: 0.9rem;">
                        
                        @if(request('search'))
                            <a href="{{ route('fitness_classes.table') }}" class="btn btn-light border d-flex align-items-center px-2.5 ms-2 rounded-3" title="Clear Search">
                                <i class="bi bi-x-lg text-secondary"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <button type="button" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#addFitnessClassModal">
                    <i class="bi bi-plus-lg"></i> Add New Fitness Class
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light bg-light text-secondary">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase fs-7 tracking-wider" style="width: 80px;">ID</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Trainer</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Class Name</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Schedule</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Max Capacity</th>
                        <th class="pe-4 py-3 text-uppercase fs-7 tracking-wider text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($data as $fitness_class)
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="badge bg-light text-dark border px-2 py-1.5 rounded-3 fw-semibold">
                                    #{{ $fitness_class->id }}
                                </span>
                            </td>
                            
                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    <i class="bi bi-person text-muted"></i>
                                    {{ $fitness_class->trainer_name }}
                                </div>
                            </td>
                            
                            <td class="py-3 text-secondary">
                                {{ $fitness_class->Class_name }}
                            </td>
                            
                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    <i class="bi bi-clock text-muted"></i>
                                    {{ date('F j, Y, g A', strtotime($fitness_class->Schedule)) }}
                                </div>
                            </td>

                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    {{ $fitness_class->max_capacity }}
                                </div>
                            </td>
                            
                            <td class="pe-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button" 
                                       class="btn btn-sm btn-outline-secondary border-0 px-2.5 py-1.5 rounded-3 hover-bg" 
                                       title="Edit Fitness Class"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#editFitnessClassModal{{ $fitness_class->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    <form action="{{ route('fitness_classes.destroy', $fitness_class->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this fitness class? This cannot be undone.');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 px-2.5 py-1.5 rounded-3 hover-bg" title="Delete Class">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-calendar-x display-5"></i>
                                </div>
                                <h6 class="fw-semibold text-dark mb-1">No Classes Found</h6>
                                <p class="text-muted small mb-0">Get started by creating your very first fitness class schedule record.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(method_exists($data, 'links') && $data->hasPages())
            <div class="card-footer bg-white border-top py-3 px-4">
                {{ $data->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="addFitnessClassModal" tabindex="-1" aria-labelledby="addFitnessClassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addFitnessClassModalLabel">Add New Fitness Class</h5>
                    <p class="text-muted small mb-0">Fill in the fields below to schedule a new gym session.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('fitness_classes.store') }}" method="POST"> 
                @csrf
                <div class="modal-body px-4 py-3">
                    
                    <div class="mb-3">
                        <label for="Trainer_id" class="form-label small fw-bold text-secondary">Assign Instructor</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <select class="form-select bg-light border-start-0 ps-0" id="Trainer_id" name="Trainer_id" required>
                                <option value="" disabled selected hidden>Select an instructor...</option>
                                @foreach($trainers as $instructor)
                                    <option value="{{ $instructor->id }}">{{ $instructor->Name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Class_name" class="form-label small fw-bold text-secondary">Class Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-type"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="Class_name" name="Class_name" placeholder="e.g., Yoga, HIIT, Cardio" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Schedule" class="form-label small fw-bold text-secondary">Schedule Date & Time</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                            <input type="datetime-local" class="form-control bg-light border-start-0 ps-0" id="Schedule" name="Schedule" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="max_capacity" class="form-label small fw-bold text-secondary">Maximum Capacity</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-people"></i></span>
                            <input type="number" class="form-control bg-light border-start-0 ps-0" id="max_capacity" name="max_capacity" placeholder="e.g., 25" min="1" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">Save Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($data as $fitness_class)
<div class="modal fade" id="editFitnessClassModal{{ $fitness_class->id }}" tabindex="-1" aria-labelledby="editFitnessClassModalLabel{{ $fitness_class->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 text-start">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editFitnessClassModalLabel{{ $fitness_class->id }}">Edit Fitness Class</h5>
                    <p class="text-muted small mb-0">Modify fields to update scheduling and capacity restrictions.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('fitness_classes.update', $fitness_class->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="modal-body px-4 py-3">
                    
                    <div class="mb-3">
                        <label for="Trainer_id_{{ $fitness_class->id }}" class="form-label small fw-bold text-secondary">Assign Instructor</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <select class="form-select bg-light border-start-0 ps-0" id="Trainer_id_{{ $fitness_class->id }}" name="Trainer_id" required>
                                @foreach($trainers as $instructor)
                                    <option value="{{ $instructor->id }}" {{ $fitness_class->Trainer_id == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->Name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Class_name_{{ $fitness_class->id }}" class="form-label small fw-bold text-secondary">Class Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-type"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="Class_name_{{ $fitness_class->id }}" name="Class_name" value="{{ $fitness_class->Class_name }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Schedule_{{ $fitness_class->id }}" class="form-label small fw-bold text-secondary">Schedule Date & Time</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                            <input type="datetime-local" class="form-control bg-light border-start-0 ps-0" id="Schedule_{{ $fitness_class->id }}" name="Schedule" value="{{ date('Y-m-d\TH:i', strtotime($fitness_class->Schedule)) }}" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="max_capacity_{{ $fitness_class->id }}" class="form-label small fw-bold text-secondary">Maximum Capacity</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-people"></i></span>
                            <input type="number" class="form-control bg-light border-start-0 ps-0" id="max_capacity_{{ $fitness_class->id }}" name="max_capacity" value="{{ $fitness_class->max_capacity }}" min="1" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">Update Class</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<style>
    .fs-7 { font-size: 0.75rem; font-weight: 600; }
    .tracking-wider { letter-spacing: 0.05em; }
    .table > :not(caption) > * > * { border-bottom-color: rgba(0, 0, 0, 0.04); }
    .table tbody tr { transition: background-color 0.15s ease-in-out; }
    .table tbody tr:hover { background-color: #f8fafc !important; }
    .hover-bg:hover { background-color: rgba(0, 0, 0, 0.04); }
    .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: #f8fafc !important; }
</style>
@endsection