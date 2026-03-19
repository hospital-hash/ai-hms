<label class="col-lg-2 col-md-2 control-label">Payment Mode
                                        </label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="payment_mode">
        <option value="">All</option>
        <option value="cash" <?php if(@$post_data['payment_mode']=='cash'){echo 'selected';}?> >Cash</option>
        <option value="cheque" <?php if(@$post_data['payment_mode']=='cheque'){echo 'selected';}?> >Cheque</option>
        <option value="online" <?php if(@$post_data['payment_mode']=='online'){echo 'selected';}?> >Online</option>
        <option value="transfer" <?php if(@$post_data['payment_mode']=='transfer'){echo 'selected';}?> >Transfer</option>
    </select>
</div>
