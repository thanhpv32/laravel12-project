<?php

namespace App\Http\Controllers\FrontEnd;

use App\Consts;
use App\Http\Services\ContentService;
use App\Models\Contact;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$params['status'] = Consts::TAXONOMY_STATUS['active'];
        //$params['taxonomy'] = Consts::TAXONOMY['department'];
        //$this->responseData['departments'] = ContentService::getCmsTaxonomy($params)->get();

        //dd($params['url_part']);
        //echo 'AAAAAAAA'.$id;die;
        //$params['id'] = $id;
        $params['status'] = Consts::TAXONOMY_STATUS['active'];
        $params['taxonomy'] = Consts::CATEGORY['lien-he'];
        $taxonomy = ContentService::getCmsTaxonomy($params)->first();

        $this->responseData['taxonomy'] = $taxonomy;

        return $this->responseView('frontend.pages.contact.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		
        try {
            
            $params = $request->all();

            $array_submit['name'] = '';
            $array_submit['email'] = '';
            $array_submit['phone'] = '';
            $array_submit['content'] = '';
            $array_submit['subject'] = '';
            $array_submit['date_at'] = '';
            $array_submit['people'] = '';
            $array_submit['is_type'] = '';

			// dd($params);
            if(isset($params['post_id']) and $params['post_id'] > 0){
            	echo "<script>window.location.href = '/';alert('Vui lòng nhập địa chỉ email');</script>";
            }else{

				if(isset($params['fname'])){
					$array_submit['name'] = $params['fname'];
				}

				if(isset($params['femail'])){
					$array_submit['email'] = $params['femail'] ?? '';
				}
				
				if(isset($params['fphone'])){
					$array_submit['phone'] = $params['fphone'];
				}
				
				if(isset($params['fcontent'])){
					$array_submit['content'] = $params['fcontent'];
				}
					
				if(isset($params['fsubject'])){
					$array_submit['subject'] = $params['fsubject'];
				}

				if(isset($params['fdate_at'])){
					$array_submit['date_at'] = $params['fdate_at'];
				}

				if(isset($params['fpeople'])){
					$array_submit['people'] = $params['fpeople'];
				}

				if(isset($params['is_type'])){
					$array_submit['is_type'] = $params['is_type'];
				}

				// dd($array_submit);
				
	            $array_submit['status'] = 'new';
	            
				if(trim($array_submit['phone']) !='' && $array_submit['name'] != ""){
					
					//$contact = Contact::create($params);
					// unset($params['post_id']);
					$contact = Contact::create($array_submit);	
					
					/*
					if (isset($this->web_information->information->email)) {
						$email = $this->web_information->information->email;
						Mail::send('frontend.emails.contact', ['contact' => $contact], function ($message) use ($email) {
							$message->to($email);
							$message->subject('Contact information from website'.url('/'));
						});
					}
					*/

					echo "<script>window.location.href = '/';alert('Contact sent successfully! We will contact you as soon as possible.');</script>";
				}else{
					echo "<script>window.location.href = '/';alert('Please fill in all information');</script>";
				}
            }
			
        } catch (Exception $ex) {
            throw $ex;
        }
    }
}
