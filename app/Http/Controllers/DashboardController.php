<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
      $today = date('Y-m-d');
      $last_month = date('m', strtotime('-1 month'));
      $warehouses = json_decode(http_request('get', '/warehouse', ['get_all' => 'true']));
      $total_sales = json_decode(http_request('get', '/warehouse-invoices', array_merge(['include' => 'detail.warehouse', 'get_all' => 'true'])));
      $sales_today = json_decode(http_request('get', '/warehouse-invoices', array_merge(['include' => 'detail.warehouse', 'created_at' => $today])));
      $sale_last_month = json_decode(http_request('get', '/warehouse-invoices', array_merge(['month' => $last_month])));
      $total_batches = json_decode(http_request('get', '/warehouse-batches', array_merge(['get_all' => 'true'])));
      $status = json_decode(http_request('get', '/warehouse-status', array_merge(['include' => 'personInCharge.mapping_employee_user.employee.contact'])));
      $total_warehouse = count($warehouses->data);
      $total_sale = count($total_sales->data);
      $slide_sale_today = count($sales_today->data);
      $slide_last_month = count($sale_last_month->data);
      $totalRevenue = 0;
      $totalSaleToday = 0;
      $total_cost = 0;
      // All Total Sales
      foreach ($total_sales->data as $key => $value) {
        foreach ($value->detail as $key => $item) {
          $quantity = $item->quantity ?? 0;
          $avg_price = $item->warehouse ? str_replace(',', '', $item->warehouse->averange_price ?? 0) : 0;
          $totalRevenue += $quantity * $avg_price;
        }
      }
      // Today Sales
      foreach ($sales_today->data as $key => $value) {
        foreach ($value->detail as $key => $item) {
          $quantity = $item->quantity ?? 0;
          $avg_price = $item->warehouse ? str_replace(',', '', $item->warehouse->averange_price ?? 0) : 0;
          $totalSaleToday += $quantity * $avg_price;
        }
      }
      // Total Cost
      foreach ($total_batches->data as $batch) {
        $total_cost += $batch->total_price ?? 0;
      }
      // Format the total cost and revenue
      $formattedSaleToday = 'Rp ' . number_format($totalSaleToday, 0, ',', '.');
      $formattedCost = 'Rp ' . number_format($total_cost, 0, ',', '.');
      $formattedRevenue = 'Rp ' . number_format($totalRevenue, 0, ',', '.');
      return view('content.dashboard.index', compact('status', 'total_warehouse', 'formattedRevenue','total_sale','formattedCost', 'formattedSaleToday', 'totalSaleToday', 'slide_sale_today', 'total_batches', 'warehouses'));
    }
}
