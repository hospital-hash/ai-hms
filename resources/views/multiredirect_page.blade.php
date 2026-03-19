<?php //dd($redirect_url);?>

<script  src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $next_url = window.location'<?php echo $redirect_url['next_url'];?>';
        alert($next_url);
        window.open($next_url, '_blank');
        // window.open('<?php //echo $redirect_url['back_url'];?>', '');
    });
</script>