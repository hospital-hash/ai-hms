<?php

namespace App\Http\Controllers\Complain;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complain\{
    Complain_type_master,
    Complain_ticket,
    Complain_ticket_response,
};

class ReportController extends Controller
{
    protected $viewPath = 'complain/reports';
    private $monthFromDate, $monthToDate;
    private $todayFromDate, $todayToDate;

    function __construct()
    {
        $this->monthFromDate = date("Y-m-d 00:00:00", strtotime(date("Y-m-1")));
        $this->monthToDate = date("Y-m-d 23:59:59", strtotime(date("Y-m-31")));
        $this->todayFromDate = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $this->todayToDate = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
    }

    function complain_reports(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Complain_ticket::query();
            if($post_data['status'] != '')
            {
                if($post_data['status']==0 || $post_data['status']==1)
                {
                    $query->whereIn('status',[0,1]);            
                }
                if($post_data['status']==2)
                {
                    $query->whereIn('status',[2]);            
                }
                if($post_data['status']==3 || $post_data['status']==4)
                {
                    $query->whereIn('status',[3,4]);            
                }
            }
            
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view($this->viewPath.'/complain_reports',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view($this->viewPath.'/complain_reports',['results'=>$results,'page_data'=>$page_data]);
        }
    }

    function complainSummary(Request $request,$type,$daysMonth)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();
        $results = [];
        $fromDate = '';$toDate = '';
        $query = Complain_ticket::query();
        if($daysMonth=='monthly')
        {
            $fromDate = $this->monthFromDate; $toDate = $this->monthToDate;
            // $query->whereBetween('created_at',[$fromDate,$toDate]);
        }
        else
        {
            $fromDate = $this->todayFromDate; $toDate = $this->todayToDate;
            $query->whereBetween('created_at',[$fromDate,$toDate]);
        }
        
        if($type=='Unresolved')
        {
            $query->whereIn('status',[0,1]);            
        }
        if($type=='Temporaily')
        {
            $query->whereIn('status',[2]);            
        }
        if($type=='Permanently')
        {
            $query->whereIn('status',[3,4]);            
        }
        $results = $query->orderBy('id','DESC')->get();
        return view($this->viewPath.'/complainSummary',['results'=>$results,'page_data'=>$page_data]);
    }
}
