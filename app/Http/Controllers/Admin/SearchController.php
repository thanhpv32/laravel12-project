<?php

namespace App\Http\Controllers\Admin;

use App\Consts;
use App\Http\Controllers\Admin\Controller ;
use App\Http\Services\ContentService;
use App\Models\Search;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function __construct()
    {
        $this->routeDefault  = 'search';
        $this->viewPart = 'admin.pages.search';
        $this->responseData['module_name'] = __('Quản lý tìm kiếm');
		
        $paramsTx = array(
            'status' => Consts::TAXONOMY_STATUS['active'],
            'taxonomy' => Consts::CATEGORY['san-pham'],
        );
        $taxonomys = ContentService::getCmsTaxonomy($paramsTx)->get();
		$this->responseData['taxonomys'] = $taxonomys;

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
        $params['keyword'] = $request->get('keyword');
        $params['status'] = 'true';
        $rows = ContentService::getSearch($params)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);
        $this->responseData['rows'] =  $rows;

        $params['status'] = '1';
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
            'title' => 'required',
        ]);
		
		if(isset($params['taxonomy']) and count($params['taxonomy']) > 0){
			$taxonomy = is_array($params['taxonomy']) ? implode(",", $params['taxonomy']) . ',' : '';
		}else{
			$taxonomy = '';
		}
		
        Search::create([
            'title' => $request->title,
            'iorder' => $request->iorder,
            'danhdau' => $request->danhdau,
            'taxonomy' => $taxonomy,
            'status' => 'true',
            'admin_created_id' => Auth::guard('admin')->user()->id,
            'admin_updated_id' => Auth::guard('admin')->user()->id
        ]);

        return redirect()->route($this->routeDefault . '.index')->with('successMessage', __('Add new successfully!'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
		if(ContentService::checkRole($this->routeDefault,'update') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }
        $rows = Search::find($id);

        if (!$rows) {
            return redirect()->route($this->routeDefault . '.index')->with('errorMessage', __('Record not found!'));
        }
        $this->responseData['rows'] = $rows;

        return $this->responseView($this->viewPart . '.edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Search $search)
    {
		if(ContentService::checkRole($this->routeDefault,'update') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }
        $request->validate([
            'title' => 'required',
        ]);
		
		if(isset($request->taxonomy) and count($request->taxonomy) > 0){
			$taxonomy = is_array($request->taxonomy) ? ','.implode(",", $request->taxonomy) . ',' : '';
		}else{
			$taxonomy = '';
		}
		
		//dd($taxonomy);
        $search->update([
            'title' => $request->title,
            'iorder' => $request->iorder,
            'danhdau' => $request->danhdau,
			'taxonomy' => $taxonomy,
            'status' => 'true',
            'admin_updated_id' => Auth::guard('admin')->user()->id
        ]);

        return redirect()->back()->with('successMessage', __('Successfully updated!'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Search $search)
    {
		if(ContentService::checkRole($this->routeDefault,'delete') == 0){
            $this->responseData['module_name'] = __('Bạn không có quyền truy cập chức năng này');
            return $this->responseView($this->viewPart . '.404');
        }
        
		$search->delete();
		/*
		$search->update([
            'status' => 'false',
            'admin_updated_id' => Auth::guard('admin')->user()->id
        ]);
		*/
        return redirect()->route($this->routeDefault . '.index')->with('successMessage',  __('Delete record successfully!'));
    }
}
