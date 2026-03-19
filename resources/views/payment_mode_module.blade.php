<div class="form-group row">
    <label for="horizontalFormPassword" class="col-sm-2 control-label">Payment Mode</label>
    <div class="col-sm-2">
        <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked>  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
        <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;
        <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
    </div>
</div>
<div class="form-group row payment_mode_cheque">
    <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
    <div class="col-lg-2 col-md-2">
        <select class="form-control bank_id" id="bank_id" name="bank_id"  readonly>
            <option value="">~~ Select Bank ~~</option>
            <?php 
                $banks = DB::table('bank_masters')->where('status',1)->get();
                foreach($banks as $bank){
            ?>
            <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
            <?php }?>
        </select>
    </div>
    <label class="col-lg-2 col-md-2 control-label">Cheque Date </label>
    <div class="col-lg-2 col-md-2">
        <input type="text" class="form-control mdl-textfield__input" name="cheque_date" id="date" value="<?php if(@$row->date){echo @$row->date;}else{echo date('d-m-Y',time());}?>">
    </div>
    <label class="col-lg-2 col-md-2 control-label">Check Number  </label>
    <div class="col-lg-2 col-md-2">
        <input type="text" class="form-control" name="check_number" id="check_number">
    </div>
</div>
<div class="form-group row payment_mode_online">
    <label class="col-lg-2 col-md-2 control-label">Payment Type</label>
    <div class="col-lg-2 col-md-2">
        <select class="form-control online_payment_type_id" id="online_payment_type_id" name="online_payment_type_id"  readonly>
            <option value="">~~ Select Type ~~</option>
            <?php 
                $payment_types = DB::table('payment_types')->where('status',1)->get();
                foreach($payment_types as $payment_type){
            ?>
            <option value="{{$payment_type->id}}" <?php if(@$row->online_payment_type_id==$payment_type->name){echo 'selected';}?> >{{$payment_type->name}}</option>
            <?php }?>
        </select>
    </div>
    <label class="col-lg-2 col-md-2 control-label">Card Number </label>
    <div class="col-lg-2 col-md-2">
        <input type="text" class="form-control" name="online_card_number" id="online_card_number">
    </div>
    <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
    <div class="col-lg-2 col-md-2">
        <select class="form-control online_bank_id" id="online_bank_id" name="online_bank_id"  readonly>
            <option value="">~~ Select Bank ~~</option>
            <?php 
                $banks = DB::table('bank_masters')->where('status',1)->get();
                foreach($banks as $bank){
            ?>
            <option value="{{$bank->id}}" <?php if(@$row->online_bank_id==$bank->name){echo 'selected';}?> >{{$bank->name}}</option>
            <?php }?>
        </select>
    </div>
    <p></p>
    <label class="col-lg-2 col-md-2 control-label">Transaction No  </label>
    <div class="col-lg-2 col-md-2">
        <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
    </div>
</div>