<?php

namespace App\Http\Controllers\FrontEnd;

use App\Consts;
use App\Http\Services\ContentService;
use App\Models\CmsPost;
use App\Models\Province;
use App\Models\District;
use App\Models\Ward;
use App\Models\Voucher;
use App\Models\CmsTaxonomy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CmsController extends Controller
{

    //ajax get submenu mobile
    public function getSubmenu(Request $request)
    {
        $subMenus = CmsTaxonomy::where('parent_id', $request->id)
            ->where('status', 'active')
            ->get();

        $html = '<ul>';
        foreach($subMenus as $key => $item) {
            $activeClass = ''; // Khởi tạo biến lưu lớp CSS cho menu cha đầu tiên và menu con

        if ($key === 0) {
            $activeClass = ' active'; // Đặt lớp active cho menu cha đầu tiên
        }
            $html .= '<li><a href="/'.$item->taxonomy.'/'.$item->url_part.'.html'.'">'.$item->title.'</a>';

            if ($item->taxonomyChilds->count() > 0) {
                $html .= '<i class="fas fa-chevron-right"></i>';
            }

            $subMenus2 = CmsTaxonomy::where('parent_id', $item->id)
                ->where('status', 'active')
                ->get();

            if ($subMenus2->count() > 0) {
                $html .= '<ul>';

                foreach($subMenus2 as $subItem) {
                    $html .= '<li><a href="/'.$subItem->taxonomy.'/'.$subItem->url_part. '.html'.'" data-id="'.$subItem->id.'" class="xemsp">'.$subItem->title.'</a></li>';
                }
                $html .= '</ul>';
            }

            $html .= '</li>';
        }

        $html .= '</ul>';

        return response()->json($html);
    }

	// Load voucher
    public function loadVoucher(Request $request)
    {
        $p = $request->p;
        $pr = [];
        $pr['code'] = trim($p);
        $text = '';
        if(trim($p) != ""){

            $listVoucher = Voucher::getVoucher($p,date('Y-m-d H:i:s'));
            
            if($listVoucher){
                return $listVoucher->id.'_'.$listVoucher->discount.'_'.$listVoucher->max_amount;
            }else{
                return 0; // Không có mã
            }

        }else{
            return -1; // Chưa nhập mã
        }
           
    }
	
	// Load các quận huyện
	public function loadDistrict(Request $request)
    {
		$p = $request->id;
		$text = '';
		
		if($p > 0){
			$listDistrict = District::getDistrict($p);
			
			foreach($listDistrict as $district){
				$text .="<option value='".$district->s_code."'>".$district->name."</option>"; 
			}
		}
		
		return $text;
		
	}
	
	// Load các xã
	public function loadWard(Request $request)
    {
		$p = $request->id;
		$text = '';
		if($p > 0){
			$listWard = Ward::getWard($p);
			foreach($listWard as $ward){
				$text .="<option value='".$ward->s_code."'>".$ward->name."</option>"; 
			}
		}
		return $text;
		
	}
	
    public function location(Request $request)
    {
        
        return $this->responseView('frontend.pages.home.location');
    }

    public function searchService(Request $request)
    {
        $address = $request->get('tr_destination')  ?? null;
        $tr_types = $request->get('tr_types')  ?? null;
        $in_out = $request->get('inOut')  ?? null;
        $keyword = $request->get('keyword')  ?? null;

        $listTourType = Consts::TOUR_TYPE;
        
        $array_type = array_flip($listTourType);
        
        $tour_type = $array_type[$tr_types] ?? '';

        // dd($tour_type);

        $params['status'] = Consts::TAXONOMY_STATUS['active'];
        $params['taxonomy'] = Consts::CATEGORY['dich-vu'];
        $taxonomy = ContentService::getCmsTaxonomy($params)->first();
        if ($taxonomy) {
            $id = $taxonomy->id;
            $this->responseData['taxonomy'] = $taxonomy;

            $paramPost['address'] = $address;
            $paramPost['tour_type'] = $tour_type;
            $paramPost['in_out'] = $in_out;
            $paramPost['keyword'] = $keyword;

            $paramPost['status'] = Consts::POST_STATUS['active'];

            $posts = ContentService::getCmsService($paramPost)->paginate(Consts::SERVICE_PAGINATE_LIMIT);
            
            if(count($posts) == 1){
                $detail = $posts->first();
                $this->responseData['detail'] = $detail;
                $this->responseData['posts'] = [];
                return $this->responseView('frontend.pages.service.detail');
            }else{
                $posts = ContentService::getCmsService($paramPost)->paginate(Consts::SERVICE_PAGINATE_LIMIT);
                //dd($posts->first());
                $this->responseData['posts'] = $posts;
                return $this->responseView('frontend.pages.service.category');
            }

            
        } else {
            return redirect()->back()->with('errorMessage', __('not_found'));
        }
        

        return $this->responseView('frontend.pages.service.default');
    }

    public function searchPost(Request $request)
    {
        //echo $alias;die;
        $params = $request->all();
        $keyword = $params['keyword'] ?? '';
        
        $this->responseData['posts'] = array();
        
        $paramPost['status'] = 'active';
        $paramPost['keyword'] = $keyword;
        $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
        return $this->responseView('frontend.pages.post.default');
    }

    public function postCategory($alias = null, Request $request)
    {
        //$id = $request->get('id')  ?? null;
        
        if ($alias != "" ) {
            $params['url_part'] = str_replace('.html','',$alias);
            // dd($params['url_part']);
            //echo 'AAAAAAAA'.$id;die;
            //$params['id'] = $id;
            $params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::CATEGORY['tin-tuc'];
            // dd(Consts::CATEGORY['tin-tuc']);
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
            if ($taxonomy) {

                $id=$taxonomy->id;
                $this->responseData['taxonomy'] = $taxonomy;
                if ($taxonomy->sub_taxonomy_id != null) {
                    $str_taxonomy_id = $id . ',' . $taxonomy->sub_taxonomy_id;
                    $paramPost['taxonomy_id'] = array_map('intval', explode(',', $str_taxonomy_id));
                } else {
                    $paramPost['taxonomy_id'] = $id;
                }
                $paramPost['status'] = Consts::POST_STATUS['active'];
                $paramPost['is_type'] = Consts::POST_TYPE['post'];
                $posts = ContentService::getCmsPost($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);

                if(count($posts) == 1){
                    $detail = $posts->first();
                    $this->responseData['detail'] = $detail;
                    return $this->responseView('frontend.pages.post.detail');
                }else{
                    $this->responseData['posts'] = $posts;
                    return $this->responseView('frontend.pages.post.category');
                }

                
            } else {
                return redirect()->back()->with('errorMessage', __('not_found'));
            }
        } else {
            $paramPost['status'] = Consts::POST_STATUS['active'];
            $paramPost['is_type'] = Consts::POST_TYPE['post'];
            $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
        }

        return $this->responseView('frontend.pages.post.default');
    }

    public function addnew(Request $request)
    {
        $params = $request->all();

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required|max:7000',
        ]);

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
            $path_image = null;
        }

        $tb_cms_posts = new CmsPost();
        $tb_cms_posts->is_type = 'post';
        $tb_cms_posts->title = $params['title'];
        $tb_cms_posts->brief = $params['title'];
        $tb_cms_posts->content = $params['content'];
        $tb_cms_posts->image = $path_image;
        $tb_cms_posts->status = 'waiting';
        $tb_cms_posts->user_id = Auth::guard('web')->user()->id;
        $tb_cms_posts->save();
        
        //return redirect('/')->with('successMessage', 'Thêm mới tin thành công! Tin của bạn đang được chờ duyệt');

        $this->responseData['successMessage']  =  __('Thêm mới tin thành công! Tin của bạn đang được chờ duyệt.');
        return $this->responseView('frontend.pages.home.index');

    }

    public function search(Request $request)
    {
        $address = $request->get('address')  ?? null;
        $tour_type = $request->get('tour_type')  ?? null;
        $in_out = $request->get('inOut')  ?? null;
        $keyword = $request->get('keyword')  ?? null;


        
        $params['status'] = Consts::TAXONOMY_STATUS['active'];
        $params['taxonomy'] = Consts::CATEGORY['dich-vu'];
        $taxonomy = ContentService::getCmsTaxonomy($params)->first();
        if ($taxonomy) {
            $id = $taxonomy->id;
            $this->responseData['taxonomy'] = $taxonomy;

            $paramPost['address'] = $address;
            $paramPost['tour_type'] = $tour_type;
            $paramPost['in_out'] = $in_out;
            $paramPost['keyword'] = $keyword;

            $paramPost['status'] = Consts::POST_STATUS['active'];

            $posts = ContentService::getCmsService($paramPost)->paginate(Consts::SERVICE_PAGINATE_LIMIT);
            
            if(count($posts) == 1){
                $detail = $posts->first();
                $this->responseData['detail'] = $detail;
                $this->responseData['posts'] = [];
                return $this->responseView('frontend.pages.service.detail');
            }else{
                $posts = ContentService::getCmsService($paramPost)->paginate(Consts::SERVICE_PAGINATE_LIMIT);
                //dd($posts->first());
                $this->responseData['posts'] = $posts;
                return $this->responseView('frontend.pages.service.category');
            }

            
        } else {
            return redirect()->back()->with('errorMessage', __('not_found'));
        }
        

        return $this->responseView('frontend.pages.service.default');

    }

    public function cmstag($alias = null, Request $request)
    {
        $id = $request->get('id')  ?? null;
        //echo 'AAAAAAAA'.$id;die;
        if ($id > 0) {
            //echo 'AAAAAAAA'.$id;die;
            $params['id'] = $id;
            $params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::CATEGORY['post_tag'];
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
            if ($taxonomy) {
                $this->responseData['taxonomy'] = $taxonomy;
                if ($taxonomy->sub_taxonomy_id != null) {
                    $str_taxonomy_id = $id . ',' . $taxonomy->sub_taxonomy_id;
                    $paramPost['taxonomy_id'] = array_map('intval', explode(',', $str_taxonomy_id));
                } else {
                    $paramPost['taxonomy_id'] = $id;
                }
                $paramPost['status'] = Consts::POST_STATUS['active'];
                $paramPost['is_type'] = Consts::POST_TYPE['post'];
                $this->responseData['posts'] = ContentService::getCmsPostTag($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
                return $this->responseView('frontend.pages.post.category');
            } else {
                return redirect()->back()->with('errorMessage', __('not_found'));
            }
        } else {
            $paramPost['status'] = Consts::POST_STATUS['active'];
            $paramPost['is_type'] = Consts::POST_TYPE['post'];
            $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
        }

        return $this->responseView('frontend.pages.post.default');
    }

    public function post($alias_detail = null, Request $request)
    {

        //$id = $request->get('id')  ?? null;
        
        if ($alias_detail != '') {
            $params['url_part'] = str_replace('.html','',$alias_detail);
            //$params['url_part'] = $alias_detail;
            $params['status'] = Consts::POST_STATUS['active'];
            $params['is_type'] = Consts::POST_TYPE['post'];
            $params['aproved_date'] = date('Y-m-d H:i:s');
            //dd($params);
            $detail = ContentService::getCmsPost($params)->first();
            
            if ($detail) {
                //dd($alias_detail);
                $id = $detail->id;
                //$detail->number_view = $detail->number_view + 1;
                
                //$detail->save();

                $this->responseData['detail'] = $detail;
                
				$id = $detail->id;
				$params_relative['id'] = $id;
				$params_relative['taxonomy_id'] = $detail->taxonomy_id;
				$params_relative['status'] = Consts::POST_STATUS['active'];
				//$params_relative['is_type'] = Consts::POST_TYPE['post'];
				//dd($params_relative);
                $this->responseData['posts'] = ContentService::getCmsPostRelative($params_relative)->limit(4)->get();
				//dd($this->responseData['posts']);
                //$this->responseData['comments'] = ContentService::getComment(['post_id'=>$id,'status'=>0])->get();
                
                return $this->responseView('frontend.pages.post.detail');
            }
        }

        return redirect()->back()->with('errorMessage', __('not_found'));
    }

    public function postIntroduction($alias = null, Request $request)
    {
		//dd($alias);
        
        if ($alias !="") {
            $params['url_part'] = str_replace('.html','',$alias);
            //$params['id'] = $id;
            $params['status'] = Consts::POST_STATUS['active'];
            $params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::CATEGORY['gioi-thieu'];
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
			//dd($taxonomy);
			if ($taxonomy) {
				$id=$taxonomy->id;
				$paramPost['taxonomy_id'] = $id;
				$paramPost['status'] = Consts::POST_STATUS['active'];
                $paramPost['is_type'] = Consts::POST_TYPE['intro'];
				//dd($paramPost);
				$detail = ContentService::getCmsPost($paramPost)->first();
				//dd($detail);
                $this->responseData['detail'] = $detail;
                $this->responseData['taxonomy'] = $taxonomy;
                
                return $this->responseView('frontend.pages.post.intro');
				
			}
			
        }

        return redirect()->back()->with('errorMessage', __('not_found'));
    }

    public function serviceCategory($alias = null, Request $request)
    {
        // dd($alias);
        if ($alias != "" ) {
            $params['url_part'] = str_replace('.html','',$alias);
            //dd($params['url_part']);
            //echo 'AAAAAAAA'.$id;die;
            //$params['id'] = $id;
            $params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::CATEGORY['dich-vu'];
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
            if ($taxonomy) {
                $id=$taxonomy->id;
                $this->responseData['taxonomy'] = $taxonomy;

                $paramPost['category'] = $id;
                $paramPost['status'] = Consts::POST_STATUS['active'];

                $posts = ContentService::getCmsService($paramPost)->paginate(Consts::SERVICE_PAGINATE_LIMIT);
                
                if(count($posts) == 1){
                    $detail = $posts->first();
                    $this->responseData['detail'] = $detail;
                    $this->responseData['posts'] = [];
                    return $this->responseView('frontend.pages.service.detail');
                }else{
                    $posts = ContentService::getCmsService($paramPost)->paginate(Consts::SERVICE_PAGINATE_LIMIT);
                    //dd($posts->first());
                    $this->responseData['posts'] = $posts;
                    return $this->responseView('frontend.pages.service.category');
                }

                
            } else {
                return redirect()->back()->with('errorMessage', __('not_found'));
            }
        } else {
            $paramPost['status'] = Consts::POST_STATUS['active'];
            $this->responseData['posts'] = ContentService::getCmsService($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
        }

        return $this->responseView('frontend.pages.service.default');
    }

    public function service($alias = null, Request $request)
    {
        if($alias!=""){
            $params['url_part'] = str_replace('.html','',$alias);
            $params['status'] = Consts::POST_STATUS['active'];
            //dd($params);
            $detail = ContentService::getCmsService($params)->first();

            if($detail){
                $id = $detail->id;
                
                $this->responseData['detail'] = $detail;

                $params_relative['different_id'] = $id;
                $params_relative['taxonomy_id'] = $detail->taxonomy_id;
                $params_relative['status'] = Consts::POST_STATUS['active'];

                $this->responseData['posts'] = ContentService::getCmsService($params_relative)->limit(4)->get();

                return $this->responseView('frontend.pages.service.detail');

            }

        }

        return redirect()->back()->with('errorMessage', __('not_found'));
    }

    public function productCategory($alias = null, Request $request)
    {
		//echo $alias;die;
		
		$select_order = $request->get('select_order') ?? 1;
		
		if($select_order==1){
			$paramPost['order_by']['id'] = 'DESC';
		}else if($select_order==2){
			$paramPost['order_by']['id'] = 'ASC';
		}else if($select_order==3){
			$paramPost['order_by']['gia'] = 'ASC';
		}else if($select_order==4){
			$paramPost['order_by']['gia'] = 'DESC';
		}else if($select_order==5){
			$paramPost['order_by']['title'] = 'ASC';
		}else if($select_order==6){
			$paramPost['order_by']['title'] = 'DESC';
		}
		
		if ($alias != "" ) {
            $params['url_part'] = str_replace('.html','',$alias);
			
			$params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::CATEGORY['san-pham'];
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
            if ($taxonomy) {
				
				//echo $alias;die;
				
                $id = $taxonomy->id;
                
				// Lấy tất cả danh mục con của danh mục này
				
				$this->responseData['taxonomy'] = $taxonomy;
				
				$paramPost['category'] = $id;
				
                $paramPost['status'] = 1;
				//dd($paramPost);
                $this->responseData['posts'] = ContentService::getProducts($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
				
				$this->responseData['select_order'] = $select_order;
				
				return $this->responseView('frontend.pages.product.category');
            } else {
                return redirect()->back()->with('errorMessage', __('not_found'));
            }
		}else {
            $paramPost['status'] = 1;
            $this->responseData['posts'] = ContentService::getProducts($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
        }
		
        return $this->responseView('frontend.pages.product.category');
    }
	
	public function productSearch(Request $request)
    {
		//echo $alias;die;
		$params = $request->all();
		$keyword = $params['keyword'] ?? '';

		// $category = $params['category'] ?? '';
		// $this->responseData['posts'] = array();
		// $group_search = $params['group_search'] ?? '';
		//dd($group_search);
		
		$paramPost['status'] = 'active';
		$paramPost['keyword'] = $keyword;

        $paramPro['keyword'] = $keyword;
        $paramPro['status'] = '1';

		$this->responseData['posts'] = ContentService::getCmsPost($paramPost)->get();

        $this->responseData['services'] = ContentService::getCmsService($paramPost)->get();

        $this->responseData['products'] = ContentService::getProducts($paramPro)->get();

		$this->responseData['paramPost'] = $paramPost;
        // dd($paramPost);
        return $this->responseView('frontend.pages.home.search');
    }
	

    public function product($alias_detail = null, Request $request)
    {
		//dd($alias_detail);
		if($alias_detail != ""){
			
			$params['alias'] = str_replace('.html','',$alias_detail);
			$params['status'] = 1;
			
			$detail = ContentService::getProducts($params)->first();
			
			if ($detail) {
				
				$this->responseData['detail'] = $detail;
				
				$params_relative['different_id'] = $detail->id;
				$params_relative['taxonomy_id'] = $detail->taxonomy_id;
				
				$params['status'] = Consts::TAXONOMY_STATUS['active'];
				$params['id'] = $detail->taxonomy_id;
				$taxonomy = ContentService::getCmsTaxonomy($params)->first();
				
				$this->responseData['taxonomy'] = $taxonomy;
				
                $this->responseData['posts'] = ContentService::getProducts($params_relative)->limit(6)->get();
				//dd($alias_detail);
				return $this->responseView('frontend.pages.product.detail');
			}
			
		}
		
		return redirect()->back()->with('errorMessage', __('not_found'));
		
    }

    public function doctorList(Request $request)
    {
        $paramPost['status'] = Consts::POST_STATUS['active'];
        $paramPost['is_type'] = Consts::POST_TYPE['doctor'];
        $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);

        return $this->responseView('frontend.pages.doctor.default');
    }

    public function doctor($alias = null, $id = null, Request $request)
    {
        $id = $request->get('id')  ?? $id;
        if ($id > 0) {
            $params['id'] = $id;
            $params['status'] = Consts::POST_STATUS['active'];
            $params['is_type'] = Consts::POST_TYPE['doctor'];
            $detail = ContentService::getCmsPost($params)->first();
            if ($detail) {
                $detail->count_visited = $detail->count_visited + 1;
                $detail->save();
                $this->responseData['detail'] = $detail;
                $params['id'] = null;
                $params['different_id'] = $detail->id;
                $this->responseData['posts'] = ContentService::getCmsPost($params)->limit(Consts::DOCTOR_OTHER_LIMIT)->get();

                return $this->responseView('frontend.pages.doctor.detail');
            }
        }

        return redirect()->back()->with('errorMessage', __('not_found'));
    }

    public function galleryCategory($alias = null, $id = null, Request $request)
    {

        $paramPost['status'] = Consts::POST_STATUS['active'];
        $paramPost['is_type'] = Consts::POST_TYPE['gallery'];
        $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);

        return $this->responseView('pages.gallery.default');
    }

    public function gallery($alias = null, $id = null, Request $request)
    {
        $id = $request->get('id')  ?? $id;
        if ($id > 0) {
            $params['id'] = $id;
            $params['status'] = Consts::POST_STATUS['active'];
            $params['is_type'] = Consts::POST_TYPE['gallery'];
            $detail = ContentService::getCmsPost($params)->first();
            if ($detail) {
                $detail->count_visited = $detail->count_visited + 1;
                $detail->save();
                $this->responseData['detail'] = $detail;
                return $this->responseView('pages.gallery.detail');
            }
        }

        return redirect()->back()->with('errorMessage', __('not_found'));
    }


    public function department($alias = null, Request $request)
    {
        $id = $request->get('id')  ?? null;
        if ($id > 0) {
            $params['id'] = $id;
            $params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::TAXONOMY['department'];
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
            if ($taxonomy) {
                $this->responseData['detail'] = $taxonomy;

                $params['id'] = null;
                $params['different_id'] = $taxonomy->id;
                $this->responseData['posts'] = ContentService::getCmsTaxonomy($params)->limit(Consts::DEPARTMENT_OTHER_LIMIT)->get();


                return $this->responseView('frontend.pages.department.detail');
            } else {
                return redirect()->back()->with('errorMessage', __('not_found'));
            }
        } else {
            $paramPost['status'] = Consts::TAXONOMY_STATUS['active'];
            $paramPost['taxonomy'] = Consts::TAXONOMY['department'];
            $this->responseData['posts'] = ContentService::getCmsTaxonomy($paramPost)->paginate(Consts::POST_PAGINATE_LIMIT);
        }

        return $this->responseView('frontend.pages.department.default');
    }

    public function resourceCategory($alias = null, Request $request)
    {
        $id = $request->get('id')  ?? null;
        if ($id > 0) {
            $params['id'] = $id;
            $params['status'] = Consts::TAXONOMY_STATUS['active'];
            $params['taxonomy'] = Consts::TAXONOMY['resource_category'];
            $taxonomy = ContentService::getCmsTaxonomy($params)->first();
            if ($taxonomy) {
                $this->responseData['taxonomy'] = $taxonomy;
                $paramPost['taxonomy_id'] = $id;
                $paramPost['status'] = Consts::POST_STATUS['active'];
                $paramPost['is_type'] = Consts::POST_TYPE['resource'];
                $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);
                return $this->responseView('frontend.pages.resource.category');
            } else {
                return redirect()->back()->with('errorMessage', __('not_found'));
            }
        } else {
            $paramPost['status'] = Consts::POST_STATUS['active'];
            $paramPost['is_type'] = Consts::POST_TYPE['resource'];
            $this->responseData['posts'] = ContentService::getCmsPost($paramPost)->paginate(Consts::DEFAULT_PAGINATE_LIMIT);
        }

        return $this->responseView('frontend.pages.resource.default');
    }

    public function resource($alias_category = null, $alias_detail = null, Request $request)
    {
        $id = $request->get('id')  ?? null;
        if ($id > 0) {
            $params['id'] = $id;
            $params['status'] = Consts::POST_STATUS['active'];
            $params['is_type'] = Consts::POST_TYPE['resource'];
            $detail = ContentService::getCmsPost($params)->first();
            if ($detail) {
                $detail->count_visited = $detail->count_visited + 1;
                $detail->save();

                $this->responseData['detail'] = $detail;

                $params['id'] = null;
                $params['different_id'] = $detail->id;
                $params['order_by'] = 'id';
                $params['taxonomy_id'] = $detail->taxonomy_id;
                $this->responseData['posts'] = ContentService::getCmsPost($params)->limit(Consts::DEFAULT_OTHER_LIMIT)->get();

                return $this->responseView('frontend.pages.resource.detail');
            }
        }

        return redirect()->back()->with('errorMessage', __('not_found'));
    }
}
