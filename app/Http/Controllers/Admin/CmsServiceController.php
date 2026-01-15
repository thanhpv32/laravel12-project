<?php

namespace App\Http\Controllers\Admin;

use App\Consts;
use App\Http\Services\ContentService;
use App\Models\CmsService;
use App\Models\CmsResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CmsServiceController extends Controller
{
    public function __construct()
    {
        $this->routeDefault  = 'cms_services';
        $this->viewPart = 'admin.pages.cms_services';
        $this->responseData['module_name'] = __('Services Management');

        $this->responseData['listTourType'] = Consts::TOUR_TYPE;

        $this->responseData['listAddress'] = CmsResource::where('status','active')->get();

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(ContentService::checkRole($this->routeDefault,'index') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }
        $params = $request->all();
        // Get list post with filter params
        $rows = ContentService::getCmsService($params)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);
        $paramTaxonomys['status'] = Consts::TAXONOMY_STATUS['active'];
        $paramTaxonomys['taxonomy'] = Consts::CATEGORY['dich-vu'];
        $this->responseData['parents'] = ContentService::getCmsTaxonomy($paramTaxonomys)->get();

        $this->responseData['rows'] =  $rows;
        $this->responseData['params'] = $params;
        $this->responseData['booleans'] = Consts::TITLE_BOOLEAN;
        $this->responseData['postStatus'] = Consts::STATUS;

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
        $paramTaxonomys['taxonomy'] = Consts::CATEGORY['dich-vu'];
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

        $hienthi = isset($params['hienthi']) ? implode(';',$params['hienthi']) : '';
        $params['hienthi'] = ';'.$hienthi.';';
        
        $diadiem = isset($params['list_address']) ? implode(',',$params['list_address']) : '';
        $params['address'] = $diadiem;

        $kieu_tour = isset($params['list_tag']) ? implode(',',$params['list_tag']) : '';
        $params['cms_tag'] = $kieu_tour;
        unset($params['list_address'],$params['list_tag']);
        
        
        $params['is_type'] = Consts::POST_TYPE['service'];
        $params['admin_created_id'] = Auth::guard('admin')->user()->id;
        $params['admin_updated_id'] = Auth::guard('admin')->user()->id;

        CmsService::create($params);

        return redirect()->route($this->routeDefault . '.index')->with('successMessage', __('Add new successfully!'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CmsService  $cmsService
     * @return \Illuminate\Http\Response
     */
    public function show(CmsService $cmsService)
    {
        // Do not use this function
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CmsService  $cmsService
     * @return \Illuminate\Http\Response
     */
    public function edit(CmsService $cmsService)
    {
        if(ContentService::checkRole($this->routeDefault,'update') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }
        $paramTaxonomys['status'] = Consts::TAXONOMY_STATUS['active'];
        $paramTaxonomys['taxonomy'] = Consts::CATEGORY['dich-vu'];
        $this->responseData['parents'] = ContentService::getCmsTaxonomy($paramTaxonomys)->get();
        $this->responseData['detail'] = $cmsService;

        return $this->responseView($this->viewPart . '.edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CmsService  $cmsService
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CmsService $cmsService)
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
        // dd($params);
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
        
        $params['admin_updated_id'] = Auth::guard('admin')->user()->id;

        $hienthi = isset($params['hienthi']) ? implode(';',$params['hienthi']) : '';
        $params['hienthi'] = ';'.$hienthi.';';

        // $diadiem = isset($params['list_address']) ? implode(',',$params['list_address']) : '';
        // $params['address'] = $diadiem;

        // $kieu_tour = isset($params['list_tag']) ? implode(',',$params['list_tag']) : '';
        // $params['cms_tag'] = $kieu_tour;
        // unset($params['list_address'],$params['list_tag']);

        $list_image = $params['list_image'] ?? [];
        if(is_array($list_image) && count($list_image) > 0){
            $params['list_image'] = implode(',',$list_image);
        }
        // dd($params);
        

        $cmsService->fill($params);
        $cmsService->save();

        return redirect()->back()->with('successMessage', __('Successfully updated!'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CmsService  $cmsService
     * @return \Illuminate\Http\Response
     */
    public function destroy(CmsService $cmsService)
    {
        if(ContentService::checkRole($this->routeDefault,'delete') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }
        // check is type service
        if ($cmsService->is_type != Consts::POST_TYPE['service']) {
            return redirect()->back()->with('errorMessage', __('Permission denied!'));
        }

        $cmsService->delete();

        return redirect()->route($this->routeDefault . '.index')->with('successMessage', __('Delete record successfully!'));
    }
}
