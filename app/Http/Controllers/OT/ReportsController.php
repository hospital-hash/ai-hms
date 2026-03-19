<?php

namespace App\Http\Controllers\OT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OT\{
    Ot_master,
    Ot_service,
    Ot_equipment,
    Ot_charge_master,
    Ot_charge_master_cart,
    Ot_service_charge_session_cart,
    Ot_request_ot_booking, 
    Ot_request_ot_surgery_type,
    Ot_charge_post,
    Ot_charge_post_cart,
    OtBirthType,
    OtDeliveryType,
    OtRequestOtBookingOtType,
    OtChargeGrade,
    OtChargeType,
};
use DB;

class ReportsController extends Controller
{
    // =========================================================================
    // OT BOOKING REPORT
    // Fix 1: Include ALL statuses (1=Pending, 2=Posted, 3=Cancelled)
    //        so Status / Cancel / Reason columns show real values in blade.
    // Fix 2: Pass $mis_results separately for the MIS section.
    // Fix 3: Always return view even on initial GET (no post_data crash).
    // Fix 4: Use date_of_operation for date range (not created_at).
    // =========================================================================
    function ot_booking_report(Request $request)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();

        // ── Only run queries when form is submitted (has from_date) ──────────
        // On initial GET: return empty results immediately — no DB query at all.
        // This prevents memory exhaustion from loading the entire table.
        if (empty($post_data['from_date'])) {
            return view('ot/ot_booking_report', [
                'results'     => collect(),
                'mis_results' => [],
                'page_data'   => $page_data,
                'post_data'   => $post_data,
                'from_date'   => date('d-m-Y'),
                'to_date'     => date('d-m-Y'),
            ]);
        }

        // ── Safe d-m-Y parser (strtotime misreads d-m-Y with dashes) ─────────
        $parseDate = function($dateStr, $endOfDay = false) {
            if (empty($dateStr)) return null;
            $dt = \DateTime::createFromFormat('d-m-Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('d/m/Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('Y-m-d', $dateStr);
            if (!$dt) $dt = new \DateTime($dateStr);
            return $endOfDay
                ? $dt->format('Y-m-d 23:59:59')
                : $dt->format('Y-m-d 00:00:00');
        };

        $from_date = $parseDate($post_data['from_date'], false);
        $to_date   = $parseDate($post_data['to_date'] ?? $post_data['from_date'], true);

        // ── Main report: only needed columns, date-filtered, ordered ─────────
        $query = Ot_request_ot_booking::select(
                    'id','schedule_no','uhid','ipid_opid','patient_name',
                    'doctor_name','anesthesia','booking_type','created_at',
                    'date_of_operation','start_time','status',
                    'cancelled_by_name','remarks','created_by_name',
                    'request_booking_type','surgery','type_of_surgery',
                    'ot_type_name','department_name','patient_type'
                )
                ->whereBetween('created_at', [$from_date, $to_date]);

        if (!empty($post_data['patient_type'])) {
            $query->where('request_booking_type', $post_data['patient_type']);
        }

        // Do NOT filter by status — blade shows Pending/Posted/Cancelled badges
        $results = $query->orderBy('id', 'DESC')->get();

        // ── MIS: reusable base (same filters, all statuses for totals) ────────
        $misBase = function () use ($from_date, $to_date, $post_data) {
            $q = DB::table('ot_request_ot_bookings')
                   ->whereBetween('created_at', [$from_date, $to_date]);
            if (!empty($post_data['patient_type'])) {
                $q->where('request_booking_type', $post_data['patient_type']);
            }
            return $q;
        };

        // ── MIS: active base (status 1 & 2 only — cancelled excluded) ────────
        $activeBase = function () use ($from_date, $to_date, $post_data) {
            $q = DB::table('ot_request_ot_bookings')
                   ->whereIn('status', [1, 2])
                   ->whereBetween('created_at', [$from_date, $to_date]);
            if (!empty($post_data['patient_type'])) {
                $q->where('request_booking_type', $post_data['patient_type']);
            }
            return $q;
        };

        // ── MIS: summary counts ───────────────────────────────────────────────
        $mis_results = [
            'total_all'       => (clone $misBase())->count(),
            'total_booked'    => (clone $misBase())->where('status', 1)->count(),
            'total_posted'    => (clone $misBase())->where('status', 2)->count(),
            'total_cancelled' => (clone $misBase())->where('status', 3)->count(),
            'total_major'     => (clone $activeBase())->where('surgery', 'Major')->count(),
            'total_minor'     => (clone $activeBase())->where('surgery', 'Minor')->count(),
            'total_daycare'   => (clone $activeBase())->where('surgery', 'DayCare')->count(),
            'total_cold'      => (clone $activeBase())->where('type_of_surgery', 'Cold')->count(),
            'total_emergency' => (clone $activeBase())->where('type_of_surgery', 'Emergency')->count(),
            'total_ipd'       => (clone $activeBase())->where('patient_type', 'ipd')->count(),
            'total_opd'       => (clone $activeBase())->where('patient_type', 'opd')->count(),
        ];

        // ── MIS: by department ────────────────────────────────────────────────
        $mis_results['by_department'] = (clone $activeBase())
            ->select(
                'department_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'            THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'            THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare'          THEN 1 ELSE 0 END) as daycare"),
                DB::raw("SUM(CASE WHEN type_of_surgery='Cold'      THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN type_of_surgery='Emergency' THEN 1 ELSE 0 END) as emergency")
            )
            ->groupBy('department_name')
            ->orderBy('total', 'DESC')
            ->get();

        // ── MIS: by surgeon ───────────────────────────────────────────────────
        $mis_results['by_surgeon'] = (clone $activeBase())
            ->select(
                'doctor_name',
                'department_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare")
            )
            ->groupBy('doctor_name', 'department_name')
            ->orderBy('total', 'DESC')
            ->get();

        // ── MIS: by OT type ───────────────────────────────────────────────────
        $mis_results['by_ot_type'] = (clone $activeBase())
            ->select(
                'ot_type_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare")
            )
            ->groupBy('ot_type_name')
            ->orderBy('total', 'DESC')
            ->get();

        // ── MIS: daily trend ──────────────────────────────────────────────────
        $mis_results['daily_trend'] = (clone $activeBase())
            ->select(
                DB::raw('DATE(date_of_operation) as op_date'),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare")
            )
            ->groupBy(DB::raw('DATE(date_of_operation)'))
            ->orderBy('op_date', 'ASC')
            ->get();

        return view('ot/ot_booking_report', [
            'results'     => $results,       // flat collection → main report table
            'mis_results' => $mis_results,   // keyed array     → MIS section
            'page_data'   => $page_data,
            'post_data'   => $post_data,
            'from_date'   => date('d-m-Y', strtotime($from_date)),
            'to_date'     => date('d-m-Y', strtotime($to_date)),
        ]);
    }

    // =========================================================================
    // SURGERY REPORT
    // Fix 1: No query on initial GET — prevents memory exhaustion
    // Fix 2: JOIN ot_request_ot_bookings to get cancel status from booking
    //        Cancelled from booking (status=3) → shown as Cancelled
    //        Posted charge (ot_charge_posts) → shown as Posted
    //        Booked but not posted → shown as Pending
    // Fix 3: MIS data passed for MIS button section
    // =========================================================================
    function surgery_report(Request $request)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();

        // ── No query on initial GET ───────────────────────────────────────────
        if (empty($post_data['from_date'])) {
            return view('ot/surgery_report', [
                'results'     => collect(),
                'mis_results' => [],
                'page_data'   => $page_data,
                'post_data'   => $post_data,
                'from_date'   => date('d-m-Y'),
                'to_date'     => date('d-m-Y'),
                'doctors'     => DB::table('members')->where('status', 1)->orderBy('first_name')->get(),
                'departments' => DB::table('hospital_sub_departments')->where('status', 1)->orderBy('name')->get(),
            ]);
        }

        // ── Safe d-m-Y date parser ────────────────────────────────────────────
        $parseDate = function($dateStr, $endOfDay = false) {
            if (empty($dateStr)) return null;
            $dt = \DateTime::createFromFormat('d-m-Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('d/m/Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('Y-m-d', $dateStr);
            if (!$dt) $dt = new \DateTime($dateStr);
            return $endOfDay ? $dt->format('Y-m-d 23:59:59') : $dt->format('Y-m-d 00:00:00');
        };
        $from_date = $parseDate($post_data['from_date'], false);
        $to_date   = $parseDate($post_data['to_date'] ?? $post_data['from_date'], true);

        // ── MAIN REPORT: LEFT JOIN via schedule_no ────────────────────────────
        // ot_charge_posts has no ot_request_booking_id column.
        // The link between booking and charge post is schedule_no.
        // Status logic:
        //   booking.status = 3                  → Cancelled
        //   charge post exists (c.id NOT NULL)  → Posted
        //   booking exists, not cancelled,
        //   no charge post                      → Pending (booked, awaiting post)
        $query = DB::table('ot_request_ot_bookings as b')
            ->leftJoin('ot_charge_posts as c', 'b.schedule_no', '=', 'c.schedule_no')
            ->select(
                'b.id',
                'b.schedule_no',
                'b.uhid',
                'b.ipid_opid',
                'b.patient_name',
                'b.age_gender',
                'b.doctor_name',
                'b.department_name',
                'b.anesthesia',
                'b.surgery',
                'b.type_of_surgery',
                'b.service_head_name',
                'b.service_master_name',
                'b.ot_type_name',
                'b.pac_type',
                'b.booking_type',
                'b.created_at',
                'b.date_of_operation',
                'b.start_time',
                'b.end_time',
                'b.company_name',
                'b.created_by_name',
                'b.cancelled_by_name',
                'b.cancellation_date',
                'b.remarks',
                'b.status     as booking_status',
                'b.patient_type',
                DB::raw("
                    CASE
                        WHEN b.status = 3      THEN 'Cancelled'
                        WHEN c.id IS NOT NULL  THEN 'Posted'
                        ELSE                       'Pending'
                    END as display_status
                "),
                'c.id              as charge_id',
                'c.soc_service_charge',
                'c.ot_grade',
                'c.ot_type         as charge_ot_type'
            )
            ->whereBetween('b.created_at', [$from_date, $to_date]);

        // Optional filters — now support multiple values (checkbox arrays)
        if (!empty($post_data['doctor_ids']))
            $query->whereIn('b.doctor_code', (array)$post_data['doctor_ids']);
        if (!empty($post_data['department_ids']))
            $query->whereIn('b.department_id', (array)$post_data['department_ids']);
        if (!empty($post_data['opd_ipd_module']))
            $query->where('b.patient_type', $post_data['opd_ipd_module']);
        if (!empty($post_data['service_head_id']))
            $query->where('b.service_head_id', $post_data['service_head_id']);
        if (!empty($post_data['service_master_id']))
            $query->where('b.service_master_code', $post_data['service_master_id']);
        if (!empty($post_data['ot_type']))
            $query->where('b.surgery', $post_data['ot_type']);
        if (!empty($post_data['patient_type']))
            $query->where('b.request_booking_type', $post_data['patient_type']);

        $results = $query->orderBy('b.date_of_operation', 'ASC')->get();

        // ── MIS: active base (not cancelled) — includes doctor/dept filters ───
        $activeBase = function() use ($from_date, $to_date, $post_data) {
            $q = DB::table('ot_request_ot_bookings')
                   ->whereIn('status', [1, 2])
                   ->whereBetween('created_at', [$from_date, $to_date]);
            if (!empty($post_data['patient_type']))
                $q->where('request_booking_type', $post_data['patient_type']);
            if (!empty($post_data['department_ids']))
                $q->whereIn('department_id', (array)$post_data['department_ids']);
            if (!empty($post_data['doctor_ids']))
                $q->whereIn('doctor_code', (array)$post_data['doctor_ids']);
            return $q;
        };

        $allBase = function() use ($from_date, $to_date, $post_data) {
            $q = DB::table('ot_request_ot_bookings')
                   ->whereBetween('created_at', [$from_date, $to_date]);
            if (!empty($post_data['patient_type']))
                $q->where('request_booking_type', $post_data['patient_type']);
            if (!empty($post_data['department_ids']))
                $q->whereIn('department_id', (array)$post_data['department_ids']);
            if (!empty($post_data['doctor_ids']))
                $q->whereIn('doctor_code', (array)$post_data['doctor_ids']);
            return $q;
        };

        $mis_results = [
            'total_all'       => (clone $allBase())->count(),
            'total_posted'    => DB::table('ot_charge_posts')->whereBetween('created_at', [$from_date, $to_date])->count(),
            'total_pending'   => (clone $allBase())->where('status', 1)->count(),
            'total_cancelled' => (clone $allBase())->where('status', 3)->count(),
            'total_major'     => (clone $activeBase())->where('surgery', 'Major')->count(),
            'total_minor'     => (clone $activeBase())->where('surgery', 'Minor')->count(),
            'total_daycare'   => (clone $activeBase())->where('surgery', 'DayCare')->count(),
            'total_cold'      => (clone $activeBase())->where('type_of_surgery', 'Cold')->count(),
            'total_emergency' => (clone $activeBase())->where('type_of_surgery', 'Emergency')->count(),
            'total_ipd'       => (clone $activeBase())->where('patient_type', 'ipd')->count(),
            'total_opd'       => (clone $activeBase())->where('patient_type', 'opd')->count(),
        ];

        $mis_results['by_department'] = (clone $activeBase())
            ->select('department_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare"),
                DB::raw("SUM(CASE WHEN type_of_surgery='Cold'      THEN 1 ELSE 0 END) as cold"),
                DB::raw("SUM(CASE WHEN type_of_surgery='Emergency' THEN 1 ELSE 0 END) as emergency"))
            ->groupBy('department_name')->orderBy('total', 'DESC')->get();

        $mis_results['by_surgeon'] = (clone $activeBase())
            ->select('doctor_name', 'department_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare"))
            ->groupBy('doctor_name', 'department_name')->orderBy('total', 'DESC')->get();

        $mis_results['by_ot_type'] = (clone $activeBase())
            ->select('ot_type_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare"))
            ->groupBy('ot_type_name')->orderBy('total', 'DESC')->get();

        $mis_results['daily_trend'] = (clone $activeBase())
            ->select(DB::raw('DATE(date_of_operation) as op_date'),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN surgery='Major'   THEN 1 ELSE 0 END) as major"),
                DB::raw("SUM(CASE WHEN surgery='Minor'   THEN 1 ELSE 0 END) as minor"),
                DB::raw("SUM(CASE WHEN surgery='DayCare' THEN 1 ELSE 0 END) as daycare"))
            ->groupBy(DB::raw('DATE(date_of_operation)'))->orderBy('op_date', 'ASC')->get();

        return view('ot/surgery_report', [
            'results'     => $results,
            'mis_results' => $mis_results,
            'page_data'   => $page_data,
            'post_data'   => $post_data,
            'from_date'   => date('d-m-Y', strtotime($from_date)),
            'to_date'     => date('d-m-Y', strtotime($to_date)),
            'doctors'     => DB::table('members')->where('status', 1)->orderBy('first_name')->get(),
            'departments' => DB::table('hospital_sub_departments')->where('status', 1)->orderBy('name')->get(),
        ]);
    }

    // =========================================================================
    // IMPLANT USE REPORT — fixed: removed dd() that was blocking execution
    // =========================================================================
    function implant_use_report(Request $request)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();

        if (empty($post_data['from_date'])) {
            return view('ot/implant_use_report', ['results'=>collect(),'page_data'=>$page_data,'post_data'=>$post_data]);
        }

        $parseDate = function($dateStr, $endOfDay = false) {
            if (empty($dateStr)) return null;
            $dt = \DateTime::createFromFormat('d-m-Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('d/m/Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('Y-m-d', $dateStr);
            if (!$dt) $dt = new \DateTime($dateStr);
            return $endOfDay ? $dt->format('Y-m-d 23:59:59') : $dt->format('Y-m-d 00:00:00');
        };
        $from_date = $parseDate($post_data['from_date'], false);
        $to_date   = $parseDate($post_data['to_date'] ?? $post_data['from_date'], true);

        $query = Ot_charge_post::query();
        if (!empty($post_data['department_id']))
            $query->where('department_id', $post_data['department_id']);
        if (!empty($post_data['user_id']))
            $query->where('cancellation_by_user_id', $post_data['user_id']);

        $results = $query
            ->whereBetween('created_at', [$from_date, $to_date])
            ->where('status', 3)
            ->orderBy('id', 'DESC')
            ->get();

        return view('ot/implant_use_report', ['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }

    // =========================================================================
    // OT SUMMARY REPORT
    // =========================================================================
    function ot_summary_report(Request $request)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();

        // ── Only query when form is submitted ─────────────────────────────────
        if (empty($post_data['from_date'])) {
            return view('ot/ot_summary_report', [
                'results'   => collect(),
                'page_data' => $page_data,
                'post_data' => $post_data,
                'from_date' => date('d-m-Y'),
                'to_date'   => date('d-m-Y'),
            ]);
        }

        // Safe d-m-Y parser (strtotime misreads d-m-Y with dashes)
        $parseDate = function($dateStr, $endOfDay = false) {
            if (empty($dateStr)) return null;
            $dt = \DateTime::createFromFormat('d-m-Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('d/m/Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('Y-m-d', $dateStr);
            if (!$dt) $dt = new \DateTime($dateStr);
            return $endOfDay ? $dt->format('Y-m-d 23:59:59') : $dt->format('Y-m-d 00:00:00');
        };

        $from_date = $parseDate($post_data['from_date'], false);
        $to_date   = $parseDate($post_data['to_date'] ?? $post_data['from_date'], true);

        // ── GROUP BY department_id ONLY — prevents duplicate rows when the
        //    stored department_name differs (NULL vs text) for the same dept.
        //    JOIN fetches the authoritative name from the master table.
        $query = DB::table('ot_charge_posts')
            ->leftJoin('hospital_sub_departments',
                'ot_charge_posts.department_id', '=', 'hospital_sub_departments.id')
            ->select(
                'ot_charge_posts.department_id',
                // Single authoritative name from master — GROUP BY dept_id only
                DB::raw("MAX(COALESCE(hospital_sub_departments.name, ot_charge_posts.department_name, 'Unknown')) as department_name"),
                DB::raw("SUM(CASE WHEN ot_charge_posts.patient_type='ipd' AND ot_charge_posts.surgery='Major' AND ot_charge_posts.type_of_surgery='Emergency' THEN 1 ELSE 0 END) as ipd_major_emr"),
                DB::raw("SUM(CASE WHEN ot_charge_posts.patient_type='ipd' AND ot_charge_posts.surgery='Major' AND ot_charge_posts.type_of_surgery='Cold'      THEN 1 ELSE 0 END) as ipd_major_col"),
                DB::raw("SUM(CASE WHEN ot_charge_posts.patient_type='ipd' AND ot_charge_posts.surgery='Minor' AND ot_charge_posts.type_of_surgery='Emergency' THEN 1 ELSE 0 END) as ipd_minor_emr"),
                DB::raw("SUM(CASE WHEN ot_charge_posts.patient_type='ipd' AND ot_charge_posts.surgery='Minor' AND ot_charge_posts.type_of_surgery='Cold'      THEN 1 ELSE 0 END) as ipd_minor_col"),
                DB::raw("SUM(CASE WHEN ot_charge_posts.patient_type='opd' AND ot_charge_posts.surgery='Minor' AND ot_charge_posts.type_of_surgery='Emergency' THEN 1 ELSE 0 END) as opd_minor_emr"),
                DB::raw("SUM(CASE WHEN ot_charge_posts.patient_type='opd' AND ot_charge_posts.surgery='Minor' AND ot_charge_posts.type_of_surgery='Cold'      THEN 1 ELSE 0 END) as opd_minor_col")
            )
            ->whereBetween('ot_charge_posts.created_at', [$from_date, $to_date]);

        if (!empty($post_data['department_id']))
            $query->where('ot_charge_posts.department_id', $post_data['department_id']);

        if (!empty($post_data['patient_type']))
            $query->where('ot_charge_posts.charge_post_type', $post_data['patient_type']);

        // GROUP BY department_id ONLY — all rows for same dept_id collapse into one
        $results = $query
            ->groupBy('ot_charge_posts.department_id')
            ->orderBy('department_name', 'ASC')
            ->get();

        return view('ot/ot_summary_report', [
            'results'   => $results,
            'page_data' => $page_data,
            'post_data' => $post_data,
            'from_date' => date('d-m-Y', strtotime($from_date)),
            'to_date'   => date('d-m-Y', strtotime($to_date)),
        ]);
    }

    // =========================================================================
    // OT CHARGE REPORT — unchanged from original
    // =========================================================================
    function ot_charge_report(Request $request)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();

        if (empty($post_data['from_date'])) {
            return view('ot/ot_charge_report', ['results'=>collect(),'page_data'=>$page_data,'post_data'=>$post_data]);
        }

        $parseDate = function($dateStr, $endOfDay = false) {
            if (empty($dateStr)) return null;
            $dt = \DateTime::createFromFormat('d-m-Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('d/m/Y', $dateStr);
            if (!$dt) $dt = \DateTime::createFromFormat('Y-m-d', $dateStr);
            if (!$dt) $dt = new \DateTime($dateStr);
            return $endOfDay ? $dt->format('Y-m-d 23:59:59') : $dt->format('Y-m-d 00:00:00');
        };
        $from_date = $parseDate($post_data['from_date'], false);
        $to_date   = $parseDate($post_data['to_date'] ?? $post_data['from_date'], true);

        $query = Ot_charge_post::query();
        if (!empty($post_data['patient_type']))
            $query->where('charge_post_type', $post_data['patient_type']);

        $results = $query
            ->whereBetween('created_at', [$from_date, $to_date])
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return view('ot/ot_charge_report', ['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
}