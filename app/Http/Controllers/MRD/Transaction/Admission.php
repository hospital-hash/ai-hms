<?php

namespace App\Http\Controllers\MRD\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Models\MRD\{
    NursingCareIpd,
    NursingCareIpdPharmacy,
    NursingCareIpdPharmacyCart,
};
use App\Models\Pharmacy\{
    Ph_grn_purchase_session_cart
};
use App\Models\IPD\IPD_Consultation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;



class Admission extends Controller
{
    protected string $baseViewPathTransactionAdmission = 'mrd.transaction.admission';

    function admission_checklist(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/admission_checklist',['results'=>$results,'page_data'=>$page_data]);
    }
     function admission_progress_checklist(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/admission_progress_checklist',['results'=>$results,'page_data'=>$page_data]);
    }
    function mrd_checklist(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/mrd_checklist',['results'=>$results,'page_data'=>$page_data]);
    }
    function nursing_admission_assessment(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/nursing_admission_assessment',['results'=>$results,'page_data'=>$page_data]);
    }
    function initial_assessment_sheet(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/initial_assessment_sheet',['results'=>$results,'page_data'=>$page_data]);
    }
    function nursing_care(Request $request, $apptNo='')
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['ipdConsultation'] = IPD_Consultation::where(['appointment_number'=>$apptNo,'status'=>1])->first();
        if($apptNo=='' || $page_data['ipdConsultation']==false)
        {
            return redirect('mrd/transaction/admission/nursing-patients');
        }
        
        if($request->post())
        {
            $grn_session_cart = $request->session()->get('grn_session_cart');
            if($request->submit=='reset')
            {
                Ph_grn_purchase_session_cart::where(['cart_session_id'=>$grn_session_cart])->delete();
                return redirect()->back();
            }
            // $validator = Validator::make($request->all(), [
            //     'ipid' => 'required|exists:ipd_consultations,ip_id',
            // ], [
            //     'ipid.required' => 'IP ID is required.',
            //     'ipid.exists' => 'The provided IP ID does not exist in IPD Consultations.',
            // ]);
        
            // if ($validator->fails()) {
            //     return redirect()->back()
            //                      ->withErrors($validator)
            //                      ->withInput();  // optional: repopulates form fields
            // }

            $masterId = 'MSTR'.time();
            $user = Auth::user();

            $inserted = false;
            // Insert Vitals if any value is provided
            if (
                    $request->filled('bp') ||
                    $request->filled('pulse') ||
                    $request->filled('temperature') ||
                    $request->filled('weight') ||
                    $request->filled('sugar')
                )
            {
                $vital = new NursingCareIpd();
                $vital->uid = Str::uuid()->toString();
                $vital->master_id = $masterId;
                $vital->ipd_consultation_id = $page_data['ipdConsultation']->id;
                $vital->ipid = $page_data['ipdConsultation']->ip_id;
                $vital->bp = $request->bp;
                $vital->pulse = $request->pulse;
                $vital->temperature = $request->temperature;
                $vital->weight = $request->weight;
                $vital->sugar = $request->sugar;
                $vital->status = 1;
                $vital->created_by_id = $user->id;
                $vital->created_by_name = $user->name;
                $vital->save();

                $inserted = true;
            }

            // Insert Pharmacy items if cart exists
            $carts = Ph_grn_purchase_session_cart::where('cart_session_id', $grn_session_cart)->get();

            if ($carts->isNotEmpty()) {
                $pharmacy = new NursingCareIpdPharmacy();
                $pharmacy->master_id = $masterId;
                $pharmacy->uid = Str::uuid()->toString();
                $pharmacy->ipd_consultation_id = $page_data['ipdConsultation']->id;
                $pharmacy->ipid = $page_data['ipdConsultation']->ip_id;
                $pharmacy->order_no = get_last_row_increment_number('NC', 'nursing_care_ipd_pharmacies');
                $pharmacy->status = 0;
                $pharmacy->created_by_id = $user->id;
                $pharmacy->created_by_name = $user->name;
                $pharmacy->save();

                foreach ($carts as $cart) {
                    $itemName = get_ph_item_master($cart->item_id)->name ?? 'Unknown Item';

                    $cartEntry = new NursingCareIpdPharmacyCart();
                    $cartEntry->uid = Str::uuid()->toString();
                    $cartEntry->nursing_care_ipd_ph_id = $pharmacy->id;
                    $cartEntry->ipd_consultation_id = $page_data['ipdConsultation']->id;
                    $cartEntry->ipid = $page_data['ipdConsultation']->ip_id;
                    $cartEntry->ph_item_master_id = $cart->item_id;
                    $cartEntry->ph_item_name = $itemName;
                    $cartEntry->dosage = $cart->dosage;
                    $cartEntry->quantity = $cart->item_grn_qty;
                    $cartEntry->days = $cart->days;
                    $cartEntry->special_instruction = $cart->special_instruction;
                    $cartEntry->remarks = $cart->remarks;
                    $cartEntry->status = 0;
                    $cartEntry->created_by_id = $user->id;
                    $cartEntry->created_by_name = $user->name;
                    $cartEntry->save();
                }

                Ph_grn_purchase_session_cart::where('cart_session_id', $grn_session_cart)->delete();

                $inserted = true;
            }
            // Final response
            if ($inserted==true) {
                $url = url("mrd/transaction/admission/$masterId/nursing-care-invoice");
              
                return redirect()->back()->with(['success'=>'Data Saved Successfully.','other_url'=>$url]);
            } else {
                return redirect()->back()->with('error', 'No data inserted. Please enter vitals or add items to cart.');
            }
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data]);
    }
    function store_nursing_care_session(Request $request)
    {
        // $request->post
        $data = $request->input('cart')[0];
        if($data)
        {
            $item = get_ph_item_master($data['item_id']);
            if(empty($item))
            {
                $message = 'Invalid Pharmacy Item, Kindly Select Item Name. ';
                return $message;
            }
            if(empty($request->session()->get('grn_session_cart')))
            {
                $request->session()->put('grn_session_cart', mt_rand(00000000,99999999));
                $grn_session_cart = $request->session()->get('grn_session_cart');
            }
            else
            {
                $grn_session_cart = $request->session()->get('grn_session_cart');
            }
            $get_grn_session_cart = Ph_grn_purchase_session_cart::where(['item_name'=>$data['item_name'],'item_id'=>$data['item_id'],'cart_session_id'=>$grn_session_cart])->first();
            if($get_grn_session_cart)
            {
                $message = 'Data Already Inserted.';
                //return redirect()->back()->with('error',"Data Already Inserted.");
            }
            else
            {
                ##########  check batch no is duplicate or not
                $db = new Ph_grn_purchase_session_cart;
                $db->cart_session_id = $grn_session_cart;
                $db->item_name = $data['item_name'];
                $db->item_id = $data['item_id'];
                $db->item_grn_qty = $data['quantity'];
                $db->dosage = $data['dosage'];
                $db->days = $data['days'];
                $db->special_instruction = $data['special_instruction'];
                $db->remarks = $data['remarks'];
                $response = $db->save();
                if($response)
                {
                    $message = 'Item Added Successfully.';
                }
                else
                {
                    $message = 'Item Not Added Successfully.';
                }
            
            }
            echo $message;
        }

    }
    function nursing_care_invoice(Request $request,$masterId)
    {
        $page_data = get_current_page_data();
        $page_data['vitals'] = NursingCareIpd::with('ipdConsultation')->where(['master_id'=>$masterId])->first();
        $page_data['pharmacy'] = NursingCareIpdPharmacy::with('NursingCareIpdPharmacyCart')->where(['master_id'=>$masterId])->first();
        if($page_data['vitals'])
        {
            $result = $page_data['vitals'];
        }
        else
        {
            $result = $page_data['pharmacy'];
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['result'=>$result,'page_data'=>$page_data]);
    }
    function nursing_patient_return(Request $request, $apptNo='')
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['ipdConsultation'] = IPD_Consultation::where([
                                            'appointment_number' => $apptNo,
                                            'status' => 1,
                                            'consultation_type'=>'internal'
                                        ])
                                        ->with(['Ph_intra_store_issue_to_patient_cart' => function ($query) {
                                            $query->where('source', 'pharmacy');
                                        }])
                                        ->first();
        if($apptNo=='' || $page_data['ipdConsultation']==false)
        {
            return redirect('mrd/transaction/admission/nursing-patients/return');
        }
        
        if($request->post())
        {
            dd($request->post());
            $grn_session_cart = $request->session()->get('grn_session_cart');
            if($request->submit=='reset')
            {
                Ph_grn_purchase_session_cart::where(['cart_session_id'=>$grn_session_cart])->delete();
                return redirect()->back();
            }
            // $validator = Validator::make($request->all(), [
            //     'ipid' => 'required|exists:ipd_consultations,ip_id',
            // ], [
            //     'ipid.required' => 'IP ID is required.',
            //     'ipid.exists' => 'The provided IP ID does not exist in IPD Consultations.',
            // ]);
        
            // if ($validator->fails()) {
            //     return redirect()->back()
            //                      ->withErrors($validator)
            //                      ->withInput();  // optional: repopulates form fields
            // }

            $masterId = 'MSTR'.time();
            $user = Auth::user();

            $inserted = false;
            // Insert Vitals if any value is provided
            if (
                    $request->filled('bp') ||
                    $request->filled('pulse') ||
                    $request->filled('temperature') ||
                    $request->filled('weight') ||
                    $request->filled('sugar')
                )
            {
                $vital = new NursingCareIpd();
                $vital->uid = Str::uuid()->toString();
                $vital->master_id = $masterId;
                $vital->ipd_consultation_id = $page_data['ipdConsultation']->id;
                $vital->ipid = $page_data['ipdConsultation']->ip_id;
                $vital->bp = $request->bp;
                $vital->pulse = $request->pulse;
                $vital->temperature = $request->temperature;
                $vital->weight = $request->weight;
                $vital->sugar = $request->sugar;
                $vital->status = 1;
                $vital->created_by_id = $user->id;
                $vital->created_by_name = $user->name;
                $vital->save();

                $inserted = true;
            }

            // Insert Pharmacy items if cart exists
            $carts = Ph_grn_purchase_session_cart::where('cart_session_id', $grn_session_cart)->get();

            if ($carts->isNotEmpty()) {
                $pharmacy = new NursingCareIpdPharmacy();
                $pharmacy->master_id = $masterId;
                $pharmacy->uid = Str::uuid()->toString();
                $pharmacy->ipd_consultation_id = $page_data['ipdConsultation']->id;
                $pharmacy->ipid = $page_data['ipdConsultation']->ip_id;
                $pharmacy->order_no = get_last_row_increment_number('NC', 'nursing_care_ipd_pharmacies');
                $pharmacy->status = 0;
                $pharmacy->created_by_id = $user->id;
                $pharmacy->created_by_name = $user->name;
                $pharmacy->save();

                foreach ($carts as $cart) {
                    $itemName = get_ph_item_master($cart->item_id)->name ?? 'Unknown Item';

                    $cartEntry = new NursingCareIpdPharmacyCart();
                    $cartEntry->uid = Str::uuid()->toString();
                    $cartEntry->nursing_care_ipd_ph_id = $pharmacy->id;
                    $cartEntry->ipd_consultation_id = $page_data['ipdConsultation']->id;
                    $cartEntry->ipid = $page_data['ipdConsultation']->ip_id;
                    $cartEntry->ph_item_master_id = $cart->item_id;
                    $cartEntry->ph_item_name = $itemName;
                    $cartEntry->dosage = $cart->dosage;
                    $cartEntry->quantity = $cart->item_grn_qty;
                    $cartEntry->days = $cart->days;
                    $cartEntry->special_instruction = $cart->special_instruction;
                    $cartEntry->remarks = $cart->remarks;
                    $cartEntry->status = 0;
                    $cartEntry->created_by_id = $user->id;
                    $cartEntry->created_by_name = $user->name;
                    $cartEntry->save();
                }

                Ph_grn_purchase_session_cart::where('cart_session_id', $grn_session_cart)->delete();

                $inserted = true;
            }
            // Final response
            if ($inserted==true) {
                $url = url("mrd/transaction/admission/$masterId/nursing-care-invoice");
              
                return redirect()->back()->with(['success'=>'Data Saved Successfully.','other_url'=>$url]);
            } else {
                return redirect()->back()->with('error', 'No data inserted. Please enter vitals or add items to cart.');
            }
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data]);
    }
    function nursingPatients($type='')
    {
        $results = IPD_Consultation::forNursingUser()->where(['status'=>1,'consultation_type'=>'internal'])->get();
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'type'=>$type]);
    }
}
