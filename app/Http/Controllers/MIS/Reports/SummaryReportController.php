<?php

namespace App\Http\Controllers\MIS\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\TPA_Master;

class SummaryReportController extends Controller
{
    private $viewPath;
    function __construct()
    {
        $this->viewPath = 'MIS/Reports/Summary/';
    }
    function companyWiseIpdOutStanding(Request $request, $type)
    {
        $page_data = get_current_page_data();
        if($request->post())
        {
            $post_data = $request->post();
            if($request->company_id)
            {
                $page_data['results'] = TPA_Master::select('id','credit_compay','status')->where(['status'=>1,'id'=>$request->company_id])->get();
            }
            else
            {
                $page_data['results'] = TPA_Master::select('id','credit_compay','status')->where(['status'=>1])->get();
            }
            return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'type'=>$type,'post_data'=>$post_data]); 
        }
        return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'type'=>$type]); 
    }
    function companyWiseIpdSummary(Request $request)
    {
        $page_data = get_current_page_data();
        if($request->post())
        {
            $post_data = $request->post();
            if($request->company_id)
            {
                $page_data['results'] = TPA_Master::select('id','credit_compay','status')->where(['status'=>1,'id'=>$request->company_id])->get();
            }
            else
            {
                $page_data['results'] = TPA_Master::select('id','credit_compay','status')->where(['status'=>1])->get();
            }
            return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'post_data'=>$post_data]); 
        }
        return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data]); 
    }
}
