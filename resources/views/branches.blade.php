@extends('layout')

@section('title', 'Manage Gym Branches')

@section('content')
<div class="container-fluid">
    
    <div class="row align-items-center g-3 mb-4">
        <div class="col-12 col-md-4">
            <h4 class="mb-1 text-dark fw-bold">Gym Branches</h4>
            <p class="text-muted small mb-0">Manage your locations, view addresses, and contact details.</p>
        </div>
        
        <div class="col-12 col-md-8">
            <div class="d-flex flex-column flex-sm-row justify-content-md-end align-items-sm-center gap-3">
                
                <form action="{{ route('branches.search') }}" method="GET" class="mb-0 flex-grow-1 flex-sm-grow-0" style="max-width: 350px;">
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
                            <a href="{{ route('branches.search') }}" class="btn btn-light border d-flex align-items-center px-2.5 ms-2 rounded-3" title="Clear Search">
                                <i class="bi bi-x-lg text-secondary"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <button type="button" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#addBranchModal">
                    <i class="bi bi-plus-lg"></i> Add New Branch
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
                        <th class="py-3 text-uppercase fs-7 tracking-wider">City</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Address</th>
                        <th class="py-3 text-uppercase fs-7 tracking-wider">Phone Number</th>
                        <th class="pe-4 py-3 text-uppercase fs-7 tracking-wider text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($data as $branch)
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="badge bg-light text-dark border px-2 py-1.5 rounded-3 fw-semibold">
                                    #{{ $branch->id }}
                                </span>
                            </td>
                            
                            <td class="py-3">
                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                    <i class="bi bi-building text-muted"></i>
                                    {{ $branch->City }}
                                </div>
                            </td>
                            
                            <td class="py-3 text-secondary">
                                {{ $branch->Address }}
                            </td>
                            
                            <td class="py-3">
                                @if($branch->phone_number)
                                    <span class="text-dark d-flex align-items-center gap-1.5 small">
                                        <i class="bi bi-telephone text-muted"></i>
                                        {{ $branch->phone_number }}
                                    </span>
                                @else
                                    <span class="text-muted small italic">Not provided</span>
                                @endif
                            </td>
                            
                            <td class="pe-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="#" 
                                       class="btn btn-sm btn-outline-secondary border-0 px-2.5 py-1.5 rounded-3 hover-bg" 
                                       title="Edit Branch"
                                       data-bs-toggle="modal" 
                                       data-bs-target="#editBranchModal{{ $branch->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('branches.destroy', $branch->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this location? This cannot be undone.');" class="d-inline">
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
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-geo text-secondary display-5"></i>
                                </div>
                                <h6 class="fw-semibold text-dark mb-1">No Branches Found</h6>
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

<div class="modal fade" id="addBranchModal" tabindex="-1" aria-labelledby="addBranchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addBranchModalLabel">Add New Gym Branch</h5>
                    <p class="text-muted small mb-0">Fill in the fields below to open a new fitness location.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('branches.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="city" class="form-label small fw-bold text-secondary">City Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-building"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="city" name="City" placeholder="e.g. New York" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label small fw-bold text-secondary">Street Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="address" name="Address" placeholder="e.g. 123 Broadway St" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="phone_number" class="form-label small fw-bold text-secondary">Phone Number (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-telephone"></i></span>
                            <input type="tel" class="form-control bg-light border-start-0 ps-0" id="phone_number" name="phone_number" placeholder="e.g. +1 555-0199">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">Save Location</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($data as $branch)
<div class="modal fade" id="editBranchModal{{ $branch->id }}" tabindex="-1" aria-labelledby="editBranchModalLabel{{ $branch->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 text-start">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editBranchModalLabel{{ $branch->id }}">Edit Gym Branch Details</h5>
                    <p class="text-muted small mb-0">Modify the fields below to update this fitness location.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('branches.update', $branch->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Required by Laravel for PUT/PATCH update logic --}}
                
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="city{{ $branch->id }}" class="form-label small fw-bold text-secondary">City Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-building"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="city{{ $branch->id }}" name="City" value="{{ $branch->City }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address{{ $branch->id }}" class="form-label small fw-bold text-secondary">Street Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" id="address{{ $branch->id }}" name="Address" value="{{ $branch->Address }}" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="phone_number{{ $branch->id }}" class="form-label small fw-bold text-secondary">Phone Number (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-telephone"></i></span>
                            <input type="tel" class="form-control bg-light border-start-0 ps-0" id="phone_number{{ $branch->id }}" name="phone_number" value="{{ $branch->phone_number }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4 gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 fw-semibold text-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold shadow-sm">Update Location</button>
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