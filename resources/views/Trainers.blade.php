@extends('layout')

@section('title', 'Manage Gym trainers')

@section('content')
<div class="container-fluid">

    <div class="row align-items-center g-3 mb-4">
        <div class="col-12 col-md-4">
            <h4 class="mb-1 text-dark fw-bold">Gym trainers</h4>
            <p class="text-muted small mb-0">Manage your trainers, view their details, and contact information.</p>
        </div>
        
        <div class="col-12 col-md-8">
            <div class="d-flex flex-column flex-sm-row justify-content-md-end align-items-sm-center gap-3">
                
                <form action="{{ route('trainers.search') }}" method="GET" class="mb-0 flex-grow-1 flex-sm-grow-0" style="max-width: 350px;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted px-3" style="border-radius: 10px 0 0 10px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control border-start-0 ps-0 py-2 bg-white" 
                               placeholder="Search by city or address..." 
                               value="{{ request('search') }}"
                               style="border-radius: 0 10px 10px 0; font-size: 0.9rem;">
                        
                        @if(request('search'))
                            <a href="{{ route('trainers.search') }}" class="btn btn-light border d-flex align-items-center px-2.5 ms-2 rounded-3" title="Clear Search">
                                <i class="bi bi-x-lg text-secondary"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <button type="button" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#addTrainerModal">
                    <i class="bi bi-plus-lg"></i> Add New Trainer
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
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Branch</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Name</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Specialization</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Hire_date</th>
                        <th class="pe-4 py-3 text-uppercase fs-7 tracking-wider text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($data as $trainers)
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="badge bg-light text-dark border px-2 py-1.5 rounded-3 fw-semibold">
                                    #{{ $trainers->id }}
                                </span>
                            </td>
                            
                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    <i class="bi bi-building text-muted"></i>
                                    {{ $trainers->branch_info }}
                                </div>
                            </td>
                            
                            <td class="py-3 text-secondary">
                                {{ $trainers->Name }}
                            </td>
                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    {{ $trainers->Specialization }}
                                </div>
                            </td>

                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    {{ $trainers->Hire_date }}
                                </div>
                            </td>
                            
                            <td class="pe-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="#" 
                                       class="btn btn-sm btn-outline-secondary border-0 px-2.5 py-1.5 rounded-3 hover-bg" 
                                       title="Edit Trainers"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#editTrainerModal{{ $trainers->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('trainers.destroy', $trainers->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this location? This cannot be undone.');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 px-2.5 py-1.5 rounded-3 hover-bg" title="Delete Branch">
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
                                    <i class="bi bi-geo text-secondary display-5"></i>
                                </div>
                                <h6 class="fw-semibold text-dark mb-1">No Trainers Found</h6>
                                <p class="text-muted small mb-0">Get started by creating your very first fitness club location details.</p>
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

<div class="modal fade" id="addTrainerModal" tabindex="-1" aria-labelledby="addTrainerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addTrainerModalLabel">Add New Trainer</h5>
                    <p class="text-muted small mb-0">Fill in the fields below to add a new trainer.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('trainers.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 py-3">
                    
                    <div class="mb-3">
                        <label for="branch_id" class="form-label small fw-bold text-secondary">Assign Gym Location</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-building"></i></span>
                            <select class="form-select bg-light border-start-0 ps-0" id="branch_id" name="Branch_id" required>
                                <option value="" disabled selected hidden>Select an operating branch...</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->City }} - {{ $branch->Address }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Name" class="form-label small fw-bold text-secondary">Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="Name" name="Name" placeholder="Charles jay ..." required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Specialization" class="form-label small fw-bold text-secondary">Specialization</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-award"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="Specialization" name="Specialization" placeholder="e.g. Personal Training" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="hire_date" class="form-label small fw-bold text-secondary">Hire Date</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar"></i></span>
                            <input type="date" class="form-control bg-light border-start-0 ps-0" id="hire_date" name="Hire_date" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">Save Trainer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($data as $trainers)
<div class="modal fade" id="editTrainerModal{{ $trainers->id }}" tabindex="-1" aria-labelledby="editTrainerModalLabel{{ $trainers->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 text-start">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editTrainerModalLabel{{ $trainers->id }}">Edit Trainer</h5>
                    <p class="text-muted small mb-0">Modify the fields below to update the trainer profile.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('trainers.update', $trainers->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Required by Laravel for updating data records --}}
                
                <div class="modal-body px-4 py-3">
                    
                    <div class="mb-3">
                        <label for="branch_id_{{ $trainers->id }}" class="form-label small fw-bold text-secondary">Assign Gym Location</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-building"></i></span>
                            <select class="form-select bg-light border-start-0 ps-0" id="branch_id_{{ $trainers->id }}" name="Branch_id" required>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $trainers->Branch_id == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->City }} - {{ $branch->Address }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Name_{{ $trainers->id }}" class="form-label small fw-bold text-secondary">Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="Name_{{ $trainers->id }}" name="Name" value="{{ $trainers->Name }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="Specialization_{{ $trainers->id }}" class="form-label small fw-bold text-secondary">Specialization</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-award"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="Specialization_{{ $trainers->id }}" name="Specialization" value="{{ $trainers->Specialization }}" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="Hire_date_{{ $trainers->id }}" class="form-label small fw-bold text-secondary">Hire Date</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar"></i></span>
                            <input type="date" class="form-control bg-light border-start-0 ps-0" id="Hire_date_{{ $trainers->id }}" name="Hire_date" value="{{ $trainers->Hire_date }}" required>
                        </div>
                    </div>

                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">Update Trainer</button>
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

    .table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: #f8fafc !important; 
    }
</style>
@endsection