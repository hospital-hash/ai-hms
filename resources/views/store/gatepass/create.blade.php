@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
<div class="page-content">

<div class="row mb-3">
    <div class="col-md-8">
        <h4 class="page-title"><i class="fa fa-file-text-o"></i> New Store Gate Pass</h4>
        <ol class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li><a href="{{ route('gatepass.index') }}">Gate Pass</a></li>
            <li class="active">New</li>
        </ol>
    </div>
    <div class="col-md-4 text-right">
        <a href="{{ route('gatepass.index') }}" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('gatepass.save') }}" id="gatePassForm">
@csrf

{{-- ── Pass Header ─────────────────────────────────────────────────────────── --}}
<div class="card card-box mb-3">
    <div class="card-head" style="background:#2c3e50">
        <header style="color:#fff">
            <i class="fa fa-info-circle"></i>
            Gate Pass Details &nbsp;
            <strong style="color:#f39c12">{{ $passNo }}</strong>
        </header>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <label>Pass Date <span class="text-danger">*</span></label>
                <input type="date" name="pass_date" class="form-control"
                       value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-3">
                <label>Expected Return Date</label>
                <input type="date" name="expected_return_date" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Purpose <span class="text-danger">*</span></label>
                <select name="purpose" class="form-control" required>
                    <option value="">-- Select --</option>
                    <option value="REPAIR">Repair</option>
                    <option value="MAINTENANCE">Maintenance</option>
                    <option value="CALIBRATION">Calibration</option>
                    <option value="WARRANTY">Warranty Claim</option>
                    <option value="OTHER">Other</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>From Store / Department <span class="text-danger">*</span></label>
                <input type="text" name="from_store" class="form-control"
                       value="{{ old('from_store') }}"
                       placeholder="e.g. Central Store" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label>Vendor / Service Centre <span class="text-danger">*</span></label>
                <input type="text" name="vendor" class="form-control"
                       value="{{ old('vendor') }}"
                       placeholder="Vendor or destination name" required>
            </div>
            <div class="col-md-3">
                <label>Carrier / Person Name</label>
                <input type="text" name="carrier_name" class="form-control"
                       value="{{ old('carrier_name') }}" placeholder="Who is carrying">
            </div>
            <div class="col-md-2">
                <label>Contact No</label>
                <input type="text" name="contact_no" class="form-control"
                       value="{{ old('contact_no') }}">
            </div>
            <div class="col-md-3">
                <label>Vehicle No</label>
                <input type="text" name="vehicle_no" class="form-control"
                       value="{{ old('vehicle_no') }}" placeholder="Optional">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <label>Remarks</label>
                <textarea name="remarks" class="form-control" rows="2"
                          placeholder="Any notes...">{{ old('remarks') }}</textarea>
            </div>
        </div>
    </div>
</div>

{{-- ── Item Search & Table ──────────────────────────────────────────────────── --}}
<div class="card card-box">
    <div class="card-head" style="background:#27ae60">
        <header style="color:#fff"><i class="fa fa-search"></i> Add Items</header>
    </div>
    <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Search Item (name / code / batch)</label>
                <input type="text" id="item_search" class="form-control"
                       placeholder="Type to search from GRN stock...">
                <div id="search_result" class="list-group" style="position:absolute;z-index:999;width:50%;max-height:250px;overflow-y:auto;"></div>
            </div>
        </div>

        <div class="table-responsive">
        <table class="table table-bordered" id="item_main_table">
            <thead style="background:#2c3e50;color:#fff;">
                <tr>
                    <th width="5%">#</th>
                    <th width="22%">Item Name</th>
                    <th width="10%">Item Code</th>
                    <th width="10%">Batch No</th>
                    <th width="10%">Model No</th>
                    <th width="10%">Brand</th>
                    <th width="10%">Serial No</th>
                    <th width="8%">Qty <span class="text-danger">*</span></th>
                    <th width="10%">For Repair?</th>
                    <th width="10%">Item Remarks</th>
                    <th width="5%">Del</th>
                </tr>
            </thead>
            <tbody id="item_table">
                <tr id="empty_row">
                    <td colspan="11" class="text-center text-muted">
                        <em>Search and add items above ↑</em>
                    </td>
                </tr>
            </tbody>
        </table>
        </div>

        <div class="row mt-2">
            <div class="col-md-12">
                <span id="item_count_badge" class="badge badge-info" style="font-size:13px;display:none">
                    <span id="item_count">0</span> item(s) added
                </span>
            </div>
        </div>

    </div>
</div>

<div class="text-center mt-4 mb-4">
    <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
        <i class="fa fa-paper-plane"></i> Generate Gate Pass
    </button>
    <a href="{{ route('gatepass.index') }}" class="btn btn-default btn-lg ml-2">
        <i class="fa fa-times"></i> Cancel
    </a>
</div>

</form>

</div>
</div>

@endsection

@section('script')
<script>
var itemCount = 0;

// ── AJAX Item Search ────────────────────────────────────────────────────────
$("#item_search").keyup(function () {
    var keyword = $(this).val().trim();
    if (keyword.length < 2) {
        $("#search_result").html("");
        return;
    }

    $.ajax({
        url: "{{ route('gatepass.search') }}",
        type: "GET",
        data: { keyword: keyword },
        success: function (data) {
            var html = "";
            if (data.length === 0) {
                html = "<div class='list-group-item text-muted'>No items found</div>";
            }
            $.each(data, function (i, item) {
                html += "<div class='list-group-item item_select' style='cursor:pointer' " +
                    "data-id='"       + item.id           + "' " +
                    "data-code='"     + (item.item_code   || '') + "' " +
                    "data-name='"     + item.item_name    + "' " +
                    "data-batch='"    + (item.batch_no    || '') + "' " +
                    "data-model='"    + (item.model_no    || '') + "' " +
                    "data-brand='"    + (item.company_brand || '') + "' " +
                    "data-unit='"     + (item.item_unit_name || '') + "'>" +
                    "<strong>" + item.item_name + "</strong>" +
                    " | Code: " + (item.item_code || '-') +
                    " | Batch: " + (item.batch_no || '-') +
                    " | Stock: " + item.total_quantity + " " + (item.item_unit_name || '') +
                    "</div>";
            });
            $("#search_result").html(html);
        }
    });
});

// Hide search result when clicking outside
$(document).click(function (e) {
    if (!$(e.target).closest("#item_search, #search_result").length) {
        $("#search_result").html("");
    }
});

// ── Add Item to Table ───────────────────────────────────────────────────────
$(document).on("click", ".item_select", function () {
    itemCount++;
    $("#empty_row").remove();

    var id    = $(this).data("id");
    var code  = $(this).data("code");
    var name  = $(this).data("name");
    var batch = $(this).data("batch");
    var model = $(this).data("model");
    var brand = $(this).data("brand");

    var row = "<tr id='row_" + itemCount + "'>";
    row += "<td class='text-center'>" + itemCount + "</td>";
    row += "<td>" + name +
                "<input type='hidden' name='item_id[]'   value='" + id    + "'>" +
                "<input type='hidden' name='item_name[]' value='" + name  + "'>" +
           "</td>";
    row += "<td>" + (code || '-') +
                "<input type='hidden' name='item_code[]' value='" + code  + "'>" +
           "</td>";
    row += "<td>" + (batch || '-') +
                "<input type='hidden' name='batch[]'     value='" + batch + "'>" +
           "</td>";
    row += "<td>" + (model || '-') +
                "<input type='hidden' name='model[]'     value='" + model + "'>" +
           "</td>";
    row += "<td>" + (brand || '-') +
                "<input type='hidden' name='brand[]'     value='" + brand + "'>" +
           "</td>";
    row += "<td><input type='text' name='serial_no[]' class='form-control form-control-sm' placeholder='S/N'></td>";
    row += "<td><input type='number' name='qty[]' class='form-control form-control-sm' min='1' value='1' required></td>";
    row += "<td>" +
               "<select name='repair[]' class='form-control form-control-sm'>" +
               "<option value='REPAIR'>YES</option>" +
               "<option value='NO_REPAIR'>NO</option>" +
               "</select>" +
           "</td>";
    row += "<td><input type='text' name='item_remarks[]' class='form-control form-control-sm'></td>";
    row += "<td class='text-center'>" +
               "<button type='button' class='btn btn-xs btn-danger remove_row'>" +
               "<i class='fa fa-trash'></i></button>" +
           "</td>";
    row += "</tr>";

    $("#item_table").append(row);
    $("#search_result").html("");
    $("#item_search").val("").focus();
    updateCounter();
});

// ── Remove Row ──────────────────────────────────────────────────────────────
$(document).on("click", ".remove_row", function () {
    $(this).closest("tr").remove();
    updateCounter();
    if ($("#item_table tr").length === 0) {
        $("#item_table").append(
            "<tr id='empty_row'><td colspan='11' class='text-center text-muted'>" +
            "<em>Search and add items above ↑</em></td></tr>"
        );
    }
});

function updateCounter() {
    var count = $("#item_table tr:not(#empty_row)").length;
    if (count > 0) {
        $("#item_count").text(count);
        $("#item_count_badge").show();
    } else {
        $("#item_count_badge").hide();
    }
}

// ── Form Validation ─────────────────────────────────────────────────────────
$("#gatePassForm").submit(function (e) {
    var rows = $("#item_table tr:not(#empty_row)").length;
    if (rows === 0) {
        e.preventDefault();
        alert("Please add at least one item to the gate pass.");
        return false;
    }
});
</script>
@endsection
