<!DOCTYPE html>
<html lang="en">
<!-- BEGIN HEAD -->
<style>
 body
 {
	font-size:14px;
    
 }
 table
 {
    width:100%;
 }
</style>

<head>
	<meta charset="utf-8" />
	<title>{{website_setting()->title}} || @yield('title')</title>
</head>

<!-- END HEAD -->

<body>
	<table class="table" style=" width:100%;" >
        <tbody>
            <tr>
                <td width="40%">
                    <div class="logo-sec">
                        <img src="{{ url(global_hospital_image())}}"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td width="20%" align="center">
                    <div class="logo-sec">
                        <img src="@yield('qr_code_path')"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td  width="40%">
                    <div class="logo-sec" style="float:right;">
                        <?php if(global_hospital_address()){?>
                        <img src="{{ url(global_hospital_address())}}"  style="height: 70px; width: auto; margin-top: 5px;">
                        <?php }?>
                    </div>
                </td>
            </tr>
            <tr>
                <td align="center" colspan="3">
                <hr>
                    <strong style="font-size:20px;">@yield('headerTitle')</strong>
                <hr>
                </td>
            </tr>
        </tbody>
    </table>
	@yield('body_container')
</body>

</html>