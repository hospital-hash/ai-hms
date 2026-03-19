
<?php 
    print_r($data);
    error_reporting(0);
    // $from_date = date("Y-m-d 00:00:00", strtotime($currentDate));
    // $to_date = date("Y-m-d 23:59:59", strtotime($currentDate));
    $yesterday =  date('Y-m-d', strtotime("-1 days"));
    $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
    $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
    $hospital_departments = array_sub_department();

?>
