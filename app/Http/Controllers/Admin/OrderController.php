<?php

namespace App\Http\Controllers\Admin;

use App\Consts;
use App\Exports\OrderExport;
use App\Http\Services\ContentService;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->routeDefault  = 'orders';
        $this->viewPart = 'admin.pages.orders';
        $this->responseData['module_name'] = __('Order Management');
        $this->responseData['array_payment_method'] = array(0=>'COD',1=>'Ví',2=>'Chuyển khoản',3=>'VNPAY',4=>'Viettel money');
		$this->responseData['array_payment_staus'] = array(0=>'Chưa thanh toán',1=>'Đã thanh toán');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
		if(ContentService::checkRole($this->routeDefault,'index') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
		
		$params = $request->all();
		
		$rows = ContentService::getOrders($params)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);

		$this->responseData['rows'] = $rows;
		$this->responseData['params'] = $params;

		return $this->responseView($this->viewPart . '.index');
    }

    public function edit(Order $order)
    {
		$this->responseData['module_name'] = __('Order Product Management');
        $this->responseData['detail'] = $order;

        $rows = ContentService::getOrderDetail(['order_id'=> $order->id])->get();

        $this->responseData['rows'] = $rows;
        return $this->responseView($this->viewPart . '.edit');
    }
	
	public function show(Order $order)
    {
		if(ContentService::checkRole($this->routeDefault,'index') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
		$this->responseData['module_name'] = __('Order Management');
		$rows = ContentService::getOrderDetail(['order_id'=> $order->id])->get();
        $this->responseData['rows'] = $rows;
		$this->responseData['detail'] = $order;
		return $this->responseView($this->viewPart . '.show');
	}
	
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|max:255'
        ]);

        $params = $request->only([
            'status', 'admin_note','payment_status'
        ]);

        $params['admin_updated_id'] = Auth::guard('admin')->user()->id;

        $order->fill($params);
        $order->save();

        return redirect()->back()->with('successMessage', __('Successfully updated!'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->back()->with('successMessage', __('Delete record successfully!'));
    }

    public function updateStatus(Request $request) {
        if(ContentService::checkRole($this->routeDefault,'update') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }

        $status = $request->status;
        $id = $request->id;

        $orderDetail = OrderDetail::find($id);

        if($orderDetail) {
            $orderDetail->status = $status;
            $orderDetail->save();
        }

        return $id;
    }

    public function export() {
        $previousUrl = url()->previous();
        $parsedUrl = parse_url($previousUrl);

        $queryParams = [];
        if (isset($parsedUrl['query'])) {
            parse_str($parsedUrl['query'], $queryParams);
        }

        $params['status'] = $queryParams['status'] ?? null;
        $params['keyword']  = $queryParams['keyword'] ?? null;
        $params['from_date']  = $queryParams['from_date'] ?? null;
        $params['to_date']  = $queryParams['to_date'] ?? null;

        $orders = ContentService::getOrders($params)->get();

        return Excel::download(new OrderExport($orders), 'order.xlsx');
    }
}
