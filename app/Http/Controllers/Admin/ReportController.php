<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportController extends Controller
{
    public function patient_wise_service_report(Request $request)
    {
        ini_set('memory_limit','1024M');
        ini_set('max_execution_time','300');
        $page_data = get_current_page_data();
        $page_data['search_url'] = 'admin/report/patient-wise-service-report';
        $page_data['page_title'] = 'Patient Wise Service Report';
        $page_data['department']     = Cache::remember('rpt_dept',    600, function(){ return array_sub_department(); });
        $page_data['users']          = Cache::remember('rpt_users',   600, function(){ return DB::table('users')->get(); });
        $page_data['company']        = Cache::remember('rpt_company', 600, function(){ return DB::table('tpa_masters')->where('status',1)->get(); });
        $page_data['billing_head']   = Cache::remember('rpt_bhead',   600, function(){ return DB::table('billing_head_masters')->get(); });
        $page_data['service_head']   = Cache::remember('rpt_shead',   600, function(){ return DB::table('service_heads')->get(); });
        $page_data['service_master'] = Cache::remember('rpt_smaster', 600, function(){ return DB::table('service_masters')->select('id','sm_code','service_name')->get(); });
        $page_data['wards']          = Cache::remember('rpt_wards',   600, function(){ return DB::table('ward_masters')->select('id','name')->where('status',1)->get(); });
        $page_data['sub_wards']      = Cache::remember('rpt_swards',  600, function(){ return DB::table('sub_wards')->select('id','name','ward_master_id')->where('status',1)->get(); });

        $results   = collect();
        $post_data = $request->all();
        $date_warning = null;

        if (!empty($post_data['from_date']) && !empty($post_data['to_date'])) {

            // FIX: Use DateTime::createFromFormat for reliable dd-mm-yyyy parsing
            $from_dt   = \DateTime::createFromFormat('d-m-Y', $post_data['from_date']);
            $to_dt     = \DateTime::createFromFormat('d-m-Y', $post_data['to_date']);
            $from_date = $from_dt ? $from_dt->format('Y-m-d') : date('Y-m-d');
            $to_date   = $to_dt   ? $to_dt->format('Y-m-d')   : date('Y-m-d');
            $module_type  = $post_data['module_type']       ?? '';
            $company_id   = $post_data['company_id']        ?? '';
            $service_master = $post_data['service_master_id'] ?? '';
            $user_id      = $post_data['user_id']           ?? '';
            $department_id = $post_data['department_id']    ?? '';
            $per_page     = 250;
            $current_page = max(1, (int)($post_data['page'] ?? 1));

            $billing_head_ids = array_values(array_filter(explode(',', $post_data['billing_head_ids'] ?? '')));
            $service_head_ids = array_values(array_filter(explode(',', $post_data['service_head_ids'] ?? '')));
            $ward_ids         = array_values(array_filter(explode(',', $post_data['ward_ids']         ?? '')));
            $sub_ward_ids     = array_values(array_filter(explode(',', $post_data['sub_ward_ids']     ?? '')));

            $days_diff = (strtotime($to_date) - strtotime($from_date)) / 86400;
            if ($days_diff > 7) {
                $date_warning = "You selected {$days_diff} days — very large dataset. Use Module / Service / User filters for faster results.";
            }

            [$opd_sql, $opd_b] = $this->build_opd_sql($from_date, $to_date, $company_id, $billing_head_ids, $service_head_ids, $service_master, $user_id, $department_id);
            [$ipd_sql, $ipd_b] = $this->build_ipd_sql($from_date, $to_date, $company_id, $billing_head_ids, $service_head_ids, $service_master, $user_id, $ward_ids, $sub_ward_ids);

            if ($module_type === 'OPD') {
                $data_sql = $opd_sql . " ORDER BY created_at DESC";
                $all_b    = $opd_b;
            } elseif ($module_type === 'IPD') {
                $data_sql = $ipd_sql . " ORDER BY created_at DESC";
                $all_b    = $ipd_b;
            } else {
                $data_sql = "SELECT * FROM (({$opd_sql}) UNION ALL ({$ipd_sql})) AS u ORDER BY created_at DESC";
                $all_b    = array_merge($opd_b, $ipd_b);
            }

            /* ── Count total — NO cache, count directly every time ── */
            try {
                if ($module_type === 'OPD') {
                    $cnt = DB::selectOne("SELECT COUNT(*) AS total FROM opd_service_carts o WHERE o.created_at >= ? AND o.created_at < DATE_ADD(?, INTERVAL 1 DAY)" . $this->opd_where_extras($company_id, $billing_head_ids, $service_head_ids, $service_master, $user_id, $department_id), $opd_b);
                } elseif ($module_type === 'IPD') {
                    $cnt = DB::selectOne("SELECT COUNT(*) AS total FROM ipd_service_carts i WHERE i.created_at >= ? AND i.created_at < DATE_ADD(?, INTERVAL 1 DAY)" . $this->ipd_where_extras($company_id, $billing_head_ids, $service_head_ids, $service_master, $user_id), $ipd_b);
                } else {
                    $opd_cnt = DB::selectOne("SELECT COUNT(*) AS total FROM opd_service_carts o WHERE o.created_at >= ? AND o.created_at < DATE_ADD(?, INTERVAL 1 DAY)" . $this->opd_where_extras($company_id, $billing_head_ids, $service_head_ids, $service_master, $user_id, $department_id), $opd_b);
                    $ipd_cnt = DB::selectOne("SELECT COUNT(*) AS total FROM ipd_service_carts i WHERE i.created_at >= ? AND i.created_at < DATE_ADD(?, INTERVAL 1 DAY)" . $this->ipd_where_extras($company_id, $billing_head_ids, $service_head_ids, $service_master, $user_id), $ipd_b);
                    $cnt = (object)['total' => (int)($opd_cnt->total ?? 0) + (int)($ipd_cnt->total ?? 0)];
                }
                $total = (int)($cnt->total ?? 0);
            } catch (\Exception $e) {
                // Last resort fallback
                $total = DB::selectOne("SELECT COUNT(*) AS total FROM opd_service_carts WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)", [$from_date, $to_date])->total ?? 0;
            }

            $offset = ($current_page - 1) * $per_page;

            if (($post_data['active_tab'] ?? 'detail') !== 'mis') {
                $base_rows = DB::select($data_sql . " LIMIT {$per_page} OFFSET {$offset}", $all_b);
                $enriched  = $this->enrich_rows($base_rows);
                $pag_query = array_merge($request->except('page'), ['active_tab' => 'detail']);
                $results   = new LengthAwarePaginator(
                    collect($enriched), $total, $per_page, $current_page,
                    ['path' => $request->url(), 'query' => $pag_query]
                );
            }
        }

        $mis_data = null;
        if (($post_data['active_tab'] ?? '') === 'mis' && !empty($post_data['from_date'])) {
            $mis_data = $this->patient_wise_service_mis($request);
        }

        return view('admin.patient_wise_service_report', compact(
            'results', 'page_data', 'post_data', 'date_warning', 'mis_data'
        ));
    }

    /* ── Helper: extra WHERE for OPD count (alias o) ── */
    private function opd_where_extras(string $co, array $bh, array $sh, string $svc, string $uid, string $dept): string
    {
        $s = '';
        if ($co)           $s .= " AND o.company_id = '{$co}'";
        if (!empty($bh))   $s .= " AND o.billing_head_id IN (" . implode(',', array_map('intval', $bh)) . ")";
        if (!empty($sh))   $s .= " AND o.service_head_id IN (" . implode(',', array_map('intval', $sh)) . ")";
        if ($svc)          $s .= " AND o.service_master_id = '{$svc}'";
        if ($uid)          $s .= " AND o.created_by_id = '{$uid}'";
        if ($dept)         $s .= " AND o.department_id = '{$dept}'";
        return $s;
    }

    /* ── Helper: extra WHERE for IPD count (alias i) ── */
    private function ipd_where_extras(string $co, array $bh, array $sh, string $svc, string $uid): string
    {
        $s = '';
        if ($co)           $s .= " AND i.company_id = '{$co}'";
        if (!empty($bh))   $s .= " AND i.billing_head_id IN (" . implode(',', array_map('intval', $bh)) . ")";
        if (!empty($sh))   $s .= " AND i.service_head_id IN (" . implode(',', array_map('intval', $sh)) . ")";
        if ($svc)          $s .= " AND i.service_master_id = '{$svc}'";
        if ($uid)          $s .= " AND i.user_id = '{$uid}'";
        return $s;
    }

    public function patient_wise_service_print(Request $request)
    {
        ini_set('memory_limit','512M'); ini_set('max_execution_time','600');
        $post_data=$request->all();
        if(empty($post_data['from_date'])||empty($post_data['to_date'])) return '<h3 style="color:red;padding:30px;">Please select date range first.</h3>';
        $from_dt=\DateTime::createFromFormat('d-m-Y',$post_data['from_date']);
        $to_dt=\DateTime::createFromFormat('d-m-Y',$post_data['to_date']);
        $from_date=$from_dt?$from_dt->format('Y-m-d'):date('Y-m-d');
        $to_date=$to_dt?$to_dt->format('Y-m-d'):date('Y-m-d');
        $module_type=$post_data['module_type']??''; $company_id=$post_data['company_id']??'';
        $service_master=$post_data['service_master_id']??''; $user_id=$post_data['user_id']??'';
        $department_id=$post_data['department_id']??'';
        $billing_head_ids=array_values(array_filter(explode(',',$post_data['billing_head_ids']??'')));
        $service_head_ids=array_values(array_filter(explode(',',$post_data['service_head_ids']??'')));
        $ward_ids_p=array_values(array_filter(explode(',',$post_data['ward_ids']??'')));
        $sub_ward_ids_p=array_values(array_filter(explode(',',$post_data['sub_ward_ids']??'')));
        [$opd_sql,$opd_b]=$this->build_opd_sql($from_date,$to_date,$company_id,$billing_head_ids,$service_head_ids,$service_master,$user_id,$department_id);
        [$ipd_sql,$ipd_b]=$this->build_ipd_sql($from_date,$to_date,$company_id,$billing_head_ids,$service_head_ids,$service_master,$user_id,$ward_ids_p,$sub_ward_ids_p);
        if($module_type==='OPD'){ $final_sql=$opd_sql." ORDER BY created_at DESC"; $all_b=$opd_b; }
        elseif($module_type==='IPD'){ $final_sql=$ipd_sql." ORDER BY created_at DESC"; $all_b=$ipd_b; }
        else{ $final_sql="SELECT * FROM (({$opd_sql}) UNION ALL ({$ipd_sql})) AS u ORDER BY created_at DESC"; $all_b=array_merge($opd_b,$ipd_b); }
        return response()->stream(function() use($final_sql,$all_b,$post_data){
            if(ob_get_level()) ob_end_clean();
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Patient Wise Service Report</title><style>body{font-family:Arial,sans-serif;font-size:10px;margin:10px;}.org{font-size:15px;font-weight:bold;color:#1a3a5c;text-align:center;}.title{font-size:12px;font-weight:bold;color:#17a2b8;text-align:center;border-top:2px solid #17a2b8;border-bottom:2px solid #17a2b8;padding:3px 0;margin:4px 0;}.meta{font-size:10px;color:#666;text-align:center;margin-bottom:8px;}table.dt{width:100%;border-collapse:collapse;font-size:9px;}table.dt th{background:#1a3a5c;color:#fff;padding:4px 3px;border:1px solid #333;white-space:nowrap;}table.dt td{padding:3px;border:1px solid #ccc;white-space:nowrap;}table.dt tr:nth-child(even) td{background:#f5f8fc;}.tot td{background:#1a3a5c!important;color:#fff;font-weight:bold;border:1px solid #333;}@media print{@page{size:A4 landscape;margin:8mm;}table.dt thead{display:table-header-group;}table.dt tr{page-break-inside:avoid;}}</style></head><body onload="window.print()">';
            echo '<div class="org">UNITED MEDICITY &mdash; United Medical College &amp; Hospital</div>';
            echo '<div class="title">PATIENT WISE SERVICE REPORT</div>';
            echo '<div class="meta">Period: <strong>'.htmlspecialchars($post_data['from_date']).'</strong> to <strong>'.htmlspecialchars($post_data['to_date']).'</strong> &nbsp;|&nbsp; Module: <strong>'.htmlspecialchars($post_data['module_type']??'All').'</strong> &nbsp;|&nbsp; Generated: <strong>'.date('d-m-Y H:i:s').'</strong></div>';
            echo '<table class="dt"><thead><tr><th>Sr</th><th>Date</th><th>UHID</th><th>ID No</th><th>Patient</th><th>Ward/Bed</th><th>Age/Gender</th><th>Doctor</th><th>Service</th><th>Company</th><th>Qty</th><th>Amount</th><th>User</th></tr></thead><tbody>';
            flush();
            $chunk_size=500; $offset=0; $i=1; $ta=0; $tq=0;
            $patients=[]; $doctors=[]; $services=[]; $wards=[]; $companies=[];
            do {
                $chunk=DB::select($final_sql." LIMIT {$chunk_size} OFFSET {$offset}",$all_b);
                if(empty($chunk)) break;
                $new_uhids=array_values(array_diff(array_unique(array_column($chunk,'uhid')),array_keys($patients)));
                $new_dcodes=array_values(array_diff(array_unique(array_filter(array_column($chunk,'doctor_code'))),array_keys($doctors)));
                $new_svcodes=array_values(array_diff(array_unique(array_filter(array_column($chunk,'service_master_id'))),array_keys($services)));
                $new_ipids=array_values(array_diff(array_unique(array_filter(array_column($chunk,'ipid'))),array_keys($wards)));
                $new_coIds=array_values(array_diff(array_unique(array_filter(array_column($chunk,'company_id'))),array_keys($companies)));
                if(!empty($new_uhids)) DB::table('patients as p')->leftJoin('genders as g','g.id','=','p.gender_id')->select('p.patient_code','p.first_name','p.middle_name','p.last_name','p.years','g.name as gender_name')->whereIn('p.patient_code',$new_uhids)->get()->each(function($p) use(&$patients){ $patients[$p->patient_code]=$p; });
                if(!empty($new_dcodes)) DB::table('members')->select('member_code','first_name','middle_name','last_name')->whereIn('member_code',$new_dcodes)->get()->each(function($d) use(&$doctors){ $doctors[$d->member_code]=$d; });
                if(!empty($new_svcodes)){ $ni=array_values(array_filter($new_svcodes,'is_numeric')); $sc=array_values(array_filter($new_svcodes,function($v){return!is_numeric($v);})); if(!empty($sc)) DB::table('service_masters')->select('sm_code','service_name')->whereIn('sm_code',$sc)->get()->each(function($s) use(&$services){ $services[$s->sm_code]=$s->service_name; }); if(!empty($ni)) DB::table('service_masters')->select('id','sm_code','service_name')->whereIn('id',$ni)->get()->each(function($s) use(&$services){ $services[$s->id]=$s->service_name; $services[$s->sm_code]=$s->service_name; }); }
                if(!empty($new_ipids)) DB::table('ipd_consultations as ic')->leftJoin('sub_wards as sw','sw.id','=','ic.sub_ward_id')->select('ic.ip_id','ic.bed_name','sw.name as ward_name')->whereIn('ic.ip_id',$new_ipids)->get()->each(function($w) use(&$wards){ $wards[$w->ip_id]=$w; });
                if(!empty($new_coIds)) DB::table('tpa_masters')->select('id','credit_compay')->whereIn('id',$new_coIds)->get()->each(function($c) use(&$companies){ $companies[$c->id]=$c->credit_compay; });
                foreach($chunk as $row){
                    $row=(array)$row; $amt=(float)($row['amount']??0); $ta+=$amt; $tq+=(int)($row['qunatity']??0);
                    $p=$patients[$row['uhid']]??null;
                    if(!$p&&!empty($row['uhid'])){ $p=DB::table('patients as p')->leftJoin('genders as g','g.id','=','p.gender_id')->select('p.patient_code','p.first_name','p.middle_name','p.last_name','p.years','g.name as gender_name')->where('p.patient_code',$row['uhid'])->first(); if($p) $patients[$p->patient_code]=$p; }
                    $pname=$p?trim("{$p->first_name} {$p->middle_name} {$p->last_name}"):'-';
                    $age=($p->years??'-').' / '.($p->gender_name??'-');
                    $d=$doctors[$row['doctor_code']]??null;
                    if(!$d&&!empty($row['doctor_code'])){ $d=DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$row['doctor_code'])->first(); if($d) $doctors[$d->member_code]=$d; }
                    $doc=$d?'Dr. '.trim("{$d->first_name} {$d->middle_name} {$d->last_name}"):'-';
                    $svc=$services[$row['service_master_id']]??null;
                    if($svc===null&&!empty($row['service_master_id'])){ $s=DB::table('service_masters')->select('id','sm_code','service_name')->where('id',$row['service_master_id'])->orWhere('sm_code',$row['service_master_id'])->first(); $svc=$s->service_name??'-'; if($s){ $services[$s->id]=$s->service_name; $services[$s->sm_code]=$s->service_name; } }
                    $co=$companies[$row['company_id']??'']??'-';
                    if(!empty($row['ipid'])&&isset($wards[$row['ipid']])){ $w=$wards[$row['ipid']]; $wname=$w->ward_name??'IPD'; $bname=$w->bed_name??'-'; }
                    elseif(!empty($row['ipid'])){ $w=DB::table('ipd_consultations as ic')->leftJoin('sub_wards as sw','sw.id','=','ic.sub_ward_id')->select('ic.ip_id','ic.bed_name','sw.name as ward_name')->where('ic.ip_id',$row['ipid'])->first(); if($w){ $wards[$w->ip_id]=$w; $wname=$w->ward_name??'IPD'; $bname=$w->bed_name??'-'; } else{ $wname='IPD'; $bname='-'; } }
                    else{ $wname=$row['module']==='OPD'?'OPD':'IPD'; $bname='-'; }
                    $idno=($row['ipid']?:'').($row['opid']?:'');
                    echo '<tr><td align="center">'.$i++.'</td><td>'.htmlspecialchars(substr($row['created_at'],0,10)).'</td><td>'.htmlspecialchars($row['uhid']??'-').'</td><td>'.htmlspecialchars($idno).'</td><td>'.htmlspecialchars($pname).'</td><td>'.htmlspecialchars($wname.' / '.$bname).'</td><td>'.htmlspecialchars($age).'</td><td>'.htmlspecialchars($doc).'</td><td>'.htmlspecialchars($svc??'-').'</td><td>'.htmlspecialchars($co).'</td><td align="center">'.($row['qunatity']??0).'</td><td align="right">'.number_format($amt,2).'</td><td>'.htmlspecialchars(trim($row['user_display']??'')?:'-').'</td></tr>';
                }
                flush(); unset($chunk); $offset+=$chunk_size;
            } while(true);
            echo '<tr class="tot"><td colspan="10" align="right">Grand Total :</td><td align="center">'.$tq.'</td><td align="right">'.number_format($ta,2).'</td><td></td></tr></tbody></table></body></html>';
            flush();
        },200,['Content-Type'=>'text/html; charset=UTF-8','X-Accel-Buffering'=>'no','Cache-Control'=>'no-cache']);
    }

    public function patient_wise_service_excel(Request $request)
    {
        ini_set('memory_limit','512M'); ini_set('max_execution_time','600');
        $post_data=$request->all();
        if(empty($post_data['from_date'])||empty($post_data['to_date'])) return '<h3 style="color:red;padding:30px;">Please select date range first.</h3>';
        $from_dt=\DateTime::createFromFormat('d-m-Y',$post_data['from_date']);
        $to_dt=\DateTime::createFromFormat('d-m-Y',$post_data['to_date']);
        $from_date=$from_dt?$from_dt->format('Y-m-d'):date('Y-m-d');
        $to_date=$to_dt?$to_dt->format('Y-m-d'):date('Y-m-d');
        $module_type=$post_data['module_type']??''; $company_id=$post_data['company_id']??'';
        $service_master=$post_data['service_master_id']??''; $user_id=$post_data['user_id']??'';
        $department_id=$post_data['department_id']??'';
        $filename='Patient_Wise_Service_'.date('d-m-Y').'.xls';
        $billing_head_ids=array_values(array_filter(explode(',',$post_data['billing_head_ids']??'')));
        $service_head_ids=array_values(array_filter(explode(',',$post_data['service_head_ids']??'')));
        $ward_ids=array_values(array_filter(explode(',',$post_data['ward_ids']??'')));
        $sub_ward_ids=array_values(array_filter(explode(',',$post_data['sub_ward_ids']??'')));
        [$opd_sql,$opd_b]=$this->build_opd_sql($from_date,$to_date,$company_id,$billing_head_ids,$service_head_ids,$service_master,$user_id,$department_id);
        [$ipd_sql,$ipd_b]=$this->build_ipd_sql($from_date,$to_date,$company_id,$billing_head_ids,$service_head_ids,$service_master,$user_id,$ward_ids,$sub_ward_ids);
        if($module_type==='OPD'){ $final_sql=$opd_sql." ORDER BY created_at DESC"; $all_b=$opd_b; }
        elseif($module_type==='IPD'){ $final_sql=$ipd_sql." ORDER BY created_at DESC"; $all_b=$ipd_b; }
        else{ $final_sql="SELECT * FROM (({$opd_sql}) UNION ALL ({$ipd_sql})) AS u ORDER BY created_at DESC"; $all_b=array_merge($opd_b,$ipd_b); }
        return response()->stream(function() use($final_sql,$all_b,$post_data,$module_type){
            if(ob_get_level()) ob_end_clean();
            $out=fopen('php://output','w');
            fwrite($out,'<html><head><meta charset="UTF-8"></head><body>');
            fwrite($out,'<table border="0" cellpadding="4" width="100%"><tr><td colspan="13" align="center" style="font-size:16pt;font-weight:bold;color:#1a3a5c;">UNITED MEDICITY</td></tr><tr><td colspan="13" align="center" style="font-size:10pt;color:#555;">United Medical College &amp; Hospital</td></tr><tr><td colspan="13" align="center" style="font-size:13pt;font-weight:bold;color:#17a2b8;border-top:2px solid #17a2b8;border-bottom:2px solid #17a2b8;">PATIENT WISE SERVICE REPORT</td></tr><tr><td colspan="13" align="center" style="font-size:9pt;color:#666;">Period: <b>'.htmlspecialchars($post_data['from_date']).'</b> to <b>'.htmlspecialchars($post_data['to_date']).'</b> &nbsp;|&nbsp; Module: <b>'.htmlspecialchars($module_type?:'All').'</b> &nbsp;|&nbsp; Generated: <b>'.date('d-m-Y H:i:s').'</b></td></tr><tr><td colspan="13">&nbsp;</td></tr></table>');
            fwrite($out,'<table border="1" cellpadding="3" cellspacing="0" style="border-collapse:collapse;font-size:9pt;width:100%;"><thead><tr style="background:#1a3a5c;color:#fff;font-weight:bold;"><th>Sr</th><th>Date</th><th>UHID</th><th>ID No</th><th>Patient</th><th>Ward/Bed</th><th>Age/Gender</th><th>Doctor</th><th>Service</th><th>Company</th><th>Qty</th><th>Amount (Rs.)</th><th>User</th></tr></thead><tbody>');
            $chunk_size=500; $offset=0; $i=1; $ta=0; $tq=0; $rn=0;
            $patients=[]; $doctors=[]; $services=[]; $wards=[]; $companies=[];
            do {
                $rows=DB::select($final_sql." LIMIT {$chunk_size} OFFSET {$offset}",$all_b);
                if(empty($rows)) break;
                $new_uhids=array_values(array_diff(array_unique(array_column($rows,'uhid')),array_keys($patients)));
                $new_dcodes=array_values(array_diff(array_unique(array_filter(array_column($rows,'doctor_code'))),array_keys($doctors)));
                $new_svcodes=array_values(array_diff(array_unique(array_filter(array_column($rows,'service_master_id'))),array_keys($services)));
                $new_ipids=array_values(array_diff(array_unique(array_filter(array_column($rows,'ipid'))),array_keys($wards)));
                $new_coIds=array_values(array_diff(array_unique(array_filter(array_column($rows,'company_id'))),array_keys($companies)));
                if(!empty($new_uhids)) DB::table('patients as p')->leftJoin('genders as g','g.id','=','p.gender_id')->select('p.patient_code','p.first_name','p.middle_name','p.last_name','p.years','g.name as gender_name')->whereIn('p.patient_code',$new_uhids)->get()->each(function($p) use(&$patients){ $patients[$p->patient_code]=$p; });
                if(!empty($new_dcodes)) DB::table('members')->select('member_code','first_name','middle_name','last_name')->whereIn('member_code',$new_dcodes)->get()->each(function($d) use(&$doctors){ $doctors[$d->member_code]=$d; });
                if(!empty($new_svcodes)){ $ni=array_values(array_filter($new_svcodes,'is_numeric')); $sc=array_values(array_filter($new_svcodes,function($v){return!is_numeric($v);})); if(!empty($sc)) DB::table('service_masters')->select('sm_code','service_name')->whereIn('sm_code',$sc)->get()->each(function($s) use(&$services){ $services[$s->sm_code]=$s->service_name; }); if(!empty($ni)) DB::table('service_masters')->select('id','sm_code','service_name')->whereIn('id',$ni)->get()->each(function($s) use(&$services){ $services[$s->id]=$s->service_name; $services[$s->sm_code]=$s->service_name; }); }
                if(!empty($new_ipids)) DB::table('ipd_consultations as ic')->leftJoin('sub_wards as sw','sw.id','=','ic.sub_ward_id')->select('ic.ip_id','ic.bed_name','sw.name as ward_name')->whereIn('ic.ip_id',$new_ipids)->get()->each(function($w) use(&$wards){ $wards[$w->ip_id]=$w; });
                if(!empty($new_coIds)) DB::table('tpa_masters')->select('id','credit_compay')->whereIn('id',$new_coIds)->get()->each(function($c) use(&$companies){ $companies[$c->id]=$c->credit_compay; });
                foreach($rows as $row){
                    $row=(array)$row; $rn++; $amt=(float)($row['amount']??0); $ta+=$amt; $tq+=(int)($row['qunatity']??0);
                    $p=$patients[$row['uhid']]??null; $pname=$p?trim("{$p->first_name} {$p->middle_name} {$p->last_name}"):'-'; $age=($p->years??'-').' / '.($p->gender_name??'-');
                    $d=$doctors[$row['doctor_code']]??null; $dname=$d?'Dr. '.trim("{$d->first_name} {$d->middle_name} {$d->last_name}"):'-';
                    $svc=$services[$row['service_master_id']]??'-';
                    $wname=$row['module']==='OPD'?'OPD':'IPD'; $bname='-';
                    if(!empty($row['ipid'])&&isset($wards[$row['ipid']])){ $wname=$wards[$row['ipid']]->ward_name??'IPD'; $bname=$wards[$row['ipid']]->bed_name??'-'; }
                    $id_no=($row['ipid']?:'').($row['opid']?:''); $bg=($rn%2==0)?'#f0f5ff':'#ffffff';
                    fwrite($out,'<tr style="background:'.$bg.';"><td align="center">'.$i++.'</td><td>'.htmlspecialchars(substr($row['created_at'],0,10)).'</td><td>'.htmlspecialchars($row['uhid']??'-').'</td><td>'.htmlspecialchars($id_no).'</td><td>'.htmlspecialchars($pname).'</td><td>'.htmlspecialchars($wname.' / '.$bname).'</td><td>'.htmlspecialchars($age).'</td><td>'.htmlspecialchars($dname).'</td><td>'.htmlspecialchars($svc).'</td><td>'.htmlspecialchars($companies[$row['company_id']??'']??'-').'</td><td align="center">'.($row['qunatity']??0).'</td><td align="right">'.number_format($amt,2).'</td><td>'.htmlspecialchars(trim($row['user_display']??'')?:'-').'</td></tr>');
                    if($rn%500===0){ fflush($out); ob_flush(); flush(); }
                }
                unset($rows); $offset+=$chunk_size;
            } while(true);
            fwrite($out,'<tr style="background:#1a3a5c;color:#fff;font-weight:bold;"><td colspan="10" align="right">Grand Total :</td><td align="center">'.$tq.'</td><td align="right">'.number_format($ta,2).'</td><td></td></tr></tbody></table></body></html>');
            fclose($out);
        },200,['Content-Type'=>'application/vnd.ms-excel','Content-Disposition'=>'attachment; filename="'.$filename.'"','Cache-Control'=>'no-cache, must-revalidate','Pragma'=>'no-cache','Expires'=>'0']);
    }

    private function build_opd_sql(string $from_date,string $to_date,string $company_id,array $billing_head_ids,array $service_head_ids,string $service_master,string $user_id,string $department_id=''): array
    {
        $sql="SELECT osc.id,osc.uhid,osc.opid,'' AS ipid,osc.doctor_code,IFNULL(osc.opd_service_charge,0) AS amount,IFNULL(osc.qunatity,0) AS qunatity,osc.service_master_id,IFNULL(osc.company_id,'') AS company_id,IFNULL(osc.created_by_name,'') AS user_display,osc.created_at,'OPD' AS module FROM opd_service_carts AS osc WHERE osc.created_at>=? AND osc.created_at<DATE_ADD(?,INTERVAL 1 DAY)";
        $b=[$from_date,$to_date];
        if($company_id){ $sql.=" AND osc.company_id=?"; $b[]=$company_id; }
        if(!empty($billing_head_ids)){ $in=implode(',',array_map('intval',$billing_head_ids)); $sql.=" AND osc.billing_head_id IN ($in)"; }
        if(!empty($service_head_ids)){ $in=implode(',',array_map('intval',$service_head_ids)); $sql.=" AND osc.service_head_id IN ($in)"; }
        if($service_master){ $sql.=" AND osc.service_master_id=?"; $b[]=$service_master; }
        if($user_id){ $sql.=" AND osc.created_by_id=?"; $b[]=$user_id; }
        if($department_id){ $sql.=" AND osc.department_id=?"; $b[]=$department_id; }
        return [$sql,$b];
    }

    private function build_ipd_sql(string $from_date,string $to_date,string $company_id,array $billing_head_ids,array $service_head_ids,string $service_master,string $user_id,array $ward_ids=[],array $sub_ward_ids=[]): array
    {
        $sql="SELECT isc.id,isc.uhid,'' AS opid,isc.ipid,isc.doctor_code,IFNULL(isc.ipd_service_charge,0) AS amount,IFNULL(isc.qunatity,0) AS qunatity,isc.service_master_id,IFNULL(isc.company_id,'') AS company_id,IFNULL(isc.user_name,'') AS user_display,isc.created_at,'IPD' AS module FROM ipd_service_carts AS isc WHERE isc.created_at>=? AND isc.created_at<DATE_ADD(?,INTERVAL 1 DAY)";
        $b=[$from_date,$to_date];
        if($company_id){ $sql.=" AND isc.company_id=?"; $b[]=$company_id; }
        if(!empty($billing_head_ids)){ $in=implode(',',array_map('intval',$billing_head_ids)); $sql.=" AND isc.billing_head_id IN ($in)"; }
        if(!empty($service_head_ids)){ $in=implode(',',array_map('intval',$service_head_ids)); $sql.=" AND isc.service_head_id IN ($in)"; }
        if($service_master){ $sql.=" AND isc.service_master_id=?"; $b[]=$service_master; }
        if($user_id){ $sql.=" AND isc.user_id=?"; $b[]=$user_id; }
        if(!empty($ward_ids)){ $in=implode(',',array_map('intval',$ward_ids)); $sql.=" AND isc.ipid IN (SELECT ic2.ip_id FROM ipd_consultations ic2 LEFT JOIN sub_wards sw2 ON sw2.id=ic2.sub_ward_id WHERE sw2.ward_master_id IN ($in))"; }
        if(!empty($sub_ward_ids)){ $in=implode(',',array_map('intval',$sub_ward_ids)); $sql.=" AND isc.ipid IN (SELECT ip_id FROM ipd_consultations WHERE sub_ward_id IN ($in))"; }
        return [$sql,$b];
    }

    private function enrich_rows(array $rows): array
    {
        if(empty($rows)) return [];
        $uhids=array_values(array_unique(array_column($rows,'uhid')));
        $dcodes=array_values(array_unique(array_filter(array_column($rows,'doctor_code'))));
        $svcodes=array_values(array_unique(array_filter(array_column($rows,'service_master_id'))));
        $ipids=array_values(array_unique(array_filter(array_column($rows,'ipid'))));
        $coIds=array_values(array_unique(array_filter(array_column($rows,'company_id'))));
        $patients=[];
        if(!empty($uhids)) foreach(array_chunk($uhids,500) as $chunk) DB::table('patients as p')->leftJoin('genders as g','g.id','=','p.gender_id')->select('p.patient_code','p.first_name','p.middle_name','p.last_name','p.years','g.name as gender_name')->whereIn('p.patient_code',$chunk)->get()->each(function($p) use(&$patients){ $patients[$p->patient_code]=$p; });
        $doctors=[];
        if(!empty($dcodes)) foreach(array_chunk($dcodes,500) as $chunk) DB::table('members')->select('member_code','first_name','middle_name','last_name')->whereIn('member_code',$chunk)->get()->each(function($d) use(&$doctors){ $doctors[$d->member_code]=$d; });
        $services=[]; $numeric_ids=array_values(array_filter($svcodes,'is_numeric')); $sm_codes=array_values(array_filter($svcodes,function($v){return!is_numeric($v);}));
        if(!empty($sm_codes)) foreach(array_chunk($sm_codes,500) as $chunk) DB::table('service_masters')->select('sm_code','service_name')->whereIn('sm_code',$chunk)->get()->each(function($s) use(&$services){ $services[$s->sm_code]=$s->service_name; });
        if(!empty($numeric_ids)) foreach(array_chunk($numeric_ids,500) as $chunk) DB::table('service_masters')->select('id','sm_code','service_name')->whereIn('id',$chunk)->get()->each(function($s) use(&$services){ $services[$s->id]=$s->service_name; $services[$s->sm_code]=$s->service_name; });
        $wards=[];
        if(!empty($ipids)) foreach(array_chunk($ipids,500) as $chunk) DB::table('ipd_consultations as ic')->leftJoin('sub_wards as sw','sw.id','=','ic.sub_ward_id')->select('ic.ip_id','ic.bed_name','sw.name as ward_name')->whereIn('ic.ip_id',$chunk)->get()->each(function($w) use(&$wards){ $wards[$w->ip_id]=$w; });
        $companies=[];
        if(!empty($coIds)) foreach(array_chunk($coIds,500) as $chunk) DB::table('tpa_masters')->select('id','credit_compay')->whereIn('id',$chunk)->get()->each(function($c) use(&$companies){ $companies[$c->id]=$c->credit_compay; });
        foreach($rows as &$row){
            $row=(array)$row;
            $p=$patients[$row['uhid']]??null;
            if(!$p&&!empty($row['uhid'])){ $p=DB::table('patients as p')->leftJoin('genders as g','g.id','=','p.gender_id')->select('p.patient_code','p.first_name','p.middle_name','p.last_name','p.years','g.name as gender_name')->where('p.patient_code',$row['uhid'])->first(); if($p) $patients[$p->patient_code]=$p; }
            $row['patient_name']=$p?trim($p->first_name.' '.$p->middle_name.' '.$p->last_name):'-'; $row['patient_age']=$p->years??'-'; $row['gender_name']=$p->gender_name??'-';
            $d=$doctors[$row['doctor_code']]??null;
            if(!$d&&!empty($row['doctor_code'])){ $d=DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$row['doctor_code'])->first(); if($d) $doctors[$d->member_code]=$d; }
            $row['doctor_name']=$d?trim($d->first_name.' '.$d->middle_name.' '.$d->last_name):'-';
            $row['service_name']=$services[$row['service_master_id']]??null;
            if($row['service_name']===null&&!empty($row['service_master_id'])){ $s=DB::table('service_masters')->select('id','sm_code','service_name')->where('id',$row['service_master_id'])->orWhere('sm_code',$row['service_master_id'])->first(); $row['service_name']=$s->service_name??'-'; if($s){ $services[$s->id]=$s->service_name; $services[$s->sm_code]=$s->service_name; } }
            if($row['service_name']===null) $row['service_name']='-';
            $row['company_name']=$companies[$row['company_id']??'']??'-';
            if($row['company_name']==='-'&&!empty($row['company_id'])){ $c=DB::table('tpa_masters')->select('id','credit_compay')->where('id',$row['company_id'])->first(); if($c){ $companies[$c->id]=$c->credit_compay; $row['company_name']=$c->credit_compay; } }
            if(!empty($row['ipid'])&&isset($wards[$row['ipid']])){ $row['ward_name']=$wards[$row['ipid']]->ward_name??'IPD'; $row['bed_name']=$wards[$row['ipid']]->bed_name??'-'; }
            elseif(!empty($row['ipid'])){ $w=DB::table('ipd_consultations as ic')->leftJoin('sub_wards as sw','sw.id','=','ic.sub_ward_id')->select('ic.ip_id','ic.bed_name','sw.name as ward_name')->where('ic.ip_id',$row['ipid'])->first(); if($w){ $wards[$w->ip_id]=$w; $row['ward_name']=$w->ward_name??'IPD'; $row['bed_name']=$w->bed_name??'-'; } else{ $row['ward_name']='IPD'; $row['bed_name']='-'; } }
            else{ $row['ward_name']=$row['module']==='OPD'?'OPD':'IPD'; $row['bed_name']='-'; }
        }
        unset($row);
        return $rows;
    }

    public function get_service_heads(Request $request)
    {
        $sm_code=$request->sm_code??'';
        if(!$sm_code) return response()->json([]);
        $cart=DB::table('opd_service_carts')->select('billing_head_id','service_head_id')->where('service_master_id',$sm_code)->whereNotNull('billing_head_id')->whereNotNull('service_head_id')->latest('id')->first();
        if(!$cart) $cart=DB::table('ipd_service_carts')->select('billing_head_id','service_head_id')->where('service_master_id',$sm_code)->whereNotNull('billing_head_id')->whereNotNull('service_head_id')->latest('id')->first();
        return response()->json(['billing_head_id'=>$cart->billing_head_id??null,'service_head_id'=>$cart->service_head_id??null]);
    }

    public function patient_wise_service_mis(Request $request): array
    {
        ini_set('memory_limit','512M');
        ini_set('max_execution_time','180');

        $from_dt   = \DateTime::createFromFormat('d-m-Y', $request->from_date ?? '');
        $to_dt     = \DateTime::createFromFormat('d-m-Y', $request->to_date   ?? '');
        $from_date = $from_dt ? $from_dt->format('Y-m-d') : date('Y-m-d');
        $to_date   = $to_dt   ? $to_dt->format('Y-m-d')   : date('Y-m-d');

        $module=$request->module_type??''; $company_id=$request->company_id??'';
        $svc_master=$request->service_master_id??''; $user_id=$request->user_id??'';
        $dept_id=$request->department_id??'';
        $bh_ids=array_values(array_filter(explode(',',$request->billing_head_ids??'')));
        $sh_ids=array_values(array_filter(explode(',',$request->service_head_ids??'')));
        $w_ids=array_values(array_filter(explode(',',$request->ward_ids??'')));
        $sw_ids=array_values(array_filter(explode(',',$request->sub_ward_ids??'')));

        $use_opd=($module!=='IPD');
        $use_ipd=($module!=='OPD');

        $ow="o.created_at>=? AND o.created_at<DATE_ADD(?,INTERVAL 1 DAY)"; $ob=[$from_date,$to_date];
        if($company_id){$ow.=" AND o.company_id=?";$ob[]=$company_id;}
        if(!empty($bh_ids)){$ow.=" AND o.billing_head_id IN (".implode(',',array_map('intval',$bh_ids)).")";}
        if(!empty($sh_ids)){$ow.=" AND o.service_head_id IN (".implode(',',array_map('intval',$sh_ids)).")";}
        if($svc_master){$ow.=" AND o.service_master_id=?";$ob[]=$svc_master;}
        if($user_id){$ow.=" AND o.created_by_id=?";$ob[]=$user_id;}
        if($dept_id){$ow.=" AND o.department_id=?";$ob[]=$dept_id;}

        $iw="i.created_at>=? AND i.created_at<DATE_ADD(?,INTERVAL 1 DAY)"; $ib=[$from_date,$to_date];
        if($company_id){$iw.=" AND i.company_id=?";$ib[]=$company_id;}
        if(!empty($bh_ids)){$iw.=" AND i.billing_head_id IN (".implode(',',array_map('intval',$bh_ids)).")";}
        if(!empty($sh_ids)){$iw.=" AND i.service_head_id IN (".implode(',',array_map('intval',$sh_ids)).")";}
        if($svc_master){$iw.=" AND i.service_master_id=?";$ib[]=$svc_master;}
        if($user_id){$iw.=" AND i.user_id=?";$ib[]=$user_id;}
        if(!empty($w_ids)){$in=implode(',',array_map('intval',$w_ids));$iw.=" AND i.ipid IN (SELECT ic2.ip_id FROM ipd_consultations ic2 LEFT JOIN sub_wards sw2 ON sw2.id=ic2.sub_ward_id WHERE sw2.ward_master_id IN ($in))";}
        if(!empty($sw_ids)){$in=implode(',',array_map('intval',$sw_ids));$iw.=" AND i.ipid IN (SELECT ip_id FROM ipd_consultations WHERE sub_ward_id IN ($in))";}

        $q=function(string $sql,array $b):array{ try{return DB::select($sql,$b);}catch(\Exception $e){return [];} };

        $go=$use_opd?(array)($q("SELECT COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o WHERE {$ow}",$ob)[0]??[]):[];
        $gi=$use_ipd?(array)($q("SELECT COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i WHERE {$iw}",$ib)[0]??[]):[];
        $go+=['records'=>0,'patients'=>0,'qty'=>0,'revenue'=>0];
        $gi+=['records'=>0,'patients'=>0,'qty'=>0,'revenue'=>0];

        $module_data=[];
        if($use_opd)$module_data[]=['name'=>'OPD','records'=>(int)$go['records'],'patients'=>(int)$go['patients'],'qty'=>(int)$go['qty'],'revenue'=>(float)$go['revenue']];
        if($use_ipd)$module_data[]=['name'=>'IPD','records'=>(int)$gi['records'],'patients'=>(int)$gi['patients'],'qty'=>(int)$gi['qty'],'revenue'=>(float)$gi['revenue']];

        $m=fn($arr)=>array_map(fn($r)=>(array)$r,$arr);

        $ro=$use_opd?$q("SELECT o.doctor_code AS group_id,TRIM(CONCAT(IFNULL(m.first_name,''),' ',IFNULL(m.middle_name,''),' ',IFNULL(m.last_name,''))) AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o LEFT JOIN members m ON m.member_code=o.doctor_code WHERE {$ow} GROUP BY o.doctor_code,m.first_name,m.middle_name,m.last_name",$ob):[];
        $ri=$use_ipd?$q("SELECT i.doctor_code AS group_id,TRIM(CONCAT(IFNULL(m.first_name,''),' ',IFNULL(m.middle_name,''),' ',IFNULL(m.last_name,''))) AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i LEFT JOIN members m ON m.member_code=i.doctor_code WHERE {$iw} GROUP BY i.doctor_code,m.first_name,m.middle_name,m.last_name",$ib):[];
        $doctor_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $ro=$use_opd?$q("SELECT 'OPD' AS group_id,'OPD' AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o WHERE {$ow}",$ob):[];
        $ri=$use_ipd?$q("SELECT IFNULL(CAST(sw.ward_master_id AS CHAR),'0') AS group_id,IFNULL(wm.name,'Unknown Ward') AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i LEFT JOIN ipd_consultations ic ON ic.ip_id=i.ipid LEFT JOIN sub_wards sw ON sw.id=ic.sub_ward_id LEFT JOIN ward_masters wm ON wm.id=sw.ward_master_id WHERE {$iw} GROUP BY sw.ward_master_id,wm.name",$ib):[];
        $ward_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $ro=$use_opd?$q("SELECT 'OPD' AS group_id,'OPD' AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o WHERE {$ow}",$ob):[];
        $ri=$use_ipd?$q("SELECT IFNULL(CAST(ic.sub_ward_id AS CHAR),'0') AS group_id,IFNULL(sw.name,'Unknown Sub Ward') AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i LEFT JOIN ipd_consultations ic ON ic.ip_id=i.ipid LEFT JOIN sub_wards sw ON sw.id=ic.sub_ward_id WHERE {$iw} GROUP BY ic.sub_ward_id,sw.name",$ib):[];
        $sub_ward_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $ro=$use_opd?$q("SELECT IFNULL(CAST(o.company_id AS CHAR),'self') AS group_id,IFNULL(t.credit_compay,'Self Pay') AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o LEFT JOIN tpa_masters t ON t.id=o.company_id WHERE {$ow} GROUP BY o.company_id,t.credit_compay",$ob):[];
        $ri=$use_ipd?$q("SELECT IFNULL(CAST(i.company_id AS CHAR),'self') AS group_id,IFNULL(t.credit_compay,'Self Pay') AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i LEFT JOIN tpa_masters t ON t.id=i.company_id WHERE {$iw} GROUP BY i.company_id,t.credit_compay",$ib):[];
        $company_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $ro=$use_opd?$q("SELECT IFNULL(CAST(o.service_head_id AS CHAR),'0') AS group_id,IFNULL(sh.name,'Unknown') AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o LEFT JOIN service_heads sh ON sh.id=o.service_head_id WHERE {$ow} GROUP BY o.service_head_id,sh.name",$ob):[];
        $ri=$use_ipd?$q("SELECT IFNULL(CAST(i.service_head_id AS CHAR),'0') AS group_id,IFNULL(sh.name,'Unknown') AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i LEFT JOIN service_heads sh ON sh.id=i.service_head_id WHERE {$iw} GROUP BY i.service_head_id,sh.name",$ib):[];
        $service_head_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $ro=$use_opd?$q("SELECT IFNULL(CAST(o.billing_head_id AS CHAR),'0') AS group_id,IFNULL(bh.name,'Unknown') AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o LEFT JOIN billing_head_masters bh ON bh.id=o.billing_head_id WHERE {$ow} GROUP BY o.billing_head_id,bh.name",$ob):[];
        $ri=$use_ipd?$q("SELECT IFNULL(CAST(i.billing_head_id AS CHAR),'0') AS group_id,IFNULL(bh.name,'Unknown') AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i LEFT JOIN billing_head_masters bh ON bh.id=i.billing_head_id WHERE {$iw} GROUP BY i.billing_head_id,bh.name",$ib):[];
        $billing_head_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $ro=$use_opd?$q("SELECT IFNULL(o.created_by_name,'Unknown') AS group_id,IFNULL(o.created_by_name,'Unknown') AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o WHERE {$ow} GROUP BY o.created_by_name",$ob):[];
        $ri=$use_ipd?$q("SELECT IFNULL(i.user_name,'Unknown') AS group_id,IFNULL(i.user_name,'Unknown') AS name,COUNT(*) AS records,COUNT(DISTINCT i.uhid) AS patients,SUM(IFNULL(i.qunatity,0)) AS qty,SUM(IFNULL(i.ipd_service_charge,0)) AS revenue FROM ipd_service_carts i WHERE {$iw} GROUP BY i.user_name",$ib):[];
        $user_data=$this->mis_merge(array_merge($m($ro),$m($ri)));

        $rows_opd=[];
        if($use_opd){try{$rows_opd=$q("SELECT IFNULL(CAST(o.department_id AS CHAR),'0') AS group_id,IFNULL(d.name,CONCAT('Dept-',IFNULL(CAST(o.department_id AS CHAR),'?'))) AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o LEFT JOIN departments d ON d.id=o.department_id WHERE {$ow} GROUP BY o.department_id,d.name",$ob);}catch(\Exception $e){$rows_opd=$q("SELECT '0' AS group_id,'OPD' AS name,COUNT(*) AS records,COUNT(DISTINCT o.uhid) AS patients,SUM(IFNULL(o.qunatity,0)) AS qty,SUM(IFNULL(o.opd_service_charge,0)) AS revenue FROM opd_service_carts o WHERE {$ow}",$ob);}}
        $rows_ipd_dept=array_map(function($w){return['group_id'=>'ipd_'.$w['id'],'name'=>$w['name'].' (IPD)','records'=>$w['records'],'patients'=>$w['patients'],'qty'=>$w['qty'],'revenue'=>$w['revenue']];},$ward_data);
        $department_data=$this->mis_merge(array_merge($m($rows_opd),$rows_ipd_dept));

        return [
            'grand_total_amount'=>(float)$go['revenue']+(float)$gi['revenue'],
            'grand_total_qty'=>(int)$go['qty']+(int)$gi['qty'],
            'grand_patients'=>(int)$go['patients']+(int)$gi['patients'],
            'grand_records'=>(int)$go['records']+(int)$gi['records'],
            'module'=>$module_data,'doctor'=>$doctor_data,'ward'=>$ward_data,
            'sub_ward'=>$sub_ward_data,'company'=>$company_data,
            'service_head'=>$service_head_data,'billing_head'=>$billing_head_data,
            'user'=>$user_data,'department'=>$department_data,
        ];
    }

    private function mis_merge(array $rows,string $key='group_id'): array
    {
        $merged=[];
        foreach($rows as $r){
            $r=(array)$r; $gid=(string)($r[$key]??'unknown');
            $name=trim((string)($r['name']??$gid))?:$gid;
            if(!isset($merged[$gid]))$merged[$gid]=['id'=>$gid,'name'=>$name,'revenue'=>0,'qty'=>0,'records'=>0,'patients'=>0];
            $merged[$gid]['revenue']+=(float)($r['revenue']??0);
            $merged[$gid]['qty']+=(int)($r['qty']??0);
            $merged[$gid]['records']+=(int)($r['records']??0);
            $merged[$gid]['patients']+=(int)($r['patients']??0);
            if($merged[$gid]['name']==='Unknown'||$merged[$gid]['name']===$gid){if($name!=='Unknown'&&$name!==$gid)$merged[$gid]['name']=$name;}
        }
        $flat=array_values($merged);
        usort($flat,fn($a,$b)=>$b['revenue']<=>$a['revenue']);
        return $flat;
    }

    public function patient_wise_service_mis_excel(Request $request)
    {
        ini_set('memory_limit','512M'); ini_set('max_execution_time','180');
        $mis=$this->patient_wise_service_mis($request);
        $from=$request->from_date??''; $to=$request->to_date??'';
        $module=$request->module_type?:'All';
        $filename='MIS_Summary_'.date('d-m-Y').'.xls';
        return response()->stream(function() use($mis,$from,$to,$module){
            $out=fopen('php://output','w');
            fwrite($out,'<html><head><meta charset="UTF-8"></head><body>');
            fwrite($out,'<table border="0" cellpadding="4" width="100%"><tr><td colspan="7" align="center" style="font-size:16pt;font-weight:bold;color:#1a3a5c;">UNIREMEDY SERVICES — MIS SUMMARY REPORT</td></tr><tr><td colspan="7" align="center" style="font-size:10pt;color:#555;">United Medical College &amp; Hospital</td></tr><tr><td colspan="7" align="center" style="font-size:10pt;color:#666;">Period: <b>'.htmlspecialchars($from).'</b> to <b>'.htmlspecialchars($to).'</b> &nbsp;|&nbsp; Module: <b>'.htmlspecialchars($module).'</b> &nbsp;|&nbsp; Generated: <b>'.date('d-m-Y H:i:s').'</b></td></tr><tr><td colspan="7">&nbsp;</td></tr></table>');
            fwrite($out,'<table border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse;margin-bottom:16px;"><tr style="background:#1a3a5c;color:#fff;font-weight:bold;"><th>Total Revenue (Rs.)</th><th>Total Records</th><th>Unique Patients</th><th>Total Qty</th></tr><tr><td>'.number_format($mis['grand_total_amount'],2).'</td><td>'.number_format($mis['grand_records']).'</td><td>'.number_format($mis['grand_patients']).'</td><td>'.number_format($mis['grand_total_qty']).'</td></tr></table>');
            $sections=['module'=>'Module Wise','doctor'=>'Doctor Wise','department'=>'Department Wise','ward'=>'Ward Wise','sub_ward'=>'Sub Ward Wise','company'=>'Company / TPA Wise','service_head'=>'Service Head Wise','billing_head'=>'Billing Head Wise','user'=>'User Wise'];
            foreach($sections as $key=>$title){
                if(empty($mis[$key]))continue;
                $rows=$mis[$key];
                fwrite($out,'<table border="0" cellpadding="4"><tr><td style="font-size:13pt;font-weight:bold;color:#1a3a5c;padding-top:14px;">'.$title.'</td></tr></table>');
                fwrite($out,'<table border="1" cellpadding="3" cellspacing="0" style="border-collapse:collapse;font-size:9pt;margin-bottom:12px;"><thead><tr style="background:#1a3a5c;color:#fff;font-weight:bold;"><th>#</th><th>Name</th><th>Records</th><th>Patients</th><th>Qty</th><th>Revenue (Rs.)</th></tr></thead><tbody>');
                $total_rev=0;
                foreach($rows as $idx=>$row){
                    $bg=($idx%2===0)?'#ffffff':'#f5f8fc';
                    fwrite($out,'<tr style="background:'.$bg.';"><td align="center">'.($idx+1).'</td><td>'.htmlspecialchars($row['name']).'</td><td align="center">'.number_format($row['records']).'</td><td align="center">'.number_format($row['patients']).'</td><td align="center">'.number_format($row['qty']).'</td><td align="right">'.number_format($row['revenue'],2).'</td></tr>');
                    $total_rev+=$row['revenue'];
                }
                fwrite($out,'<tr style="background:#1a3a5c;color:#fff;font-weight:bold;"><td colspan="5" align="right">Total</td><td align="right">'.number_format($total_rev,2).'</td></tr></tbody></table>');
            }
            fwrite($out,'</body></html>');
            fclose($out);
        },200,['Content-Type'=>'application/vnd.ms-excel','Content-Disposition'=>'attachment; filename="'.$filename.'"','Cache-Control'=>'no-cache','Pragma'=>'no-cache']);
    }
}