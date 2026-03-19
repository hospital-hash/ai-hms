@extends('layouts.app')

@section('body_container')
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-left">
                    <div class="page-title btn_title">Employee Designations</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li>/</li>
                    <li class="active">Employee Designations</li>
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
                <form method="POST" action="{{ $id ? url('hr-payroll/employee/user-designation/update/'.$id) : url('hr-payroll/employee/user-designation/store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name">Designation <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', @$editDesignation->name) }}"
                                class="form-control" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-3 align-self-end">
                            <button type="submit" class="btn btn-info m-r-20">
                                {{ $id ? 'Update' : 'Add' }}
                            </button>
                            @if($id)
                                <a href="{{ url('hr-payroll/employee/user-designation') }}" class="btn btn-info m-r-20">Cancel</a>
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
                                <th>Name</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($designations as $index => $designation)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $designation->name }}</td>
                                    <td>
                                        <a href="{{ url('hr-payroll/employee/user-designation/status/'.$designation->id) }}"
                                           class="badge {{ $designation->status ? 'badge-success' : 'badge-danger' }}">
                                            {{ $designation->status ? 'Active' : 'Inactive' }}
                                        </a>
                                    </td>
                                    <td>{{ $designation->created_at->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('hr-payroll/employee/user-designation/'.$designation->id) }}" class="btn btn-info m-r-20">Edit</a>
                                        <a href="{{ url('hr-payroll/employee/user-designation/delete/'.$designation->id) }}"
                                           class="btn btn-info m-r-20"
                                           onclick="return confirm('Are you sure you want to delete this?')">
                                           Delete
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No designations found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $designations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
