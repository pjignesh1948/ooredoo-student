<?php

namespace App\Http\Controllers;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;  
use Validator;
use Session;
use Storage;
use Auth;
use PDF;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller {
	public function index() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] =  Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] =  Session::get('token');
		$endPoint = "student_details_new";
		$response = curl_get($endPoint,$request);
        if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		$instration = isset($response['page_info'])?$response['page_info']:'';
		$profile = $response['result'];
		$teacherlist = $response['student_teacher'];
		$profile['student_id'] =  Session::get('user_id_new');
		$request        = array('student_id' => Session::get('user_id_new'),'token' => Session::get('token'),'token_app_type' => 'ieuk_new');
        $endPoint       = "course_topic_list_new";
        $data     		= curl_get($endPoint, $request);
        if(isset($data['invalid_token']) && $data['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$data['message']); 
        }
      	$onlyCourse     = $data['new_result'];
		$endPoint = "student_class_list";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$class_list_new = $response['result'];
		$data['ethnicity'] = [
			'White British',
			'White Irish',
			'Any other White Background',
			'Mixed White and Black Caribbean',
			'Mixed White and Black African',
			'Mixed White and Asian',
			'Any other Mixed Background',
			'Indian',
			'Pakistani',
			'Bangladeshi',
			'Any other Asian Background',
			'Caribbean',
			'African',
			'Any other Black Background',
			'Chinese',
			'Any Other Ethnic Group',
			'Not stated'
		];
		$data['employment_status'] = [
			'Not Specified',
			'Full time student',
			'Employed full time',
			'Employed part time',
			'Unemployed and seeking work',
			'Unemployed and not seeking work',
			'Registered Unemployed-Seeking Work'

		];
		$data['ability_status'] = [
		  "Learner considers that they have a disability",
		  "Learner consider that they don't have a disability",
		  "No information provided"

		];
		$data['course_type'] = [
			"General English",
			"Academic English",
			"Businesss English",
			"IELTS",
			"TOEFl",
			"CAE"
		];
		$data['english_level'] = [
			"Beginners",
			"Elementary",
			"Pre-Intermediate",
			"Intermediate",
			"Upper-Intermediate",
			"Advanced",
			"Proficiency"
		];
		$data['age_group'] = [
			"5-12",
			"13-19",
			"20-25",
			"26-30",
			"31-35",
			"36-40",
			"41-50",
			"50+"
		];
		$data['teaching_days'] = [
			"Monday",
			"Tuesday",
			"Wednesday",
			"Thursday",
			"Friday",
			"Saturday",
			"Sunday"
		];
		$data['qualification_level'] = [
			"PhD",
			"Master",
			"Undergraduate",
			"Diploma",
			"Other"
		]; 
		$data['taught_at'] = [
			"Primary School",
			"High School",
			"College & University",
			"Other"
		];
		$endPoint = "getcountry_new";
	   	$response = curl_get($endPoint, $request);
	   	if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
      	$countries = $response['result'];

		return view('profile.index',compact('profile','data','teacherlist','class_list_new','countries','instration','onlyCourse'));
    }
    public function contactUs(Request $request) {
    	$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['franchise_code'] = Session::get('franchise_code');
		$request['type'] = "student";
		//dd(json_encode($request));
		$endPoint = "user_data";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		// dd($response);
		$userdata = $response['result'];
		$ieuk_socialmedia = isset($response['ieuk_socialmedia'])?$response['ieuk_socialmedia']:"";
        return view('dashboard.contactus',compact('userdata','ieuk_socialmedia'));
    }
	public function update_profile(Request $request) {
		$filedata = [];
		if(!empty($request['file_data'])){
			$img = str_replace('data:image/jpeg;base64,', '', $request['file_data']);
			$filedata = str_replace(' ', '+', $img);
		}
		$requestPayLoad = array();
		$requestPayLoad = $request->all();
		$requestPayLoad['student_id'] 		= Session::get('user_id_new');
		$requestPayLoad['token_app_type'] 	= 'ieuk_new';
		$requestPayLoad['token'] 			= Session::get('token');
		$requestPayLoad['student_image']    = $filedata;
		$endPoint = "updatestudent_new";
		Session::put('first_name', $request['firstname']);
		Session::put('last_name', $request['lastname']);
		$response = curl_post($endPoint,$requestPayLoad);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200); 
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200); 
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>"You have successfully updated your profile."], 200); 
		}
    }
	public function reset_password(Request $request) {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$params = $request->all();
		$request = array();
		if(!isset($params['old_password']) || empty($params['old_password'])){
			return response()->json(['success'=>false,'message'=>'Please add current password.'], 200); 
		}
		if(!isset($params['new_password']) || empty($params['new_password'])){
			return response()->json(['success'=>false,'message'=>'Please add new password.'], 200); 
		}
		if(!isset($params['new_password_c']) || empty($params['new_password_c'])){
			return response()->json(['success'=>false,'message'=>'Please confirm new password.'], 200); 
		}
		if($params['new_password'] !== $params['new_password_c']){
			return response()->json(['success'=>false,'message'=>'Passwords do not match.'], 200); 
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['old_password'] = $params['old_password'];
		$request['new_password'] = $params['new_password'];
		$endPoint = "update_student_password";
		$response = curl_post($endPoint,$request);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200); 
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200); 
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>"You have successfully reset your password."], 200); 
		}
    }
    public function course() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$endPoint = "course_list";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$instration = isset($response['page_info'])?$response['page_info']:[];
		$response = $response['result'];
		return view('profile.course',compact('response','instration'));
    }
	public function fees() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$endPoint = "student_invoices";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$instration = isset($response['page_info'])?$response['page_info']:[];
		$response = $response['result'];
		return view('profile.fees',compact('response','instration'));
    }
	public function timetable() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$endPoint = "get_timetable";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']) {
			$response['result'] = array();
		}
		$instration = isset($response['page_info'])?$response['page_info']:[];
		$timetable = $response['result'];
		$class_timetable = isset($response['class_timetables'])?$response['class_timetables']:[];
		$endPoint = "get_attendance";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']) {
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']) {
			$response['result'] = array();
		}
		$attendance = $response['result'];
		$endPoint = "get_attendance_ratios";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$ratios = $response['result'];
		$endPoint = "student_class_list";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$class_list = $response['result'];
		return view('profile.timetable',compact('timetable','attendance','ratios','class_list','class_timetable','instration'));
    }
	public function complaints($id='') {
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";
		$endPoint = "get_complaint";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$instration = isset($response['page_info'])?$response['page_info']:[];
		$complaints = $response['result'];
		$complaints = array_reverse($complaints);
		$complaintId = $id;
		$singleComplaint = array();
		if(isset($id) && !empty($id)){
			$request['complaint_id'] = $id;
			$response = curl_get($endPoint,$request);
			if(isset($response['invalid_token']) && $response['invalid_token']){
	        	\Session::flush();
	        	return redirect('/')->with('message',$response['message']); 
	        }
			if(!$response['success']){
				$response['result'] = array();
			}
			$singleComplaint = $response['result'];
		}
		return view('profile.complaints',compact('complaints','singleComplaint','complaintId','instration'));
    }
	public function complaint_details(Request $request) { 
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		if(!isset($request->complaint_id) || empty($request->complaint_id)){
			return response()->json(['success'=>false,'message'=>'Please select complaint'], 200); 
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";
		$request['complaint_id'] = $request->complaint_id;
		$endPoint = "get_complaint";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200); 
		}
		$complaints = $response['result'];
	
		return response()->json(['success'=>true,'complaint'=>$complaints], 200); 
    }
	public function add_complaint_post(Request $request){
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$params = $request->all();
		$request = array();
		if(isset($params['complaint_id']) && !empty($params['complaint_id']) && isset($params['status']) && !empty($params['status']) && $params['status'] == '3' ) {
				$request = array();
				$request['student_id'] = Session::get('user_id_new');
				$request['token_app_type'] = 'ieuk_new';
				$request['token'] = Session::get('token');
				$request['complaint_id'] = $params['complaint_id'];
				$request['close_by'] = 'student';
				$request['updated_time'] = round(microtime(true) * 1000);
				$request['status'] = $params['status'];
				$request['is_academyseen'] = false;
				$request['is_userseen'] = true;
				$endPoint = "addcomplaint";
				$response = curl_post($endPoint,$request);
				\Cache::forget('student_complain_'.Session::get('user_id_new'));
				\Cache::forget('student_complain_single_'.Session::get('user_id_new').$params['complaint_id']);
				if(empty($response)){
					return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200); 
				}elseif(isset($response['success']) && !$response['success']){
					return response()->json(['success'=>false,'message'=>$response['message']], 200); 
				}elseif(isset($response['success']) && $response['success']){
					return response()->json(['success'=>true,'message'=>"Comment close Successfully."], 200); 
				}
			}
		if(isset($params['comments']) && !empty($params['comments']) && isset($params['complaint_id']) && !empty($params['complaint_id'])){
			$request = array();
			$request['student_id'] = Session::get('user_id_new');
			$request['token_app_type'] = 'ieuk_new';
			$request['token'] = Session::get('token');
			$request['complaint_id'] = $params['complaint_id'];
			$request['comments'] = $params['comments'];
			$request['is_submitted_by'] = 'person';
			$request['updated_time'] = round(microtime(true) * 1000);
			$request['status'] = $params['status'];
			$request['is_academyseen'] = false;
			$request['is_userseen'] = true;
			$endPoint = "add_comment";
			$response = curl_post($endPoint,$request);
			\Cache::forget('student_complain_'.Session::get('user_id_new'));
			\Cache::forget('student_complain_single_'.Session::get('user_id_new').$params['complaint_id']);
			if(empty($response)){
				return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200); 
			}elseif(isset($response['success']) && !$response['success']){
				return response()->json(['success'=>false,'message'=>$response['message']], 200); 
			}elseif(isset($response['success']) && $response['success']){
				return response()->json(['success'=>true,'message'=>"Comment added Successfully."], 200); 
			}
			if(!isset($params['title']) || empty($params['title'])){
				return response()->json(['success'=>false,'message'=>'Please add title.'], 200); 
			}
			if(!isset($params['description']) || empty($params['description'])){
				return response()->json(['success'=>false,'message'=>'Please add description.'], 200); 
			}
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";
		$request['title'] = $params['title'];
		$request['description'] = $params['description'];
		$request['is_academyseen'] = false;
		$request['is_userseen'] = false;
		$request['updated_time'] = round(microtime(true) * 1000);
		$endPoint = "addcomplaint";
		$response = curl_post($endPoint,$request);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200); 
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200); 
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>"Complaint added Successfully."], 200); 
		}
    }
    public function ilps() { 
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";
		$endPoint = "student_ilps_new";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$instration = isset($response['page_info'])?$response['page_info']:[];
		if(!$response['success']) {
            $response['result'] = array();
        }
        $student_ilps = $response['result'];

        if(!$response['success']) {
            $response['teacher_ilps'] = array();
        }
        $teacher_ilps = $response['teacher_ilps'];
		$stdtname = "";
		$request        = array('student_id' => Session::get('user_id_new'),'token' => Session::get('token'),'token_app_type' => 'ieuk_new');
        $endPoint       = "course_topic_list_new";
        $data     		= curl_get($endPoint, $request);
        if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
        $onlyCourse     = $data['new_result'];
		$newArray = array();
		foreach($onlyCourse as $key => $data){
			$newArray[$key]['course_id'] = $data['course']['_id'];
			$newArray[$key]['course_name'] = $data['course']['coursetitle'];
			$newArray[$key]['levals']['courseid']  = $data['course']['_id'];
			$newArray[$key]['levals']['levalid']  = $data['level']['_id'];	
			$newArray[$key]['levals']['levalname']  = $data['level']['leveltitle'];	
		}
	    return view('profile.ilps',compact('student_ilps','teacher_ilps','stdtname','instration','onlyCourse','newArray'));
    }
    public function downloadilps_pdf() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";	
		$endPoint = "student_ilps_new";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		if(isset($response['result'])){
			$student_ilps = $response['result'];
		}else{
			$student_ilps='';
		}
		if(isset($response['teacher_ilps'])){
			$teacher_ilps = $response['teacher_ilps'];
		}else{
			$teacher_ilps='';
		}
      	$pdf = PDF::loadView('profile.downloadilps_pdf',  compact('student_ilps','teacher_ilps'));
      	$pdf->setPaper('A4', 'landscape');  
      	return $pdf->download('ilps.pdf');
    }
	public function tutorials(Request $req) { 
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$allParams = $req->all();
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";
		$endPoint = "student_tutorials";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$tutorials = $response['result'];
		$instration = isset($response['page_info'])?$response['page_info']:[];
		return view('profile.tutorials',compact('tutorials','instration'));
    }
    public function downloadtutorials_pdf() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['type'] = "student";
		$endPoint = "student_tutorials";
		$response = curl_get($endPoint,$request);
		if(isset($response['invalid_token']) && $response['invalid_token']){
        	\Session::flush();
        	return redirect('/')->with('message',$response['message']); 
        }
		if(!$response['success']){
			$response['result'] = array();
		}
		$tutorials = $response['result'];
		$pdf = PDF::loadView('profile.downloadtutorials_pdf',  compact('tutorials'));
        $pdf->setPaper('A4', 'landscape');  
        return $pdf->download('tutorials.pdf');
    }
	public function policies() { 
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['policy_type'] = "student";
		$request['franchise_code'] = Session::get('franchise_code');
		$endPoint = "academy_policies";
		$response = curl_get($endPoint,$request);
		if(!$response['success']){
			$response['result'] = array();
		}
		$instration = isset($response['page_info'])?$response['page_info']:[];
		$policies = $response['result'];
		return view('profile.policies',compact('policies','instration'));
    }
	
	public function feedbacks(){


		


        $request = array();
		$request['student_id'] =  Session::get('user_id_new');
		$request['token_app_type'] = 'student';
		$request['token'] =  Session::get('token');
		$endPoint = "get_feedback_forms";
		$feedbacksdata = curl_get($endPoint,$request);
		// dd($feedbacksdata);

		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$endPoint = "get_course_feedback";
		$response = curl_get($endPoint,$request);
		$instration = isset($response['page_info'])?$response['page_info']:[];
		if(!$response['success']){
			$response['result'] = array();
		}
		$feedbacks = $response['result'];
		$tempfeedback = array();
		$otherQuestion = array();
		$tmpFeedback = array();
		$feedback  =array();
		$onlyFeedbackData  = array();
		foreach($feedbacks as $key=>$data){
			array_push($tempfeedback,json_decode($data['feedback']));
		}
		$feedbackQuestions=array();	
		foreach($tempfeedback as $k=>$tmpFeedback){
			$tmpFeedback = (array) $tmpFeedback;
			foreach($tmpFeedback['user_answer'] as $userAnswer){
				$userAnswer = (array) $userAnswer;
				$feedbackQuestions[$k][]=$userAnswer['question'] ?? '';
			}
			if(isset($tmpFeedback['other_question']) && !empty($tmpFeedback['other_question'])){
				foreach($tmpFeedback['other_question'] as $data){
					$data = (array) $data;
					$otherQuestion[$k][] = $data['question'];
				}
			}
			else{
				pr($tmpFeedback);
			}
		}
		$feedbackQuestionList =array();
		foreach($feedbackQuestions as $questionList){	
			$feedbackQuestionList = $questionList;
		}
		if(!empty($otherQuestion)){
			foreach($otherQuestion as $tempotherQuestions){
				$otherQuestion = $tempotherQuestions;
			}
		}
		$endPoint = "get_student_teacher";
		$response = curl_get($endPoint,$request);
		if(!$response['success']){
			$response['result'] = array();
		}
		$teachers = $response['result'];
		$feedbackRequest = array();
		$feedbackRequest['token_app_type']    = 'ieuk_new';
        $feedbackRequest['type']              = 'teacher_summary';
        $endPoint                             = "get-course-feedback";
        $teacherSummaryFeedback =  curl_post($endPoint, $feedbackRequest);
        if(!$response['success']){
			$response['result'] = array();
		}
        $headingQuestion = $teacherSummaryFeedback['result']['heading']['question'] ?? [];
        $array_data = [];
        $onlyCourse = get_total_course();
        foreach($onlyCourse as $key => $data) {
    		$array_data[$key]['course_id'] =$data['course']['_id'];
    		$array_data[$key]['course_name'] =$data['course']['coursetitle']; 	
    		$array_data[$key]['leval_id'] =$data['level']['_id'];
    		$array_data[$key]['leval-name'] =$data['level']['leveltitle'];
        }
        // dd($feedbacksdata);
		return view('profile.feedbacks',compact('array_data','feedbacks','teachers','feedbackQuestionList','otherQuestion','tmpFeedback','teacherSummaryFeedback','headingQuestion','instration','feedbacksdata'));
	}
	public function fetch(Request $request)
    {
        $validated = $request->validate([
            'feedback_id'    => 'required|string',
        ]);

        $feedbackRequest = array();
		$feedbackRequest['feedback_id']    		= $request['feedback_id'];
		$feedbackRequest['teacher_id']    		= $request['teacher_id']??null;
        $feedbackRequest['student_id']          = Session::get('user_id_new');
        $feedbackRequest['franchise_code']      = Session::get('franchise_code');
        $feedbackRequest['franchise_id']      	= Session::get('franchise_id');

		$endPoint = "get_submitted_feedback";
		$feedbacksdata = curl_get($endPoint,$feedbackRequest);

		return response()->json([
            'success' => true,
            'data' => $feedbacksdata,
        ]);

		return response()->json($feedbacksdata->json(), 200);
		// dd($feedbacksdata);


        $base   = rtrim(config('services.thirdparty.base_url'), '/');
        $url    = $base . '/get_submitted_feedback';
        try {
            $http = Http::timeout(10)->acceptJson();
            $resp = $http->get($url, $feedbackRequest);
            if ($resp->successful()) {
                return response()->json($resp->json(), 200);
            }
            return response()->json([
                'success' => false,
                'message' => 'Upstream error',
                'status'  => $resp->status(),
                'body'    => $resp->json(),
            ], 502);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proxy error: '.$e->getMessage(),
            ], 502);
        }
    }
	public function storeOld(Request $request)
    {    
    	$feedbackRequest = array();
		$feedbackRequest['feedback_id']    		= $request['feedback_id'];
		$feedbackRequest['teacher_id']    		= $request['teacher_id']??null;
        $feedbackRequest['student_id']          = Session::get('user_id_new');
        $feedbackRequest['franchise_code']      = Session::get('franchise_code');
        $feedbackRequest['franchise_id']      	= Session::get('franchise_id');
        $feedbackRequest['questions']      		=$request['questions'];
        // dd(json_encode($feedbackRequest));
        $endPoint                             	= "add_feedback_forms_entry";
        dd($feedbackRequest);
        $feedback =  curl_post($endPoint, $feedbackRequest);
        dd($feedback);

        return response()->json([
            'success' => true,
            'data' => $feedback,
        ]);

        dd($feedback);


    	dd($request);
        $data = $request->validated();

        $entry = FeedbackEntry::create([
            'feedback_id'     => $data['feedback_id'],
            'student_id'      => $data['student_id'],
            'teacher_id'      => $data['teacher_id'] ?? null,
            'franchise_code'  => $data['franchise_code'] ?? null,
            'franchise_id'    => $data['franchise_id'] ?? null,
            'questions'       => $data['questions'], // casted to json
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feedback saved successfully.',
            'id'      => $entry->id,
        ]);
    }

   	public function store(Request $request)
    {
        $this->validate($request, [
            'feedback_id'               => 'required|string',
            'teacher_id'                => 'nullable|string',
            'questions'                 => 'required|array',
            'questions.*.question_id'   => 'required|string',
            'questions.*.option'        => 'nullable',
            'questions.*.extra_text'    => 'nullable|string',
            'comment_type'              => 'nullable|array',
            'comment_type.*.type'       => 'required_with:comment_type|string|in:course-content,teachers,apps-technology,support,other',
            'comment_type.*.comment'    => 'nullable|string',
        ]);

        $feedbackId  = $request->input('feedback_id');
        $teacherId   = $request->input('teacher_id');
        $questions   = $request->input('questions', []);
        $commentRaw  = $request->input('comment_type', []);
        $commentType = [];
        if (is_array($commentRaw)) {
            foreach ($commentRaw as $row) {
                $type    = is_array($row) ? (isset($row['type']) ? (string)$row['type'] : null)
                                          : (isset($row->type)   ? (string)$row->type   : null);
                $comment = is_array($row) ? (isset($row['comment']) ? (string)$row['comment'] : '')
                                          : (isset($row->comment)  ? (string)$row->comment  : '');
                if ($type !== null && $type !== '') {
                    $commentType[] = ['type' => $type, 'comment' => $comment];
                }
            }
        }
        $payload = [
            'feedback_id'    => $feedbackId,
            'teacher_id'     => $teacherId ?: null,
            'student_id'     => Session::get('user_id_new'),
            'franchise_code' => Session::get('franchise_code'),
            'franchise_id'   => Session::get('franchise_id'),
            'questions'      => is_array($questions) ? $questions : [],
            'comment_type'   => $commentType,
        ];
        $endPoint = 'add_feedback_forms_entry';
        // dd(json_encode($payload));
        $apiResp  = curl_post($endPoint, $payload);

        return response()->json([
            'success' => true,
            'data'    => $apiResp,
        ]);
    }

	public function add_feedbacks(Request $request) {      
		$request = $request->all();
		foreach($request['user_answer'] as $data) {
			if(!isset($data['selection']) || empty($data['selection']))
			{
				$data['selection'] = "-1";
			}
			if(!isset($data['extra_text']) || empty($data['extra_text']) || is_null($data['extra_text']))
			{
				$data['extra_text'] = "";
			}else{

				$data['extra_text'] = $data['extra_text'];
			}
			$array_data['user_answer'][] = $data;	 
		}
		foreach($request['other_question'] as $data) {
			$array_data['other_question'][] = $data;
		}
		$array_data['teacher_name'] = $request['teacher_name'];
		$userAnswerdata = array();
		$request_payload = array();
		$request_payload['student_id'] = Session::get('user_id_new');
		$request_payload['teacher_id'] = $request['teacher_id'];
		$request_payload['course_id'] = "";
		$request_payload['level_id'] = "";
		$request_payload['topic_id'] = "";
		$request_payload['feedback'] = json_encode($array_data);
		$request_payload['submitted_by'] 	= 'student';
		$request_payload['type'] 				= $request['type'];
		$request_payload['feedback_id'] 		= $request['feedback_id'];
		$request_payload['token_app_type'] = 'ieuk_new';
		$request_payload['token'] =Session::get('token');
		$endPoint = "add_course_feedback";
		$response = curl_post($endPoint, $request_payload);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200);
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200);
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>$response['message']], 200);
		}
	}
	public function add_feedbacks_course_end(Request $request){
		$request = $request->all();
		foreach($request['user_answer'] as $data) {
			if(!isset($data['selection']) || empty($data['selection'])) {
				$data['selection'] = "-1";
			}
			if(!isset($data['extra_text_new']) || empty($data['extra_text_new'])){
				$data['extra_text'] = "";
			}
			$array_data['user_answer'][] = $data;	 
		}
		foreach($request['other_question'] as $data) {
			$array_data['other_question'][] = $data;
		}
		$type = "";
		if($request['select_base'] == 4){
			$type = "facilities_feedback";
		}elseif($request['select_base'] == 5 ){
			$type = "init";
		}elseif($request['select_base'] == 14 ){
			$type = "facilities_feedback";
		}elseif($request['select_base'] == 15){
			$type = "mid";
		}elseif($request['select_base'] == 29){
			$type = "facilities_feedback";
		}else{
			$type = "end";
		}
		$userAnswerdata = array();
		$request_payload = array();
		$request_payload['student_id'] 		= Session::get('user_id_new');
		$request_payload['teacher_id'] 		= "";
		$request_payload['course_id'] 		= $request['course_course_id'];
		$request_payload['level_id'] 		= $request['course_level_id'];
		$request_payload['topic_id'] 		= $request['course_topic_id'];
		$request_payload['feedback'] 		= json_encode($array_data);
		$request_payload['type'] 			= $type;
		$request_payload['token_app_type'] 	= 'ieuk_new';
		$request_payload['token'] 			= Session::get('token');
		$endPoint = "add_course_feedback";
		$response = curl_post($endPoint, $request_payload);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200);
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200);
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>$response['message']], 200);
		}
	}
	public function add_feedbacks_facility(Request $request){
		$request = $request->all();
		foreach($request['user_answer'] as $data) {
			if(!isset($data['selection']) || empty($data['selection']))
			{
				$data['selection'] = "-1";
			}
			if(!isset($data['extra_text_new']) || empty($data['extra_text_new']))
			{
				$data['extra_text'] = "";
			}
			$array_data['user_answer'][] = $data;	 
		}
		foreach($request['other_question'] as $data) {
			$array_data['other_question'][] = $data;
		}
		$type = "";
		if($request['select_base'] == 4){
			$type = "facilities_feedback";
		}elseif($request['select_base'] == 5 ){
			$type = "init";
		}elseif($request['select_base'] == 14 ){
			$type = "facilities_feedback";
		}elseif($request['select_base'] == 15){
			$type = "mid";
		}elseif($request['select_base'] == 29){
			$type = "facilities_feedback";
		}else{
			$type = "end";
		}
		$request_payload = array();
		$request_payload['student_id'] 		= Session::get('user_id_new');
		$request_payload['teacher_id'] 		= "";
		$request_payload['course_id'] 		= $request['course_course_id'];
		$request_payload['level_id'] 		= $request['course_level_id'];
		$request_payload['topic_id'] 		= $request['course_topic_id'];
		$request_payload['feedback'] 		= json_encode($array_data);
		$request_payload['type'] 			= $type;
		$request_payload['token_app_type'] 	= 'ieuk_new';
		$request_payload['token'] 			= Session::get('token');
		$endPoint = "add_course_feedback";
		$response = curl_post($endPoint, $request_payload);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200);
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200);
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>$response['message']], 200);
		}
	}
	public function add_feedbacks_course_init_mid(Request $request){
		$request = $request->all();
		foreach($request['user_answer'] as $data) {
			if(!isset($data['selection']) || empty($data['selection'])) {
				$data['selection'] = "-1";
			}
			if(!isset($data['extra_text_new']) || empty($data['extra_text_new'])) {
				$data['extra_text'] = "";
			}
			$array_data['user_answer'][] = $data;	 
		}
		foreach($request['other_question'] as $data){
			$array_data['other_question'][] = $data;
		}
		$type = "";
		$userAnswerdata = array();
		$request_payload = array();
		$request_payload['student_id'] 		= Session::get('user_id_new'); 
		$request_payload['teacher_id'] 		= "";
		$request_payload['topic_id'] 		= $request['course_topic_id'];
		$request_payload['feedback_id'] 		= $request['feedback_id'];
		$request_payload['feedback'] 		= json_encode($array_data);
		$request_payload['type'] 			= $type;
		$request_payload['token_app_type'] 	= 'ieuk_new';
		$request_payload['submitted_by'] 	= 'student';
		$request_payload['token'] 			= Session::get('token');
		$endPoint = "add_course_feedback_new";
		$response = curl_post($endPoint, $request_payload);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200);
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200);
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>$response['message']], 200);
		}
	}
	public function add_ilps(Request $request){
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = $request->all();
		foreach($request['ilpCheckbox'] as $key=>$value){
			$skillData = strtolower(str_replace(" ","",$value));
			if(isset($request['skill_'.$skillData])){
				$subSkilldata[$value]['values'] = $request['skill_'.$skillData];
			}
		}
		$requestPayLoad['student_id'] = Session::get('user_id_new');
		$requestPayLoad['skill_area'] = json_encode($subSkilldata);
		$requestPayLoad['course_id'] = $request['course_id'];
		$requestPayLoad['level_id'] = $request['level_id'];
		$requestPayLoad['what_did_you_do'] = $request['What_did_you_do'];
		$requestPayLoad['how_did_this_help'] = $request['How_did_this_help_you'];
		$requestPayLoad['comments'] = $request['comments'];
		$requestPayLoad['score'] = $request['ilp_rate'];
		$requestPayLoad['total_score'] = 10;
		$requestPayLoad['ilp_id']= $request['ilp_id'];
		$requestPayLoad['token_app_type'] = "ieuk_new";
		$requestPayLoad['token'] = Session::get('token');
		if($request['deleteilpFlag']!=""){
			$requestPayLoad['is_delete'] = "true";
		}
		if(!empty($request['is_delete']) && $request['is_delete']==1 ){
				$requestPayload["is_delete"] =true;
		}
		$endPoint = "add_ilp_new";
		$response = curl_post($endPoint,$requestPayLoad);
		if(empty($response)){
			return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200);
		}elseif(isset($response['success']) && !$response['success']){
			return response()->json(['success'=>false,'message'=>$response['message']], 200);
		}elseif(isset($response['success']) && $response['success']){
			return response()->json(['success'=>true,'message'=>$response['message']], 200);
		}
	}
	public function notifications(Request $request) {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['notification_type'] = 'all';
	    $endPoint = "get_all_notifications";
	    $response = [];
	    $response = curl_get($endPoint,$request);
	    if(isset($response['result'])){
	    	 $response  =  $response['result'] ?? [];
	    }
	    // dd($response);
	    $alpha = array('A','B','C','D','E','F','G','H','I','J','K', 'L','M','N','O');
	    return view('practice.notif', compact('response','alpha'));
	}

	public function ugm_timetable(Request $request){
		$request = array();
		$request['id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$request['notification_type'] = 'all';
	    $endPoint = "get_user_timetable";
	    $response = [];
	    $response = curl_get($endPoint,$request);
	    if(isset($response['result'])){
	    	 $response  =  $response['result'] ?? [];
	    }
	    $rows = $response['data'];
	    $level = $response['level'];
	    $start_date = $response['start_date'];
        // dd($rows);
	    return view('practice.user_timetable', compact('rows','level','start_date'));
	}

	public function get_time_table(Request $request){
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
	    $endPoint = "get_class_timetable";
	    $timetable = [];
	    $class = [];
	    $response = curl_get($endPoint,$request);
	    if(isset($response['timetableData'])){
	    	 $timetable  =  $response['timetableData'] ?? [];
	    }
	    if(isset($response['class']) && !empty($response['class'])){
	    	 $class  =  $response['class'] ?? [];
	    }
	    $rnadNo   = rand();
	    $randomNo = $request['student_id'].$rnadNo;
	    return view('practice.get_time_table', compact('timetable','class','randomNo'));
 	}
     
    public function timetable_by_class(Request $request){
    	if(Session::get('user_id_new')==""){
			return redirect('/');
		}
        $records  = $request->all();
		$records['student_id'] = Session::get('user_id_new');
		$records['token_app_type'] = 'ieuk_new';
		$records['token'] = Session::get('token');
		$records['class_id'] = $records['class_id'] ?? '';
	    $endPoint = "get_class_timetable";
	    $timetable = [];
	    $class = [];
	    $response = curl_get($endPoint,$records);
	    if(isset($response['timetableData'])){
	    	 $timetable  =  $response['timetableData'] ?? [];
	    }
	    if(isset($response['class']) && !empty($response['class'])){
	    	 $class  =  $response['class'] ?? [];
	    }
	    $timetableRec = '';
		if (!empty($timetable) && isset($timetable['timetable'])) {
		    $timetablefile = $timetable['timetable'];
		    $timetableRec = '<div class="main__content main__content_full ieuk-fdbk px-3" style="text-align:center;height: 800px;"> <object data="https://s3.amazonaws.com/imperialenglish.co.uk/' . $timetable["timetable"] . '" type="application/pdf" width="70%" height="800px" /> <div class="col-12 col-sm-12 col-xl-12 mt-3 mb-5">
									<a href="https://s3.amazonaws.com/imperialenglish.co.uk/' . $timetable["timetable"] . '"  class="btn btn-primary update_profile_btn" target="_blank" id="update_profile_btn">Get Timetable</a>
								</div></object></div>
						    </div>';
		} else {
		    $timetableRec = '<div class=" w-100 norecorddata">
		                        <div class="main__content" id="image_class" style="display: block;">
		                            <div class="row text-center">
		                                <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
		                                    <img src="'.asset("public/images/no_record_found.gif").'" width="100%">
		                                    <p style="font-weight: 600;font-size: 20px;margin-left: 25px;">No Records Found</p>
		                                </div>
		                            </div>
		                        </div>
		                    </div>';
		}
		return response()->json(['success'=>true,'html'=> $timetableRec], 200);
    }

    public function readnotification(Request $request){
        $records = $request->all();
		$records['student_id'] = Session::get('user_id_new');
		$records['token_app_type'] = 'ieuk_new';
		$records['token'] = Session::get('token');
	    $endPoint = "read_notification";
	    $response = curl_post($endPoint,$records);
	    if($response['success'] == true){
		     return response()->json(['success'  => true,'notification_id' => $records['notification_id']]);
		}
		else{
		     return response()->json(['success'  => false,'notification_id' => $records['notification_id']]);	
		}
    }
	public function certificatedetails() {
		if(Session::get('user_id_new')==""){
			return redirect('/');
		}
		$request = array();
		$request['student_id'] = Session::get('user_id_new');
		$request['token_app_type'] = 'ieuk_new';
		$request['token'] = Session::get('token');
		$endPoint   =  "portfolio_cron";
		$response = curl_get($endPoint,$request);
		$instration = isset($response['page_info'])?$response['page_info']:[];
	    $award_arg = array();
	    $award_by_id = array();
		if(!empty($response['student']['award_details'])) {
			foreach($response['student']['award_details'] as $key => $value) {
				$award_arg[$value['award_id']]   = $value['award_id']; 
				$award_by_id[$value['award_id']] = $value;           
			}
		}
	    $student_name =  isset($response['student']['firstname'])?$response['student']['firstname'].' '.$response['student']['lastname']:'';
		return view('profile.certificate1', compact('award_arg','award_by_id','student_name','instration'));
	}
	public static function checkCertificateStatus($string) {
		$return = false;
		if(!empty($string)) {
			$str = strtolower($string);	
			if($str == 'pending ieuk verification' || $str == 'ieuk pending verification' || $str == 'Pending IEUK Verification') {
				$return = true;
			}
		}
		return $return;
	}
	public function viewFeedback(Request $request) {
		$request_data['feedback_id'] = $request->feedback_id;
		$endPoint = 'view-feedback';
		$response = curl_post($endPoint,$request_data);
		return response()->json(['success'  => true,'html' => $response['html']]);
	}

	public function translate(Request $request)
    {
        $data = $request->validate([
            'target'   => 'required|string',     // e.g. 'hi'
            'texts'    => 'required|array',
            'texts.*'  => 'required|string'
        ]);

        $target = strtolower($data['target']);
        $texts  = array_values($data['texts']); // reindex

        // Short-circuit to original if English
        if ($target === 'en') {
            return response()->json(['translations' => $texts]);
        }

        // 1) Try Google first if API key is present
        $googleKey = config('services.google_translate.key', env('GOOGLE_TRANSLATE_KEY'));
        if (!empty($googleKey)) {
            try {
                $translated = $this->googleTranslateBatch($texts, $target, $googleKey);
                if ($this->sameCount($texts, $translated)) {
                    return response()->json(['translations' => $translated]);
                }
            } catch (\Throwable $e) {
                Log::warning('Google Translate failed, falling back. '.$e->getMessage());
            }
        }

        // 2) Fallback to free MyMemory (with caching)
        $translated = $this->myMemoryTranslateBatch($texts, $target);

        return response()->json(['translations' => $translated]);
    }

    /** ---- Helpers ---- */

    /**
     * Google Translate (v2) batch.
     * Splits into chunks to stay safe; returns array of translated strings.
     */
    private function googleTranslateBatch(array $texts, string $target, string $apiKey): array
    {
        $out = [];
        // Google accepts multiple q[]=... values; keep chunks reasonable
        $chunks = array_chunk($texts, 90);
        foreach ($chunks as $chunk) {
            $resp = Http::timeout(12)
                ->asForm() // or ->acceptJson()->post with query; both work
                ->post('https://translation.googleapis.com/language/translate/v2', [
                    'key'      => $apiKey,
                    'target'   => $target,
                    'format'   => 'text',
                    // If you want auto source detection, omit 'source'
                    // 'source' => 'auto',
                    'q'        => $chunk, // multiple q[] supported
                ]);

            if ($resp->failed()) {
                throw new \RuntimeException('Google response failed: '.$resp->status());
            }

            $arr = $resp->json('data.translations');
            if (!is_array($arr) || count($arr) !== count($chunk)) {
                throw new \RuntimeException('Google response malformed.');
            }

            // Google may HTML-encode; decode entities for display
            foreach ($arr as $tr) {
                $out[] = html_entity_decode((string)($tr['translatedText'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: '';
            }
        }
        return $out;
    }

    /**
     * Free fallback: MyMemory (api.mymemory.translated.net).
     * Cached per (target|text) for 7 days.
     */
    private function myMemoryTranslateBatch(array $texts, string $target): array
    {
        return array_map(function (string $src) use ($target) {
            $key = 'tx:'.md5($target.'|'.$src);
            return Cache::remember($key, now()->addDays(7), function () use ($src, $target) {
                try {
                    $resp = Http::timeout(8)->get(
                        'https://api.mymemory.translated.net/get',
                        ['q' => $src, 'langpair' => 'auto|'.$target]
                    );
                    $txt = data_get($resp->json(), 'responseData.translatedText');
                    if (is_string($txt) && trim($txt) !== '') {
                        return $txt;
                    }
                } catch (\Throwable $e) {
                    Log::debug('MyMemory error: '.$e->getMessage());
                }
                return $src; // fallback to source if all else fails
            });
        }, $texts);
    }

    private function sameCount(array $a, array $b): bool
    {
        return count($a) === count($b);
    }
}