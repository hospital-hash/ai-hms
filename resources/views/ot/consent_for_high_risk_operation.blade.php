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
                                
                                <label class="col-lg-2 col-md-2 control-label">Name of Surgery  
                                </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">

                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off"readonly>
                                </div>
                                
                               

                                <label class="col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="date" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="" required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                            </div>


                            <div class="form-group row">
                               
                                <div align="center">

                                    <h4><u>CONSENT FOR HIGH RISK OPERATION</u></h4>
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
                                <label class="col-lg-1 col-md-1 control-label">2. |  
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

                            <div style="text-align: justify;">
                                <br>
                                <b>3.</b> I affirm that I have been fully explained the risk versus benefits of operation.
                                        <br>
                                <br>
                                <b>4.</b>   I affirm that I have been made aware of the alternative choices.
                                        <br>
                                <br>
                                <b>5.</b>   I also affirm that I have been educated on the complications/ untoward reactions, of anesthetic agents ,medications 
                                             and blood transfusion , like cardiac arrest ,prolonged unconsciousness ,delayed postoperative recovery ,massive 
                                             thrombosis ,embolism idiosyncratic reactions and other unforeseen complication which are documented in standard 
                                             text books.
                                        <br>
                                <br>
                                <b>6.</b> I confirm that I was made aware of a remote possibility of death.
                                        <br>
                                <br>
                                <b>7.</b>  I affirm that I have been made aware of the following additional 
                                            risks pertaining to the above mentioned surgical procedure like
                                            <input name="ctl00$ContentPlaceHolder1$txtSurgicalProcedure" type="text" id="ContentPlaceHolder1_txtSurgicalProcedure" class="form-control" style="width: 390px; margin-left: 10px; display: inline-block;">
                                <br>
                                <br>
                                <b>8.</b> I certify that this consent is given be me in my free will.
                                            <br>
                                <br>
                                9. I also state that I or my family shall not hold 
                                            peerless Hospitex hospital &amp; research centre limited or its doctors responsible for any consequences/ of the 
                                            surgery / procedure whatsoever.
                                            <br>
                                <br>
                                10. I solemnly affirm that all the above have been read over and explained to me 
                                            in the language understand and speak, by my doctor (name)
                                            <input name="ctl00$ContentPlaceHolder1$txtDoctor" type="text" id="ContentPlaceHolder1_txtDoctor" class="form-control" style="width: 350px; margin-left: 10px; display: inline-block;">
                            </div>

                            <div class="form-group row"><br></div>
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
                                        <input name="ctl00$ContentPlaceHolder1$txtCurntDate" type="text" value="" onchange="javascript:setTimeout(&#39;__doPostBack(\&#39;ctl00$ContentPlaceHolder1$txtCurntDate\&#39;,\&#39;\&#39;)&#39;, 0)" onkeypress="if (WebForm_TextBoxKeyHandler(event) == false) return false;" id="ContentPlaceHolder1_txtCurntDate" class="form-control" onblur="this.style.backgroundColor=&#39;white&#39;;this.value=this.value.toUpperCase();" onfocus="this.style.backgroundColor=&#39;lightgreen&#39;;" style="width: 200px; display: inline-block;">
                                        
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
                </div><br>

<div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div>
                
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                        <th scope="col">Sr No</th><th scope="col">IPID</th><th scope="col">UHID</th><th scope="col">Operation Date &amp; Time</th><th scope="col">&nbsp;</th>
                    </tr><tr class="girdHeaderMaster">
                        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                    </tr>
                </tbody></table>
            </div>
                    </div>
                </div>

                        
               </form>
            </div>
        </div>
    </div>
                           
</div>
@endsection()