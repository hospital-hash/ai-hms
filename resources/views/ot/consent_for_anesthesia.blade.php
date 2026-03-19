@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient's name  
                                </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">

                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off"readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off"readonly>
                                    <div class="patient_list"></div>
                                </div>

                                <label class="col-lg-2 col-md-2 control-label">IPID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                            </div>



                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">

                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off"readonly>
                                </div>
                                
                               

                                <label class="col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                            </div>


                            <div class="form-group row">
                               
                                <div align="center">

                                    <h4><u>CONSENT FOR ANAESTHESIA</u></h4>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label">1. |  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="" required="required" value="" autocomplete="off">
                                    
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Age  </label>
                                <div class="col-lg-1 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" id="opid" placeholder="" value="">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Sex</label>
                                <div class="col-lg-1 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="" readonly value="<?php //echo 'OP/REC/NO/'.time();?>">
                                </div>

                                <label class="col-lg-1 col-md-1 control-label">S/O,W/O,D/O</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="" readonly value="<?php //echo 'OP/REC/NO/'.time();?>">
                                </div>
                            </div> 

                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label">&nbsp;&nbsp;&nbsp; |  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="" required="required" value="" autocomplete="off">
                                    
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Age  </label>
                                <div class="col-lg-1 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" id="opid" placeholder="" value="">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Sex</label>
                                <div class="col-lg-1 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="" readonly value="<?php //echo 'OP/REC/NO/'.time();?>">
                                </div>

                                <label class="col-lg-2 col-md-1 control-label">(Relation of patient)</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="" readonly value="<?php //echo 'OP/REC/NO/'.time();?>">
                                </div>
                            </div> 

                            <div class="form-group row"><br></div>

                              <div class="form-group row">
                               
                                <div align="left">

                                    <p>
                                        I,   acknowledge that my doctor has explained to me that I will have an operation diagnostic or treatment procedure. My doctor has explained the cost, risk of the procedure, advised me of alternative treatments, and told me about the expected outcome and what could happen if my condition remains untreated. I also understand that anesthesia services are needed so that my doctor can perform the operation o procedure.
                                    </p>

<p>
It has been explained to me that all forms of anesthesia involve some risk and no guarantee or promise can be made concerning the results of my procedure or treatment. Although rate ,unexpected severe complications with anesthesia can occur and include the remote possibility of infection,bleeding,drug reactions, blood clots ,loss of sensation, loss of limb function,paralysis,stroke,brain damage, heart attack or even death. I understand that these risks apply to all forms of anesthesia. I understand that the types (s) of anesthesia service checked below will be used for my procedure and that the anesthetic technique to be used is determine by many factors including my physical condition , the type of procedure my doctor is supposed to do , his or her preference, as well as my own desire .it has been explained to me that sometimes an anesthesia technique which involves the use of local anesthetics ,with or without sedation , may not succeed completely and therefore another technique may have to be used including general anesthesia.
                                    </p>
                                </div>
                            </div> 

                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <br>
                        <br>
                        <table class="table table-bordered" style="border: 2px;">
                            <tbody>
                                <tr>
                                    <td rowspan="3">
                                        <input id="ContentPlaceHolder1_Chk1" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk1">
                                        General Anesthesia<br>
                                    </td>
                                    <td>Expected Results</td>
                                    <td>Total Unconscious state, Possible placement of a tube into the windpipe</td>
                                </tr>
                                <tr>
                                    <td>Technique</td>
                                    <td>Drug injected into the bloodstream, breathed into the lungs, or by other routes.</td>
                                </tr>
                                <tr>
                                    <td>Risk</td>
                                    <td>Mouth or throat pain, hoarseness, injury to mouth, teeth, awareness under anesthesia, injury to blood vessels, aspiration, pneumonia.</td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td rowspan="3">
                                        <input id="ContentPlaceHolder1_Chk2" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk2">
                                        Spinal or epidural analgesia / anesthesia<br>
                                        <br>
                                        <input id="ContentPlaceHolder1_Chk3" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk3">
                                        With Sedation<br>
                                        <br>
                                        <input id="ContentPlaceHolder1_Chk4" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk4">
                                        With Sedation<br>

                                    </td>
                                    <td>Expected Results</td>
                                    <td>Temporary decrease or loss of feeling and or / movement to lower part of the body</td>
                                </tr>
                                <tr>
                                    <td>Technique</td>
                                    <td>Drug injected through a needle / catheter placed either directly into the spinal canal or just outside the spinal canal</td>
                                </tr>
                                <tr>
                                    <td>Risk</td>
                                    <td>Headache, backache, buzzing in the ears, convulsions, infection, persistent weakness, numbness, residual pain, injury to blood vessels.</td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td rowspan="3">
                                        <input id="ContentPlaceHolder1_Chk5" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk5">
                                        Major/Minor never block<br>
                                        <br>
                                        <input id="ContentPlaceHolder1_Chk6" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk6">
                                        With Sedation<br>
                                        <br>
                                        <input id="ContentPlaceHolder1_Chk7" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk7">
                                        With Sedation<br>

                                    </td>
                                    <td>Expected Results</td>
                                    <td>Temporary loss of feeling and or / movement of a specific limb or area.</td>
                                </tr>
                                <tr>
                                    <td>Technique</td>
                                    <td>Drug injected near nerves providing loss of sensation to the area of the operation</td>
                                </tr>
                                <tr>
                                    <td>Risk</td>
                                    <td>Infection convulsions, persistent numbness, residual plan, injury to blood vessels.</td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td rowspan="3">
                                        <input id="ContentPlaceHolder1_Chk8" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk8">
                                        Intravenous regional anesthesia<br>
                                        <br>
                                        <input id="ContentPlaceHolder1_Chk9" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk9">
                                        With Sedation<br>
                                        <br>
                                        <input id="ContentPlaceHolder1_Chk10" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk10">
                                        With Sedation<br>

                                    </td>
                                    <td>Expected Results</td>
                                    <td>Temporary loss of feeling and or / movement of a limb</td>
                                </tr>
                                <tr>
                                    <td>Technique</td>
                                    <td>Drug infected into veins of arm or leg while using a tourniquet</td>
                                </tr>
                                <tr>
                                    <td>Risk</td>
                                    <td>Infection, convulsions, weakness, persistent numbness, residual pain, injury to blood vessels.</td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td rowspan="3">
                                        <input id="ContentPlaceHolder1_Chk11" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk11">
                                        Monitored anesthesia care with sedation<br>
                                        <br>
                                    </td>
                                    <td>Expected Results</td>
                                    <td>Reduced anxiety and pain partial or total amnesia</td>
                                </tr>
                                <tr>
                                    <td>Technique</td>
                                    <td>Drug injected into the bloodstream, breathed into the lungs, or by other routes producing a semiconscious state</td>
                                </tr>
                                <tr>
                                    <td>Risk</td>
                                    <td>An unconscious state, depressed breathing, injury to blood vessels</td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td rowspan="3">
                                        <input id="ContentPlaceHolder1_Chk12" type="checkbox" name="ctl00$ContentPlaceHolder1$Chk12">
                                        Monitored anesthesia care without  sedation
                                    </td>
                                    <td>Expected Results</td>
                                    <td>Measurement of vital signs, availability of anesthesia provider for further intervention.</td>
                                </tr>
                                <tr>
                                    <td>Technique</td>
                                    <td>None </td>
                                </tr>
                                <tr>
                                    <td>Risk</td>
                                    <td>Increased awareness, anxiety and / or discomfort</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> <br>

                 <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div style="text-align: justify;">
                            <br>
                            I hereby consent to the anesthesia service checked  above and authorize it be administered by 
                                        Dr. 
                                        <input name="ctl00$ContentPlaceHolder1$txtAdminbyDr" type="text" id="ContentPlaceHolder1_txtAdminbyDr" class="form-control" style="width: 200px; margin-left: 2px; display: inline-block;">
                            or his /her associates, all of whom are credentialed to provide 
                                        anesthesia service at 
                                        <input name="ctl00$ContentPlaceHolder1$txtanesthesia_service" type="text" id="ContentPlaceHolder1_txtanesthesia_service" class="form-control" style="width: 200px; margin-left: 2px; display: inline-block;">
                            I also consent to an alternative type of 
                                        anesthesia, if necessary, as deemed appropriate by them.                                                        
                                        
                                        I Certify and acknowledge that I have read this form or had it read to me, that I understand the  risks, 
                                        alternatives and expected results of the anesthesia service and that I had ample time to ask questions and to 
                                        consider my decision.
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap></th>
                                    <th nowrap>Signature</th>
                                    <th nowrap>Name</th>
                                    <th nowrap>Operation Date</th>
                                    <th nowrap>Time</th>
                                </tr>
                                                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap>Patient</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Patient Representative (When Patient is unable to give consent )<br>
                                        <br>
                                        <b>Kindly tick (✓) Relationship with the patient:</b>
                                        <br>
                                        <input id="ContentPlaceHolder1_chkSpouse" type="checkbox" name="ctl00$ContentPlaceHolder1$chkSpouse" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkSpouse\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Spouse 
                                                        <input id="ContentPlaceHolder1_chkSon" type="checkbox" name="ctl00$ContentPlaceHolder1$chkSon" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkSon\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Son 
                                                        <input id="ContentPlaceHolder1_chkDaughter" type="checkbox" name="ctl00$ContentPlaceHolder1$chkDaughter" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkDaughter\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Daughter
                                                        <input id="ContentPlaceHolder1_chkBrother" type="checkbox" name="ctl00$ContentPlaceHolder1$chkBrother" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkBrother\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Brother
                                                        <br>
                                        <input id="ContentPlaceHolder1_chkSister" type="checkbox" name="ctl00$ContentPlaceHolder1$chkSister" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkSister\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Sister 
                                                        <input id="ContentPlaceHolder1_chkParents" type="checkbox" name="ctl00$ContentPlaceHolder1$chkParents" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkParents\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Parents
                                                        <input id="ContentPlaceHolder1_chkOthers" type="checkbox" name="ctl00$ContentPlaceHolder1$chkOthers" onclick="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$chkOthers\&#39;,\&#39;\&#39;)&#39;, 0)">
                                        Others .
                                    </td>
                                    <td></td>
                                    <td>
                                        <input name="ctl00$ContentPlaceHolder1$lblDocName" type="text" id="ContentPlaceHolder1_lblDocName" class="form-control" style="width: 200px; margin-left: 0px; display: inline-block;">
                                    </td>
                                    <td>
                                        <input name="ctl00$ContentPlaceHolder1$txtCurntDate" type="text" value="26-Mar-2022" onchange="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$txtCurntDate\&#39;,\&#39;\&#39;)&#39;, 0)" onkeypress="if (WebForm_TextBoxKeyHandler(event) == false) return false;" id="ContentPlaceHolder1_txtCurntDate" class="form-control" onblur="this.style.backgroundColor=&#39;white&#39;;this.value=this.value.toUpperCase();" onfocus="this.style.backgroundColor=&#39;lightgreen&#39;;" style="width: 200px; display: inline-block;">
                                        
                                    </td>
                                    <td>
                                        <input name="ctl00$ContentPlaceHolder1$txtTime" type="text" value="06:15" id="ContentPlaceHolder1_txtTime" class="form-control" style="width: 200px; margin-left: 0px; display: inline-block;">
                                        <input type="hidden" name="ctl00$ContentPlaceHolder1$MaskedEditExtender1_ClientState" id="ContentPlaceHolder1_MaskedEditExtender1_ClientState">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Witness :</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Doctor :</td>
                                    <td></td>
                                    <td>
                                        </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

<div class="row" align="right">
                    <div class="col-md-12 col-xs-12 text-right">
                        <input type="hidden" name="ctl00$ContentPlaceHolder1$hdnID" id="ContentPlaceHolder1_hdnID">

                        <input type="submit" name="ctl00$ContentPlaceHolder1$BtnSave" value="Save" id="ContentPlaceHolder1_BtnSave" title="Save" class="btn btn-primary btn-xs">
                    </div>
                </div>
                <br><br>

                        
               </form>
            </div>
        </div>
    </div>
                           
</div>
@endsection()