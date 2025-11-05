<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{


    function ReportPage()
    {
        return view('pages.dashboard.report-page');
    }

    function SalesReport(Request $request)
    {
        $user_id = $request->header('id');
        $FormDate = date('Y-m-d', strtotime($request->FormDate));
        $ToDate = date('Y-m-d', strtotime($request->ToDate));

        $total = Invoice::where('user_id', $user_id)->whereDate('created_at', '>=', $FormDate)->whereDate('created_at', '<=', $ToDate)->sum('total');
        $vat = Invoice::where('user_id', $user_id)->whereDate('created_at', '>=', $FormDate)->whereDate('created_at', '<=', $ToDate)->sum('vat');
        $payable = Invoice::where('user_id', $user_id)->whereDate('created_at', '>=', $FormDate)->whereDate('created_at', '<=', $ToDate)->sum('payable');
        $discount = Invoice::where('user_id', $user_id)->whereDate('created_at', '>=', $FormDate)->whereDate('created_at', '<=', $ToDate)->sum('discount');
        $list = Invoice::where('user_id', $user_id)->whereDate('created_at', '>=', $FormDate)->whereDate('created_at', '<=', $ToDate)->with('customer')->get();

        $data = ['payable' => $payable, 'discount' => $discount, 'total' => $total, 'vat' => $vat, 'list' => $list, 'FormDate' => $request->FormDate, 'ToDate' => $request->FormDate];
        $pdf = Pdf::loadView('report.SalesReport', $data);
        return $pdf->download('invoice.pdf');
    }

    function OwnerPage()
    {
        return view('pages.dashboard.owner-page');
    }


    function OwnerProfitReport(Request $request)
    {
        $user_id = $request->header('id');
        $FormDate = date('Y-m-d', strtotime($request->FormDate));
        $ToDate = date('Y-m-d', strtotime($request->ToDate));

        $products = Product::whereBetween('created_at', [$FormDate, $ToDate])->where('user_id', $user_id)->get();

        $data = ['products' => $products, 'FormDate' => $request->FormDate, 'ToDate' => $request->FormDate];
        return $pdf = Pdf::loadView('report.OwnerProfitReport', $data);
        return $pdf->download('invoice.pdf');
    }
}
