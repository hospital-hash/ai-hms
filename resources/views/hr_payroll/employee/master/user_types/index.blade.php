@extends('layouts.app')

@section('body_container')
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-left">
                    <div class="page-title btn_title">Employee Types</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li>/</li>
                    <li class="active">Employee Types</li>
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
                <form method="POST" action="{{ $id ? url('hr-payroll/employee/user-types/update/'.$id) : url('hr-payroll/employee/user-types/store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="name">Employee Type <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', @$editUserType->name) }}"
                                class="form-control"
                                required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-2 align-self-end">
                            <button type="submit" class="btn btn-info m-r-20">
                                {{ $id ? 'Update' : 'Add' }}
                            </button>
                            @if($id)
                                <a href="{{ url('hr-payroll/employee/user-types') }}" class="btn btn-info m-r-20">Cancel</a>
                            @endif
                        </div>
                        <div class="col-md-6 align-self-end text-end">
                            <a href="{{ url('hr-payroll/employee/user-department') }}" class="btn btn-info m-r-20">
                                Employee Department
                            </a>
                            &nbsp;
                            <a href="{{ url('hr-payroll/employee/user-designation') }}" class="btn btn-info m-r-20">
                                Employee Designation
                            </a>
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
                            @forelse ($userTypes as $index => $type)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $type->name }}</td>
                                <td>
                                    <a href="{{ url('hr-payroll/employee/user-types/status/'.$type->id) }}"
                                       class="badge {{ $type->status ? 'badge-success' : 'badge-danger' }}">
                                        {{ $type->status ? 'Active' : 'Inactive' }}
                                    </a>
                                </td>
                                <td>{{ $type->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ url('hr-payroll/employee/user-types/'.$type->id) }}" class="btn btn-info m-r-20">Edit</a>
                                    <a href="{{ url('hr-payroll/employee/user-types/delete/'.$type->id) }}"
                                       class="btn btn-info m-r-20"
                                       onclick="return confirm('Are you sure you want to delete this?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No user types found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $userTypes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
