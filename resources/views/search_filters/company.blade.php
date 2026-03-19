<label class="col-lg-2 col-md-2 control-label">Company</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" name="company_id">
        <option value="">All</option>
        <?php 
            $companyes = DB::table('tpa_masters')->where('status',1)->get();
            foreach($companyes as $company){?>
        <option value="{{@$company->id}}" <?php if(@$post_data['company_id']==@$company->id){echo 'selected';}?> >{{$company->credit_compay}}</option>
        <?php }?>
    </select>
</div>