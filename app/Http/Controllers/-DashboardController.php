<?php
namespace App\Http\Controllers;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Validator;
use Session;
use Storage;
use Auth;
use PDF;

class DashboardController extends Controller {
     public function index_new() {}
     public function index() {
        
        if(isset($_GET['POPoo43']) && isset($_GET['QUWOI123skor']) && isset($_GET['1im3'])) {
            $sessionAll = Session::all();
            $urlData    = base64_decode($_GET['1im3']);
            $email      = base64_decode($_GET['QUWOI123skor']);
            $curtinme   = date("Y-m-d H:i:s");
            $newTime    = date("Y-m-d H:i:s",strtotime('+1 minutes ',strtotime($urlData)));
            if($curtinme >= $newTime){
                $status = 'Link Expire.';
                return redirect('/')->with(['errorstatus' => $status]);
            }
            $request = array();
            if (!isset($email) || empty($email)) {
                return response()->json(['success' => false, 'message' => 'Please add email.'], 200);
            }
            $request['id'] = $email;
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emails  = strtolower($email);
            }
            $request['id']                  = $emails;
            $request['token_login']         = true;
            $request['device_type']         = "web";
            $request['token_app_type']      = 'ieuk';
            $request['app_device_token']    = 'web';
            $request['flag']                = true;
            $endPoint                       = "student_login";
            $response = curl_post($endPoint, $request);
            if (empty($response)){
                return response()->json(['success' => false, 'message' => 'Something went wrong. Please try after some time.'], 200);
            }elseif (isset($response['success']) && !$response['success']){
                return response()->json(['success' => false, 'message' => $response['message']], 200);
            }
            elseif (isset($response['success']) && $response['success']) {
                $skillsdata = $response['result']['skills'];
                $skills = \Cache::rememberForever('skilldata', function () use($skillsdata) {
                   return $skillsdata;
                });
                if(!isset($response['result']['ethnicity']) || empty($response['result']['ethnicity'])){
                    $profileStatus = true;
                }
                if(!isset($response['result']['employment_status']) || empty($response['result']['employment_status'])){
                    $profileStatus = true;
                }
                if(!isset($response['result']['ability_status']) || empty($response['result']['ability_status'])){
                    $profileStatus = true;
                }
                Session::put('profile_status', 'completed');
                if(isset($profileStatus) && !$profileStatus){
                }else{
                    //Session::put('profile_status', 'pending');
                }
                Session::put('franchise_name', $response['result']['franchise_name']);
                Session::put('franchise_code', $response['result']['franchise_code']);
                Session::put('user_id_new', $response['result']['student_id']);
                Session::put('first_name', $response['result']['first_name']);
                Session::put('last_name', $response['result']['last_name']);
                Session::put('schedule_id', $response['result']['schedule_id']);
                Session::put('is_individual', $response['result']['is_individual']);
                Session::put('token', $response['result']['token_ieuk']);
                Session::put('topic_task_status', $response['result']['topic_task_status']);
                $logo_type_new      = isset($response['result']['logo_type'])?$response['result']['logo_type']:1;
                $logo_img_new       = (isset($response['result']['logo_img']) && $response['result']['logo_img']!="")?$response['result']['logo_img']:1;
                Session::put('logo_type_new', $logo_type_new);
                Session::put('logo_img_new', $logo_img_new);

                return redirect('/');
                return response()->json(['success' => true, 'message' => "You have been successfully logged in"], 200);
            }
        }
        // dd('wdw');
        if (Session::get('user_id_new')!="") {
            dd("Asdas");
            if(Session::get('profile_status') != "completed"){
                return redirect('/profile-create');
            }
            $request        = array('student_id' => Session::get('user_id_new'),'token' => Session::get('token'),'token_app_type' => 'ieuk_new');
            $endPoint       = "course_topic_list_new";
            $data           = curl_get($endPoint, $request);
            if(isset($data['invalid_token']) && $data['invalid_token']){
                \Session::flush();
                return redirect('/')->with('message',$data['message']);
            }
            $onlyCourse     = $data['new_result'];

            return view('dashboard.index', compact('onlyCourse'));
        }
        if(env('HIDE_FLAG') == "external"){
            return view('login.remove_login_info');
        }
        return view('login.login-new');
    }
    public function getTopicList(Request $request) {
        $coursid            = $request['coursid'];
        $expire_flag        = $request['expire_flag'];
        $level_id           = $request->level_id;
        $franchise_code     = Session::get('franchise_code');
        $topic_task_status  = Session::get('topic_task_status');
        //$topics = \Cache::remember("topic_course_".$level_id, 24*24*60, function() use($level_id,$request,$topic_task_status,$franchise_code){
            $data               = array('level_id' => $level_id,'franchise_code' => $franchise_code,'topic_task_status' => $topic_task_status,'student_id' => Session::get('user_id_new'),'token' => Session::get('token'),'token_app_type' => 'ieuk_new');
            $endPoint           = "course_topics";
          //  return curl_get($endPoint, $data);
        //});
        $topics = curl_get($endPoint, $data);
        

        $request        = array('student_id' => Session::get('user_id_new'),'token' => Session::get('token'),'token_app_type' => 'ieuk_new');
        $endPoint       = "course_topic_list_new";
        $data           = curl_get($endPoint, $request);
        $onlyCourse     = $data['new_result'];
        echo \View::make('login.topic_html',compact('topics','expire_flag','onlyCourse','coursid'))->render();
    }
    public function login_post_new(Request $request) {

        $profileStatus= '';
        $params = $request->all();
        $request = array();
        if (!isset($params['user_email']) || empty($params['user_email'])) {
            return response()->json(['success' => false, 'message' => 'Please add email.'], 200);
        }
        if (!isset($params['user_password']) || empty($params['user_password'])){
            return response()->json(['success' => false, 'message' => 'Please add password.'], 200);
        }
        $request['id'] = $params['user_email'];
        $email  = $params['user_email'];
        if (filter_var($params['user_email'], FILTER_VALIDATE_EMAIL)) {
            $email  = strtolower($params['user_email']);
        }
        $request['id']                  = $email;
        $request['password']            = $params['user_password'];
        $request['new_student_id']      = $params['new_student_id'] ?? '';
        $request['token_login']         = true;
        $request['token_app_type']      = 'ieuk';
        $request['app_device_token']    = 'web';
        $request['device_type']         = 'web';
        $endPoint                       = "student_login";
        // dd(json_encode($request));
        $response                       = curl_post($endPoint, $request);
        if(isset($response['invalid_token']) && $response['invalid_token']){
            \Session::flush();
            return redirect('/')->with('message',$response['message']);
        }
        if(empty($response)) {
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try after some time.','student_id_status' => false], 200);
        }elseif (isset($response['success']) && !$response['success']) {
            $studentNewIds = $response['student_ids'] ?? [];
            if(!empty($studentNewIds)){
                return response()->json(['success' => false,'studentNewIds'=> $studentNewIds,'message' => $response['message'],'student_id_status' => true], 200);
            }else{
                return response()->json(['success' => false, 'message' => $response['message'],'student_id_status' => false], 200);
            }
        }elseif (isset($response['success']) && $response['success']) {
            $skillsdata = $response['result']['skills'];
            $skills = \Cache::rememberForever('skilldata', function () use($skillsdata) {
               return $skillsdata;
            });
            if(!isset($response['result']['ethnicity']) || empty($response['result']['ethnicity'])){
                $profileStatus = true;
            }
            if(!isset($response['result']['employment_status']) || empty($response['result']['employment_status'])){
                $profileStatus = true;
            }
            if(!isset($response['result']['ability_status']) || empty($response['result']['ability_status'])){
                $profileStatus = true;
            }
            if(!$profileStatus){
                Session::put('profile_status', 'completed');
            }else{
                Session::put('profile_status', 'pending');
            }
            Session::put('franchise_id', $response['result']['franchise_id']);
            Session::put('franchise_code', $response['result']['franchise_code']);
            Session::put('franchise_name', $response['result']['franchise_name']);
            Session::put('user_id_new', $response['result']['student_id']);
            Session::put('first_name', $response['result']['first_name']);
            Session::put('last_name', $response['result']['last_name']);
            Session::put('token', $response['result']['token_ieuk']);
            Session::put('topic_task_status', $response['result']['topic_task_status']);
            Session::put('books', $response['result']['book']);
            Session::put('books_data', $response['books']);
            Session::put('login_email', $response['result']['email']);
            Session::put('schedule_id', $response['result']['schedule_id']);
            Session::put('is_individual', $response['result']['is_individual']);
            Session::put('topic_video_status', $response['result']['topic_video_status']);
            Session::put('level_no', $response['result']['level_no']);
            Session::put('task_video_status', $response['result']['task_video_status']);
            Session::put('languages', $response['result']['languages']);
            Session::put('ieuk_band', $response['result']['ieuk_band']);
            Session::put('ugm_course_id', $response['result']['ugm_course_id']);
            Session::put('course_start_date', $response['result']['course_start_date']);

            $logo_type_new      = isset($response['result']['logo_type'])?$response['result']['logo_type']:1;
            $logo_img_new       = (isset($response['result']['logo_img']) && $response['result']['logo_img']!="")?$response['result']['logo_img']:1;
            Session::put('logo_type_new', $logo_type_new);
            Session::put('logo_img_new', $logo_img_new);
            return response()->json(['success' => true, 'message' => "You have been successfully logged in",'profile_page'=>$profileStatus], 200);
        }
    }
    public function forgotpassword() {
        return view('login.forgotpassword');
    }
    public function doUpdateProfile(Request $request) {
        if(Session::get('user_id_new')==""){
            return redirect('/');
        }
        $request1 = array();
        $request1['student_id'] = Session::get('user_id_new');
        $request1['token_app_type'] = 'ieuk_new';
        $request1['token'] = Session::get('token');
        $request1['date_of_birth'] = $request['day'];
        $request1['ethnicity']=$request['ethnicity'] ?? '';
        $request1['gender']=$request['gender'];
        $request1['employment_status']=$request['employmentstatus'] ?? '';
        $request1['ability_status']=$request['abilitystatus'] ?? '';
        $request1['address']=$request['address'];
        $request1['country']=$request['country'];
        $request1['state']=$request['state'];
        $request1['city']=$request['city'];
        $request1['post_code']=$request['zipcode'];
        $request1['firstname']=$request['first_name'];
        $request1['lastname']=$request['last_name'];
        $request1['email']=$request['email'];
        $response = curl_post('updatestudent_new', $request1);
        if(isset($response['invalid_token']) && $response['invalid_token']){
            \Session::flush();
            return redirect('/')->with('message',$response['message']);
        }
        Session::put('profile_status', 'completed');
        return response()->json($response);
    }
    public function checkEmail(Request $request){
        $request1['email']=$request['email'];
        $request1['userid']=$request['userid'];
        $response = curl_get('checkfor_newemail', $request1);
        return json_encode($response);
    }
    public function forgotpassword_post(Request $request) {
        $params = $request->all();
        $request = array();
        if (!isset($params['user_email']) || empty($params['user_email'])) {
            return response()->json(['success' => false, 'message' => 'Please add email.'], 200);
        }
        $request['email'] = $params['user_email'];
        $request['new_student_id'] = $params['new_student_id'] ?? '';
        // $endPoint = "forgot_password";
        $endPoint = "student_forgot_password";
        $response = curl_post($endPoint, $request);

        if(isset($response['invalid_token']) && $response['invalid_token']){
            \Session::flush();
            return redirect('/')->with('message',$response['message']);
        }
        $studentNewIds = $response['student_ids'] ?? [];
        if(!empty($studentNewIds)){
            return response()->json(['success' => $response['success'], 'message' => $response['message'],'student_id_status' => true,'studentNewIds' => $studentNewIds], 200);
        }else{
            return response()->json(['success' => $response['success'], 'message' => $response['message'],'student_id_status' => false], 200);
        }
    }
    public function doLogout() {
        if(Session::get('user_id_new') != null ){
            $data['token_login']        =   Session::get('token');
            $data['token_app_type']     = 'ieuk_new';
            $data['student_id']         = Session::get('user_id_new');
            $response = curl_post('logout', $data);
            Session::flush();
            return redirect('/');
        } else {
            Session::flush();
            return redirect('/');
        }
    }
    public function resetAnswer(Request $request) {
        $request_data['student_id']     = Session::get('user_id_new');
        $request_data['practise_id']    = $request['reset_practice_id'];
        $endPoint = "student-practice-delete";
        $response = curl_get($endPoint, $request_data);
        if(isset($response['invalid_token']) && $response['invalid_token']){
            \Session::flush();
            return redirect('/')->with('message',$response['message']);
        }
        if(empty($response)){
            return response()->json(['success'=>false,'message'=>'Something went wrong. Please try after some time.'], 200);
        }elseif(isset($response['success']) && !$response['success']){
            return response()->json(['success'=>true,'message'=>$response['message']], 200);
        }else{
             return response()->json(['success'=>true,'message'=>'Done'], 200);
        }
    }
    public function getprogressreport() {
        if(Session::get('user_id_new')==""){
            return redirect('/');
        }
        $request = array();
        $request['student']      =   Session::get('user_id_new');
        $request['level_id']     =   Session('level_id');
        $request['student_id'] = Session::get('user_id_new');
        $request['token_app_type'] = 'ieuk_new';
        $request['token'] = Session::get('token');
        $endPoint  = "studentprogress";
        $response = curl_post($endPoint, $request);
        if(isset($response['invalid_token']) && $response['invalid_token']){
            \Session::flush();
            return redirect('/')->with('message',$response['message']);
        }
        $student_details = isset($response['student_details']) ? $response['student_details'] : array();
        $class_record    = isset($response['class_record']) ? $response['class_record'] : array();
        $course_progress_detail = array('total_submission'=>'', 'total_submission_pr'=>'', 'total_achievement'=>'', 'total_achievement_pr'=>'');
        if(isset($response['course_progress_detail'])){
             $course_progress_detail = $response['course_progress_detail'];
        }
        $progress_by_skill      = isset($response['progress_by_skill']) ? $response['progress_by_skill'] : array();
        return view('dashboard.progressreport',compact('student_details','class_record','course_progress_detail','progress_by_skill'));
    }
    public function workshops(){
        $request = array();
        $request['student']      =   Session::get('user_id_new');
        $request['level_id']     =   Session::get('level_id');
        $request['student_id'] = Session::get('user_id_new');
        $request['token_app_type'] = 'ieuk_new';
        $request['token'] = Session::get('token');
        $request['schedule_id'] = Session::get('schedule_id');
        $request['is_individual'] = Session::get('is_individual');
        if($request['is_individual'] != 1){
            return redirect('/')->with('message','Not found');
        }
        $endPoint  = "getCourseSchedule";
        $response  = curl_get($endPoint, $request);
        $data = $response['data'] ?? [];
        // dd($response);
        return view('dashboard.workshop',compact('data'));
    }
    public function student_progress(Request $request) {
        if(Session::get('user_id_new')){
            Session::forget('level_id');
            if(empty(Session::get('user_id_new'))) {
                 Session::flush();
                 return redirect('/');
            }
            Session::put('level_id', $_GET['level_id']);
            if(empty(Session('level_id'))) {
                return response()->json(['success' => false, 'message' => "report generated successfully"], 200);
            } else {
                return response()->json(['success' => true, 'message' => "please enter level id"], 200);
            }
        } else {
            $pageName="login_page";
            return view('login.login', compact('pageName'));
        }
    }
    // public function porfolio_assessment(Request $request) {
    //     if(Session::get('user_id_new') != null ){
    //         $student_id = Session::get('user_id_new');
    //         $token_ieuk = Session::get('token');
    //         $request    =  array();
    //         $request['student_id']          = Session::get('user_id_new');
    //         $request['token_app_type']      = 'ieuk_new';
    //         $request['token']               = Session::get('token');
    //         $endPoint                       = "portfolio_new";
    //         $response2                      = curl_get($endPoint , $request);
    //         $instration                     = isset($response2['page_info'])?$response2['page_info']:[];
    //         $courses                        = $response2['result'];
    //         return view('dashboard.protfolioassessment',compact('courses','instration'));
    //     } else {
    //         $pageName="login_page";
    //         return view('login.login', compact('pageName'));
    //     }
    // }
    public function porfolio_assessment(Request $request) {
        if(Session::get('user_id_new') != null ){
            $student_id = Session::get('user_id_new');
            $token_ieuk = Session::get('token');
            $request    =  array();
            $ugm_course_id = Session::get('ugm_course_id');
            $request['student_id']          = Session::get('user_id_new');
            $request['token_app_type']      = 'ieuk_new';
            $request['token']               = Session::get('token');
            $request['ugm_course_id']       = $ugm_course_id ?? '';
            $endPoint                       = ($ugm_course_id == '')?"portfolio_new":"portfolio_ugm";
            $response2                      = curl_get($endPoint , $request);

            if (!is_array($response2)) {
                $response2 = [];
            }

            if (isset($response2['invalid_token']) && $response2['invalid_token']) {
                \Session::flush();
                return redirect('/')->with('message', $response2['message'] ?? 'Session expired. Please login again.');
            }

            $instration                     = $response2['page_info'] ?? [];
            $courses                        = $response2['result'] ?? [];

            if($ugm_course_id == ''){
                return view('dashboard.protfolioassessment',compact('courses','instration'));
            }else{
                return view('dashboard.protfolioassessment_new',compact('courses','instration'));
            }
        } else {
            $pageName="login_page";
            return view('login.login', compact('pageName'));
        }
    }
    public function books(Request $request) {

        if(Session::get('user_id_new') != null ){
            $student_id = Session::get('user_id_new');
            $books = Session::get('books');
            $books_data = Session::get('books_data');
            // dd($books_data);
            if($books == "1"){
                return view('dashboard.books',compact('books','books_data'));
            }
        }
    }
    public function read(Request $request,$id) {
        if(Session::get('user_id_new') != null ){
            if($id!=""){
                $url = "";
                $books_data = Session::get('books_data');
                foreach($books_data as $key=>$data){
                    foreach($data['books'] as $book=>$bookdata){
                        if($id == $bookdata['_id']){
                            $url = $bookdata['url'];
                        }
                    }
                }
                return view('dashboard.readbooks',compact('url'));
            }


            $student_id = Session::get('user_id_new');
            $books = Session::get('books');
            $books_data = Session::get('books_data');
            // dd($books_data);
            if($books == "1"){
                return view('dashboard.readbooks',compact('books','books_data'));
            }
        }
    }
}

