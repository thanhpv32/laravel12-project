<?php

namespace App\Http\Controllers\Admin;

use App\Consts;
use App\Exports\ProductExport;
use App\Http\Services\ContentService;
use App\Imports\ProductImport;
use App\Models\CmsProduct;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class CmsProductController extends Controller
{
    public function __construct()
    {
        $this->routeDefault  = 'cms_products';
        $this->viewPart = 'admin.pages.cms_products';
        $this->responseData['module_name'] = __('Product Management');
		// Lấy nhóm lọc
        $this->responseData['listSearch'] = ContentService::getSearch(['status'=>'true'])->get();
        $this->responseData['searchDetail'] = ContentService::getSearchDetail(['status'=>'true'])->get();
    }
	
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
		/*
		// Sử dụng chữ ký số
		$data = 'Hello, world!';
		$signatureData = $this->createDigitalSignature($data);
		
		//echo $signatureData['publicKey'];
		
		// Kiểm tra chữ ký
		$isValid = $this->verifyDigitalSignature($signatureData['data'], $signatureData['signature'], $signatureData['publicKey']);

		if ($isValid) {
			//echo 'Chữ ký số hợp lệ!';
		} else {
			//echo 'Chữ ký số không hợp lệ!';
		}
		*/
		if(ContentService::checkRole($this->routeDefault,'index') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
        $params = $request->all();
        //$params['is_type'] = Consts::POST_TYPE['product'];
        // Get list post with filter params
        //$rows = ContentService::getCmsPost($params)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);
		$rows = ContentService::getProducts($params)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);
        $paramTaxonomys['status'] = Consts::TAXONOMY_STATUS['active'];
        $paramTaxonomys['taxonomy'] = Consts::CATEGORY['san-pham'];
        $this->responseData['parents'] = ContentService::getCmsTaxonomy($paramTaxonomys)->get();
		$postStatus = array(1 => 'Đang hoạt động', 0 => 'Không hoạt động');
		$this->responseData['postStatus'] =  $postStatus ;
        $this->responseData['rows'] =  $rows;
        $this->responseData['params'] = $params;

        return $this->responseView($this->viewPart . '.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
		if(ContentService::checkRole($this->routeDefault,'create') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
        $paramTaxonomys['status'] = Consts::TAXONOMY_STATUS['active'];
        $paramTaxonomys['taxonomy'] = 'san-pham';
        $this->responseData['parents'] = ContentService::getCmsTaxonomy($paramTaxonomys)->get();

        return $this->responseView($this->viewPart . '.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		if(ContentService::checkRole($this->routeDefault,'create') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
        $request->validate([
            'title' => 'required|max:255',
            'taxonomy_id' => 'required|max:255',
        ]);

        $params = $request->all();
		//dd($params['hienthi']);
		$hienthi = isset($params['hienthi']) ? implode(';',$params['hienthi']) : '';
		
		if(!isset($params['json_params'])){
			$params['json_params'] = null;
		}
		
		$diemban = isset($params['diemban']) ? implode(';',$params['diemban']) : '';
		
		$params['diemban'] = $diemban;
		
		$json_search = isset($params['json_search']) ? implode(';',$params['json_search']) : '';
		
		$params['json_search'] = ';'.$json_search.';';
		
		$params['hienthi'] = ';'.$hienthi.';';
		
		$taxonomy_id = $params['taxonomy_id'];
		
		// Lấy các danh mục cha của danh mục này
		$array_category = array();
		array_push($array_category,$taxonomy_id);
		
		do {
			$category = ContentService::getCmsTaxonomyParent(array('id'=>$taxonomy_id))->first();
			if($category){
				$taxonomy_id = $category->parent_id;
				array_push($array_category,$taxonomy_id);
			}else{
				$taxonomy_id = 0;
			}
			
		} while ($taxonomy_id > 0);
		
		$params['category'] = ','.implode(',',$array_category).',';
		
        //$params['is_type'] = Consts::POST_TYPE['product'];
        $params['admin_created_id'] = Auth::guard('admin')->user()->id;
        $params['admin_updated_id'] = Auth::guard('admin')->user()->id;

        CmsProduct::create($params);

        return redirect()->route($this->routeDefault . '.index')->with('successMessage', __('Add new successfully!'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CmsProduct  $cmsProduct
     * @return \Illuminate\Http\Response
     */
    public function show(CmsProduct $cmsProduct)
    {
        //dd($cmsProduct);
		if(ContentService::checkRole($this->routeDefault,'delete') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
		$cmsProduct -> delete();
        return redirect()->back()->with('successMessage', __('Delete record successfully!'));
    }

	public function deleteProduct(Request $request)
    {
		if(ContentService::checkRole($this->routeDefault,'delete') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
		
		$params = $request->all();
		$ids = $params['ids'];
		
		CmsProduct::whereIn('id',$ids)->delete();
		return redirect()->back()->with('successMessage', __('Delete record successfully!'));
		//dd($ids);
	}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CmsProduct  $cmsProduct
     * @return \Illuminate\Http\Response
     */
    public function edit(CmsProduct $cmsProduct)
    {
		if(ContentService::checkRole($this->routeDefault,'update') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
        $paramTaxonomys['status'] = Consts::TAXONOMY_STATUS['active'];
        $paramTaxonomys['taxonomy'] = 'san-pham';
        $this->responseData['parents'] = ContentService::getCmsTaxonomy($paramTaxonomys)->get();
        $this->responseData['detail'] = $cmsProduct;

        return $this->responseView($this->viewPart . '.edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CmsProduct  $cmsProduct
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CmsProduct $cmsProduct)
    {
		if(ContentService::checkRole($this->routeDefault,'update') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
        $request->validate([
            'title' => 'required|max:255',
            'taxonomy_id' => 'required|max:255',
        ]);

        $params = $request->all();
		
		$hienthi = isset($params['hienthi']) ? implode(';',$params['hienthi']) : '';
		
		$params['hienthi'] = ';'.$hienthi.';';
		
		$taxonomy_id = $params['taxonomy_id'];
		
		// Lấy các danh mục cha của danh mục này
		$array_category = array();
		array_push($array_category,$taxonomy_id);
		
		do {
			$category = ContentService::getCmsTaxonomyParent(array('id'=>$taxonomy_id))->first();
			if($category){
				$taxonomy_id = $category->parent_id;
				array_push($array_category,$taxonomy_id);
			}else{
				$taxonomy_id = 0;
			}
			
		} while ($taxonomy_id > 0);
		
		$params['category'] = ','.implode(',',$array_category).',';
		
		if(!isset($params['json_params'])){
			$params['json_params'] = null;
		}
		
		$diemban = isset($params['diemban']) ? implode(';',$params['diemban']) : '';
		
		$params['diemban'] = $diemban;
		
		$json_search = isset($params['json_search']) ? implode(';',$params['json_search']) : '';
		
		$params['json_search'] = ';'.$json_search.';';
		
        $params['admin_updated_id'] = Auth::guard('admin')->user()->id;
        
        $cmsProduct->fill($params);
        $cmsProduct->save();

        return redirect()->back()->with('successMessage', __('Successfully updated!'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CmsProduct  $cmsProduct
     * @return \Illuminate\Http\Response
     */
    public function destroy(CmsProduct $cmsProduct)
    {	
		if(ContentService::checkRole($this->routeDefault,'delete') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
		/*
		$cmsProduct->status = 0;
		$cmsProduct->save();
		return redirect()->back()->with('successMessage', __('Đã chuyển trạng thái sản phẩm không hoạt động!'));
		*/
		
		$cmsProduct->delete();
		return redirect()->back()->with('successMessage', __('Delete record successfully!'));
		/**/
		
    }
	/*
	public function show(CmsProduct $cmsProduct)
    {
		dd($cmsProduct);
		if(ContentService::checkRole($this->routeDefault,'delete') == 0){
			$this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
			return $this->responseView($this->viewPart . '.404');
		}
        return redirect()->back()->with('successMessage', __('Delete record successfully!'));
    }*/
	
    public function saveAjax(Request $request)
    {
        
        $id = $request->id;
        $title = $request->title;
        $price = $request->price;
        $iorder = $request->iorder;
        
		$taxonomy = CmsProduct::where('id',$id)->first();

        if($taxonomy){
            
            $taxonomy -> title = $title;
            $taxonomy -> gia = $price;
            $taxonomy -> iorder = $iorder;
            $taxonomy -> admin_updated_id = Auth::guard('admin')->user()->id;
            $taxonomy -> save();

        }
		
		return $id;
		
    }

    public function import(Request $request) 
    {
        $request->validate([
            'file_excel' => 'required|mimes:xls,xlsx'
        ]);

        try {
            $file_excel = $request->file('file_excel');
            Excel::import(new ProductImport, $file_excel);

            session()->flash('successMessage', 'Nhập dữ liệu thành công!');
            return redirect()->back();
        } catch (Exception $e) {
            
            session()->flash('errorMessage', 'Có lỗi xảy ra. Thử lại sau!');
            return redirect()->back();
        }
        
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
        $params['taxonomy_id']  = $queryParams['taxonomy_id'] ?? null;

        $products = ContentService::getProducts($params)->get();
        
        return Excel::download(new ProductExport($products), 'product.xlsx');
    }
}
