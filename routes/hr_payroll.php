<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HR_Payroll\ReportController;
use App\Http\Controllers\HR_Payroll\EmployeeController;

##########################################################################################
########################## route for payroll folder in contoller ###########################
##########################################################################################
##########################  route for EmployeeController   ##########
    ##########   start route for department master 
Route::get('/hr-payroll/employee/department-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'department_master'])->middleware(['auth'])->name('/hr-payroll/employee/department-master');
    ##########   end route for department master 
    ##########   start route for designation master 
    Route::get('/hr-payroll/employee/designation-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_master'])->middleware(['auth'])->name('/hr-payroll/employee/designation-master');
    Route::post('/hr-payroll/employee/store-designation-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_designation_master'])->middleware(['auth'])->name('/hr-payroll/employee/store-designation-master');
    Route::get('/hr-payroll/employee/designation-master-status/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_master_status'])->middleware(['auth'])->name('/hr-payroll/employee/designation-master-status/{id}');
    Route::get('/hr-payroll/employee/designation-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/designation-master-update/{id}');
    Route::post('/hr-payroll/employee/designation-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/designation-master-update/{id}');
    Route::get('/hr-payroll/employee/designation-master-delete/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_master_delete'])->middleware(['auth'])->name('/hr-payroll/employee/designation-master-delete/{id}');

    Route::get('/hr-payroll/employee/designation-unit-master/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_unit_master'])->middleware(['auth'])->name('/hr-payroll/employee/designation-unit-master/{id}');
    Route::post('/hr-payroll/employee/store-designation-unit-master/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_designation_unit_master'])->middleware(['auth'])->name('/hr-payroll/employee/store-designation-unit-master/{id}');
    Route::get('/hr-payroll/employee/designation-unit-master-delete/{dep_id}/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_unit_master_delete'])->middleware(['auth'])->name('/hr-payroll/employee/designation-unit-master-delete/{dep_id}/{id}');
    Route::get('/hr-payroll/employee/designation-unit-master-edit/{dep_id}/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'update_designation_unit_master'])->middleware(['auth'])->name('/hr-payroll/employee/designation-unit-master-edit/{dep_id}/{id}');
    Route::post('/hr-payroll/employee/designation-unit-master-update/{dep_id}/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'update_designation_unit_master'])->middleware(['auth'])->name('/hr-payroll/employee/designation-unit-master-update/{dep_id}/{id}');


    Route::get('/hr-payroll/employee/unit-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'designation_unit_master'])->middleware(['auth'])->name('/hr-payroll/employee/unit-master');
    Route::post('/hr-payroll/employee/store-unit-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_designation_unit_master'])->middleware(['auth'])->name('/hr-payroll/employee/store-unit-master');
    ##########   end route for designation master 
    ##########   start route for employee master 
    Route::get('/hr-payroll/employee/employee-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'employee_master'])->middleware(['auth'])->name('/hr-payroll/employee/employee-master');
    Route::post('/hr-payroll/employee/store-employee-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_employee_master'])->middleware(['auth'])->name('/hr-payroll/employee/store-employee-master');
    Route::get('/hr-payroll/employee/employee-master-status/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'employee_master_status'])->middleware(['auth'])->name('/hr-payroll/employee/employee-master-status/{id}');
    Route::get('/hr-payroll/employee/employee-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'employee_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/employee-master-update/{id}');
    Route::post('/hr-payroll/employee/employee-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'employee_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/employee-master-update/{id}');
    Route::get('/hr-payroll/employee/employee-master-delete/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'employee_master_delete'])->middleware(['auth'])->name('/hr-payroll/employee/employee-master-delete/{id}');
    ##########   end route for employee master 
    ##########   start route for doctor specialty master 
    Route::get('/hr-payroll/employee/doctor-specialty-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_specialty_master'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-specialty-master');
    Route::post('/hr-payroll/employee/store-doctor-specialty-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_doctor_specialty_master'])->middleware(['auth'])->name('/hr-payroll/employee/store-doctor-specialty-master');
    Route::get('/hr-payroll/employee/doctor-specialty-master-status/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_specialty_master_status'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-specialty-master-status/{id}');
    Route::get('/hr-payroll/employee/doctor-specialty-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_specialty_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-specialty-master-update/{id}');
    Route::post('/hr-payroll/employee/doctor-specialty-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_specialty_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-specialty-master-update/{id}');
    Route::get('/hr-payroll/employee/doctor-specialty-master-delete/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_specialty_master_delete'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-specialty-master-delete/{id}');
    ##########   end route for doctor specialty master 
    ##########   start route for hospital specialty master 
    Route::get('/hr-payroll/employee/hospital-specialty-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_specialty_master'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-specialty-master');
    Route::post('/hr-payroll/employee/store-hospital-department', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_hospital_department'])->middleware(['auth'])->name('/hr-payroll/employee/store-hospital-department');
    Route::get('/hr-payroll/employee/hospital-department-status/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_department_status'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-department-status/{id}');
    Route::get('/hr-payroll/employee/hospital-department-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_department_update'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-department-update/{id}');
    Route::post('/hr-payroll/employee/hospital-department-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_department_update'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-department-update/{id}');
    Route::get('/hr-payroll/employee/hospital-department-delete/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_department_delete'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-department-delete/{id}');
    ##########   end route for hospital specialty master 
    ##########   start route for hospital sub department master 
    Route::get('/hr-payroll/employee/hospital-sub-department/{dep_id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_sub_department'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-sub-department/{dep_id}');
    Route::post('/hr-payroll/employee/store-hospital-sub-department/{dep_id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_hospital_sub_department'])->middleware(['auth'])->name('/hr-payroll/employee/store-hospital-sub-department/{dep_id}');
    Route::get('/hr-payroll/employee/hospital-sub-department-status/{dep_id}/{id}/', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_sub_department_status'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-sub-department-status/{id}/{dep_id}');
    Route::get('/hr-payroll/employee/hospital-sub-department-update/{dep_id}/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_sub_department_update'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-sub-department-update/{dep_id}/{id}');
    Route::post('/hr-payroll/employee/hospital-sub-department-update/{dep_id}/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_sub_department_update'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-sub-department-update/{dep_id}/{id}');
    Route::get('/hr-payroll/employee/hospital-sub-department-delete/{dep_id}/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'hospital_sub_department_delete'])->middleware(['auth'])->name('/hr-payroll/employee/hospital-sub-department-delete/{dep_id}/{id}');
    ##########   start route for hospital sub department master 
    ##########   start route for doctor master 
    Route::get('/hr-payroll/employee/doctor-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_master'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-master');
    Route::post('/hr-payroll/employee/store-doctor-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_doctor_master'])->middleware(['auth'])->name('/hr-payroll/employee/store-doctor-master');
    Route::get('/hr-payroll/employee/doctor-master-status/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_master_status'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-master-status/{id}');
    Route::get('/hr-payroll/employee/doctor-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-master-update/{id}');
    Route::post('/hr-payroll/employee/doctor-master-update/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_master_update'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-master-update/{id}');
    Route::get('/hr-payroll/employee/doctor-master-delete/{id}', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_master_delete'])->middleware(['auth'])->name('/hr-payroll/employee/doctor-master-delete/{id}');
    ##########   end route for doctor master 
    ##########   start route for doctor master 
    Route::get('/hr-payroll/employee/doctor/doctor-features', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'doctor_features'])->middleware(['auth'])->name('Doctor Features');
    Route::post('/hr-payroll/employee/doctor/store-doctor-features', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'store_doctor_features'])->middleware(['auth'])->name('Doctor Features');
    ##########   start route for clinic master 
    Route::get('/hr-payroll/employee/clinic-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'clinic_master'])->middleware(['auth'])->name('/hr-payroll/employee/clinic-master');
    ##########   end route for clinic master 
    ##########   start route for gadget master 
    Route::get('/hr-payroll/employee/gadget-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'gadget_master'])->middleware(['auth'])->name('/hr-payroll/employee/gadget-master');
    ##########   end route for gadget master 
    ##########   start route for feedback master 
    Route::get('/hr-payroll/employee/feedback-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'feedback_master'])->middleware(['auth'])->name('/hr-payroll/employee/feedback-master');
    ##########   end route for feedback master 
    ##########   start route for vaccination master 
    Route::get('/hr-payroll/employee/vaccination-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'vaccination_master'])->middleware(['auth'])->name('/hr-payroll/employee/vaccination-master');
    ##########   end route for vaccination master
    ##########   start route for letter master 
    Route::get('/hr-payroll/employee/letter-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'letter_master'])->middleware(['auth'])->name('/hr-payroll/employee/letter-master');
    ##########   end route for letter master
    ##########   start route for category code master 
    Route::get('/hr-payroll/employee/category-code-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'category_code_master'])->middleware(['auth'])->name('/hr-payroll/employee/category-code-master');
    ##########   end route for category code master
    ##########   start route for leave type master 
    Route::get('/hr-payroll/leave/leave-type-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'leave_type_master'])->middleware(['auth'])->name('/hr-payroll/leave/leave-type-master');
    ##########   end route for leave type master
    ##########   start route for holiday master 
    Route::get('/hr-payroll/leave/holiday-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'holiday_master'])->middleware(['auth'])->name('/hr-payroll/leave/holiday-master');
    ##########   end route for holiday master
    ##########   start route for shift master 
    Route::get('/hr-payroll/leave/shift-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'shift_master'])->middleware(['auth'])->name('/hr-payroll/leave/shift-master');
    ##########   end route for shift master
    ##########   start route earning & deducation master 
    Route::get('/hr-payroll/salary/earning-deducation-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'earning_deducation_master'])->middleware(['auth'])->name('/hr-payroll/salary/earning-deducation-master');
    ##########   end route for earning & deducation master
    ##########   start route salary break-up master 
    Route::get('/hr-payroll/salary/salary-breakup-master', [App\Http\Controllers\HR_Payroll\EmployeeController::class, 'salary_breakup_master'])->middleware(['auth'])->name('/hr-payroll/salary/salary-breakup-master');
    ##########   end route for salary break-up master

    Route::group(['middleware' => 'auth'], function () {
        Route::prefix('hr-payroll/employee/')->group(function () {
            Route::get('user-types', [EmployeeController::class, 'userType']);
            Route::get('user-types/{id}', [EmployeeController::class, 'userType']); // same method for edit view
            Route::post('user-types/store', [EmployeeController::class, 'userTypeStore']);
            Route::post('user-types/update/{id}', [EmployeeController::class, 'userTypeUpdate']);
            Route::get('user-types/status/{id}', [EmployeeController::class, 'userTypeChangeStatus']);
            Route::get('user-types/delete/{id}', [EmployeeController::class, 'userTypeDestroy']);

            Route::get('user-designation', [EmployeeController::class, 'designation']);
            Route::post('user-designation/store', [EmployeeController::class, 'designationStore']);
            Route::get('user-designation/{id}', [EmployeeController::class, 'designationEdit']);
            Route::post('user-designation/update/{id}', [EmployeeController::class, 'designationUpdate']);
            Route::get('user-designation/status/{id}', [EmployeeController::class, 'designationStatus']);
            Route::get('user-designation/delete/{id}', [EmployeeController::class, 'designationDelete']);

            Route::get('user-department', [EmployeeController::class, 'userDepartment']);
            Route::post('user-department/store', [EmployeeController::class, 'userDepartmentStore']);
            Route::get('user-department/{id}', [EmployeeController::class, 'userDepartmentEdit']);
            Route::post('user-department/update/{id}', [EmployeeController::class, 'userDepartmentUpdate']);
            Route::get('user-department/delete/{id}', [EmployeeController::class, 'userDepartmentDestroy']);
            Route::get('user-department/status/{id}', [EmployeeController::class, 'userDepartmentStatus']);
        });
    });

    Route::group(['middleware' => 'auth'], function () {
        Route::group(['prefix'=>'hr-payroll'],function (){
            Route::group(['prefix'=>'reports'],function (){
                Route::group(['prefix'=>'employee'],function (){
                    Route::get('/doctor-master', [ReportController::class, 'doctor_master'])->name('/doctor-master');
                    Route::post('/doctor-master', [ReportController::class, 'doctor_master'])->name('/doctor-master');
                });
            });
        });
    });


