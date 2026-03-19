@extends('layouts/app')

@section('body_container')
<style>
    #companyWiseTableWrapper .table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }
    
    #companyWiseTableWrapper .table td,
    #companyWiseTableWrapper .table th {
        vertical-align: middle;
        white-space: nowrap;
    }
    
    #companyWiseTableWrapper .form-control-sm {
        font-size: 0.875rem;
    }
    
    #companyWiseTableWrapper .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    #companyWiseTableWrapper .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    #companyWiseTableWrapper .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }
    
    #companyWiseTableWrapper .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    #companyWiseTableWrapper .default-row {
        background-color: #e7f3ff !important;
    }

    #companyWiseTableWrapper .default-input {
        border: 2px solid #0d6efd;
        font-weight: 600;
    }

    #companyWiseTableWrapper .applied-value {
        background-color: #d1e7dd;
        transition: background-color 0.3s ease;
    }
</style>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); ?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                        @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Service Code  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="service_code" name="service_code"  placeholder="Service Heade name" value="<?php if($row->sm_code){ echo $row->sm_code;}else{echo time();}?>" readonly="readonly" required="required">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Service Name  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="service_name" name="service_name"  placeholder="Service name" value="{{@$row->service_name}}" required="required">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Service Head</label>
                                                <div class="col-sm-8">
                                                    <select name="service_head_id" class="form-control" required="">
                                                        <option value="">~~ Select Head ~~</option> 
                                                    <?php 
                                                        $view_results = DB::table('service_heads')->where(['status'=>1])->get();
                                                        foreach($view_results as $view_result){
                                                    ?>
                                                        <option value="<?php echo $view_result->id;?>" <?php if($row->service_head_id==$view_result->id){ echo 'selected';} ?> ><?php echo $view_result->name;?></option> 
                                                    <?php }?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Samle Type</label>
                                                <div class="col-sm-8">
                                                    <select name="sample_type_id" id="sample_type_id" class="form-control">
                                                        <option value="">~~ Select Sample Type ~~</option> 
                                                    <?php 
                                                        $view_results1 = DB::table('service_smple_types')->where(['status'=>1])->get();
                                                        foreach($view_results1 as $view_result1){
                                                    ?>
                                                        <option value="<?php echo $view_result1->id;?>" <?php if($row->sample_type_id==$view_result1->id){ echo 'selected';} ?> ><?php echo $view_result1->name;?></option> 
                                                    <?php }?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Hospital Cost  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="hospital_cost" name="hospital_cost"  placeholder="Hospital Cost" value="{{@$row->hospital_cost}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Grade</label>
                                                <div class="col-sm-8">
                                                    <select name="grade" id="grade" class="form-control">
                                                        <option value="">~~ Select One ~~</option> 
                                                        <option value="A" <?php if($row->grade=='A'){ echo 'selected';} ?> >A</option> 
                                                        <option value="B" <?php if($row->grade=='B'){ echo 'selected';} ?> >B</option>
                                                        <option value="C" <?php if($row->grade=='C'){ echo 'selected';} ?> >C</option>
                                                        <option value="D" <?php if($row->grade=='D'){ echo 'selected';} ?> >D</option>
                                                        <option value="E" <?php if($row->grade=='E'){ echo 'selected';} ?> >E</option>
                                                        <option value="S" <?php if($row->grade=='S'){ echo 'selected';} ?> >S</option>
                                                        <option value="none" <?php if($row->grade=='none'){ echo 'selected';} ?> >None</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Inseration</label>
                                                <div class="col-sm-8">
                                                    <select name="inseration_mode" id="inseration_mode" class="form-control">
                                                        <option value="multiple" <?php if($row->inseration_mode=='multiple'){ echo 'selected';} ?> >Multiple</option>
                                                        <option value="single" <?php if($row->inseration_mode=='single'){ echo 'selected';} ?> >Single</option> 
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Source</label>
                                                <div class="col-sm-8">
                                                    <select name="source" required id="source" class="form-control">
                                                        <option value="">~~ Select One ~~</option> 
                                                        <option value="InSource" <?php if($row->source=='InSource'){ echo 'selected';} ?> >InSource</option> 
                                                        <option value="OutSource" <?php if($row->source=='OutSource'){ echo 'selected';} ?> >OutSource</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2"></div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                            <div class="form-group row">
                                                <div class="col-sm-12">
                                                    <a href="{{url($page_data['page_url'])}}" style="float:rigth;" class="btn btn-default">Back</a>
                                                    <button type="submit" style="float:rigth;" class="btn btn-info m-r-20">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group row" style="float:right">
                                                <div class="col-sm-12">
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            id="companyWiseRates"
                                                            name="company_wise_rates"
                                                            value="1"
                                                            aria-describedby="companyWiseHelp"
                                                            onchange="toggleCompanyTable()"
                                                        >
                                                        <label class="form-check-label" for="companyWiseRates">
                                                            Apply service rates by company
                                                        </label>
                                                        <small id="companyWiseHelp" class="form-text text-muted">
                                                            Enable this to define different rates for each company.
                                                        </small>
                                                        </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- ✅ New Table (Company Wise Rates) -->
                            <div id="companyWiseTableWrapper" style="display: none; margin-top: 20px;">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0"><i class="fas fa-building me-2"></i>Company-Wise Service Rates</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                            <table class="table table-striped table-hover table-bordered mb-0" id="companyRatesTable">
                                                <thead class="sticky-top bg-light">
                                                    <tr>
                                                        <th class="text-center" style="width: 80px; min-width: 80px;">
                                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                                            <label for="selectAll" class="ms-1">#</label>
                                                        </th>
                                                        <th style="min-width: 200px;">Company Name</th>
                                                        <th style="min-width: 120px;">Code</th>
                                                        @foreach($wards as $index => $ward)
                                                            <th style="min-width: 150px;">{{ $ward->name }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {{-- Default Row --}}
                                                    <tr class="table-info fw-bold default-row">
                                                        <td class="text-center">
                                                            <input type="checkbox" name="selected_companies[]" value="default" class="form-check-input company-checkbox">
                                                            <span class="ms-2">-</span>
                                                        </td>
                                                        <td>
                                                            <i class="fas fa-star text-warning me-2"></i>Default For All
                                                            <button type="button" class="btn btn-sm btn-success ms-2" id="applyDefaultBtn" title="Apply default values to all rows">
                                                                <i class="fas fa-arrow-down me-1"></i>Apply to All
                                                            </button>
                                                        </td>
                                                        <td>
                                                            <input type="text" 
                                                                name="default_code" 
                                                                id="default_code"
                                                                class="form-control form-control-sm default-input" 
                                                                placeholder="Enter code"
                                                                data-target="code">
                                                        </td>
                                                        @foreach($wards as $index => $ward)
                                                            <td>
                                                                <input type="number" 
                                                                    name="default_rate[{{ $ward->id }}]" 
                                                                    id="default_rate_{{ $ward->id }}"
                                                                    class="form-control form-control-sm default-input" 
                                                                    placeholder="Rate"
                                                                    step="0.01"
                                                                    min="0"
                                                                    data-target="rate"
                                                                    data-ward-id="{{ $ward->id }}">
                                                            </td>
                                                        @endforeach
                                                    </tr>

                                                    {{-- Company Rows --}}
                                                    @forelse($compaines as $index => $company)
                                                        <tr class="company-row">
                                                            <td class="text-center">
                                                                <input type="checkbox" 
                                                                    name="selected_companies[]" 
                                                                    value="{{ $company->id }}" 
                                                                    {{ $company->ss_id ? 'checked' : '' }}
                                                                    class="form-check-input company-checkbox">
                                                                    
                                                                    <input type="hidden" name="company_ids[]" value="{{ $company->id }}">
                                                                <span class="ms-2">{{ $index + 1 }}</span>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <span>{{ $company->credit_compay ?? 'N/A' }}</span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <input type="text" 
                                                                    name="company_code_{{ $company->id }}" 
                                                                    class="form-control form-control-sm company-code" 
                                                                    placeholder="Code"
                                                                    value="{{ $company->code ?? '' }}">
                                                            </td>
                                                            @foreach($wards as $ward)
                                                                <td>
                                                                    @php 
                                                                        $lookupKey = $company->id . '_' . $ward->id;
                                                                        $wardPriceCheck = $wardPrices->get($lookupKey);
                                                                    @endphp
                                                                    @php 
                                                                        //$wardPriceCheck = [];//DB::table('soc_services')
                                                                           // ->where(['company_id'=> $company->id,'service_master_id'=>$id,'billing_head_id'=>$row->serviceHead->billing_head_id,'service_head_id'=>$row->serviceHead->id,'service_master_id'=>$row->id,'ward_id'=>$ward->id])
                                                                           // ->select('soc_charge')
                                                                           // ->first();
                                                                    @endphp
                                                                    <input type="number" 
                                                                        name="ward_wise_rate_{{ $company->id }}[]" 
                                                                        class="form-control form-control-sm company-rate" 
                                                                        data-ward-id="{{ $ward->id }}"
                                                                        placeholder="Rate"
                                                                        step="0.01"
                                                                        min="0"
                                                                        value="{{ $wardPriceCheck->soc_charge ?? 0 }}">
                                                                        <input type="hidden" name="ward_ids_{{ $company->id }}[]" value="{{ $ward->id }}">
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="{{ 3 + count($wards) }}" class="text-center text-muted py-4">
                                                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                                                <span>No company-wise rates found.</span>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Total Companies: <strong>{{ count($compaines) }}</strong> | 
                                                Total Wards: <strong>{{ count($wards) }}</strong>
                                            </small>
                                            <div class="form-check me-auto ms-3">
                                                <input type="checkbox" class="form-check-input" id="autoApplyDefault" checked>
                                                <label class="form-check-label" for="autoApplyDefault">
                                                    Auto-apply default values
                                                </label>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-secondary btn-sm me-2">
                                                    <i class="fas fa-times me-1"></i>Cancel
                                                </button>
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-save me-1"></i>Save Rates
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    

                        <br>
                        {{-- soc master list --}}
                        <h5><strong>Soc Service List</strong></h5>
                        <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Code </th>
                                        <th> Name </th>
                                        <th> Service Head </th>
                                        <th> Sample Type </th>
                                        <th> Grade </th>
                                        <th> Ins Mode </th>
                                        <th> Source </th>
                                        <th> Create At </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{@$i++}}</td>
                                        <td nowrap="nowrap">{{@$result->sm_code}}</td>
                                        <td nowrap="nowrap">{{@$result->service_name}}</td>
                                        <td nowrap="nowrap">{{@$result->serviceHead->name}}</td>
                                        <td nowrap="nowrap">{{@$result->serviceSmpleType->name}}</td>
                                        <td nowrap="nowrap">{{@$result->grade}}</td>
                                        <td nowrap="nowrap">{{@$result->inseration_mode}}</td>
                                        <td nowrap="nowrap">{{@$result->source}}</td>
                                        <td nowrap="nowrap">{{@$result->created_at}}</td>
                                        <td nowrap="nowrap">
                                            <a href="{{url('/admin/service-master/status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td nowrap="nowrap">
                                            <a href="{{url('admin/service-master/update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/service-master/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php ?>
    </div>
</div>
<script>
function toggleCompanyTable() {
    const checkbox = document.getElementById('companyWiseRates');
    const tableWrapper = document.getElementById('companyWiseTableWrapper');
    tableWrapper.style.display = checkbox.checked ? 'block' : 'none';
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const companyCheckboxes = document.querySelectorAll('.company-checkbox');
    
    selectAllCheckbox?.addEventListener('change', function() {
        companyCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Update select all when individual checkboxes change
    companyCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(companyCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(companyCheckboxes).some(cb => cb.checked);
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
            }
        });
    });

    // Auto-apply default values functionality
    const autoApplyCheckbox = document.getElementById('autoApplyDefault');
    const defaultCodeInput = document.getElementById('default_code');
    const defaultRateInputs = document.querySelectorAll('.default-input[data-target="rate"]');

    // Function to apply default code to all company codes
    function applyDefaultCode(value) {
        const companyCodeInputs = document.querySelectorAll('.company-code');
        companyCodeInputs.forEach(input => {
            // Only fill if empty or if checkbox is checked
            if (autoApplyCheckbox.checked) {
                input.value = value;
                highlightInput(input);
            }
        });
    }

    // Function to apply default rate to all company rates for specific ward
    function applyDefaultRate(wardId, value) {
        const companyRateInputs = document.querySelectorAll(`.company-rate[data-ward-id="${wardId}"]`);
        companyRateInputs.forEach(input => {
            // Only fill if empty or if checkbox is checked
            if (autoApplyCheckbox.checked) {
                input.value = value;
                highlightInput(input);
            }
        });
    }

    // Function to highlight input temporarily
    function highlightInput(input) {
        input.classList.add('applied-value');
        setTimeout(() => {
            input.classList.remove('applied-value');
        }, 1000);
    }

    // Listen to changes in default code input
    defaultCodeInput?.addEventListener('input', function() {
        if (autoApplyCheckbox.checked) {
            applyDefaultCode(this.value);
        }
    });

    // Listen to changes in default rate inputs
    defaultRateInputs.forEach(input => {
        input.addEventListener('input', function() {
            const wardId = this.getAttribute('data-ward-id');
            if (autoApplyCheckbox.checked) {
                applyDefaultRate(wardId, this.value);
            }
        });
    });

    // Manual apply button
    const applyDefaultBtn = document.getElementById('applyDefaultBtn');
    applyDefaultBtn?.addEventListener('click', function() {
        // Show confirmation
        if (confirm('This will override all existing values. Are you sure?')) {
            // Apply code
            const codeValue = defaultCodeInput.value;
            if (codeValue) {
                applyDefaultCode(codeValue);
            }

            // Apply all rates
            defaultRateInputs.forEach(input => {
                const wardId = input.getAttribute('data-ward-id');
                const rateValue = input.value;
                if (rateValue) {
                    applyDefaultRate(wardId, rateValue);
                }
            });

            // Show success message
            showToast('Default values applied successfully!', 'success');
        }
    });

    // Optional: Toast notification function
    function showToast(message, type = 'info') {
        // You can integrate with your existing toast/notification system
        // For now, using a simple alert
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>${message}
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Apply default values on page load if default values exist
    window.addEventListener('load', function() {
        if (autoApplyCheckbox.checked) {
            const codeValue = defaultCodeInput.value;
            if (codeValue) {
                applyDefaultCode(codeValue);
            }

            defaultRateInputs.forEach(input => {
                const wardId = input.getAttribute('data-ward-id');
                const rateValue = input.value;
                if (rateValue) {
                    applyDefaultRate(wardId, rateValue);
                }
            });
        }
    });
});
</script>
@endsection()