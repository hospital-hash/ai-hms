<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use DB;
use App\Models\Admin\TPA_Master;
use App\Models\Admin\Billing_head_master;
use App\Models\Admin\Service_head;
use App\Models\Admin\Service_master;
use App\Models\Admin\Organization_master;
use App\Models\Admin\SOC_Master;
use App\Models\Admin\SOC_service;
use App\Models\Admin\SOC_billing_head_discount;
use App\Models\Admin\SOC_service_head_discount;
use App\Models\Admin\SOC_service_master_discount;
use App\Models\Admin\Pharmacy_discount_scheme;
use App\Models\Admin\Pharmacy_discount_scheme_record;
use App\Models\Admin\Doctor_billing_head_share;
use App\Models\Admin\Doctor_service_head_share;
use App\Models\Admin\Doctor_service_master_share;
use App\Models\Admin\Referral_billing_head_share;
use App\Models\Admin\Referral_service_head_share;
use App\Models\Admin\Referral_service_master_share;
use App\Models\Pharmacy\Ph_intra_store;
use App\Models\Member;
use App\Models\Member_detail;
use App\Models\member_role;
use App\Models\Referral_by_master;
use App\Models\Admin\Doctor_charge_master;
use Illuminate\Support\Str;


use Excel;
use App\Exports\SocServiceCharge;
use App\Imports\SocServiceChargeImport;
use App\Models\Marketing\{
    MarketingProMaster,  
    MarketingCompanyWiseDoctorCommission
};
use App\Models\Incentive\{
    Incentive_incentive_master,
};
use App\Models\IPD\{
    Ward_master,
};


error_reporting(0);
class AdminController extends Controller
{
    function tpa_master(Request $request)
    {
        $page_data = array("page_title" => "TPA Master", "page_url" => "admin/tpa-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'tpa_type_id'  => 'required',
                'credit_company'  => 'required',
                'address'  => 'required',
                // 'country_id'  => 'required',
                // 'state_id'  => 'required',
                // 'city_id'  => 'required',
                'email_id'  => 'required',
                'contact_person'  => 'required',
                'mobile'  => 'required',
            ]);
            $total_rows = TPA_Master::get();
            $date = date("dmY");
            $total_tpa = count(@$total_rows); 
            //////////  insert data //////////
            $db = new TPA_Master;
            $db->type = $post_data['tpa_type_id'];
            $db->company_code = $date.'/'.($total_tpa + 1);
            $db->credit_compay = $post_data['credit_company'];
            $db->address = $post_data['address'];
            $db->country_id = $post_data['country_id'];
            $db->state_id = $post_data['state_id'];
            $db->city_id = $post_data['city_id'];
            // $db->pin_code_id = $data['pin_code'];
            $db->fax_number = $post_data['fax'];
            $db->gst_no = $post_data['gst_no'];
            $db->email_id = $post_data['email_id'];
            $db->contact_person = $post_data['contact_person'];
            $db->phone_no = $post_data['phone'];
            $db->mobile_no = $post_data['mobile'];
            $db->dependent = @$post_data['dependent'];
            $db->discharge_on_due_amt = ($post_data['discharge_on_due_amt']) ? $post_data['discharge_on_due_amt'] : 'false';
            $db->opd_consultation = ($post_data['opd_consultation']) ? $post_data['opd_consultation'] : 'false';
            $db->opd_service = ($post_data['opd_service']) ? $post_data['opd_service'] : 'false';
            $db->mediclaim_status = ($post_data['mediclaim_status']) ? $post_data['mediclaim_status'] : 'false';
            $db->opd_service_discount = ($post_data['opd_service_discount']) ? $post_data['opd_service_discount'] : 'false';
            $db->timestamp = time();
            $db->save();
            $last_ins_id = DB::getPDO()->lastInsertId();
            // insert data into MarketingCompanyWiseDoctorCommission table
            $ins = new MarketingCompanyWiseDoctorCommission;
            $ins->uid = Str::uuid()->toString();
            $ins->tpa_master_id = $last_ins_id;
            $ins->medicine = (@$post_data['medicine']==true) ? 1 : 0;
            $ins->implant = (@$post_data['implant']==true) ? 1 : 0;
            $ins->paid_free_status = (@$post_data['paid_free_status']=='Paid') ? 'Paid' : 'Free';
            $ins->commission_percent = (@$post_data['commission_percent']==true) ? $post_data['commission_percent'] : 0;
            $ins->save();
            // insert data into Incentive_incentive_master table
            for($i=0; $i<count($post_data['incentive_for']); $i++)
            {
                if($post_data['incentive_for'][$i]=='hospital')
                {
                    $permission_status = (@$post_data['hospital_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='pharmacy')
                {
                    $permission_status = (@$post_data['pharmacy_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='implant')
                {
                    $permission_status = (@$post_data['implant_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='free_paid')
                {
                    $permission_status = (@$post_data['free_paid_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='checkSettlement')
                {
                    $permission_status = (@$post_data['checkSettlement_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='free_paid')
                {
                    $permission_status = (@$post_data['free_paid_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='checkSettlement')
                {
                    $permission_status = (@$post_data['checkSettlement_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='incentive_amt')
                {
                    $permission_status = (@$post_data['incentive_amt_'.$i]) ? $post_data['incentive_amt_'.$i] : 0;
                }
                $qry = Incentive_incentive_master::where(['company_id'=>$last_ins_id,'incentive_for'=>$post_data['incentive_for'][$i]])->first();
                if($qry)
                {
                    Incentive_incentive_master::where(['company_id'=>$last_ins_id,'incentive_for'=>$post_data['incentive_for'][$i],'id'=>$qry->id])->update(['permission_status'=>$permission_status]);
                }
                else
                {
                    $ins = new Incentive_incentive_master;
                    $ins->uid = Str::uuid()->toString();
                    $ins->order_id = time().$i;
                    $ins->company_id = $last_ins_id;
                    $ins->billing_head_id = '';
                    $ins->incentive_for = $post_data['incentive_for'][$i];
                    $ins->permission_status = $permission_status;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->status = 1;
                    $ins->time_stamps = time();
                    $ins->save();
                }
            }

            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
            $page_data['incentives'] = [];
            return view('admin/tpa_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function tpa_master_status(Request $request,$id)
    {
        $row = TPA_Master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            TPA_Master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "TPA MAster Inactive Successfully.";
        }
        if($row->status==0)
        {
            TPA_Master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "TPA MAster Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function delete_tpa_master(Request $request,$id)
    {
        TPA_Master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "TPA Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function update_tpa_master(Request $request,$id)
    {
        $page_data = array("page_title" => "TPA Master", "page_url" => "admin/tpa-master");
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        $row = TPA_Master::where('id',$id)->first();
        $page_data['commission'] = MarketingCompanyWiseDoctorCommission::where(['tpa_master_id'=>$row->id])->first();
        $page_data['incentives'] = Incentive_incentive_master::where(['company_id'=>$row->id])->get();
        if($post_data = $request->all())
        {
            $request->validate([
                'tpa_type_id'  => 'required',
                'credit_company'  => 'required',
                'address'  => 'required',
                // 'country_id'  => 'required',
                // 'state_id'  => 'required',
                // 'city_id'  => 'required',
                'email_id'  => 'required',
                'contact_person'  => 'required',
                'mobile'  => 'required',
            ]);
            //////////  update data //////////
            $db['type'] = $post_data['tpa_type_id'];
            $db['credit_compay'] = $post_data['credit_company'];
            $db['address'] = $post_data['address'];
            $db['country_id'] = $post_data['country_id'];
            $db['state_id'] = $post_data['state_id'];
            $db['city_id'] = $post_data['city_id'];
            // $db->pin_code_id = $data['pin_code'];
            $db['fax_number'] = $post_data['fax'];
            $db['gst_no'] = $post_data['gst_no'];
            $db['email_id'] = $post_data['email_id'];
            $db['contact_person'] = $post_data['contact_person'];
            $db['phone_no'] = $post_data['phone'];
            $db['mobile_no'] = $post_data['mobile'];
            $db['dependent'] = @$post_data['dependent'];
            $db['discharge_on_due_amt'] = ($post_data['discharge_on_due_amt']) ? $post_data['discharge_on_due_amt'] : 'false';
            $db['opd_consultation'] = ($post_data['opd_consultation']) ? $post_data['opd_consultation'] : 'false';
            $db['opd_service'] = ($post_data['opd_service']) ? $post_data['opd_service'] : 'false';
            $db['mediclaim_status'] = ($post_data['mediclaim_status']) ? $post_data['mediclaim_status'] : 'false';
            $db['opd_service_discount'] = ($post_data['opd_service_discount']) ? $post_data['opd_service_discount'] : 'false';
            TPA_Master::where('id',$id)->update($db);

            $last_ins_id = $id;
            $UpData['medicine'] = (@$post_data['medicine']) ? 1 : 0;
            $UpData['implant'] = (@$post_data['implant']) ? 1 : 0;
            $UpData['paid_free_status'] = (@$post_data['paid_free_status']=='Paid') ? 'Paid' : 'Free';
            $UpData['commission_percent'] = (@$post_data['commission_percent']) ? $post_data['commission_percent'] : 0;
            MarketingCompanyWiseDoctorCommission::where(['tpa_master_id'=>$last_ins_id,'id'=>$page_data['commission']->id])->update($UpData);
            // insert data into Incentive_incentive_master table
            for($i=0; $i<count($post_data['incentive_for']); $i++)
            {
                if($post_data['incentive_for'][$i]=='hospital')
                {
                    $permission_status = (@$post_data['hospital_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='pharmacy')
                {
                    $permission_status = (@$post_data['pharmacy_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='implant')
                {
                    $permission_status = (@$post_data['implant_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='free_paid')
                {
                    $permission_status = (@$post_data['free_paid_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='checkSettlement')
                {
                    $permission_status = (@$post_data['checkSettlement_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='incentive_amt')
                {
                    $permission_status = (@$post_data['incentive_amt_'.$i]) ? $post_data['incentive_amt_'.$i] : 0;
                }
                $qry = Incentive_incentive_master::where(['company_id'=>$last_ins_id,'incentive_for'=>$post_data['incentive_for'][$i]])->first();
                if($qry)
                {
                    Incentive_incentive_master::where(['company_id'=>$last_ins_id,'incentive_for'=>$post_data['incentive_for'][$i],'id'=>$qry->id])->update(['permission_status'=>$permission_status]);
                }
                else
                {
                    $ins = new Incentive_incentive_master;
                    $ins->uid = Str::uuid()->toString();
                    $ins->order_id = time().$i;
                    $ins->company_id = $last_ins_id;
                    $ins->billing_head_id = '';
                    $ins->incentive_for = $post_data['incentive_for'][$i];
                    $ins->permission_status = $permission_status;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->status = 1;
                    $ins->time_stamps = time();
                    $ins->save();
                }
            }
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            return view('admin/tpa_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    ##########  billing head master module  ##########
    function billing_head_master(Request $request)
    {
        $page_data = array("page_title" => "Billing Head Master", "page_url" => "admin/billing-head-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Billing_head_master;
            $db->name = strtoupper($post_data['name']);
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Billing_head_master::whereIn('status',[0,1])->orderBy('name','ASC')->get();
            return view('admin/billing_head_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function billing_head_master_status(Request $request,$id)
    {
        $row = Billing_head_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Billing_head_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Billing Head Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Billing_head_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Billing Head Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function delete_billing_head_master(Request $request,$id)
    {
        Billing_head_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Billing Head Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function update_billing_head_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Billing Head Master", "page_url" => "admin/billing-head-master");
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = strtoupper($post_data['name']);
            Billing_head_master::where('id',$id)->update($db);
            return redirect('admin/billing-head-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Billing_head_master::whereIn('status',[0,1])->orderBy('name','ASC')->get();
            $row = Billing_head_master::where('id',$id)->first();
            return view('admin/billing_head_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    ########## service head master module  ##########
    function service_head_master(Request $request)
    {
        $page_data = array("page_title" => "Service Head Master", "page_url" => "/admin/service-head-master");
        $results = Service_head::whereIn('status',[0,1])->orderBy('name','ASC')->get();
        return view('admin/service_head_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_service_head_master(Request $request)
    {
        $page_data = array("page_title" => "Service Head Master", "page_url" => "/admin/service-head-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_head_name'  => 'required',
                'billing_head_master_id'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Service_head;
            $db->name = strtoupper($post_data['service_head_name']);
            $db->billing_head_id = $post_data['billing_head_master_id'];
            $db->link_services = $post_data['link_module_id'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
    }
    function service_head_master_status(Request $request,$id)
    {
        $row = Service_head::where(['id'=>$id])->first();
        
        if($row->status==1)
        {
            Service_head::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Billing Head Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            
            Service_head::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Billing Head Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function delete_service_head_master(Request $request,$id)
    {
        Service_head::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Billing Head Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function update_service_head_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Service Head Master", "page_url" => "/admin/service-head-master", "update_url"=>"admin/service-head-master/update");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_head_name'  => 'required',
                'billing_head_master_id'  => 'required',
                // 'link_module_id'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = strtoupper($post_data['service_head_name']);
            $db['billing_head_id'] = $post_data['billing_head_master_id'];
            $db['link_services'] = $post_data['link_module_id'];
            Service_head::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Service_head::whereIn('status',[0,1])->orderBy('name','ASC')->get();
            $row = Service_head::where('id',$id)->first();
            return view('admin/service_head_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    ########## service master module  ##########
    function service_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/admin/service-master");
        
        if($post_data = $request->all())
        {
            // Form validation
            $rules = [
                'service_head_id' => 'required|integer',
                'service_name' => 'required|string|max:255',
                'inseration_mode' => 'required',
                'source' => 'required',
                // 'sample_type_id' => 'required|integer',
                // 'hospital_cost' => 'required|numeric|min:0',
            ];

            // Conditional validation for company-wise rates
            if($request->company_wise_rates == 1) {
                $rules['company_ids'] = 'required|array';
                $rules['selected_companies'] = 'required|array|min:1';
            }

            $request->validate($rules);

            DB::beginTransaction();

            try {
                // Insert Service Master first
                $existing = Service_master::where('service_name', strtoupper($post_data['service_name']))->first();
                if ($existing) {
                    return redirect()->back()
                        ->with('error', 'Service name already exists!')
                        ->withInput();
                }
                $db = new Service_master();
                $db->service_head_id = $post_data['service_head_id'];
                $db->sample_type_id = $post_data['sample_type_id'];
                $db->sm_code = time() . mt_rand(100, 999);
                $db->service_name = strtoupper($post_data['service_name']);
                $db->hospital_cost = $post_data['hospital_cost'];
                $db->grade = $post_data['grade'] ?? null;
                $db->inseration_mode = $post_data['inseration_mode'];
                $db->source = $post_data['source'];
                $db->timestamp = time();
                $db->save();

                // Initialize variables
                $totalSocRecords = 0;
                $totalCompanies = 0;

                if($request->company_wise_rates == 1) {
                    // Get the newly created service master ID
                    $serviceMasterId = $db->id;
                    $billingHeadId = Service_head::where('id', $post_data['service_head_id'])->value('billing_head_id');
                    $serviceHeadId = $post_data['service_head_id'];
                    
                    // Prepare bulk insert data for SOC services
                    $socServicesData = [];
                    $currentTimestamp = now();
                    
                    // Get only selected companies
                    $selectedCompanies = $request->selected_companies ?? [];
                    $totalCompanies = count($selectedCompanies);

                    foreach ($selectedCompanies as $companyId) {
                        // Skip if company not in company_ids
                        if (!in_array($companyId, $request->company_ids)) {
                            continue;
                        }

                        // Get company code
                        $companyCode = $request->{'company_code_'.$companyId} ?? null;
                        
                        // Get ward IDs for this company
                        $wardIdsField = 'ward_ids_' . $companyId;
                        $wardIds = $request->input($wardIdsField, []);

                        if (empty($wardIds)) {
                            continue;
                        }
                        
                        foreach ($wardIds as $wardIndex => $wardId) {
                            // Get SOC charge for this company and ward
                            $socCharge = $request->{'ward_wise_rate_'.$companyId}[$wardIndex] ?? 0;

                            // Skip if no charge provided
                            if (empty($socCharge) || $socCharge <= 0) {
                                continue;
                            }

                            // Check if record already exists
                            $exists = DB::table('soc_services')->where([
                                'company_id' => $companyId,
                                'billing_head_id' => $billingHeadId,
                                'service_head_id' => $serviceHeadId,
                                'service_master_id' => $serviceMasterId,
                                'ward_id' => $wardId,
                            ])->exists();
                                
                            // Only insert if doesn't exist
                            if (!$exists) {
                                $socServicesData[] = [
                                    'code' => $companyCode,
                                    'company_id' => $companyId,
                                    'billing_head_id' => $billingHeadId,
                                    'service_head_id' => $serviceHeadId,
                                    'service_master_id' => $serviceMasterId,
                                    'ward_id' => $wardId,
                                    'soc_charge' => $socCharge,
                                    'status' => 1,
                                    'timestamp' => time(),
                                    'created_at' => $currentTimestamp,
                                    'updated_at' => $currentTimestamp,
                                ];
                            }
                        }
                    }

                    // Bulk insert all SOC services
                    if (!empty($socServicesData)) {
                        // Insert in chunks of 500 records for better performance
                        $chunks = array_chunk($socServicesData, 500);
                        foreach ($chunks as $chunk) {
                            DB::table('soc_services')->insert($chunk);
                        }
                        $totalSocRecords = count($socServicesData);
                    }
                }

                DB::commit();

                // Dynamic success message
                if($request->company_wise_rates == 1) {
                    return redirect()->back()->with('success', $page_data['page_title'] . ' Added Successfully! ' . $totalSocRecords . ' SOC rates saved for ' . $totalCompanies . ' companies.');
                } else {
                    return redirect()->back()->with('success', $page_data['page_title'] . ' Added Successfully!');
                }

            } catch (\Exception $e) {
                DB::rollBack();
                
                // Log the error
                \Log::error('Service Master Creation Error: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                    'data' => $post_data
                ]);

                return redirect()->back()
                    ->with('error', 'Error saving service master: ' . $e->getMessage())
                    ->withInput();
            }
        }
        else
        {
            $wardPrices = collect();
            $results = Service_master::with([
                'serviceHead:id,name,billing_head_id',
                'serviceSmpleType:id,name'
            ])
            ->select('id', 'sm_code', 'service_name', 'service_head_id', 'grade', 'inseration_mode', 'source', 'created_at', 'sample_type_id','status')
            ->whereIn('status', [0, 1])
            ->orderBy('service_name', 'ASC')
            ->get();
            
            $compaines = (new TPA_Master())->getActiveRecords();
            $wards = (new Ward_master())->getActiveRecords();
            
            return view('admin/service_master', [
                'results' => $results,
                'page_data' => $page_data,
                'compaines' => $compaines,
                'wards' => $wards,
                'wardPrices' => $wardPrices,
            ]);
        }
    }
    function service_master_old(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/admin/service-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_head_id' =>'required',
                'service_name'  => 'required',
                'inseration_mode'  => 'required',
                'source'  => 'required',
            ]);
            foreach($request->company_ids as $company)
            {
                if(in_array($company,$request->selected_companies))
                {
                    $companyId = $company;
                    $companyCode = $request->company_code_.$company;
                    $serviceMasterId = '';
                    $billingHeadId = '';
                    $serviceHeadId = '';
                    foreach($request->{'ward_ids_'.$companyId} as $ward)
                    {
                        $wardId = $ward;
                        echo $ward.' ';
                        $check = DB::table('soc_services')->where(
                            ['company_id' =>$companyId,'billing_head_id'=>$billingHeadId,
                             'service_head_id'=>$billingHeadId,'service_master_id'=>$serviceHeadId,
                             'ward_id'=>$wardId
                            ]
                        )->first();
                        if(empty($check))
                        {
                            $ins = new SOC_service;
                            $ins->code = $companyCode;
                            $ins->company_id = $companyCode;
                            $ins->billing_head_id = $companyCode;
                            $ins->service_head_id = $companyCode;
                            $ins->service_master_id = $companyCode;
                            $ins->ward_id = $companyCode;
                            $ins->soc_charge = $companyCode;
                            $ins->status = 1;
                            $ins->timestamp = 1;
                            $ins->created_at = 1;
                            $ins->updated_at = 1;
                        }
                    }

                }
            }
            dd($post_data);
            //////////  insert data //////////
            $db = new Service_master;
            $db->service_head_id = $post_data['service_head_id'];
            $db->sample_type_id = $post_data['sample_type_id'];
            $db->sm_code = time().mt_rand(000,999);
            $db->service_name = strtoupper($post_data['service_name']);
            $db->hospital_cost = $post_data['hospital_cost'];
            $db->grade = $post_data['grade'];
            $db->inseration_mode = $post_data['inseration_mode'];
            $db->source = $post_data['source'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
           $results = Service_master::with([
                'serviceHead:id,name,billing_head_id', // first relation
                'serviceSmpleType:id,name'             // second relation
            ])
            ->select('id', 'sm_code', 'service_name', 'service_head_id', 'grade', 'inseration_mode', 'source', 'created_at', 'sample_type_id') // include foreign key!
            ->whereIn('status', [0, 1])
            ->orderBy('service_name', 'ASC')
            ->get();
            $compaines = (new TPA_Master())->getActiveRecords();
            $wards = (new Ward_master())->getActiveRecords();
            return view('admin/service_master',['results'=>$results,'page_data'=>$page_data,'compaines'=>$compaines,'wards'=>$wards]);
        }
    }
    function service_master_status(Request $request,$id)
    {
        $row = Service_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Service_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Service Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Service_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Service Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function delete_service_master(Request $request,$id)
    {
        Service_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Billing Head Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function update_service_master(Request $request, $id)
    {
        $page_data = array(
            "page_title" => "Service Master", 
            "page_url" => "/admin/service-master", 
            "update_url" => "admin/service-master/update/".$id
        );
        
        if($post_data = $request->all())
        {
            // Form validation
            $rules = [
                'service_head_id' => 'required|integer',
                'service_name' => 'required|string|max:255',
                'inseration_mode' => 'required',
                'source' => 'required',
                // 'hospital_cost' => 'required|numeric|min:0',
            ];

            // Conditional validation for company-wise rates
            if($request->company_wise_rates == 1) {
                $rules['company_ids'] = 'required|array';
                $rules['selected_companies'] = 'required|array|min:1';
            }

            $request->validate($rules);

            DB::beginTransaction();

            try {
                $exists = Service_master::where('service_name', strtoupper($post_data['service_name']))
                    ->where('id', '!=', $id)
                    ->exists();

                if ($exists) {
                    return redirect()->back()
                        ->with('error', 'Service name already exists!')
                        ->withInput();
                }
                // Update Service Master
                $db = [
                    'service_head_id' => $post_data['service_head_id'],
                    'sample_type_id' => $post_data['sample_type_id'],
                    'sm_code' => $post_data['service_code'],
                    'service_name' => strtoupper($post_data['service_name']),
                    'hospital_cost' => $post_data['hospital_cost'],
                    'grade' => $post_data['grade'] ?? null,
                    'inseration_mode' => $post_data['inseration_mode'],
                    'source' => $post_data['source'],
                    'updated_at' => now(),
                ];
                
                Service_master::where('id', $id)->update($db);

                // Initialize variables
                $totalSocRecords = 0;
                $totalCompanies = 0;
                $updatedRecords = 0;
                $insertedRecords = 0;

                if($request->company_wise_rates == 1) {
                    // Get IDs
                    $serviceMasterId = $id;
                    $billingHeadId = Service_head::where('id', $post_data['service_head_id'])->value('billing_head_id');
                    $serviceHeadId = $post_data['service_head_id'];
                    
                    // Prepare bulk insert/update data for SOC services
                    $socServicesData = [];
                    $currentTimestamp = now();
                    
                    // Get only selected companies
                    $selectedCompanies = $request->selected_companies ?? [];
                    $totalCompanies = count($selectedCompanies);

                    foreach ($selectedCompanies as $companyId) {
                        // Skip if company not in company_ids
                        if (!in_array($companyId, $request->company_ids)) {
                            continue;
                        }

                        // Get company code
                        $companyCode = $request->{'company_code_'.$companyId} ?? null;
                        
                        // Get ward IDs for this company
                        $wardIdsField = 'ward_ids_' . $companyId;
                        $wardIds = $request->input($wardIdsField, []);

                        if (empty($wardIds)) {
                            continue;
                        }
                        
                        foreach ($wardIds as $wardIndex => $wardId) {
                            // Get SOC charge for this company and ward
                            $socCharge = $request->{'ward_wise_rate_'.$companyId}[$wardIndex] ?? 0;

                            // Skip if no charge provided
                            if ($socCharge === null || $socCharge === '') {
                                continue;
                            }

                            // Check if record already exists
                            $existingRecord = DB::table('soc_services')->where([
                                'company_id' => $companyId,
                                'billing_head_id' => $billingHeadId,
                                'service_head_id' => $serviceHeadId,
                                'service_master_id' => $serviceMasterId,
                                'ward_id' => $wardId,
                            ])->first();

                            $recordData = [
                                'code' => $companyCode,
                                'company_id' => $companyId,
                                'billing_head_id' => $billingHeadId,
                                'service_head_id' => $serviceHeadId,
                                'service_master_id' => $serviceMasterId,
                                'ward_id' => $wardId,
                                'soc_charge' => $socCharge,
                                'status' => 1,
                                'updated_at' => $currentTimestamp,
                            ];
                                
                            if ($existingRecord) {
                                // Update existing record
                                DB::table('soc_services')
                                    ->where('id', $existingRecord->id)
                                    ->update($recordData);
                                $updatedRecords++;
                            } else {
                                // Prepare for insert
                                $recordData['timestamp'] = time();
                                $recordData['created_at'] = $currentTimestamp;
                                $socServicesData[] = $recordData;
                            }
                        }
                    }

                    // Bulk insert new SOC services
                    if (!empty($socServicesData)) {
                        // Insert in chunks of 500 records for better performance
                        $chunks = array_chunk($socServicesData, 500);
                        foreach ($chunks as $chunk) {
                            DB::table('soc_services')->insert($chunk);
                        }
                        $insertedRecords = count($socServicesData);
                    }

                    $totalSocRecords = $insertedRecords + $updatedRecords;
                }

                DB::commit();

                // Dynamic success message
                if($request->company_wise_rates == 1) {
                    return redirect('admin/service-master')->with('success', 
                        $page_data['page_title'] . ' Updated Successfully! ' . 
                        $totalSocRecords . ' SOC rates processed (' . 
                        $insertedRecords . ' new, ' . 
                        $updatedRecords . ' updated) for ' . 
                        $totalCompanies . ' companies.'
                    );
                } else {
                    return redirect('admin/service-master')->with('success', $page_data['page_title'] . ' Updated Successfully!');
                }

            } catch (\Exception $e) {
                DB::rollBack();
                
                // Log the error
                \Log::error('Service Master Update Error: ' . $e->getMessage(), [
                    'id' => $id,
                    'trace' => $e->getTraceAsString(),
                    'data' => $post_data
                ]);

                return redirect()->back()
                    ->with('error', 'Error updating service master: ' . $e->getMessage())
                    ->withInput();
            }
        }
        else
        {
            // GET request - Show the form
            $results = Service_master::with([
                'serviceHead:id,name,billing_head_id',
                'serviceSmpleType:id,name'
            ])
            ->select('id', 'sm_code', 'service_name', 'service_head_id', 'grade', 'inseration_mode', 'source', 'created_at', 'sample_type_id','status')
            ->whereIn('status', [0, 1])
            ->orderBy('service_name', 'ASC')
            ->get();
            
            $compaines = DB::table('tpa_masters as tm')
                         ->leftJoin('soc_services as ss', function($join) use ($id){
                            $join->on('ss.company_id','=','tm.id')
                                    ->where('ss.status',1)
                                    ->where('ss.service_master_id',$id);
                         })
            ->select(
                'tm.id',
                'tm.credit_compay',
                'ss.id as ss_id',
                'ss.code',
                'ss.soc_charge'
            )
            ->groupBy('tm.id')
            ->orderBy('tm.credit_compay')
            ->where('tm.status',1)
            ->get();
            $wards = (new Ward_master())->getActiveRecords();
            
            $row = Service_master::with([
                'serviceHead:id,name,billing_head_id',
                'serviceSmpleType:id,name'
            ])->where('id', $id)->first();

            $wardPrices = DB::table('soc_services')
            ->where([
                'service_master_id' => $id,
                'billing_head_id' => $row->serviceHead->billing_head_id,
                'service_head_id' => $row->serviceHead->id,
                'status' => 1,
            ])
            ->whereIn('company_id', $compaines->pluck('id'))
            ->whereIn('ward_id', $wards->pluck('id'))
            ->select('company_id', 'ward_id', 'soc_charge')
            ->get()
            ->mapWithKeys(function($item) {
                // Create composite key for O(1) lookup
                return ["{$item->company_id}_{$item->ward_id}" => $item];
            });

            // Get existing SOC services for this service master
            $existingSocServices = DB::table('soc_services')
                ->where('service_master_id', $id)
                ->where('status', 1)
                ->get()
                ->groupBy('company_id');

            return view('admin/service_master', [
                'row' => $row,
                'id' => $id,
                'results' => $results,
                'page_data' => $page_data,
                'compaines' => $compaines,
                'wards' => $wards,
                'existingSocServices' => $existingSocServices,
                'wardPrices' => $wardPrices
            ]);
        }
    }
    function update_service_master_old(Request $request,$id)
    {
        $page_data = array("page_title" => "Service Head Master", "page_url" => "/admin/service-master", "update_url"=>"admin/service-master/update/".$id);
        if($post_data = $request->all())
        {
             //////////  form validation //////////
            $request->validate([
                'service_head_id' =>'required',
                'service_name'  => 'required',
                'inseration_mode'  => 'required',
                'source'  => 'required',
            ]);
            //////////  update data //////////
            
            $db['service_head_id'] = $post_data['service_head_id'];
            $db['sample_type_id'] = $post_data['sample_type_id'];
            $db['sm_code'] = $post_data['service_code'];
            $db['service_name'] = strtoupper($post_data['service_name']);
            $db['hospital_cost'] = $post_data['hospital_cost'];
            $db['grade'] = $post_data['grade'];
            $db['inseration_mode'] = $post_data['inseration_mode'];
            $db['source'] = $post_data['source'];
            Service_master::where('id',$id)->update($db);
            return redirect('admin/service-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Service_master::with([
                'serviceHead:id,name,billing_head_id',
                'serviceSmpleType:id,name'
            ])
            ->select('id', 'sm_code', 'service_name', 'service_head_id', 'grade', 'inseration_mode', 'source', 'created_at', 'sample_type_id')
            ->whereIn('status', [0, 1])
            ->orderBy('service_name', 'ASC')
            ->get();
            
            $compaines = (new TPA_Master())->getActiveRecords();
            $wards = (new Ward_master())->getActiveRecords();
            $row = Service_master::with([
                'serviceHead:id,name,billing_head_id',
                'serviceSmpleType:id,name'
            ])->where('id',$id)->first();
            return view('admin/service_master', [
                'row'=>$row,'id'=>$id,
                'results' => $results,
                'page_data' => $page_data,
                'compaines' => $compaines,
                'wards' => $wards
            ]);
        }
        
    }
    function organization_master(Request $request)
    {
        $page_data = array("page_title" => "Organization Master", "page_url" => "/admin/organization-master",'store_url'=>'/admin/store-organization-master');
        $results = Organization_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('admin/organization_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_organization_master(Request $request)
    {
        $page_data = array("page_title" => "Organization Master", "page_url" => "/admin/organization-master",'store_url'=>'/admin/store-organization-master');
        if($post_data = $request->all())
        {
            $organization_logo = $request->file('logo');
            if($request->hasFile('logo'))
            {
                $organization_logo_name = @time().$organization_logo->getClientOriginalName();
                @$organization_logo->move("members/organization/",@time().$organization_logo->getClientOriginalName());
            }
            else
            {
                $organization_logo_name = '';
            }
            $db = new Organization_master;
            $db->hospita_name = $post_data['hospita_name'];
            $db->mobile = $post_data['mobile'];
            $db->fax = $post_data['fax'];
            $db->country_id = $post_data['country_id'];
            $db->state_id = $post_data['state_id'];
            $db->city_id = $post_data['city_id'];
            $db->address = $post_data['address'];
            $db->website_url = $post_data['website_url'];
            $db->logo = $post_data['logo'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
    }
    function organization_master_status(Request $request,$id)
    {
        $row = Organization_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Organization_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Orgnization MAster Inactive Successfully.";
        }
        if($row->status==0)
        {
            Organization_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Orgnization MAster Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function soc_master(Request $request)
    {
        $page_data = array("page_title" => "SOC Master", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-master');
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
        return view('admin/soc_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function soc_bulk_upload_export(Request $request)
    {
        $page_data = get_current_page_data();
        return view('admin/master/soc_bulk_upload_export',['results'=>$results,'page_data'=>$page_data]);
    }
    function soc_bulk_export(Request $request)
    {
        if($post_data = $request->all())
        {
            
            $soc_data = new SocServiceCharge([
                'company_id'=>$post_data['tpa_master_id'],
                'ward_master_id'=>$post_data['ward_master_id'],
            ]);
            return Excel::download($soc_data,'soc.csv');
        }
    }
    function soc_bulk_import(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'soc_excel' => 'required|max:10000|mimes:xlsx,xls',
                'tpa_master_id' => 'required',
                'ward_master_id' => 'required'
            ]);
            $qry = SOC_service::where(['company_id'=>$post_data['tpa_master_id'],'ward_id'=>$post_data['ward_master_id']])->delete();
            Excel::import(new SocServiceChargeImport, $request->file('soc_excel'));
            return redirect()->back()->with('success',' Excel Import Successfully');
        }
    }
    function soc_bulk_update(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'soc_excel' => 'required|max:10000|mimes:xlsx,xls',
            ]);
            $data = Excel::toCollection(new SocServiceChargeImport, $request->file('soc_excel'));
            foreach($data[0] as $row)
            {
                // dd($row[1].' - '.$row[2].' - '.$row[3].' - '.$row[4].' - '.$row[5].' - '.$row[11]);
                SOC_service::where('id',$row[0])->update([
                    'soc_charge'=>$row[11],
                    'code'=>$row[12],
                ]);
            }
            return redirect()->back()->with('success',' Excel Update Successfully');
        }
    }
    function soc_billing_head(Request $request, $tpa_id)
    {
        $page_data = array("page_title" => "SOC Billing Head", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-billing-head/'.$tpa_id,'tpa_id'=>$tpa_id);
        $results = Billing_head_master::where('status',1)->orderBy('id','DESC')->paginate(15);
        return view('admin/soc_billing_head',['results'=>$results,'page_data'=>$page_data,'tpa_id'=>$tpa_id]);
    }
    function store_soc_billing_head(Request $request, $tpa_id)
    {
        $page_data = array("page_title" => "SOC Billing Head", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-billing-head/'.$tpa_id,'tpa_id'=>$tpa_id);
        if($post_data = $request->all())
        {
            if(@$post_data['billing_head_id']==null)
            {
                return redirect()->back()->with('error',' Please Select Billing Head.');
            }
            else
            {
                DB::table('soc_masters')->where('company_id',$tpa_id)->delete();
                $i=0;
                foreach($post_data['billing_head_id'] as $billing_head)
                {
                    $db['soc_master_code'] = mt_rand(00000,99999).$i.$tpa_id;
                    $db['company_id'] = $tpa_id;
                    $db['effective_date'] = $post_data['effective_date'];
                    $db['end_date'] = $post_data['end_date'];
                    $db['billing_head_id'] = $billing_head;
                    $db['timestamp'] = time();
                    DB::table('soc_masters')->insert($db);
                }
                return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
            }
        }
    }
    function soc_service_heads(Request $request, $tpa_id,$billing_head_id)
    {
        $page_data = array("page_title" => "SOC Service Head", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-billing-head/'.$tpa_id,'tpa_id'=>$tpa_id,'billing_head_id'=>$billing_head_id);
        $results = Service_head::whereIn('status',[1])->where('billing_head_id',$billing_head_id)->orderBy('id','DESC')->get();
        return view('admin/soc_service_heads',['results'=>$results,'page_data'=>$page_data,'tpa_id'=>$tpa_id]);
    }
    function soc_services(Request $request, $tpa_id,$billing_head_id,$service_head_id)
    {
        $page_data = array("page_title" => "SOC Services", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-services/'.$tpa_id.'/'.$billing_head_id.'/'.$service_head_id,'tpa_id'=>$tpa_id,'billing_head_id'=>$billing_head_id,'service_head_id'=>$service_head_id);
        $results = Service_master::whereIn('status',[1])->where('service_head_id',$service_head_id)->orderBy('id','DESC')->paginate(50);
        $soc_services = SOC_service::where(['company_id'=>$tpa_id,'billing_head_id'=>$billing_head_id,'service_head_id'=>$service_head_id])->get();
        return view('admin/soc_services',['results'=>$results,'page_data'=>$page_data,'soc_services'=>$soc_services]);
    }
    function store_soc_services(Request $request, $tpa_id,$billing_head_id,$service_head_id)
    {
        $page_data = array("page_title" => "SOC Services", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-billing-head/'.$tpa_id,'tpa_id'=>$tpa_id,'billing_head_id'=>$billing_head_id,'service_head_id'=>$service_head_id);
        if($post_data = $request->all())
        {
            $row = SOC_service::where(['company_id'=>$post_data['tpa_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id']])->first();
            if($row)
            {
                //SOC_service::where(['company_id'=>$post_data['tpa_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id']])->delete();
            }
            for($i = 0; $i<count($post_data['soc_service_charge']); $i++)
            {

                SOC_service::where(['company_id'=>$post_data['tpa_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_master_id'][$i],'ward_id'=>$post_data['ward_id'][$i]])->delete();
                // $db = new SOC_service;
                // $db->company_id = $post_data['tpa_id'];
                // $db->billing_head_id = $post_data['billing_head_id'];
                // $db->service_head_id = $post_data['service_head_id'];
                // $db->service_master_id = $post_data['service_master_id'][$i];
                // $db->ward_id = $post_data['ward_id'][$i];
                // $db->soc_charge = $post_data['soc_service_charge'][$i];
                // $db->timestamp = time();
                // $db->save();
            }
            for($i = 0; $i<count($post_data['soc_service_charge']); $i++)
            {
                $db = new SOC_service;
                $db->company_id = $post_data['tpa_id'];
                $db->billing_head_id = $post_data['billing_head_id'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_master_id = $post_data['service_master_id'][$i];
                $db->ward_id = $post_data['ward_id'][$i];
                $db->soc_charge = $post_data['soc_service_charge'][$i];
                $db->timestamp = time();
                $db->save();
            }
            // echo count($post_data['soc_service_charge']); die();
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        
        
    }
    function modify_soc_service_charge(Request $request)
    {
        $post_data = $request->all();
        if($post_data['serviceFor']=='price')
        {
            $row = SOC_service::where(['company_id'=>$post_data['tpa_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'], 'service_master_id'=>$post_data['service_master_id'], 'ward_id'=>$post_data['ward_id']])->first();
            if($row==true)
            {
                SOC_service::where(['company_id'=>$post_data['tpa_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'], 'service_master_id'=>$post_data['service_master_id'], 'ward_id'=>$post_data['ward_id']])->update(['soc_charge'=>$post_data['service_charge']]);
                $message = "SOC Charge Update Successfully";
            }
            else
            {
                $db = new SOC_service;
                $db->company_id = $post_data['tpa_id'];
                $db->billing_head_id = $post_data['billing_head_id'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_master_id = $post_data['service_master_id'];
                $db->ward_id = $post_data['ward_id'];
                $db->soc_charge = $post_data['service_charge'];
                $db->timestamp = time();
                $db->save();
                $message = "SOC Charge Added Successfully";
            }
        }
        else
        {
            SOC_service::where(['company_id'=>$post_data['tpa_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'], 'service_master_id'=>$post_data['service_master_id']])->update(['code'=>$post_data['service_charge']]);
                $message = "Code Update Successfully";
        }
        echo $message;
        
         
    }
    function pharmacy_discount_scheme()
    {
        $page_data = array("page_title" => "Pharmacy Discount Scheme", "page_url" => "/admin/pharmacy-discount-scheme",'store_url'=>'');
        $page_data['company'] = TPA_Master::where('status',1)->orderBy('credit_compay','DESC')->get();
        $results = array('OPD PHARMACY','IPD PHARMACY');
        $page_data['wards'] = get_active_record_array_results('ward_masters');
        return view('admin/pharmacy_discount_scheme',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_sub_wards_by_ward_master_id(Request $request)
    {
        if($postData = $request->all())
        {
            $subWards = DB::table('sub_wards')->where('ward_master_id',$postData['request_id'])->get();
            $output = '<option value="">~~ Select Sub Ward ~~</option>';
            foreach($subWards as $subWard)
            {
                $output .= '
                    <option value="'.$subWard->id.'">'.$subWard->name.'</option>
                ';
            }
            echo $output;
        }
    }
    function store_pharmacy_discount_scheme(Request $request)
    {
        if($postData = $request->post())
        {
            if($postData['discount_for']=='opd')
            {
                $request->validate([
                    'company_id'  => 'required',
                    'start_date'  => 'required',
                    'end_date'  => 'required',
                    'pharmacy_sale'  => 'required',
                    'discount_type'  => 'required',
                    'discount_type_amount'  => 'required',
                ]);
            }
            if($postData['discount_for']=='ipd')
            {
                $request->validate([
                    'company_id'  => 'required',
                    'ward_master_id'  => 'required',
                    'sub_ward_id'  => 'required',
                    'start_date'  => 'required',
                    'end_date'  => 'required',
                    'discount_type'  => 'required',
                    'discount_type_amount'  => 'required',
                ]);
            }
            
            $discount_for_issue_to_patient = ($postData['issue_to_patient']=='issue_to_patient') ? 'true' : 'false';
            $discount_for_pharmacy_sale = ($postData['pharmacy_sale']=='pharmacy_sale') ? 'true' : 'false';
            $dbIns = new Pharmacy_discount_scheme;
            $dbIns->discount_for = $postData['discount_for'];
            $dbIns->company_id = $postData['company_id'];
            $dbIns->company_name = get_company_by_id($postData['company_id'])->credit_compay;
            $dbIns->ward_id = $postData['ward_master_id'];
            $dbIns->ward_name = get_ward_master_by_id($postData['ward_master_id'])->name;
            $dbIns->sub_ward_id = $postData['sub_ward_id'];
            $dbIns->sub_ward_name = get_sub_ward_by_id($postData['sub_ward_id'])->name;
            $dbIns->start_date = $postData['start_date'];
            $dbIns->end_date = $postData['end_date'];
            $dbIns->discount_for_issue_to_patient = $discount_for_issue_to_patient;
            $dbIns->discount_for_pharmacy_sale = $discount_for_pharmacy_sale;
            $dbIns->discount_type = $postData['discount_type'];
            $dbIns->discount_type_amount = $postData['discount_type_amount'];
            $dbIns->center_code = Auth()->User()->center_code;
            $dbIns->created_by_id = Auth()->User()->id;
            $dbIns->created_by_name = Auth()->User()->name;
            $dbIns->status = 1;
            $dbIns->timestamp = time();
            $dbIns->save();
            $dbInsII = new Pharmacy_discount_scheme_record;
            $dbInsII->discount_for = $postData['discount_for'];
            $dbInsII->company_id = $postData['company_id'];
            $dbInsII->company_name = get_company_by_id($postData['company_id'])->credit_compay;
            $dbInsII->ward_id = $postData['ward_id'];
            $dbInsII->ward_name = get_ward_master_by_id($postData['ward_id'])->name;
            $dbInsII->sub_ward_id = $postData['sub_ward_id'];
            $dbInsII->sub_ward_name =get_sub_ward_by_id($postData['sub_ward_id'])->name;
            $dbInsII->start_date = $postData['start_date'];
            $dbInsII->end_date = $postData['end_date'];
            $dbInsII->discount_for_issue_to_patient = $discount_for_issue_to_patient;
            $dbInsII->discount_for_pharmacy_sale = $discount_for_pharmacy_sale;
            $dbInsII->discount_type = $postData['discount_type'];
            $dbInsII->discount_type_amount = $postData['discount_type_amount'];
            $dbInsII->created_updated = 'created';
            $dbInsII->center_code = Auth()->User()->center_code;
            $dbInsII->created_by_id = Auth()->User()->id;
            $dbInsII->created_by_name = Auth()->User()->name;
            $dbInsII->status = 1;
            $dbInsII->timestamp = time();
            $dbInsII->save();
            return redirect()->back()->with('success',strtoupper($postData['discount_for']).' Scheme Discount Applied Successfully.');
        }
    }
    function pharmacy_scheme_discount_list(Request $request, $type)
    {
        $page_data = get_current_page_data();
        if($type=='opd' ||$type=='ipd')
        {
            $results = Pharmacy_discount_scheme::where('discount_for',$type)->get();
            return view('admin/pharmacy_discount_scheme_list',['results'=>$results,'page_data'=>$page_data,'type'=>$type]);
        }
    }
    function edit_pharmacy_scheme_discount(Request $request, $id, $type, $timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['company'] = TPA_Master::where('status',1)->orderBy('credit_compay','DESC')->get();
        $page_data['wards'] = get_active_record_array_results('ward_masters');
        $page_data['row'] = Pharmacy_discount_scheme::where(['discount_for'=>$type,'id'=>$id])->first();
        if($postData = $request->post())
        {
            if($postData['discount_for']=='opd')
            {
                $request->validate([
                    'company_id'  => 'required',
                    'start_date'  => 'required',
                    'end_date'  => 'required',
                    'pharmacy_sale'  => 'required',
                    'discount_type'  => 'required',
                    'discount_type_amount'  => 'required',
                ]);
            }
            if($postData['discount_for']=='ipd')
            {
                $request->validate([
                    'company_id'  => 'required',
                    'ward_master_id'  => 'required',
                    'sub_ward_id'  => 'required',
                    'start_date'  => 'required',
                    'end_date'  => 'required',
                    'discount_type'  => 'required',
                    'discount_type_amount'  => 'required',
                ]);
            }
            
            $discount_for_issue_to_patient = ($postData['issue_to_patient']=='issue_to_patient') ? 'true' : 'false';
            $discount_for_pharmacy_sale = ($postData['pharmacy_sale']=='pharmacy_sale') ? 'true' : 'false';
            $dbInsII = new Pharmacy_discount_scheme_record;
            $dbInsII->discount_for = $page_data['row']->discount_for;
            $dbInsII->company_id = $page_data['row']->company_id;
            $dbInsII->company_name = $page_data['row']->company_name;
            $dbInsII->ward_id = $page_data['row']->ward_id;
            $dbInsII->ward_name = $page_data['row']->ward_name;
            $dbInsII->sub_ward_id = $page_data['row']->sub_ward_id;
            $dbInsII->sub_ward_name = $page_data['row']->sub_ward_name;
            $dbInsII->start_date = $page_data['row']->start_date;
            $dbInsII->end_date = $page_data['row']->end_date;
            $dbInsII->discount_for_issue_to_patient = $page_data['row']->discount_for_issue_to_patient;
            $dbInsII->discount_for_pharmacy_sale = $page_data['row']->discount_for_pharmacy_sale;
            $dbInsII->discount_type = $page_data['row']->discount_type;
            $dbInsII->discount_type_amount = $page_data['row']->discount_type_amount;
            $dbInsII->created_updated = 'Update';
            $dbInsII->center_code = Auth()->User()->center_code;
            $dbInsII->created_by_id = Auth()->User()->id;
            $dbInsII->created_by_name = Auth()->User()->name;
            $dbInsII->status = 1;
            $dbInsII->timestamp = time();
            $dbInsII->modify_id = $id;
            $dbInsII->remarks = $id.' Old Record Inserted Here ';
            $dbInsII->save();

            $dbIns['discount_for'] = $postData['discount_for'];
            $dbIns['company_id'] = $postData['company_id'];
            $dbIns['company_name'] = get_company_by_id($postData['company_id'])->credit_compay;
            $dbIns['ward_id'] = $postData['ward_master_id'];
            $dbIns['ward_name'] = get_ward_master_by_id($postData['ward_master_id'])->name;
            $dbIns['sub_ward_id'] = $postData['sub_ward_id'];
            $dbIns['sub_ward_name'] = get_sub_ward_by_id($postData['sub_ward_id'])->name;
            $dbIns['start_date'] = $postData['start_date'];
            $dbIns['end_date'] = $postData['end_date'];
            $dbIns['discount_for_issue_to_patient'] = $discount_for_issue_to_patient;
            $dbIns['discount_for_pharmacy_sale'] = $discount_for_pharmacy_sale;
            $dbIns['discount_type'] = $postData['discount_type'];
            $dbIns['discount_type_amount'] = $postData['discount_type_amount'];
            Pharmacy_discount_scheme::where(['discount_for'=>$type,'id'=>$id])->update($dbIns);
            return redirect('admin/pharmacy-discount-scheme')->with('success',$postData['discount_for'].' Scheme Discount Update Successfully.');
        }
        return view('admin/pharmacy_discount_scheme',['results'=>$results,'page_data'=>$page_data,'type'=>$type,'timestamps'=>$timestamps,'id'=>$id]);
    }
    function soc_apply_modify(Request $request)
    {
        $page_data = array("page_title" => "SOC Apply & Modify", "page_url" => "/admin/soc-apply-modify",'store_url'=>'/admin/store-soc-apply-modify');
        $page_data['company'] = TPA_Master::whereIn('status',[1])->orderBy('id','DESC')->get();
        $page_data['dependents'] = TPA_Master::whereIn('status',[1])->where('dependent','dependent')->orderBy('id','DESC')->get();
        $results = Billing_head_master::whereIn('status',[1])->orderBy('id','ASC')->paginate(15);
        return view('admin/soc_apply_modify',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_service_head_and_services_by_billing_head_id(Request $request)
    {
        $post_data = $request->all();
        $company_id = $post_data['company_id'];
        $ward_id = $post_data['ward_id'];
        $billing_head_id = $post_data['billingHeadId'];

        
        ##########  check billing head discount data is exist or not
        $soc_billing_head = DB::table('soc_billing_head_discounts')->where(['company_id'=>$company_id,'ward_master_id'=>$ward_id,'billing_head_id'=>$billing_head_id])->first();
        ########## get service head as per billing head id
        $service_heads = DB::table('service_heads')->where(['billing_head_id'=>$post_data['billingHeadId']])->get();
        $output = '
        <table class="table-hover table-checkable order-column full-width">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Service Head</th>
                <th scope="col">Dsicount Type</th>
                <th scope="col">Discount</th>
            </tr>
            </thead>
            <tbody>
        ';
        foreach($service_heads as $service_head){
        ##########  check service head discount is exist or not
        $soc_service_head = DB::table('soc_service_head_discounts')->where(['company_id'=>$company_id,'ward_master_id'=>$ward_id,'billing_head_id'=>$billing_head_id,'service_head_id'=>$service_head->id])->first();
        $service_head_discount_amount = ($soc_service_head->discount_amt==true) ? $soc_service_head->discount_amt : null ;
        ##########  get service master as per service head id
        $service_masters = DB::table('service_masters')->where(['service_head_id'=>$service_head->id])->get();

        $output .= '
        <input type="hidden" name="soc_service_head_id[]" value="'.@$service_head->id.'">

            <tr>
                <td><a href="javascript:void(0)" class="plus_service_head" data-service_head_id="'.$service_head->id.'"><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                <td>'.$service_head->name.'</td>
                <td>
                    <Select name="soc_service_head_discount_type_'.$service_head->id.'"  class="form-control">
                        <option value="percent">Percent</option>
                        <option value="fixed">FIxed</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="soc_service_head_discount_amt_'.$service_head->id.'" class="form-control" value="'.$service_head_discount_amount.'">
                </td>
                <tr style="display:none" id="service_master_model_'.$service_head->id.'">
                    <td></td>
                    <td colspan="4">
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Services </th>
                                        <th> Dsicount Type </th>
                                        <th> Discount </th>
                                    </tr>
                                </thead>
                                <tbody>';
                foreach($service_masters as $service_master)
                {
                    ##########  check service master discount is exist or not
                    $soc_service_master = DB::table('soc_service_master_discounts')->where(['company_id'=>$company_id,'ward_master_id'=>$ward_id,'billing_head_id'=>$billing_head_id,'service_head_id'=>$service_head->id,'service_master_id'=>$service_master->id])->first();
                    $service_master_discount_amount = ($soc_service_master->discount_amt==true) ? $soc_service_master->discount_amt : null ;
        $output .= '
                    <input type="hidden" name="soc_service_master_id[]" value="'.@$service_master->id.'">
                    <input type="hidden" name="soc_service_master_row_id_'.$service_head->id.'_'.$service_master->id.'" value="'.@$service_master->id.'">
                    
                                <tr>
                                    <td>#</td>
                                    <td>'.$service_master->service_name.'</td>
                                    <td>
                                        <Select name="soc_service_master_discount_type_'.$service_head->id.'_'.$service_master->id.'" class="form-control">
                                            <option value="percent">Percent</option>
                                            <option value="fixed">FIxed</option>
                                        </select>
                                    </td>
                                    <td>
                                        
                                        <input type="text" 
                                        name="soc_service_master_discount_amt_'.$service_head->id.'_'.$service_master->id.'" 
                                        class="form-control service_master_discount_amount" value="'.$service_master_discount_amount.'"
                                        data-service_head_id="'.$service_head->id.'"
                                        data-service_master_id="'.$service_master->id.'">
                                    </td>
                                </tr>
        ';
                }


        $output .= '
                                </tbody>
                            </table>
                        </div>
                    </td>
                    <td></td>
            </tr>
        ';
        }
        $output .= '
            </tbody>
        </table>
        ';
        $response = [
            'message' => 'Data available',
            'output'=> $output,
            'effective_date' => $soc_billing_head->effective_date,
            'end_date' => $soc_billing_head->end_date,
            'billing_head_discount_type' => $soc_billing_head->discount_type,
            'billing_head_discount_amt' => $soc_billing_head->discount_amt,
            'status'=> 200,
        ];
        return json_encode($response);
    }
    function get_soc_details(Request $request)
    {
        $get_data = $request->all();
        $response = [];
        $billing_head_discount_qry = SOC_billing_head_discount::where(['company_id'=>$get_data['company_id'],'dependent_company_id'=>$get_data['dep_comp_id'],'ward_master_id'=>$get_data['ward_id']])->get();
        $service_head_discount_qry = SOC_service_head_discount::where(['company_id'=>$get_data['company_id'],'dependent_company_id'=>$get_data['dep_comp_id'],'ward_master_id'=>$get_data['ward_id']])->get();
        $service_master_discount_qry = SOC_service_master_discount::where(['company_id'=>$get_data['company_id'],'dependent_company_id'=>$get_data['dep_comp_id'],'ward_master_id'=>$get_data['ward_id']])->get();
        if(count($billing_head_discount_qry)>0)
        {

            $response = [
                'message' => 'Data available',
                'billing_head_data'=> $billing_head_discount_qry,
                'service_head_data' => $service_head_discount_qry,
                'service_master_data' => $service_master_discount_qry,
                'response_code'=> 1
            ];
        }
        else
        {
            $response = [
                'message' => 'Data not available',
                'data'=> NULL,
                'response_code'=> 0
            ];
        }
        return json_encode($response);
    }
    function store_soc_apply_modify(Request $request)
    {
        $page_data = array("page_title" => "SOC Apply & Modify", "page_url" => "/admin/soc-apply-modify",'store_url'=>'');
        if($post_data = $request->all())
        {
            $dependent_company_id = 1;
            #########  check billing head discount applied or not
            $billing_head = DB::table('soc_billing_head_discounts')->select('id')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$dependent_company_id,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id']])->first(); 
            if($billing_head==true)
            {
                ##########  if billing head record exists then update data
                $InsBHUp['effective_date'] = $post_data['effective_date'];
                $InsBHUp['end_date'] = $post_data['end_date'];
                $InsBHUp['discount_type'] = $post_data['billing_head_discount_type'];
                $InsBHUp['discount_amt'] = $post_data['billing_head_discount_amt'];
                DB::table('soc_billing_head_discounts')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>1,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id']])->update($InsBHUp);
            }   
            else
            {
                ##########  if billing head record exists then instert data
                $InsBH = new SOC_billing_head_discount();
                $InsBH->company_id = $post_data['company_id'];
                $InsBH->dependent_company_id = 1;
                $InsBH->ward_master_id = $post_data['ward_id'];
                $InsBH->effective_date = $post_data['effective_date'];
                $InsBH->end_date = $post_data['end_date'];
                $InsBH->billing_head_id = $post_data['billing_head_id'];
                $InsBH->discount_type = $post_data['billing_head_discount_type'];
                $InsBH->discount_amt = $post_data['billing_head_discount_amt'];
                $InsBH->status = 1;
                $InsBH->timestamp = time();
                $InsBH->save();
            }
            $service_heads = DB::table('service_heads')->select('id')->where(['billing_head_id'=>$post_data['billing_head_id']])->get();
            ########## check service head array exist or not
            if(count($post_data['soc_service_head_id'])>0)
            {
                ##########  loop for service head master as per billing head id
                // foreach($post_data['soc_service_head_id'] as $soc_service_head_id)
                foreach($service_heads as $service_head_main)
                {
                    $soc_service_head_id = $service_head_main->id;
                    ##########  check service head data exist or not
                    $service_head = DB::table('soc_service_head_discounts')->select('id')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$dependent_company_id,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$soc_service_head_id])->first();
                    ##########  check discount amount is for service heads
                    $service_head_discount_type = $post_data['soc_service_head_discount_type_'.$soc_service_head_id];
                    $service_head_discount_amt = $post_data['soc_service_head_discount_amt_'.$soc_service_head_id];
                    if($service_head_discount_amt == '')
                    {
                        $service_head_discount_type = $post_data['billing_head_discount_type'];
                        $service_head_discount_amt = $post_data['billing_head_discount_amt'];
                    }
                    else
                    {
                        $service_head_discount_type = $service_head_discount_type;
                        $service_head_discount_amt = $service_head_discount_amt;
                    }
                    if($service_head==true)
                    {
                        ##########  if billing head discount is exist then update data
                        $insSHUp['effective_date'] = $post_data['effective_date'];
                        $insSHUp['end_date'] = $post_data['end_date'];
                        $insSHUp['discount_type'] = $service_head_discount_type;
                        $insSHUp['discount_amt'] = $service_head_discount_amt;
                    
                        DB::table('soc_service_head_discounts')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$dependent_company_id,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$soc_service_head_id])->update($insSHUp);

                    }
                    else
                    {
                        ##########  if billing head discount is exist then insert data
                        $insSH = new  SOC_service_head_discount;
                        $insSH->company_id = $post_data['company_id'];
                        $insSH->dependent_company_id = 1;
                        $insSH->ward_master_id = $post_data['ward_id'];
                        $insSH->effective_date = $post_data['effective_date'];
                        $insSH->end_date = $post_data['end_date'];
                        $insSH->billing_head_id = $post_data['billing_head_id'];
                        $insSH->service_head_id = $soc_service_head_id;
                        $insSH->discount_type = $service_head_discount_type;
                        $insSH->discount_amt = $service_head_discount_amt;
                        $insSH->status = 1;
                        $insSH->timestamp = time();
                        $insSH->save();
                    }
                    ########## check service head array exist or not
                    if(count($post_data['soc_service_master_id'])>0)
                    {
                        $service_masters = DB::table('service_masters')->select('id')->where(['service_head_id'=>$soc_service_head_id])->get();
                        // foreach($post_data['soc_service_master_id'] as $soc_service_master_id)
                        DB::table('soc_service_master_discounts')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$dependent_company_id,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$soc_service_head_id])->delete();
                        foreach($service_masters as $service_master_main)
                        {
                            $soc_service_master_id = $service_master_main->id;
                            ##########  check service master data exist or not
                            $service_master = DB::table('soc_service_master_discounts')->select('id')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$dependent_company_id,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$soc_service_head_id,'service_master_id'=>$soc_service_master_id])->first();
                            // if($post_data['soc_service_master_row_id_'.$soc_service_head_id.'_'.$soc_service_master_id]==true)
                            if(true)
                            {
                                ##########  check discount amount is for service master
                                $service_master_discount_type = $post_data['soc_service_master_discount_type_'.$soc_service_head_id.'_'.$soc_service_master_id];
                                $service_master_discount_amt = $post_data['soc_service_master_discount_amt_'.$soc_service_head_id.'_'.$soc_service_master_id];
                                if($service_master_discount_amt == '')
                                {
                                    $service_master_discount_type = $service_head_discount_type;
                                    $service_master_discount_amt = $service_head_discount_amt;
                                }
                                else
                                {
                                    $service_master_discount_type = $service_master_discount_type;
                                    $service_master_discount_amt = $service_master_discount_amt;
                                }
                                if($service_master==true)
                                {
                                    ##########  if billing head discount is exist then insert data
                                    $insSMUp['effective_date'] = $post_data['effective_date'];
                                    $insSMUp['end_date'] = $post_data['end_date'];
                                    $insSMUp['discount_type'] = $service_master_discount_type;
                                    $insSMUp['discount_amt'] = $service_master_discount_amt;
                                
                                    // DB::table('soc_service_master_discounts')->where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$dependent_company_id,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$soc_service_head_id,'service_master_id'=>$soc_service_master_id])->update($insSMUp);
                                }
                                else
                                {
                                    ##########  if billing head discount is exist then insert data
                                    $insSM = new  SOC_service_master_discount;
                                    $insSM->company_id = $post_data['company_id'];
                                    $insSM->dependent_company_id = $dependent_company_id;
                                    $insSM->ward_master_id = $post_data['ward_id'];
                                    $insSM->effective_date = $post_data['effective_date'];
                                    $insSM->end_date = $post_data['end_date'];
                                    $insSM->billing_head_id = $post_data['billing_head_id'];
                                    $insSM->service_head_id = $soc_service_head_id;
                                    $insSM->service_master_id = $soc_service_master_id;
                                    $insSM->discount_type = $service_master_discount_type;
                                    $insSM->discount_amt = $service_master_discount_amt;
                                    $insSM->status = 1;
                                    $insSM->timestamp = time();
                                    $insSM->save();
                                }
                            }
                        }
                    }
                }
                return redirect()->back()->with('success',$page_data['page_title'].' Data Update Successfully.');
            }
            else
            {
                return redirect()->back()->with('error',$page_data['page_title'].' invalid data format.');
            }
        }
    }
    function modify_soc_service_master_discount(Request $request)
    {
        $post_data = $request->all();
        $service_master = SOC_service_master_discount::where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>1,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billingHeadId'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_master_id']])->first();
        if($service_master==true)
        {
            ##########  if billing head discount is exist then insert data
            $insSM['effective_date'] = $post_data['effective_date'];
            $insSM['end_date'] = $post_data['end_date'];
            $insSM['discount_type'] = 'percent';
            $insSM['discount_amt'] = $post_data['discount_amount'];
        
            SOC_service_master_discount::where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>1,'ward_master_id'=>$post_data['ward_id'],'billing_head_id'=>$post_data['billingHeadId'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_master_id']])->update($insSM);
        }
        else
        {
            ##########  if billing head discount is exist then insert data
            $insSM = new  SOC_service_master_discount;
            $insSM->company_id = $post_data['company_id'];
            $insSM->dependent_company_id = 1;
            $insSM->ward_master_id = $post_data['ward_id'];
            $insSM->effective_date = $post_data['effective_date'];
            $insSM->end_date = $post_data['end_date'];
            $insSM->billing_head_id = $post_data['billingHeadId'];
            $insSM->service_head_id = $post_data['service_head_id'];
            $insSM->service_master_id = $post_data['service_master_id'];
            $insSM->discount_type = 'percent';
            $insSM->discount_amt = $post_data['discount_amount'];
            $insSM->status = 1;
            $insSM->timestamp = time();
            $insSM->save();
        }
        echo "Data Update Successfully";
        
    }
    function old_store_soc_apply_modify(Request $request)
    {
        $page_data = array("page_title" => "SOC Apply & Modify", "page_url" => "/admin/soc-apply-modify",'store_url'=>'');
        if($post_data = $request->all())
        {
            #################################################################
            ########## delete soc billing head discount if data already exist
            SOC_billing_head_discount::where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$post_data['dep_company_id'],'ward_master_id'=>$post_data['ward_id']])->delete();            
            ########## delete soc service head discount if data already exist
            SOC_service_head_discount::where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$post_data['dep_company_id'],'ward_master_id'=>$post_data['ward_id']])->delete();
            ########## delete soc service master discount if data already exist
            SOC_service_master_discount::where(['company_id'=>$post_data['company_id'],'dependent_company_id'=>$post_data['dep_company_id'],'ward_master_id'=>$post_data['ward_id']])->delete();
            #################################################################
            
            ##########  if soc billing head discount data not exit then insert data
            if(count($post_data['billing_head_id'])>0)
            {
                $i=0;
                foreach($post_data['billing_head_id'] as $billing_head_row_id)
                {
                    ########## insert soc billing head discount
                    $billing_head_discount = new SOC_billing_head_discount;                    
                    $billing_head_discount->company_id = $post_data['company_id'];
                    $billing_head_discount->dependent_company_id = $post_data['dep_company_id'];
                    $billing_head_discount->ward_master_id = $post_data['ward_id'];
                    $billing_head_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                    $billing_head_discount->end_date = date('d-m-Y',strtotime($post_data['end_date']));
                    $billing_head_discount->billing_head_id = $post_data['billing_head_id'][$i];
                    $billing_head_discount->discount_type = $post_data['discount_type'][$i];
                    $billing_head_discount->discount_amt = $post_data['discount_amt'][$i];
                    $billing_head_discount->timestamp = time();
                    $billing_head_discount->save();
                    ##########  insert data for soc service head discount
                    $service_heads = Service_head::where('billing_head_id',$post_data['billing_head_id'][$i])->get();
                    if(count($service_heads)>0)
                    {
                        $j=0;
                        foreach($service_heads as $service_head)
                        {
                            if(@$post_data["soc_service_head_discount_amt_$billing_head_id"][$j]==null)
                            {
                                $service_head_dis_amt = $post_data['discount_amt'][$i];
                            }
                            else
                            {
                                $service_head_dis_amt = @$post_data["soc_service_head_discount_amt_$billing_head_id"][$j];
                            }
                            $billing_head_id = $post_data['billing_head_id'][$i];
                            $soc_service_head_discount = new SOC_service_head_discount;
                            $soc_service_head_discount->company_id = $post_data['company_id'];
                            $soc_service_head_discount->dependent_company_id = $post_data['dep_company_id'];
                            $soc_service_head_discount->ward_master_id = $post_data['ward_id'];
                            $soc_service_head_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                            $soc_service_head_discount->end_date = date('d-m-Y',strtotime($post_data['end_date']));
                            $soc_service_head_discount->billing_head_id = $post_data['billing_head_id'][$i];
                            $soc_service_head_discount->service_head_id = @$post_data["soc_service_head_id_$billing_head_id"][$j];
                            $soc_service_head_discount->discount_type = @$post_data["soc_service_head_discount_type_$billing_head_id"][$j];
                            $soc_service_head_discount->discount_amt = $service_head_dis_amt;
                            $soc_service_head_discount->timestamp = time();
                            $soc_service_head_discount->save();
                            ##########  insert data for soc service master discount
                            $service_masters = Service_master::where(['service_head_id'=>@$post_data["soc_service_head_id_$billing_head_id"][$j]])->get();
                            $k=0;
                            if(count($service_masters)>0)
                            {
                                foreach($service_masters as $service_master)
                                {
                                    if(@$post_data["soc_service_master_discount_amt_".$billing_head_id."_".$service_head_id][$k]==null)
                                    {
                                        
                                        $service_head_dis_amt = @$service_head_dis_amt;
                                    }
                                    else
                                    {
                                        $service_head_dis_amt = @$post_data["soc_service_master_discount_amt_".$billing_head_id."_".$service_head_id][$k];
                                    }
                                    $service_head_id =  $post_data["soc_service_head_id_$billing_head_id"][$j];
                                    $soc_service_master_discount = new SOC_service_master_discount;
                                    $soc_service_master_discount->company_id = $post_data['company_id'];
                                    $soc_service_master_discount->dependent_company_id = $post_data['dep_company_id'];
                                    $soc_service_master_discount->ward_master_id = $post_data['ward_id'];
                                    $soc_service_master_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                                    $soc_service_master_discount->end_date = date('d-m-Y',strtotime($post_data['end_date']));
                                    $soc_service_master_discount->billing_head_id = $billing_head_id;
                                    $soc_service_master_discount->service_head_id = $service_head_id;
                                    $soc_service_master_discount->service_master_id = @$post_data["soc_service_master_id_".$billing_head_id."_".$service_head_id][$k];
                                    $soc_service_master_discount->discount_type = @$post_data["soc_service_master_discount_type_".$billing_head_id."_".$service_head_id][$k];
                                    $soc_service_master_discount->discount_amt = @$service_head_dis_amt;
                                    $soc_service_master_discount->timestamp = time();
                                    $soc_service_master_discount->save();
                                    $k++;
                                }
                            }
                            $j++;
                        }
                    }
                    $i++;                    
                }
                return redirect()->back()->with('success',$page_data['page_title'].' Data Update Successfully.');
            }
            else
            {
                return redirect()->back()->with('error',$page_data['page_title'].' invalid data format.');
            }
        }
    }
    function pharmacy_tie_up()
    {
        $page_data = array("page_title" => "Company Pharmacy Tie Up", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-soc-master');
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('admin/pharmacy_tie_up',['results'=>$results,'page_data'=>$page_data]);
    }
    function company_code_master()
    {
        $page_data = array("page_title" => "Company Code Master", "page_url" => "/admin/company-code-master",'store_url'=>'');
        $results = array();//Pharmacy_discount_scheme::get();
        return view('admin/company_code_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function doctor_charge_master()
    {
        $page_data = array("page_title" => "Doctor Charge Master", "page_url" => "/admin/doctor-charge-master",'store_url'=>'/admin/store-doctor-consultation');
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1100);
        return view('admin/doctor_charge',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_doctor_consultation(Request $request)
    {
        if($post_data = $request->all())
        {
            $db['name'] = $post_data['name'];
            $db['timestamp'] = time();
            DB::table('consultation_types')->insert($db);
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function company_wise_doctor_charge(Request $request, $id)
    {
        $page_data = array("page_title" => "Company wise Charge", "page_url" => "/admin/soc-master",'store_url'=>'/admin/store-company-wise-doctor-charge/'.$id,'id'=>$id);
        $results = Member::where(['status'=>1,'member_role'=>1])->groupBy('member_code')->orderBy('id','DESC')->paginate(1000);
        $doctor_charges = Doctor_charge_master::where('company_id',$id)->get();
        return view('admin/company_wise_doctor_charge',['results'=>$results,'page_data'=>$page_data,'doctor_charges'=>$doctor_charges,'company_id'=>$id]);
    }
    function store_company_wise_doctor_charge(Request $request, $id)
    {
        if($post_data = $request->all())
        {
            Doctor_charge_master::where('company_id',$post_data['company_id'])->delete();
            if(count($post_data['doc_consultations_id'])>0)
            {
                for($i=0; $i<count($post_data['doc_consultations_id']); $i++)
                {
                    $db = new Doctor_charge_master;
                    $db->company_id = $post_data['company_id'];
                    $db->member_code = $post_data['member_code'][$i];
                    $db->effective_date = $post_data['effective_date'];
                    $db->doc_consultations_id = $post_data['doc_consultations_id'][$i];
                    $db->consultation_fee = $post_data['consultation_fee'][$i];
                    $db->discount_type = $post_data['discount_type'][$i];
                    $db->discount_amt = $post_data['discount_amt'][$i];
                    $db->save();
                }
            }
            return redirect()->back()->with('success','Doctor Charges Added successfully.');
        }
    }
    function insert_update_doctor_conultation_fee(Request $request)
    {
        $postData = $request->all();
        $qry = Doctor_charge_master::where(['company_id'=>$postData['company_id'],'member_code'=>$postData['doctCode'],'doc_consultations_id'=>$postData['doc_consultations_id']])->first();
        if($qry)
        {
            if($postData['fee_type'] =='doctor_fee')
            {
                $upData['consultation_fee'] = $postData['feeAmt'];
            }
            if($postData['fee_type'] =='discount_type')
            {
                $upData['discount_type'] = $postData['discount_type'];
            }
            if($postData['fee_type'] == 'discount_type_amount')
            {
                $upData['discount_amt'] = $postData['discount_type_amount'];
            }
            Doctor_charge_master::where(['company_id'=>$postData['company_id'],'member_code'=>$postData['doctCode'],'doc_consultations_id'=>$postData['doc_consultations_id']])->update($upData);
        }
        else
        {
            $db = new Doctor_charge_master;
            $db->company_id = $postData['company_id'];
            $db->member_code = $postData['doctCode'];
            $db->effective_date = date('d-m-Y',time());
            $db->doc_consultations_id = $postData['doc_consultations_id'];
            $db->consultation_fee = ($postData['feeAmt']) ? $postData['feeAmt'] : 0;
            $db->discount_type = ($postData['discount_type']) ? $postData['discount_type'] : 'percent';
            $db->discount_amt = ($postData['discount_type_amount']) ? $postData['discount_type_amount'] : 0;
            $db->save();
        }
    }
    function doctor_designation_charge_master()
    {
        $page_data = array("page_title" => "Doctor Charge Master", "page_url" => "/admin/doctor-charge-master",'store_url'=>'/admin/store-doctor-consultation');
        $results = TPA_Master::where('status',1)->orderBy('id','DESC')->get();
        return view('admin/doctor_designation_charge_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_doctor_designation_charge_master(Request $request)
    {
        if($data = $request->all())
        {
            
            $members = DB::table('members')->select('id','member_code','designation_id')->where(['designation_id'=>$data['designation_id']])->get();
            for($i=0; $i<=count($data['company_id']); $i++)
            {
                $company_id = $data['company_id'][$i];
                foreach($members as $member)
                {
                    $qry = DB::table('doctor_charge_masters')->select('company_id','member_code')->where(['company_id'=>$company_id,'member_code'=>$member->member_code,'doc_consultations_id'=>$data['consultation_type_id']])->first();
                    if($qry==true)
                    {
                        $upData['effective_date'] = $data['effective_date'];
                        $upData['consultation_fee'] = $data['consultation_fee_'.$company_id];
                        $upData['discount_type'] = $data['discount_type_'.$company_id];
                        $upData['discount_amt'] = $data['discount_amt_'.$company_id];
                        DB::table('doctor_charge_masters')->where(['company_id'=>$company_id,'member_code'=>$member->member_code,'doc_consultations_id'=>$data['consultation_type_id']])->update($upData);
                    }
                    else
                    {
                        $ins['company_id'] = $company_id;
                        $ins['member_code'] = $member->member_code;
                        $ins['doc_consultations_id'] = $data['consultation_type_id'];
                        $ins['effective_date'] = $data['effective_date'];
                        $ins['consultation_fee'] = $data['consultation_fee_'.$company_id];
                        $ins['discount_type'] = $data['discount_type_'.$company_id];
                        $ins['discount_amt'] = $data['discount_amt_'.$company_id];
                        $ins['status'] = 1;
                        $ins['timestamp'] = time();
                        $ins['created_at'] =  date('Y-m-d H:i:s');
                        $ins['updated_at'] = date('Y-m-d H:i:s');
                        DB::table('doctor_charge_masters')->insert($ins);
                    }
                }
            }
            return redirect()->back()->with('success','Charge Update Successfully.');
        }
    }
    ########## function for doctor share master
    function doctor_share_master()
    {
        $page_data = array("page_title" => "Doctor Share Master", "page_url" => "/admin/doctor-share-master",'store_url'=>'/admin/store-share-consultation');
        $results = Member::select('id','member_code','first_name','middle_name','last_name')->where('status',1)->orderBy('id','DESC')->get();
        return view('admin/doctor_share',['results'=>$results,'page_data'=>$page_data]);
    }
    function doctor_wise_share_charge(Request $request,$code)
    {
        $result_row = Member::select('id','member_code','first_name','middle_name','last_name')->where('member_code',$code)->orderBy('id','DESC')->first();
        if($result_row->member_code==$code)
        {
            $page_data = array("page_title" => "Doctor Wise Share Charge", "page_url" => "/admin/doctor-wise-share-charge/$code","store_url"=>"/admin/store-doctor-wise-share-charge/$code");
            $results = Billing_head_master::whereIn('status',[1])->orderBy('id','ASC')->paginate(15);
            return view('admin/doctor_wise_share_charge',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'code'=>$code]);
        }
    }
    function store_doctor_wise_share_charge(Request $request,$code)
    {
        $page_data = array("page_title" => "Doctor Wise Share Charge", "page_url" => "/admin/doctor-wise-share-charge/$code",'store_url'=>'/admin/store-soc-apply-modify');
        if($post_data = $request->all())
        {
            #################################################################
            ########## delete doctor billing head share if data already exist
            Doctor_billing_head_share::where(['doctor_code'=>$code])->delete();            
            ########## delete Doctor service head share if data already exist
            Doctor_service_head_share::where(['doctor_code'=>$code])->delete();
            ########## delete Doctor service master if data already exist
            Doctor_service_master_share::where(['doctor_code'=>$code])->delete();
            #################################################################
            
            ##########  if soc billing head discount data not exit then insert data
            if(count($post_data['billing_head_id'])>0)
            {
                $i=0;
                foreach($post_data['billing_head_id'] as $billing_head_row_id)
                {
                    ########## insert data in doctor billing head share
                    $billing_head_discount = new Doctor_billing_head_share;                    
                    $billing_head_discount->doctor_code = $code;
                    $billing_head_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                    $billing_head_discount->billing_head_id = $post_data['billing_head_id'][$i];
                    $billing_head_discount->discount_type = $post_data['discount_type'][$i];
                    $billing_head_discount->discount_amt = $post_data['discount_amt'][$i];
                    $billing_head_discount->timestamp = time();
                    $billing_head_discount->save();
                    ##########  insert data in doctor service head shares
                    $service_heads = Service_head::where('billing_head_id',$post_data['billing_head_id'][$i])->get();
                    if(count($service_heads)>0)
                    {
                        $j=0;
                        foreach($service_heads as $service_head)
                        {
                            if(@$post_data["soc_service_head_discount_amt_$billing_head_id"][$j]==null)
                            {
                                $service_head_dis_amt = $post_data['discount_amt'][$i];
                            }
                            else
                            {
                                $service_head_dis_amt = @$post_data["soc_service_head_discount_amt_$billing_head_id"][$j];
                            }
                            $billing_head_id = $post_data['billing_head_id'][$i];
                            $soc_service_head_discount = new Doctor_service_head_share;
                            $soc_service_head_discount->doctor_code = $code;
                            $soc_service_head_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                            $soc_service_head_discount->billing_head_id = $post_data['billing_head_id'][$i];
                            $soc_service_head_discount->service_head_id = @$post_data["soc_service_head_id_$billing_head_id"][$j];
                            $soc_service_head_discount->discount_type = @$post_data["soc_service_head_discount_type_$billing_head_id"][$j];
                            $soc_service_head_discount->discount_amt =@$service_head_dis_amt;
                            $soc_service_head_discount->timestamp = time();
                            $soc_service_head_discount->save();
                            ##########  insert data in doctor service master discount
                            $service_masters = Service_master::where(['service_head_id'=>@$post_data["soc_service_head_id_$billing_head_id"][$j]])->get();
                            $k=0;
                            if(count($service_masters)>0)
                            {
                                foreach($service_masters as $service_master)
                                {
                                    if(@$post_data["soc_service_master_discount_amt_".$billing_head_id."_".$service_head_id][$k]==null)
                                    {
                                        
                                        $service_head_dis_amt = @$service_head_dis_amt;
                                    }
                                    else
                                    {
                                        $service_head_dis_amt = @$post_data["soc_service_master_discount_amt_".$billing_head_id."_".$service_head_id][$k];
                                    }
                                    $service_head_id =  $post_data["soc_service_head_id_$billing_head_id"][$j];
                                    $soc_service_master_discount = new Doctor_service_master_share;
                                    $soc_service_master_discount->doctor_code = $code;
                                    $soc_service_master_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                                    $soc_service_master_discount->billing_head_id = $billing_head_id;
                                    $soc_service_master_discount->service_head_id = $service_head_id;
                                    $soc_service_master_discount->service_master_id = @$post_data["soc_service_master_id_".$billing_head_id."_".$service_head_id][$k];
                                    $soc_service_master_discount->discount_type = @$post_data["soc_service_master_discount_type_".$billing_head_id."_".$service_head_id][$k];
                                    $soc_service_master_discount->discount_amt = @$service_head_dis_amt;
                                    $soc_service_master_discount->timestamp = time();
                                    $soc_service_master_discount->save();
                                    $k++;
                                }
                            }
                            $j++;
                        }
                    }
                    $i++;                    
                }
                return redirect()->back()->with('success',$page_data['page_title'].' Data Update Successfully.');
            }
            else
            {
                return redirect()->back()->with('error',$page_data['page_title'].' invalid data format.');
            }
        }
    }
    ########## function for referral Share Master
    function referral_share_master()
    {
        $page_data = array("page_title" => "Referral Share Master", "page_url" => "/admin/referral-share-master",'store_url'=>'');
        $results = Referral_by_master::where('status',1)->orderBy('id','DESC')->get();
        return view('admin/referral_share_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function referral_wise_share_charge(Request $request,$code)
    {
        $result_row = Referral_by_master::where('member_code',$code)->orderBy('id','DESC')->first();
        if($result_row->member_code==$code)
        {
            $page_data = array("page_title" => "Referral Wise Share Charge", "page_url" => "/admin/referral-wise-share-charge/$code","store_url"=>"/admin/store-referral-wise-share-charge/$code");
            $results = Billing_head_master::whereIn('status',[1])->orderBy('id','ASC')->paginate(15);
            return view('admin/referral_wise_share_charge',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'code'=>$code]);
        }
    }
    function store_referral_wise_share_charge(Request $request,$code)
    {
        $page_data = array("page_title" => "Referral Wise Share Charge", "page_url" => "/admin/doctor-wise-share-charge/$code",'store_url'=>'/admin/store-soc-apply-modify');
        if($post_data = $request->all())
        {
            #################################################################
            ########## delete doctor billing head share if data already exist
            Referral_billing_head_share::where(['referral_member_code'=>$code])->delete();            
            ########## delete Doctor service head share if data already exist
            Referral_service_head_share::where(['referral_member_code'=>$code])->delete();
            ########## delete Doctor service master if data already exist
            Referral_service_master_share::where(['referral_member_code'=>$code])->delete();
            #################################################################
            
            ##########  if soc billing head discount data not exit then insert data
            if(count($post_data['billing_head_id'])>0)
            {
                $i=0;
                foreach($post_data['billing_head_id'] as $billing_head_row_id)
                {
                    ########## insert data in doctor billing head share
                    $billing_head_discount = new Referral_billing_head_share;                    
                    $billing_head_discount->referral_member_code = $code;
                    $billing_head_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                    $billing_head_discount->billing_head_id = $post_data['billing_head_id'][$i];
                    $billing_head_discount->discount_type = $post_data['discount_type'][$i];
                    $billing_head_discount->discount_amt = $post_data['discount_amt'][$i];
                    $billing_head_discount->timestamp = time();
                    $billing_head_discount->save();
                    ##########  insert data in doctor service head shares
                    $service_heads = Service_head::where('billing_head_id',$post_data['billing_head_id'][$i])->get();
                    if(count($service_heads)>0)
                    {
                        $j=0;
                        foreach($service_heads as $service_head)
                        {
                            if(@$post_data["soc_service_head_discount_amt_$billing_head_id"][$j]==null)
                            {
                                $service_head_dis_amt = $post_data['discount_amt'][$i];
                            }
                            else
                            {
                                $service_head_dis_amt = @$post_data["soc_service_head_discount_amt_$billing_head_id"][$j];
                            }
                            $billing_head_id = $post_data['billing_head_id'][$i];
                            $soc_service_head_discount = new Referral_service_head_share;
                            $soc_service_head_discount->referral_member_code = $code;
                            $soc_service_head_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                            $soc_service_head_discount->billing_head_id = $post_data['billing_head_id'][$i];
                            $soc_service_head_discount->service_head_id = @$post_data["soc_service_head_id_$billing_head_id"][$j];
                            $soc_service_head_discount->discount_type = @$post_data["soc_service_head_discount_type_$billing_head_id"][$j];
                            $soc_service_head_discount->discount_amt =@$service_head_dis_amt;
                            $soc_service_head_discount->timestamp = time();
                            $soc_service_head_discount->save();
                            ##########  insert data in doctor service master discount
                            $service_masters = Service_master::where(['service_head_id'=>@$post_data["soc_service_head_id_$billing_head_id"][$j]])->get();
                            $k=0;
                            if(count($service_masters)>0)
                            {
                                foreach($service_masters as $service_master)
                                {
                                    if(@$post_data["soc_service_master_discount_amt_".$billing_head_id."_".$service_head_id][$k]==null)
                                    {
                                        
                                        $service_head_dis_amt = @$service_head_dis_amt;
                                    }
                                    else
                                    {
                                        $service_head_dis_amt = @$post_data["soc_service_master_discount_amt_".$billing_head_id."_".$service_head_id][$k];
                                    }
                                    $service_head_id =  $post_data["soc_service_head_id_$billing_head_id"][$j];
                                    $soc_service_master_discount = new Referral_service_master_share;
                                    $soc_service_master_discount->referral_member_code = $code;
                                    $soc_service_master_discount->effective_date = date('d-m-Y',strtotime($post_data['effective_date']));
                                    $soc_service_master_discount->billing_head_id = $billing_head_id;
                                    $soc_service_master_discount->service_head_id = $service_head_id;
                                    $soc_service_master_discount->service_master_id = @$post_data["soc_service_master_id_".$billing_head_id."_".$service_head_id][$k];
                                    $soc_service_master_discount->discount_type = @$post_data["soc_service_master_discount_type_".$billing_head_id."_".$service_head_id][$k];
                                    $soc_service_master_discount->discount_amt = @$service_head_dis_amt;
                                    $soc_service_master_discount->timestamp = time();
                                    $soc_service_master_discount->save();
                                    $k++;
                                }
                            }
                            $j++;
                        }
                    }
                    $i++;                    
                }
                return redirect()->back()->with('success',$page_data['page_title'].' Data Update Successfully.');
            }
            else
            {
                return redirect()->back()->with('error',$page_data['page_title'].' invalid data format.');
            }
        }
    }
    ########## function for intra store Master
    function intra_store_master()
    {
        $page_data = get_current_page_data();
        $results = Ph_intra_store::orderBy('id','DESC')->get();
        return view('admin/intra_store_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_intra_store(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'intra_store_name'  => 'required',
            ]);
            $db = new Ph_intra_store;
            $db->name = $post_data['intra_store_name'];
            $db->status = @$post_data['is_pharmacy'];
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name = Auth()->User()->name;
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function update_intra_store(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $results = Ph_intra_store::orderBy('id','DESC')->get();
        if($post_data = $request->post())
        {
            $request->validate([
                'intra_store_name'  => 'required',
            ]);
            $dbUp['name'] = $post_data['intra_store_name'];
            $dbUp['status'] = @$post_data['is_pharmacy'];
            Ph_intra_store::where('id',$id)->update($dbUp);
            return redirect($page_data['page_url'])->with('success','Data Upate Successfully.');
        }
        else
        {
            $page_data['result_row'] = Ph_intra_store::find($id);
            return view('admin/intra_store_master',['results'=>$results,'page_data'=>$page_data,'id'=>$id]);
        }
    }
    function manageReferralType(Request $request)
    {
        $page_data = get_current_page_data();
        $results = DB::table('referral_types')->whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
        return view('admin/master/manageReferralType',['results'=>$results,'page_data'=>$page_data]);
    }
    function storeReferralType(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
            ]);
            $db['name'] = @$post_data['name'];
            $db['status'] = 1;
            $db['created_at'] =  date('Y-m-d H:i:s');
            $db['updated_at'] = date('Y-m-d H:i:s');
            DB::table('referral_types')->insert($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
    }
    function referralTypeStatus(Request $request,$id)
    {
        $row = DB::table('referral_types')->where(['id'=>$id])->first();
        if($row->status==1)
        {
            DB::table('referral_types')->where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "TPA MAster Inactive Successfully.";
        }
        if($row->status==0)
        {
            DB::table('referral_types')->where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "TPA MAster Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function deleteReferralType(Request $request,$id)
    {
        DB::table('referral_types')->where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "TPA Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function editReferralType(Request $request,$id)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            $db['name'] = @$post_data['name'];
            DB::table('referral_types')->where('id',$id)->update($db);
            return redirect('admin/master/admin-master/manage-referral-type')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results =  DB::table('referral_types')->whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
            $row =  DB::table('referral_types')->where('id',$id)->first();
            return view('admin/master/manageReferralType',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function manageReferralByMaster(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['refType'] = DB::table('referral_types')->where('status',1)->orderBy('name','asc')->get();
        $results = Referral_by_master::whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
        if($postData = $request->post())
        {
            $qry = Referral_by_master::query();
            if($postData['name'] != '')
            {
                $qry->where(['name'=>$postData['name']]);
            }
            if($postData['mobile'] != '')
            {
                $qry->where(['mobile'=>$postData['mobile']]);
            }
            if($postData['email'] != '')
            {
                $qry->where(['email'=>$postData['email']]);
            }
            $results = $qry->whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
            return view('admin/master/manageReferralByMaster',['results'=>$results,'page_data'=>$page_data,'postData'=>$postData]);
        }
        else
        {
            return view('admin/master/manageReferralByMaster',['results'=>$results,'page_data'=>$page_data]);
        }
        
    }
    function manageReferralByMasterAccount(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['refType'] = DB::table('referral_types')->where('status',1)->orderBy('name','asc')->get();
        $results = Referral_by_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        if($post_data = $request->all())
        {
            $row = Referral_by_master::where('id',$request->member_code)->first();
        }
        return view('admin/master/manageReferralByMasterAccount',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'row'=>$row]);
        
    }
    function storeReferralByMaster(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'referral_type_id'  => 'required',
                'name'  => 'required',
                'mobile'  => 'required',
            ]);
            $db = new Referral_by_master;
            $db->member_code = time();
            $db->name = $post_data['name'];
            $db->mobile = @$post_data['mobile'];
            $db->dob = $post_data['dob'];
            $db->email = @$post_data['email'];
            $db->address = $post_data['address'];
            $db->pin_code = @$post_data['pin_code'];
            $db->account_holder_name = $post_data['account_holder_name'];
            $db->account_no = @$post_data['account_no'];
            $db->branch = $post_data['branch'];
            $db->ifsc_code = @$post_data['ifsc_code'];
            $db->upi_no = @$post_data['upi_no'];
            $db->status = 1;
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name = Auth()->User()->name;
            $db->timestamp = time();
            $db->referral_type_id = $post_data['referral_type_id'];
            $db->referral_type_name = get_referral_types($post_data['referral_type_id'])->name;
            $db->marketing_pro_id = $post_data['marketing_pro_id'];
            $db->marketing_pro_name = get_marketing_pro_master_by_id($post_data['marketing_pro_id'])->name;
            $db->bank_id = $post_data['bank_id'];
            $db->bank_name = get_bank_master_by_id($post_data['bank_id'])->name;
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
    }
    function referralMasterStatus(Request $request,$id)
    {
        $row = Referral_by_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Referral_by_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Referral Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Referral_by_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Referral Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function updateReferralMaster(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $results = Referral_by_master::orderBy('id','DESC')->get();
        if($post_data = $request->post())
        {
            if($post_data['updateFor']=='accountDetails')
            {
                $request->validate([
                    'bank_id'  => 'required',
                    'account_holder_name'  => 'required',
                    'account_no'  => 'required',
                ]);
                $db['account_holder_name'] = $post_data['account_holder_name'];
                $db['account_no'] = @$post_data['account_no'];
                $db['branch'] = $post_data['branch'];
                $db['ifsc_code'] = @$post_data['ifsc_code'];
                $db['bank_id'] = $post_data['bank_id'];
                $db['bank_name'] = get_bank_master_by_id($post_data['bank_id'])->name;
                $db['upi_no'] = @$post_data['upi_no'];
            }
            else
            {
                $request->validate([
                    'referral_type_id'  => 'required',
                    'name'  => 'required',
                    'mobile'  => 'required',
                ]);
                $db['name'] = $post_data['name'];
                $db['mobile'] = @$post_data['mobile'];
                $db['dob'] = $post_data['dob'];
                $db['email'] = @$post_data['email'];
                $db['address'] = $post_data['address'];
                $db['pin_code'] = @$post_data['pin_code'];
                $db['referral_type_id'] = $post_data['referral_type_id'];
                $db['referral_type_name'] = get_referral_types($post_data['referral_type_id'])->name;
                $db['marketing_pro_id'] = $post_data['marketing_pro_id'];
                $db['marketing_pro_name'] = get_marketing_pro_master_by_id($post_data['marketing_pro_id'])->name;
            }
            Referral_by_master::where('id',$id)->update($db);
            return redirect($page_data['page_url'])->with('success','Data Upate Successfully.');
        }
        else
        {
            $row = Referral_by_master::find($id);
            $page_data['refType'] = DB::table('referral_types')->where('status',1)->orderBy('name','asc')->get();
            $results = Referral_by_master::whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
            return view('admin/master/manageReferralByMaster',['results'=>$results,'page_data'=>$page_data,'id'=>$id,'row'=>$row]);
        }
    }
    function deleteReferralMaster(Request $request,$id)
    {
        Referral_by_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Referral Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    
}
