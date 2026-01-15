<?php

namespace App\Http\Controllers\FrontEnd;

use Exception;
use App\Consts;
use App\Http\Services\ContentService;
use App\Http\Services\PageBuilderService;
use App\Models\Admin;
//use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Province;
use App\Models\District;
use App\Models\Ward;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

class UsersController extends Controller
{
    public function editInfor(Request $request) 
    {

        try {
            if ($request->name != '') {
                $params['name'] = $request->name;
            }
            if ($request->phone != '' && $request->phone != auth()->user()->phone) {
                $user = User::whereRaw('REPLACE(phone, " ", "") = ?', str_replace(' ', '', $request->phone))->first();
                if ($user) {
                    session()->flash('error', 'Số điện thoại đã tồn tại. Vui lòng thay bằng số khác!');
                    return response()->json(['success' => false]);
                }
                $params['phone'] = $request->phone;
            }
            if ($request->email != '') {
                $params['email'] = $request->email;
            }
            if ($request->address != '') {
                $params['address'] = $request->address;
            }
            if ($request->customer_note != '') {
                $params['customer_note'] = $request->customer_note;
            }
    
            $array_params = array();
			
			$array_params['province_id'] = $request->tinhthanh;
			$array_params['province_name'] = $request->txt_tinhthanh;
			$array_params['district_id'] = $request->quanhuyen;
			$array_params['district_name'] = $request->txt_quanhuyen;
			$array_params['ward_id'] = $request->xaphuong;
			$array_params['ward_name'] = $request->txt_xaphuong;

            $params['json_params'] = $array_params;
    
            $id = auth()->user()->id;
            $user = User::find($id);
    
            if ($user) {
                $user->update($params);
            }
    
            session()->flash('success', 'Cập nhật thông tin thành công!');
            return response()->json(['success' => true, 'message' => $request->all()]);
        } catch (\Exception $e) {
            session()->flash('error', 'Có lỗi xảy ra. Vui lòng thử lại sau!');
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $user = User::find(auth()->user()->id);

            if (!Hash::check($request->oldPassword, $user->password)) {
                return response()->json(['success' => false, 'message' => 'Mật khẩu cũ không chính xác!']);
            }

            $user->password = $request->newPassword;
            $user->save();

            session()->flash('success', 'Cập nhật mật khẩu thành công!');
            return response()->json(['success' => true, 'message' => 'Cập nhật mật khẩu thành công!']);
        } catch (\Exception $e) {
            session()->flash('error', 'Có lỗi xảy ra!');
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    public function index(Request $request)
    {
        if( Auth::guard('web')->check() ){
            $listProvince = Province::getProvince();
            $this->responseData['listProvince'] = $listProvince;
            $this->responseData['listDistrict'] = District::getDistrict();
            $this->responseData['listWard'] = Ward::getWard();

            // ds đơn hàng
            $user = auth()->user(); 
            $id = $user->id;
            $status = $request->input('status', 'all');
			
			if($status=='all'){
					
				$orders = Order::with('orderDetails')
					->where('customer_id', $id)
					->orderBy('id', 'DESC')
					->get();

			}else{
				
				$orders = Order::with('orderDetails')
					->where('customer_id', $id)
					->where('status', $status)
					->orderBy('id', 'DESC')
					->get();

			}
			
            $this->responseData['details'] = $orders;    
            $this->responseData['status'] = $status;  

            return $this->responseView('frontend.pages.user.index');
        }else{
            
            return $this->responseView('frontend.pages.home');
        }   
    }

    public function statusOrder(Request $request) 
    {
        $user = auth()->user();
        $id = $user->id;

        $status = $request->status;
		if($status=='all'){
			$orders = Order::with('orderDetails')
            ->where('customer_id', $id)
            ->orderBy('id', 'DESC')
            ->get();

		}else{
			$orders = Order::with('orderDetails')
            ->where('customer_id', $id)
            ->where('status', $status)
            ->orderBy('id', 'DESC')
            ->get();

		}
        
        $this->responseData['details'] = $orders;    
        $this->responseData['status'] = $status;  
        return $this->responseView('frontend.pages.user.partials_order_tracking');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function edit(Admin $admin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        $params = $request->all();
        $targetDir = "member/hinhanh".Auth::guard('web')->user()->id."/";
        //$allowTypes = array('jpg','png','jpeg','gif');
        if(!file_exists($targetDir)){
            if(mkdir($targetDir)){
                //echo "Tạo thư mục thành công.";
            }
        }
        
        if($_FILES['image']['name']){
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
    
            $imageName = time().'.'.$request->image->extension();  
    
            $request->image->move(public_path($targetDir), $imageName);
            
            $path_image = $targetDir.$imageName;
        }else{
            $path_image = $params['avatar'];
        }
        
        /**/
        
        Auth::guard('web')->user()->avatar = '/'.$path_image;
        Auth::guard('web')->user()->sex = $params['sex'];
        Auth::guard('web')->user()->birthday = $params['birthday'];
        Auth::guard('web')->user()->phone = $params['phone'];
        
        Auth::guard('web')->user()->save();

        /*
        Auth::guard('web')->user()->save();
        */
        //print_r($params);die;
        return $this->responseView('frontend.pages.user.index');
        
    }

    public function register(Request $request)
    {
        $params = $request->all();

        $user = User::where('username', $params['phone'])->first();
		
        if ($user) {
            session()->flash('errorMessage', 'Tài khoản đã tồn tại. Vui lòng sử dụng email khác!');
            return redirect()->back();
        }

        $user_register = new User;
        $user_register->name = $params['name'];
		$user_register->username = $params['phone'];
		$user_register->phone = $params['phone'];
        $user_register->email = $params['email'];
        $user_register->password = $params['password'];
        // $user_register -> sex = $params['Sex'];
        // $user_register -> birthday = $params['DateOfBirth'];
        // $user_register -> phone = $params['Phone'];
        $user_register->status = 'active';
        $user_register->save();
        
        Auth::login($user_register);
        return redirect()->route('frontend.home');
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin  $admin
     * @return \Illuminate\Http\Response
     */
    public function destroy(Admin $admin)
    {
        //
    }

    public function sendEmailPassword(Request $request) 
    {
        $username = strtolower(str_replace(' ', '', $request->username));
        
        // $user = User::whereRaw('LOWER(REPLACE(name, " ", "")) = ?', [$username])
            // ->where('email', $request->email)
            // ->first();
		
		$user = User::where('email', $request->email)->first();
            
        if (!$user) {
            session()->flash('errorMessage', 'Email/ Username chưa được đăng ký!');
            return redirect()->back();
        }

        $token = Str::random(64);
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::send('frontend.pages.user.send_email_password', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        session()->flash('successMessage', 'Gửi yêu cầu thành công. Vui lòng kiểm tra email');
        return redirect()->to(route('frontend.login'));
    }

    public function resetPasswordView($token) 
    {
        $this->responseData['token'] = $token;
        return $this->responseView('frontend.pages.user.form_reset_password');
    }

    public function resetPasswordPost(Request $request)
    {
        $request->validate([
            'email' => "required|email|exists:users",
            'password' => "required|min:6|confirmed",
            'password_confirmation' => "required"
        ], [
            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email không hợp lệ.',
            'email.exists' => 'Email không tồn tại trong hệ thống.',
            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.min' => 'Mật khẩu phải có ít nhất :min ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password_confirmation.required' => 'Xác nhận mật khẩu là bắt buộc.'
        ]);

        $updatePassword = DB::table('password_resets')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ]);

        if (!$updatePassword->exists()) {
            session()->flash('error', 'Có lỗi xảy ra. Vui lòng thử lại sau!');
            return redirect()->back();
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_resets')->where('email', $request->email)->delete();

        session()->flash('successMessage', 'Thay đổi mật khẩu thành công');
        return redirect()->to(route('frontend.login'));
    }
}
