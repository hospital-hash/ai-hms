@extends('layouts.app')

@section('body_container')
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-left">
                    <div class="page-title btn_title">Employee Departments</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li>/</li>
                    <li class="active">Employee Departments</li>
                </ol>
            </div>
        </div>

        <div class="card card-box">
            <div class="card-body">

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                {{-- Add / Edit Form --}}
                <form method="POST" action="{{ $id ? url('hr-payroll/employee/user-department/update/'.$id) : url('hr-payroll/employee/user-department/store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label>User Type <span class="text-danger">*</span></label>
                            <select name="user_type_id" class="form-control" required>
                                <option value="">Select Type</option>
                                @foreach($userTypes as $type)
                                    <option value="{{ $type->id }}"
                                        {{ old('user_type_id', @$editDepartment->user_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Department Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', @$editDepartment->name) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Designations</label>
                            <select name="designation_ids[]" class="form-control" multiple>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}"
                                        {{ in_array($designation->id, $selectedDesignations ?? []) ? 'selected' : '' }}>
                                        {{ $designation->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 align-self-end">
                            <button type="submit" class="btn btn-info">
                                {{ $id ? 'Update' : 'Add' }}
                            </button>
                            @if($id)
                                <a href="{{ url('hr-payroll/employee/user-department') }}" class="btn btn-secondary">Cancel</a>
                            @endif
                            <a href="{{ url('hr-payroll/employee/user-types') }}" class="btn btn-info m-r-20">Back</a>
                        </div>
                    </div>
                </form>

                <hr>

                {{-- List Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>User Type</th>
                                <th>Department</th>
                                <th>Designations</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $index => $dept)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $dept->userType->name ?? '-' }}</td>
                                <td>{{ $dept->name }}</td>
                                <td>
                                    @foreach($dept->designations as $des)
                                        <span class="badge badge-info">{{ $des->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    <a href="{{ url('hr-payroll/employee/user-department/status/'.$dept->id) }}"
                                       class="badge {{ $dept->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $dept->status ? 'Active' : 'Inactive' }}
                                    </a>
                                </td>
                                <td>{{ $dept->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ url('hr-payroll/employee/user-department/'.$dept->id) }}" class="btn btn-info m-r-20">Edit</a>
                                    <a href="{{ url('hr-payroll/employee/user-department/delete/'.$dept->id) }}"
                                       class="btn btn-info m-r-20"
                                       onclick="return confirm('Are you sure you want to delete this department?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No departments found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $departments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
