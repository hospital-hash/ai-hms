<label class="col-lg-2 col-md-2 control-label">IPID </label>
<div class="col-lg-2 col-md-2">
    <input type="text" 
    class="form-control check_tpa_patient get_ipid_patient_on_key_up" 
    name="ipid" 
    id="ipid" 
    require 
    autocomplete="off" 
    data-url="{{url('get_ipid_patient_on_key_up')}}" 
    data-tpa_url="{{url('mediclaim/transaction/check-tpa-patient')}}" 
    data-tpa_type="tpa_tracker"
    value="{{$post_data['ipid']}}">
</div>
<label class="col-lg-2 col-md-2 control-label"><div class="return_response_msg"></div> </label>