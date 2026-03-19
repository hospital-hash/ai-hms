@section('content')

<div class="container-fluid">

    <div class="card shadow-lg border-0 rounded-4">

        <!-- Header -->
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold text-primary">
                <i class="ti ti-users me-2"></i> Employee Master
            </h4>

            <div>
                @can('Create Employee')
                    <a href="{{ route('employee.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="ti ti-plus"></i> Add Employee
                    </a>
                @endcan
            </div>
        </div>

        <!-- Table -->
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Employee Code</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Joining Date</th>
                            @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                                <th width="180">Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>

                                <!-- Employee Code -->
                                <td>
                                    <span class="badge bg-primary">
                                        {{ \Auth::user()->employeeIdFormat($employee->employee_id) }}
                                    </span>
                                </td>

                                <!-- Name -->
                                <td class="fw-semibold">{{ $employee->name }}</td>

                                <!-- Email -->
                                <td>{{ $employee->email }}</td>

                                <!-- Branch -->
                                <td>{{ $employee->branch->name ?? '-' }}</td>

                                <!-- Department -->
                                <td>{{ $employee->department->name ?? '-' }}</td>

                                <!-- Designation -->
                                <td>{{ $employee->designation->name ?? '-' }}</td>

                                <!-- Joining Date -->
                                <td>
                                    {{ \Auth::user()->dateFormat($employee->company_doj) }}
                                </td>

                                @if (Gate::check('Edit Employee') || Gate::check('Delete Employee'))
                                <td>
                                    <div class="d-flex gap-2">

                                        @can('Edit Employee')
                                            <a href="{{ route('employee.edit', \Crypt::encrypt($employee->id)) }}"
                                               class="btn btn-sm btn-outline-info"
                                               data-bs-toggle="tooltip"
                                               title="Edit">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                        @endcan

                                        @can('Delete Employee')
                                            {!! Form::open([
                                                'method' => 'DELETE',
                                                'route' => ['employee.destroy', $employee->id],
                                                'style'=>'display:inline'
                                            ]) !!}
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                            {!! Form::close() !!}
                                        @endcan

                                    </div>
                                </td>
                                @endif

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

    </div>

</div>

@endsection
