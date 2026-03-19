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

                           <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <label>
                            <b>1. </b>
                            <panel>I</panel>
                            <input name="ctl00$ContentPlaceHolder1$txtPName" type="text" id="ContentPlaceHolder1_txtPName" disabled="disabled" class="aspNetDisabled form-control" style="width: 250px; margin-left: 10px; display: inline-block;">
                            (Patient’s name)
                                        <span style="margin-left: 10px; margin-right: 10px;">Age</span>
                            <input name="ctl00$ContentPlaceHolder1$txtPAge" type="text" id="ContentPlaceHolder1_txtPAge" disabled="disabled" class="aspNetDisabled form-control" style="width: 100px; display: inline-block;">
                            <span style="margin-left: 10px; margin-right: 10px;">Sex</span>
                            <input name="ctl00$ContentPlaceHolder1$txtPGndr" type="text" id="ContentPlaceHolder1_txtPGndr" disabled="disabled" class="aspNetDisabled form-control" style="width: 120px; display: inline-block;">
                            <span style="margin-left: 10px; margin-right: 10px;">S/O, W/O , D/O</span>
                            <input name="ctl00$ContentPlaceHolder1$txtP_so_do_wo" type="text" id="ContentPlaceHolder1_txtP_so_do_wo" disabled="disabled" class="aspNetDisabled form-control" style="width: 250px; display: inline-block;">

                            <br>
                            <br>
                            <span style="margin-left: 10px;">I </span>
                            <input name="ctl00$ContentPlaceHolder1$txtP_Relaton" type="text" id="ContentPlaceHolder1_txtP_Relaton" disabled="disabled" class="aspNetDisabled form-control" style="width: 250px; margin-left: 10px; display: inline-block;">
                            (Patient’s representative’s name),
                                        <span style="margin-left: 10px; margin-right: 10px;">Age </span>
                            <input name="ctl00$ContentPlaceHolder1$txtP_Age" type="text" id="ContentPlaceHolder1_txtP_Age" class="form-control" style="width: 100px; display: inline-block;">
                            <span style="margin-left: 10px; margin-right: 10px;">Sex</span>
                            <input name="ctl00$ContentPlaceHolder1$txtp_Gender" type="text" id="ContentPlaceHolder1_txtp_Gender" class="form-control" style="width: 120px; display: inline-block;">
                            <br>

                            <br>
                            <span>I do hereby consent for the likely operation of</span>
                            <input name="ctl00$ContentPlaceHolder1$txtOperatin" type="text" id="ContentPlaceHolder1_txtOperatin" class="form-control" style="width: 350px; margin-left: 10px; display: inline-block;">
                            I have been fully explained in my own my language about the procedure and its likely <br> <br> risks &amp; possible complication like 
                           
                                        <input name="ctl00$ContentPlaceHolder1$txtDetails" type="text" id="ContentPlaceHolder1_txtDetails" class="form-control" style="width: 280px; margin-left: 10px; display: inline-block;">
                            related to the Pre Operative Period.
                                        <br>
                            <br>
                            <br>
                            2. I also give consent to photograph or video record my procedure performed, for the purpose of medical education, 
                                        research or publication in scientific journal provided my patient identity is kept confidential.
                        </label>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <h3 style="text-align: center; text-decoration: underline;">AUTHORIZATION OF PATIENT / PATIENT REPRESENTATIVE</h3>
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