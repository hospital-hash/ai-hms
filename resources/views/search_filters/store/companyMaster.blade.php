<label class="col-lg-2 col-md-2 control-label">Company</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="store_company_id">
        <option value="">All</option>
        <?php 
            $companies = DB::table('store_company_masters')->where('status',1)->get();
            foreach($companies as $company){?>
        <option value="{{@$company->id}}" <?php if(@$post_data['store_company_id']==@$company->id){echo 'selected';}?> >{{$company->name}}</option>
        <?php }?>
    </select>
</div>