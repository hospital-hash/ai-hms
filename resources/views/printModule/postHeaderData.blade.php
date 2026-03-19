<?php error_reporting(0);
    if($post_data){?>
    <div class="row">
        <div class="form-group row">
            <?php
                foreach($post_data as $key => $data){
                    if($key!='_token' && $data!=''){
                        // condition for company
                        if($key=='company_id')
                        {
                            $key = 'Company';
                            $data = get_company_by_id($data)->credit_compay;
                        }
                        if($key=='billing_head_id')
                        {
                            $key = 'Billing Head';
                            $data = get_billing_head($data)->name;
                        }
                        if($key=='service_head_id')
                        {
                            $key = 'Service Head';
                            $data = get_service_head($data)->name;
                        }
                        if($key=='service_master_id')
                        {
                            $key = 'Service Master';
                            $data = get_service_master_code($data)->service_name;
                        }
                        if($key=='user_id')
                        {
                            $key = 'User';
                            $data = get_user_by_id($data)->name;
                        }
                        if($key=='department_id')
                        {
                            $key = 'Department';
                            $data = get_hospital_sub_department_by_id($data)->name;
                        }
            ?>
            <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
            <div class="col-lg-2 col-md-2">
                <input type="text" class="form-control"  value="{{$data}}" readonly>
            </div> 
                <?php } } ?>
        </div>
    </div>
<?php }?>