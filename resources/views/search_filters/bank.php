<label class="col-lg-2 col-md-2 control-label">	Bank</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" id="bank_id" name="bank_id">
        <option value="">All</option>
        <?php 
            $banks = DB::table('bank_masters')->where('status',1)->orderBy('name')->get();
            
            foreach($banks as $bank){?>
        <option value="{{@$bank->id}}" <?php if(@$post_data['bank_id']==@$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
        <?php }?>
    </select>
</div>