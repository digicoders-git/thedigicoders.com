<?php
	
	defined("BASEPATH") or exit("Invalid Request");
	
	class V1 extends CI_Controller {
		
		public function __construct() {
			parent::__construct();
			$this->load->library('upload');
			// for api get 
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET");
		}
		
		
		public function Otp_less()
		{
			$mobile=$this->input->post('mobile');
			$email=$this->input->post('email');
			$username=$this->input->post('username');
			if(!empty($mobile) || !empty($email))
			{
				$check_user=$this->db->get_where('users',['email'=>$email,'mobile'=>$mobile]);
				if($check_user->num_rows()>0)
				{
					
					$output['res']='success';
					$output['msg']='login successful';
					$output['data']=$check_user->row();
					echo json_encode($output);
					
				}
				else
				{
					if($this->db->insert('users',['name'=>$username,'email'=>$email,'mobile'=>$mobile,'otp'=>'','is_status'=>'true','login_status'=>'otpless_login']))
					{
						
						$output['res']='success';
						$output['msg']='registration successful';
						echo json_encode($output);
					}
					else
					{
						$output['res']='error';
						$output['msg']='something went wrong';
						echo json_encode($output);
					}
				}
				
			}
		}
		
		public function sendSms($mobile,$msg)
		{
			// set app name as you required
			$app_name="TheDigiCoders-App";
			$message = (int) filter_var($msg, FILTER_SANITIZE_NUMBER_INT);
			// DLT Approved OTP SMS Template ID
			$template_id="1307164706435757762";
			// never change this sms template
			// Your OTP Code is 123456. Do not share it with anyone. From AppNameHere . #TeamDigiCoders 
			$message_template="Your OTP Code is ".$message.". Do not share it with anyone. From ".$app_name." . #TeamDigiCoders";
			
			// $authkey="370038AO99kWeNoe66b5e726P1";
			$authkey="370038A0uZ95VW69e71f07P1";
			$mobile="91".$mobile;  
			$final_message=urlencode($message_template);
			$sender="DIGICO";
			$route="4";
			$country="91"; 
			
			$curl = curl_init();
			curl_setopt_array($curl, array(
			CURLOPT_URL => "http://sms.digicoders.in/api/sendhttp.php?authkey=$authkey&mobiles=$mobile&message=$final_message&sender=$sender&route=$route&country=$country&unicode=1&response=json&DLT_TE_ID=".$template_id,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST =>"GET"
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			
			$result=json_decode($response);
			
			
			if($result->type=="success") {
				return true;
			}
			else {
				return false;
			}
		}
		
		
		public function printResponse($output) {
			header("Content-type: application/json");
			//echo json_encode([$output], JSON_UNESCAPED_SLASHES);
			echo json_encode($output, JSON_UNESCAPED_SLASHES);
		}
		
		
		public function index(){
			
			$output["result"]="success"; // success/error
			$output["message"]="API Called Successfully";
			$output["data"]=array();
			
			$this->printResponse($output);
	}

    public function Reviews()
    {
        $result = $this->db->order_by('id', 'desc')->get_where('review', array('status' => 'true'))->result();
        if (!empty($result)) {
            $output['result'] = 'success';
            $output['message'] = 'Reviews fetched successfully';
            $output['data'] = $result;
        } else {
            $output['result'] = 'error';
            $output['message'] = 'No reviews found';
            $output['data'] = array();
        }
        $this->printResponse($output);
    }
		
		
		public function showRecentPlacements() {
			
			$output["result"]="error";
			$output["message"]="Something went wrong";
			$output["data"]=array();
			
			$sql=$this->db->order_by("id", "DESC")->get_where("placement", array("status"=>"true"));
			
			if($sql->num_rows()>0) {
				
				$result=$sql->result();
				
				$output["result"]="success";
				$output["message"]="Placement Banners";
				$output["banner_base_url"]=base_url("public/uploads/placement/");
				$output["data"]=$result;
				
			}
			else
			{
				$output["result"]="error";
				$output["message"]="No Placement Banners Available";
				$output["data"]=array();
			}
			
			$this->printResponse($output);
			
		}
		
		public function showTopPlacements() {
			
			$output["result"]="error";
			$output["message"]="Something went wrong";
			$output["data"]=array();
			
			$sql=$this->db->get_where("placement", array("banner"=>"placement"));
			
			if($sql->num_rows()>0) {
				
				$result=$sql->result();
				
				$output["result"]="success";
				$output["message"]="Placement Banners";
				$output["banner_base_url"]=base_url("public/uploads/placement/");
				$output["data"]=$result;
				
			}
			else
			{
				$output["result"]="error";
				$output["message"]="No Placement Banners Available";
				$output["data"]=array();
			}
			
			$this->printResponse($output);
			
		}
		
		
		# Banner APi Start Here 
		public function Banner()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->order_by('id', 'DESC')->get('banner');
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$user->image = "https://thedigicoders.com/public/uploads/banner/".$user->image;
					$user->status = ($user->status == 'true' || $user->status === true || $user->status == '1') ? "1" : "0";
					$users[]=$user;
				}  
				$output['res'] = "success";
				$output['msg'] = "Banner's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Slider's not found";
			} 
			$this->printResponse($output);
			
		}
		# Banner APi End Here
		
		
		# Our Recent Placement APi Start Here 
		public function RecentPlacement()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from placement where status='true' order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->photo = "https://thedigicoders.com/public/uploads/placement/".$user->photo;
				}  
				$output['res'] = "success";
				$output['msg'] = "Our Recent Placement's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Our Recent Placement's not found";
			} 
			$this->printResponse($output);
			
		}
		# Our Recent Placement APi End Here
		
		
		
		# Our Recent Placement APi Start Here Only 10 
		public function RecentPlacementlimit10()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from placement where status='true' order by id DESC limit 10");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->photo = "https://thedigicoders.com/public/uploads/placement/".$user->photo;
				}  
				$output['res'] = "success";
				$output['msg'] = "Our Recent Placement's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Our Recent Placement's not found";
			} 
			$this->printResponse($output);
			
		}
		# Our Recent Placement APi End Here
		
		
		
		
		# Our Top Placement APi Start Here 
		public function TopPlacement()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from placement where banner='placement' order by id ASC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->photo = "https://thedigicoders.com/public/uploads/placement/".$user->photo;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Our Top Placement's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Our Top Placement's not found";
			} 
			$this->printResponse($output);
			
		}
		# Our Top Placement APi End Here
		
		
		
		# Our Top Placement APi Start Here Only 10
		public function TopPlacementlimit10()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from placement where banner='placement' order by id ASC limit 10");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->photo = "https://thedigicoders.com/public/uploads/placement/".$user->photo;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Our Top Placement's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Our Top Placement's not found";
			} 
			$this->printResponse($output);
			
		}
		# Our Top Placement APi End Here
		
		
		
		# Trending News APi Start Here 
		// public function TrendingNews()
		// {
		// $output['res'] = "error";
		// $output['msg'] = "error";
		// $output['data'] = []; 
		
		// $sel=$this->db->query("select * from trending order by id DESC");
		// $users=array();
		// if($sel->num_rows()>0)
		// { 
		// $users=array();
		// foreach($sel->result() as $user)
		// {
		// $users[]=$user;
		// $date1 = $user->date;
		
		// $date = date('d M,Y', strtotime($date1));
		// $user->date = $date;
		// $user->image = "https://thedigicoders.com/public/uploads/trending/".$user->image;
		// }  
		
		// $output['res'] = "success";
		// $output['msg'] = "Trending New's found";
		// $output['data'] = $users;
		// }
		// else
		// {
		// $output['res'] = "error";
		// $output['msg'] = "Trending New's not found";
		// } 
		// $this->printResponse($output);
		
		// }
		# Trending News APi End Here
		
		
		# Summer Training Api Start Here 
		public function SummerTraining()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from training where traning_type='summer' order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$user->image = "https://thedigicoders.com/public/uploads/training/".$user->image;
					$user->status = "1";
					$users[]=$user;
				}  
				$output['res'] = "success";
				$output['msg'] = "Summer Training's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Summer Training's not found";
			} 
			$this->printResponse($output);
			
		}
		# Summer Training Api End Here 		
		
		
		# Apprenticeship Placement APi Start Here 
		public function ApprenticeshipTraining()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from training where traning_type='apprenticeship' order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$user->image = "https://thedigicoders.com/public/uploads/training/".$user->image;
					$user->status = "1";
					$users[]=$user;
				}  
				$output['res'] = "success";
				$output['msg'] = "Apprenticeship's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Apprenticeship's not found";
			} 
			$this->printResponse($output);
			
		}
		
		public function Modal()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->order_by('id', 'DESC')->get_where('modal', array('status'=>'true'));
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$user->image = "https://thedigicoders.com/public/uploads/modal_images/".$user->image;
					$user->status = "1";
					$users[]=$user;
				}  
				$output['res'] = "success";
				$output['msg'] = "Modal's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Modal's not found";
			} 
			$this->printResponse($output);
			
		}
		# Apprenticeship Training Api End Here
		
		
		
		# Registraition Api Start  Here
		public function Signup()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
			if (empty($_POST) or empty($this->form_validation->run('Signup'))) 
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else 
			{
				$mobile=$this->input->post('mobile');
				$aResult1=0;
				if(!empty($this->input->post('email')))
				{
					$email=$this->input->post('email');
					$upres12 = $this->db->query("select * from users where email='$email'");
					$aResult1=$upres12->num_rows();
					$upres1=$upres12->row();
				}
				else 
				{
					$email = '';
				}
				$otp=rand(1000,9999);
				// $otp=1234;
				$saveData = [
				'name' => $this->input->post('name'),
				'mobile' => $this->input->post('mobile'),
				'email' => $email,
				'is_status' => 'false',
				'login_status' => 'normal_login',
				'otp' => $otp,
				'date' => date('Y-m-d')
				];
				
				$saveData = $this->security->xss_clean($saveData);
				$aResult = $this->db->query("select * from users where mobile='$mobile'");
				
				if ($aResult->num_rows()>0) 
				{
					$upres = $aResult->row();
					$output['res'] = 'success';
					$output['msg'] = 'This Mobile is already registered.';
					$output['data'] = $upres;
				}
				elseif ($aResult1 >0)
				{
					$output['res'] = 'success';
					$output['msg'] = 'This Email is already registered.';
					$output['data'] = $upres1;
				}
				else 
				{
					if ($this->db->insert('users', $saveData))
					{
						$this->sendSms($mobile,$otp);
						
						$upres = $this->db->get_where('users', ['mobile'=>$mobile])->result();
						$output['res'] = 'success';
						$output['msg'] = 'Registration is Successfull';
						$output['data'] = $upres;
					} 
					else 
					{	
						$output['res'] = 'error';
						$output['msg'] = 'Registration failed.';
					}
				}
			}
			$this->printResponse($output);
		}
		# Registraition Api End  Here
		
		
		# Registraition Api Start  Here
		public function verifyotp()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
			if (empty($_POST) or empty($this->form_validation->run('verifyotp'))) 
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else 
			{
				$mobile = $this->input->post('mobile');
				$otp = $this->input->post('otp');
				
				$wheredata = array('mobile' => $mobile);
				$result = $this->db->where($wheredata)->get('users');
				if ($result->num_rows()) 
				{
					$values = $result->row();
					if ($values->otp == $otp) 
					{
						$this->db->where('mobile', $values->mobile)->update('users', ['otp' => $otp,'is_status'=>'true']);
						// $users = $this->db->get_where('users', ['mobile'=>$mobile])->result();
						if(!empty($values->image))
						{
							$values->image = "https://thedigicoders.com/public/uploads/profile_photo/".$values->image;
						}
						
						$output['res'] = 'success';
						$output['msg'] = 'OTP Successfully Verified';
						$output['data'] = $values;
					} 
					else 
					{
						$output['res'] = 'error';
						$output['msg'] = 'Invalid OTP';
					}
				} 
				else 
				{
					$output['res'] = 'error';
					$output['msg'] = 'Invalid Mobile No';
				}
			}
			$this->printResponse($output);
		}
		# Registraition Api End  Here

		public function send_html_email()
		{
			// Allow CORS for external API clients
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: POST, OPTIONS");
			header("Access-Control-Allow-Headers: Content-Type, Authorization");
			
			if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
				exit(0);
			}

			// Read JSON input or fallback to POST inputs
			$raw_input = file_get_contents('php://input');
			$json_data = json_decode($raw_input, true);

			$to = isset($json_data['to']) ? $json_data['to'] : $this->input->post('to');
			$subject = isset($json_data['subject']) ? $json_data['subject'] : $this->input->post('subject');
			$html_content = isset($json_data['html_content']) ? $json_data['html_content'] : $this->input->post('html_content');
			$from_name = isset($json_data['from_name']) ? $json_data['from_name'] : $this->input->post('from_name');

			if (empty($to) || empty($subject) || empty($html_content)) {
				$output['res'] = 'error';
				$output['msg'] = 'Missing parameters. Please provide: to, subject, and html_content.';
				$this->printResponse($output);
				return;
			}

			if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
				$output['res'] = 'error';
				$output['msg'] = 'Invalid recipient email address.';
				$this->printResponse($output);
				return;
			}

			// Send Email using centralized SMTP config
			$this->load->library('email');
			$this->config->load('email', TRUE);
			$email_config = $this->config->item('email');
			
			$this->email->initialize($email_config);

			$sender_name = !empty($from_name) ? $from_name : 'DigiCoders';
			$this->email->from($email_config['smtp_user'], $sender_name);
			$this->email->to($to);
			$this->email->subject($subject);

			if (strpos($html_content, '<!DOCTYPE html>') === false && strpos($html_content, '<html') === false) {
				$this->load->helper('email_template');
				$html_content = render_digicoders_master_template($sender_name, 'Official Notification', $html_content);
			}

			$this->email->message($html_content);

			// Track temporary files created for email attachment to delete after sending
			$temp_files_to_clean = array();

			// 1. Process Direct File Uploads via $_FILES (Multipart FormData)
			if (!empty($_FILES)) {
				foreach ($_FILES as $file_key => $file_info) {
					if (is_array($file_info['name'])) {
						// Multiple files under array field name
						for ($i = 0; $i < count($file_info['name']); $i++) {
							if (isset($file_info['error'][$i]) && $file_info['error'][$i] === UPLOAD_ERR_OK && !empty($file_info['tmp_name'][$i])) {
								$this->email->attach($file_info['tmp_name'][$i], 'attachment', $file_info['name'][$i]);
							}
						}
					} else {
						// Single file upload
						if (isset($file_info['error']) && $file_info['error'] === UPLOAD_ERR_OK && !empty($file_info['tmp_name'])) {
							$this->email->attach($file_info['tmp_name'], 'attachment', $file_info['name']);
						}
					}
				}
			}

			// 2. Process Base64 Encoded Attachment string
			$attachment_base64 = isset($json_data['attachment_base64']) ? $json_data['attachment_base64'] : $this->input->post('attachment_base64');
			$attachment_name = isset($json_data['attachment_name']) ? $json_data['attachment_name'] : $this->input->post('attachment_name');

			if (!empty($attachment_base64)) {
				if (preg_match('/^data:([^;]+);base64,(.*)$/s', $attachment_base64, $matches)) {
					$base64_data = $matches[2];
				} else {
					$base64_data = $attachment_base64;
				}

				$decoded_data = base64_decode($base64_data);
				if ($decoded_data !== false) {
					$temp_filename = !empty($attachment_name) ? $attachment_name : 'attachment_' . time();
					$temp_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR;
					$temp_path = $temp_dir . time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $temp_filename);

					if (file_put_contents($temp_path, $decoded_data) !== false) {
						$this->email->attach($temp_path, 'attachment', $temp_filename);
						$temp_files_to_clean[] = $temp_path;
					}
				}
			}

			// 3. Process Remote File URL or Local File Path Attachment
			$file_url = isset($json_data['file_url']) ? $json_data['file_url'] : $this->input->post('file_url');
			$file_path_input = isset($json_data['file_path']) ? $json_data['file_path'] : $this->input->post('file_path');

			if (!empty($file_url)) {
				$url_content = @file_get_contents($file_url);
				if ($url_content !== false) {
					$url_filename = !empty($attachment_name) ? $attachment_name : basename(parse_url($file_url, PHP_URL_PATH));
					if (empty($url_filename)) {
						$url_filename = 'attachment_' . time();
					}
					$temp_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR;
					$temp_path = $temp_dir . time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $url_filename);

					if (file_put_contents($temp_path, $url_content) !== false) {
						$this->email->attach($temp_path, 'attachment', $url_filename);
						$temp_files_to_clean[] = $temp_path;
					}
				}
			} elseif (!empty($file_path_input) && file_exists($file_path_input)) {
				$custom_name = !empty($attachment_name) ? $attachment_name : basename($file_path_input);
				$this->email->attach($file_path_input, 'attachment', $custom_name);
			}

			if ($this->email->send()) {
				$output['res'] = 'success';
				$output['msg'] = 'Email sent successfully.';
			} else {
				$output['res'] = 'error';
				$output['msg'] = 'Failed to send email.';
				// Optional debugging log info if they need it
				log_message('error', 'API Email send failed. Debugger info: ' . $this->email->print_debugger(array('headers', 'subject', 'body')));
			}

			// Clean up temporary files
			foreach ($temp_files_to_clean as $temp_file) {
				if (file_exists($temp_file)) {
					@unlink($temp_file);
				}
			}

			$this->printResponse($output);
		}
		
		
		# ResendOtp Api Start  Here
		public function resendotp()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
			if (empty($_POST) or empty($this->form_validation->run('resendotp'))) {
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else 
			{
				$mobile = $this->input->post('mobile');
				$otp = rand(1000,9999);
				// $otp =1234;
				
				$wheredata = array('mobile' => $mobile);
				$result = $this->db->where($wheredata)->get('users');
				if ($result->num_rows())
				{
					$values = $result->row();
					$this->db->where('mobile', $values->mobile)->update('users', ['otp' => $otp]);
					
					$this->sendSms($mobile,$otp);
					
					$output['res'] = 'success';
					$output['msg'] = 'Otp Resend Successfully';
					
				}
				else 
				{
					$output['res'] = 'error';
					$output['msg'] = 'Invalid Resend Otp';
				}
			}
			$this->printResponse($output);
		}
		# ResendOtp Api End  Here
		
		
		# Login Api Start  Here
		public function UserLogin()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
			$output['data'] = []; 
			if (empty($_POST) or empty($this->form_validation->run('UserLogin')))
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else
			{
				$mobile = $this->input->post('mobile');
				$result = $this->db->where(['mobile' => $mobile])->get('users');
				if ($result->num_rows()) 
				{
					$values = $result->row();
					if($values->mobile==$mobile)
					{
				        $otp=rand(1000,9999);
				        // $otp=1234;
						$this->sendSms($mobile,$otp);
						
						$this->db->set(['otp'=>$otp])->where('mobile',$mobile)->update('users');
						$upres = $this->db->get_where('users', ['mobile'=>$mobile])->result();
						$output['res'] = 'success';
						$output['msg'] = 'Logged In';
						$output['data'] = $upres;
					}
					else
					{
						$output['res'] = 'error';
						$output['msg'] = 'LoggedIn Failed';
					}
				} 
				else
				{
					$output['res'] = 'error';
					$output['msg'] = 'This mobile is not registered.';
				}
			}
			$this->printResponse($output);
		}
		# Login Api End  Here
		
		# GoogleLogin Api Start  Here
		public function GoogleLogin(){
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = [];
			
			if (empty($_POST) or empty($this->form_validation->run('GoogleLogin'))) 
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else 
			{
				
				$email=$this->input->post('email');
				$name=$this->input->post('name');
				$token=$this->input->post('token');
				
				$get=$this->db->query("select * from users where name='$name' or email='$email'");
				if($get->num_rows())
				{
					// if($this->db->where($whereData)->update('users',['token'=>$this->input->post('token')]))
					if($this->db->query("UPDATE `users` SET `token`='$token' WHERE name='$name' AND email='$email'"))
					{
						$upres = $this->db->get_where('users', ['email'=>$this->input->post('email')])->row();
						
						if(!empty($upres->image))
						{
							$upres->image = "https://thedigicoders.com/public/uploads/profile_photo/".$upres->image;
						}
						
						$output['res'] = 'success';
						$output['msg'] = 'Logged In';
						$output['data'] = $upres;
					}
					else
					{
						$output['res']='error';
						$output['msg'] = 'Login Failed';
					}
				}
				else
				{
					// if($this->db->insert('users',['login_status' =>'google_login','email'=>$this->input->post('email'),'name'=>$this->input->post('name'),'token'=>$this->input->post('token'),'date'=>date('Y-m-d')]))
					if($this->db->insert('users',['login_status' =>'google_login','email'=>$this->input->post('email'),'name'=>$this->input->post('name'),'token'=>$this->input->post('token'),'date'=>date('Y-m-d'),'otp' => '1234',]))
					{
						$id = $this->db->insert_id();
						$upres = $this->db->get_where('users', ['id'=>$id])->row();
						$output['res'] = 'success';
						$output['msg'] = 'Logged In';
						$output['data'] = $upres;
					}
					else
					{
						$output['res']='error';
						$output['msg'] = 'Login Failed';
					}
				}
			}
			$this->printResponse($output);
		}
		# GoogleLogin Api End  Here
		
		# Course Api Start Here
		public function Course()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from subject order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/subject/".$user->image;
				}  
				$output['res'] = "success";
				$output['msg'] = "Course's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Course's not found";
			} 
			$this->printResponse($output);
			
		}
		
		# Course Api End Here
		
		
		# Semester Api Start Here
		
		public function Semester()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
			$output['data'] = []; 
			if (empty($_POST) or empty($this->form_validation->run('Semester')))
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else
			{
				$subject_id = $this->input->post('subject_id');
				$sel = $this->db->where(['subject_id' => $subject_id])->get('semester');
				$users=array();
				if($sel->num_rows()>0)
				{ 
					$users=array();
					foreach($sel->result() as $user)
					{
						$users[]=$user;
						$user->image = "https://thedigicoders.com/public/uploads/semester/".$user->image;
					}  
					$output['res'] = "success";
					$output['msg'] = "Semester's found";
					$output['data'] = $users;
				}
				else 
				{
					$output['res'] = "error";
					$output['msg'] = "Semester's Not found";
				}
			}
			$this->printResponse($output);
		}
		
		# Semester Api End Here
		
		# Category Api Start Here
		public function Category()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
			$output['data'] = []; 
			if (empty($_POST) or empty($this->form_validation->run('Category')))
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else
			{
				$subject_id = $this->input->post('subject_id');
				$semester_id = $this->input->post('semester_id');
				$sel = $this->db->where(['subject_id' => $subject_id,'semester_id' => $semester_id])->get('paper_category');
				$users=array();
				if($sel->num_rows()>0)
				{
					$users=array();
					foreach($sel->result() as $user)
					{
						$users[]=$user;
						$user->image = "https://thedigicoders.com/public/uploads/paper_category/".$user->image;
					}  
					$output['res'] = "success";
					$output['msg'] = "Categorie's found";
					$output['data'] = $users;
				}
				else 
				{
					$output['res'] = "error";
					$output['msg'] = "Categorie's Not found";
				}
			}
			$this->printResponse($output);
		}
		
		# Category Api End Here
		
		
		# Technology Api Start Here
		public function Technology()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
			$output['data'] = []; 
			if (empty($_POST) or empty($this->form_validation->run('Technology')))
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else
			{
				$subject_id = $this->input->post('subject_id');
				$semester_id = $this->input->post('semester_id');
				$category_id = $this->input->post('category_id');
				$sel = $this->db->where(['subject_id' => $subject_id,'semester_id' => $semester_id,'category_id' => $category_id])->get('technology');
				$users=array();
				if($sel->num_rows()>0)
				{
					$users=array();
					foreach($sel->result() as $user)
					{
						$users[]=$user;
						$user->image = "https://thedigicoders.com/public/uploads/technology/".$user->image;
					}  
					$output['res'] = "success";
					$output['msg'] = "Technologie's found";
					$output['data'] = $users;
				}
				else 
				{
					$output['res'] = "error";
					$output['msg'] = "Technologie's Not found";
				}
			}
			$this->printResponse($output);
		}
		# Technology Api End Here
		
		
		# Technology Pdf Api Start Here
		public function TechnologyPdf()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
			$output['data'] = []; 
			if (empty($_POST) or empty($this->form_validation->run('TechnologyPdf')))
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else
			{
				$subject_id = $this->input->post('subject_id');
				$semester_id = $this->input->post('semester_id');
				$category_id = $this->input->post('category_id');
				$technology_id = $this->input->post('technology_id');
				
				$userid = $this->input->post('user_id');
				
				$sel = $this->db->where(['subject_id' => $subject_id,'semester_id' => $semester_id,'category_id' => $category_id,'technology_id' => $technology_id])->get('technology_pdf');
				$users=array();
				if($sel->num_rows()>0)
				{
					$users=array();
					foreach($sel->result() as $user)
					{
						$id = $user->id;
						$users[]=$user;
						
						// $user->pdf_url = "https://thedigicoders.com/public/uploads/technology_pdf/".$user->image;
						
						
						$icon = $user->image; 
						$user->pdf_url = base_url('pdf_viewer/web/viewer.php?url=') . base_url('public/uploads/technology_pdf/').$icon; 
						$user->webpdfurl = base_url('public/uploads/technology_pdf/').$icon;
						// end here  
						
						
						
						$Pdf = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='Pdf'");
						if(!empty($Pdf->num_rows()>0))
						{
							$wishlist_status = "true";
						}
						else 
						{
							$wishlist_status = "false";
						}
						$user->wishlist_status= $wishlist_status;
					}  
					$output['res'] = "success";
					$output['msg'] = "Technologie's Pdf found";
					$output['data'] = $users;
				}
				else 
				{
					$output['res'] = "error";
					$output['msg'] = "Technologie's Pdf Not found";
				}
			}
			$this->printResponse($output);
		}
		# Technology Pdf Api End Here
		
		
		
		# Author Api Start Here
		public function Author()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from authors order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/authors/".$user->image;
				}  
				$output['res'] = "success";
				$output['msg'] = "Author's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Author's not found";
			} 
			$this->printResponse($output);
			
		}
		# Author Api End Here
		
		
		#  Trending News Api Start Here
		public function TrendingNews()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
            $userid = $this->input->post('user_id');
			
			$sel=$this->db->query("select * from trending order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$id = $user->id;
					
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname= $authordata->name;
					$authormedia= $authordata->media;
					$authorimg= $authordata->image;
					
					$News = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='News'");
					if(!empty($News->num_rows()>0))
					{
						$wishlist_status = "true";
					}
					else 
					{
						$wishlist_status = "false";
					}
					$user->wishlist_status= $wishlist_status;
					
					$user->authorname=$authorname;
					$user->authormedia=$authormedia;
					$user->authorimage= "https://thedigicoders.com/public/uploads/authors/".$authorimg;
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/trending/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Trending's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending's not found";
			} 
			$this->printResponse($output);
			
		}
		# Trending News Limit  Api End Here
		
		
		#  Trending News Api Start Here
		public function TrendingNewsLimit10()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
            $userid = $this->input->post('user_id');
            $limit = $this->input->post('limit');
			$displayed_limit = $limit*2;
			$sel=$this->db->query("select * from trending order by id DESC limit $displayed_limit");
			
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$id = $user->id;
					
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname= $authordata->name;
					$authormedia= $authordata->media;
					$authorimg= $authordata->image;
					
					$News = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='News'");
					if(!empty($News->num_rows()>0))
					{
						$wishlist_status = "true";
					}
					else 
					{
						$wishlist_status = "false";
					}
					$user->wishlist_status= $wishlist_status;
					
					$user->authorname=$authorname;
					$user->authormedia=$authormedia;
					$user->authorimage= "https://thedigicoders.com/public/uploads/authors/".$authorimg;
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/trending/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Trending's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending's not found";
			} 
			$this->printResponse($output);
			
		}
		# Trending News  Limit  Api End Here
		
		
		
		
		
		
		#  Trending News Api Start Here
		public function TrendingNewsLimit()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
            $userid = $this->input->post('user_id');
            $limit = $this->input->post('limit');
			$recordsToSkip = ($limit - 1) * 2;
			$sel = $this->db->order_by('id', 'DESC')->limit(2, $recordsToSkip)->get('trending');
			
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$id = $user->id;
					
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname= $authordata->name;
					$authormedia= $authordata->media;
					$authorimg= $authordata->image;
					
					$News = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='News'");
					if(!empty($News->num_rows()>0))
					{
						$wishlist_status = "true";
					}
					else 
					{
						$wishlist_status = "false";
					}
					$user->wishlist_status= $wishlist_status;
					
					$user->authorname=$authorname;
					$user->authormedia=$authormedia;
					$user->authorimage= "https://thedigicoders.com/public/uploads/authors/".$authorimg;
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/trending/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Trending's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending's not found";
			} 
			$this->printResponse($output);
			
		}
		# Trending News  Limit  Api End Here
		
		
		
		
		
		
		
		# Trending News FullView Api Start Here
		public function TrendingNewsfullview()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
            $userid = $this->input->post('user_id');
            $tnewsid = $this->input->post('tnewsid');
			
			$sel=$this->db->query("select * from trending where id='$tnewsid'");
			if($sel->num_rows()>0)
			{ 
				$user = $sel->row();
				
				$id = $user->id;
				
				$authorid = $user->author_id;
				$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
				$authorname= $authordata->name;
				$authormedia= $authordata->media;
				$authorimg= $authordata->image;
				
				$user->image= "https://thedigicoders.com/public/uploads/trending/".$user->image;
				
				$News = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='News'");
				if(!empty($News->num_rows()>0))
				{
					$wishlist_status = "true";
				}
				else 
				{
					$wishlist_status = "false";
				}
				$user->wishlist_status= $wishlist_status;
				
				$user->authorname=$authorname;
				$user->authormedia=$authormedia;
				$user->authorimage= "https://thedigicoders.com/public/uploads/authors/".$authorimg;
				
				
				$output['res'] = "success";
				$output['msg'] = "Trending News's fullview found";
				$output['data'] = [$user];
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending News's fullview fot found";
			} 
			$this->printResponse($output);
			
		}
		# Trending News FullView Api End Here
		
		# Team APi Start Here
		public function Team()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from expert where status='true' order by id ASC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/expert/".$user->image;
				}  
				$output['res'] = "success";
				$output['msg'] = "Team's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Team's not found";
			} 
			$this->printResponse($output);
			
		}
		# Team Api End Here
		
		
		
		
		#  Recommended Videos Api Start Here
		public function RecommendedVideoslimit10()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			// $sel=$this->db->query("select * from manage_videos where video_type='Recommended Videos' order by id DESC limit 10");
			$sel=$this->db->query("select * from technology_videos where video_type='Recommended Videos' order by id DESC limit 10");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					// $id = $user->id;
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname = "";
					if (!empty($authordata)) {
						$authorname = $authordata->name;
					}
					$user->authorname = $authorname;
					
					// $viewcount=$user->count;
					// $st = '1';
					// $viewcount=$st+$viewcount;
					
					// $count = $this->db->query("update manage_videos set count='$viewcount' where id='$id' ");
					$users[]=$user;
					// $user->image = "https://thedigicoders.com/public/uploads/manage_videos/".$user->image;
					$user->image = "https://thedigicoders.com/public/uploads/technology_videos/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Recommended Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Recommended Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Recommended Videos Api End Here
		
		
		
		// public function RecommendedVideos()
		public function SeeAllVideos()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$video_type = $this->input->post('video_type');
			// Recommended Videos
			$sel=$this->db->query("select * from technology_videos where video_type='$video_type' order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname = "";
					if (!empty($authordata)) {
						$authorname = $authordata->name;
					}
					$user->authorname = $authorname;
					
					$users[]=$user;
					// $user->image = "https://thedigicoders.com/public/uploads/manage_videos/".$user->image;
					$user->image = "https://thedigicoders.com/public/uploads/technology_videos/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Recommended Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Recommended Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Recommended Videos Api End Here
		
		#  Popular Videos Api Start Here
		public function PopularVideoslimit10()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			// $sel=$this->db->query("select * from manage_videos where video_type='Popular Videos' order by id DESC limit 10");
			$sel=$this->db->query("select * from technology_videos where video_type='Popular Videos' order by id DESC limit 10");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname = "";
					if (!empty($authordata)) {
						$authorname = $authordata->name;
					}
					$user->authorname = $authorname;
					
					$users[]=$user;
					// $user->image = "https://thedigicoders.com/public/uploads/manage_videos/".$user->image;
					$user->image = "https://thedigicoders.com/public/uploads/technology_videos/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Popular Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Popular Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Popular Videos Api End Here
		
		
		
		
		#  Popular Videos Api Start Here
		// public function PopularVideos()
		// {
		// $output['res'] = "error";
		// $output['msg'] = "error";
		// $output['data'] = []; 
		
		// $sel=$this->db->query("select * from manage_videos where video_type='Popular Videos' order by id DESC");
		// $users=array();
		// if($sel->num_rows()>0)
		// { 
		// $users=array();
		// foreach($sel->result() as $user)
		// {
		// $authorid = $user->author_id;
		// $authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
		// $authorname= $authordata->name;
		// $user->authorname=$authorname;
		
		// $users[]=$user;
		// $user->image = "https://thedigicoders.com/public/uploads/manage_videos/".$user->image;
		// }  
		
		// $output['res'] = "success";
		// $output['msg'] = "Popular Videos's found";
		// $output['data'] = $users;
		// }
		// else
		// {
		// $output['res'] = "error";
		// $output['msg'] = "Popular Videos's not found";
		// } 
		// $this->printResponse($output);
		
		// }
		# Popular Videos Api End Here
		
		
		
		#  Recommended Videos full view  Api Start Here
		// public function Recommendedfullview()
		public function Videofullview()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
            $videoid = $this->input->post('videoid');
            $userid = $this->input->post('user_id');
			
			$sel=$this->db->query("select * from manage_videos where id='$videoid'");
			
			if($sel->num_rows()>0)
			{ 
				
				$data = $sel->row();
				
				$id = $data->id;
				$authorid = $data->author_id;
				$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
				$authorname= $authordata->name;
				$data->authorname=$authorname;
				
				$Video = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='Video'");
				if(!empty($Video->num_rows()>0))
				{
					$wishlist_status = "true";
				}
				else 
				{
					$wishlist_status = "false";
				}
				
				$data->wishlist_status= $wishlist_status;
				
				$output['res'] = "success";
				$output['msg'] = "Videos's fullview found";
				$output['data'] = [$data];
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Videos's fullview fot found";
			} 
			$this->printResponse($output);
		}
		# Recommended Videos full view Api End Here
		
		
		
		
		
		
		
		
		
		
		#  Popularfullview Videos full view  Api Start Here
		// public function Popularfullview()
		// {
		// $output['res'] = "error";
		// $output['msg'] = "error";
		// $output['data'] = []; 
		// $popid = $this->input->post('popid');
		// $sel=$this->db->query("select * from manage_videos where video_type='Popular Videos' && id='$popid'");
		
		// if($sel->num_rows()>0)
		// { 
		// $data = $sel->row();
		// $output['res'] = "success";
		// $output['msg'] = "Popular Videos's fullview found";
		// $output['data'] = [$data];
		// }
		// else
		// {
		// $output['res'] = "error";
		// $output['msg'] = "Popular Videos's fullview fot found";
		// } 
		// $this->printResponse($output);
		
		// }
		# Recommended Videos full view Api End Here
		
		
		
		# Trending Videos Api Start Here
		public function TrendingVideoslimit10()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from trending_videos order by id DESC limit 10");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname= $authordata->name;
					$user->authorname=$authorname;
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/trending_videos_image/".$user->image;
					$user->url = "https://thedigicoders.com/public/uploads/trending_videos/".$user->url;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Trending Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Trending Videos Api End Here
		
		
		# Trending Videos Api Start Here
		public function TrendingVideos()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from trending_videos order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname= $authordata->name;
					$user->authorname=$authorname;
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/trending_videos_image/".$user->image;
					$user->url = "https://thedigicoders.com/public/uploads/trending_videos/".$user->url;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Trending Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Trending Videos Api End Here
		
		
		#  Trending fullview Videos full view  Api Start Here
		public function Trendingfullview()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            $tid = $this->input->post('tid');
			$sel=$this->db->query("select * from trending_videos where id='$tid'");
			
			if($sel->num_rows()>0)
			{ 
				$data = $sel->row();
				$output['res'] = "success";
				$output['msg'] = "Trending Videos's fullview found";
				$output['data'] = [$data];
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Trending Videos's fullview fot found";
			} 
			$this->printResponse($output);
			
		}
		# Trending Videos full view Api End Here
		
		
		
		
		# Technology Category Videos Api Start Here
		public function TechnologyCategoryVideos()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from technology_category order by id ASC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$id = $user->id;
					// $countdata =$this->db->query("select * from technology_videos where technology_category_id='$id'")->num_rows();
					$countdata =$this->db->query("select * from technology_videos where technology_category_id='$id' AND video_type='Technology Videos'")->num_rows();
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/technology_category/".$user->image;
					if(!empty($countdata))
					{
						$user->countdata = $countdata;
					}
					else 
					{
						$user->countdata = 0;
					}
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Technology Category Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Technology Category Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Technology Category Videos Api End Here
		
		
		
		#  Technology Video fullview Videos Api Start Here
		public function TechnologyVideos()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$tcid = $this->input->post('tcid');
			$video_type = $this->input->post('video_type');
			
			$sel=$this->db->query("select * from technology_videos where technology_category_id='$tcid' AND  video_type='$video_type' order by id ASC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$authorid = $user->author_id;
					$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
					$authorname= ($authordata) ? $authordata->name : 'N/A';
					$user->authorname=$authorname;
					
					$tcidd = $user->technology_category_id;
					$techcatdata = $this->db->get_where('technology_category',array('id'=>$tcidd))->row();
					$techcatname= ($techcatdata) ? $techcatdata->course : 'N/A';
					$user->techcatname=$techcatname;
					
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/technology_videos/".$user->image;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Technology  Videos's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Technology Videos's not found";
			} 
			$this->printResponse($output);
			
		}
		# Technology Video fullview Videos Api End Here
		
		
		#  Technology  fullview Videos full view  Api Start Here
		public function Technologyvideofullview()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            $videoid = $this->input->post('videoid');
            $userid = $this->input->post('user_id');
			$sel=$this->db->query("select * from technology_videos where id='$videoid'");
			
			if($sel->num_rows()>0)
			{ 
				$user = $sel->row();
				
				// Access Control Check
				if ($user->video_cost_type == 'Paid') {
					if (empty($userid)) {
						$output['res'] = "error";
						$output['msg'] = "This is a paid video. Please login to view.";
						$this->printResponse($output);
						return;
					}
					
					$user_check = $this->db->get_where('users', ['id' => $userid])->row();
					if (!$user_check || $user_check->status != 1) {
						$output['res'] = "error";
						$output['msg'] = "You are not authorized to view this paid video. Please contact admin.";
						$this->printResponse($output);
						return;
					}
				}

				$id = $user->id;
				
				$authorid = $user->author_id;
				$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
				$authorname= $authordata->name;
				$user->authorname=$authorname;
				
				$Video = $this->db->query("select * from wishlist where user_id='$userid' AND video_id='$id' AND type='Video'");
				if(!empty($Video->num_rows()>0))
				{
					$wishlist_status = "true";
				}
				else 
				{
					$wishlist_status = "false";
				}
				
				$user->wishlist_status= $wishlist_status;
				
				
				
				$tcidd = $user->technology_category_id;
				$techcatdata = $this->db->get_where('technology_category',array('id'=>$tcidd))->row();
				$techcatname= $techcatdata->course;
				$user->techcatname=$techcatname;
				
				$output['res'] = "success";
				$output['msg'] = "Technology Videos's fullview found";
				$output['data'] = [$user];
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Technology Videos's fullview fot found";
			} 
			$this->printResponse($output);
			
		}
		# Technology Videos full view Api End Here
		
		
		# Job Category Api Start Here
		public function JobCategory()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$sel=$this->db->query("select * from job_category order by id DESC");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					
					$users[]=$user;
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Job Categorie's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Job Categorie's not found";
			} 
			$this->printResponse($output);
			
		}
		# Technology Category Videos Api End Here
		
		#  Contact Api End Here
		public function Contact()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
			if (empty($_POST) or empty($this->form_validation->run('Contact'))) 
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else 
			{
				$name=$this->input->post('name');
				$email=$this->input->post('email');
				$phone=$this->input->post('phone');
				$message=$this->input->post('message');
				
				$saveData = [
				'name' => $name,
				'email' => $email,
				'phone' => $phone,
				'message' => $message,
				'status' => 'true',
				'date' => date('Y-m-d'),
				'time' => date('h:i:sA'),
				];
				
				$saveData = $this->security->xss_clean($saveData);
				
				if ($this->db->insert('contact', $saveData))
				{
					$output['res'] = 'success';
					$output['msg'] = 'Your Enquiry is Successfull';
				} 
				else 
				{	
					$output['res'] = 'error';
					$output['msg'] = 'Your Enquiry failed.';
				}
			}
			$this->printResponse($output);
		}
		# Registraition Api End  Here
		
		
		# Job Details Api Start Here
		public function JobDetails()
		{
			$output['res'] = "error";
            $output['msg'] = "error";
			$output['data'] = []; 
			if (empty($_POST) or empty($this->form_validation->run('JobDetails')))
			{
				$msg = explode('</p>', validation_errors());
				$output['msg'] = str_ireplace('<p>', '', $msg[0]);
			} 
			else
			{
				$jobcategory_id = $this->input->post('jobcategory_id');
				$sel = $this->db->where(['jobcategory_id' => $jobcategory_id])->get('job_details');
				$users=array();
				if($sel->num_rows()>0)
				{ 
					$users=array();
					foreach($sel->result() as $user)
					{
						$users[]=$user;
						$user->image = "https://thedigicoders.com/public/uploads/job_details/".$user->image;
					}  
					$output['res'] = "success";
					$output['msg'] = "Job Detail's found";
					$output['data'] = $users;
				}
				else 
				{
					$output['res'] = "error";
					$output['msg'] = "Job Detail's Not found";
				}
			}
			$this->printResponse($output);
		}
		
		# Job Details Api End Here
		
		#  Job Detail's fullview Videos full view  Api Start Here
		public function JobDetailsfullview()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            $jobdetails_id = $this->input->post('jobdetails_id');
			$sel=$this->db->query("select * from job_details where id='$jobdetails_id'");
			
			if($sel->num_rows()>0)
			{ 
				$data = $sel->row();
				$data->image = "https://thedigicoders.com/public/uploads/job_details/".$data->image;
				
				$output['res'] = "success";
				$output['msg'] = "Job Detail's fullview found";
				$output['data'] = [$data];
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Job Detail's fullview fot found";
			} 
			$this->printResponse($output);
			
		}
		# Job Detail's full view Api End Here
		
		
		
		# Your Stream Api Start Here
		public function Stream()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$Strem = [
			['id'=>'1', 'name'=>'Polytechnic'],
			['id'=>'2', 'name'=>'B.Tech'],
			['id'=>'3', 'name'=>'BCA'],
			['id'=>'4', 'name'=>'MCA'],
			['id'=>'4', 'name'=>'B.Sc'],
			['id'=>'4', 'name'=>'Other']
			];
			
			if($Strem)
			{ 
				$output['res'] = "success";
				$output['msg'] = "Stream's found";
				$output['data'] = $Strem;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Stream's fullview fot found";
			} 
			$this->printResponse($output);
			
		}
		# Stream Api End Here
		
		
		# Your Branch Api Start Here
		public function Branch()
		{
            $output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
            
			$stream_id = $this->input->post('stream_id');
			if(!empty($stream_id)){
				if($stream_id=="1"){
					$Branch = [
					    
					    ['id'=>'8', 'stream_id'=>'1', 'name'=>'Computer Science'],
					    ['id'=>'7', 'stream_id'=>'1', 'name'=>'Information Technology'],
					['id'=>'1', 'stream_id'=>'1', 'name'=>'Civil Engineering'], 
					['id'=>'2', 'stream_id'=>'1', 'name'=>'Mechanical Engineering'], 
					['id'=>'3', 'stream_id'=>'1', 'name'=>'Diploma in Architecture'],
					['id'=>'4', 'stream_id'=>'1', 'name'=>'Aeronautical Engineering'],
					['id'=>'5', 'stream_id'=>'1', 'name'=>'Electronics Engineering'],
					['id'=>'6', 'stream_id'=>'1', 'name'=>'Electrical Engineering'],
					['id'=>'9', 'stream_id'=>'1', 'name'=>'Other'],
					
					];
					$sem = [
					['id'=>'1', 'stream_id'=>'1', 'name'=>'1st'], 
					['id'=>'2', 'stream_id'=>'1', 'name'=>'2nd'], 
					['id'=>'3', 'stream_id'=>'1', 'name'=>'3rd'],
					['id'=>'4', 'stream_id'=>'1', 'name'=>'4th'],
					['id'=>'5', 'stream_id'=>'1', 'name'=>'5th'],
					['id'=>'6', 'stream_id'=>'1', 'name'=>'6th'],
					['id'=>'6', 'stream_id'=>'1', 'name'=>'7th'],
					['id'=>'6', 'stream_id'=>'1', 'name'=>'8th']
					];
				}
				else if($stream_id=="2"){
					$Branch = [ 
					    ['id'=>'8', 'stream_id'=>'1', 'name'=>'Computer Science'],
					    ['id'=>'7', 'stream_id'=>'1', 'name'=>'Information Technology'],
					['id'=>'1', 'stream_id'=>'2', 'name'=>'Civil Engineering'], 
					['id'=>'2', 'stream_id'=>'2', 'name'=>'Mechanical Engineering'], 
					['id'=>'3', 'stream_id'=>'2', 'name'=>'Diploma in Architecture'],
					['id'=>'4', 'stream_id'=>'2', 'name'=>'Aeronautical Engineering'],
					['id'=>'5', 'stream_id'=>'2', 'name'=>'Electronics Engineering'],
					['id'=>'6', 'stream_id'=>'2', 'name'=>'Electrical Engineering'],
					['id'=>'9', 'stream_id'=>'1', 'name'=>'Other'],
					];
					$sem = [
					['id'=>'1', 'stream_id'=>'2', 'name'=>'1st'], 
					['id'=>'2', 'stream_id'=>'2', 'name'=>'2nd'], 
					['id'=>'3', 'stream_id'=>'2', 'name'=>'3rd'],
					['id'=>'4', 'stream_id'=>'2', 'name'=>'4th'],
					['id'=>'5', 'stream_id'=>'2', 'name'=>'5th'],
					['id'=>'6', 'stream_id'=>'2', 'name'=>'6th'],
					['id'=>'7', 'stream_id'=>'2', 'name'=>'7th'],
					['id'=>'8', 'stream_id'=>'2', 'name'=>'8th']
					];
				}
				else if($stream_id=="3"){
					$Branch = [];
					$sem = [
					['id'=>'1', 'stream_id'=>'3', 'name'=>'1st'], 
					['id'=>'2', 'stream_id'=>'3', 'name'=>'2nd'], 
					['id'=>'3', 'stream_id'=>'3', 'name'=>'3rd'],
					['id'=>'4', 'stream_id'=>'3', 'name'=>'4th'],
					['id'=>'5', 'stream_id'=>'3', 'name'=>'5th'],
					['id'=>'6', 'stream_id'=>'3', 'name'=>'6th']
					];
				}
				else if($stream_id=="4"){
					$Branch = [];
					// $Branch = [ 
					// ['id'=>'1', 'stream_id'=>'4', 'name'=>'Computer Science'], 
					// ['id'=>'2', 'stream_id'=>'4', 'name'=>'IT'],
					// ['id'=>'3', 'stream_id'=>'4', 'name'=>'Electrical Engineering']
					// ];
					$sem = [
					['id'=>'1', 'stream_id'=>'4', 'name'=>'1st'], 
					['id'=>'2', 'stream_id'=>'4', 'name'=>'2nd'], 
					['id'=>'3', 'stream_id'=>'4', 'name'=>'3rd'],
					['id'=>'4', 'stream_id'=>'4', 'name'=>'4th']
					];
				}
				else 
				{
					$Branch = [];
				}
				
				if(count($Branch)>0)
				{ 
					$output['res'] = "success";
					$output['msg'] = "Branch's found";
					$output['data'] = $Branch;
					$output['semester'] = $sem;
				}
				else
				{
					$output['res'] = "success";
					$output['msg'] = "Branch's fot found";
					$output['semester'] = $sem;
				} 
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Branch id is required";
			} 
			$this->printResponse($output);
			
		}
		# Branch Api End Here
		
		
		
		#  Contact Api End Here
		// public function UserProfile()
		// {
		// $output['res'] = "error";
		// $output['msg'] = "error";
		// $output['data'] = []; 
		
		// if (empty($_FILES["image"]["name"])) 
		// {
		// $output['msg'] = 'Choose Profile Photo';
		// } 
		// if(empty($this->input->post('userid'))) 
		// {
		// $output['msg'] = 'User ID is required';
		// } 
		// else 
		// {
		// $userid = $this->input->post('userid');
		
		// $wheredata = array('id' => $userid);
		// $result = $this->db->where($wheredata)->get('users');
		// if ($result->num_rows()) 
		// {
		// $userData = $result->row();
		
		// if(!empty($_FILES['image']['name']))
		// {	
		// $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
		// $filename = time()."_profile_photo." . $extension;
		// $config['upload_path'] = './public/uploads/profile_photo/';
		// $config['allowed_types'] = 'jpg|png|jpeg';
		// $config['max_size'] = 100000; // In KB
		// $config['file_name'] = $filename;
		// $this->upload->initialize($config);
		// $this->upload->do_upload('image');
		// }
		// else
		// {
		// $filename=$userData->image;
		// }
		
		
		// $updateData = [
		// 'name' => $this->input->post('name'),
		// 'mobile' => $this->input->post('mobile'),
		// 'stream' => $this->input->post('stream'),
		// 'branch' => $this->input->post('branch'),
		// 'semester' => $this->input->post('semester'),
		// 'college' => $this->input->post('college'),
		// 'current_status' => $this->input->post('current_status'),
		// 'year' => $this->input->post('year'),
		// 'image'=>$filename
		// ];
		
		// $upresult = $this->db->where($wheredata)->update('users',$updateData);
		// if($upresult)
		// {
		// $output['res'] = 'success';
		// $output['msg'] = 'Profile Completed';
		// $output['data'] = [$userData];
		// } 
		// else 
		// {
		// $output['res'] = 'error';
		// $output['msg'] = 'Invalid User ID';
		// }
		// }
		// }
		
		// $this->printResponse($output);
		// }
		# Registraition Api End  Here
		
		
		public function UserProfile()
		{
			
			$output['res'] = "error";
            $output['msg'] = "error";
            $output['data'] = []; 
			
			$userid = $this->input->post('userid');
			
			$updateData = [
			'name' => $this->input->post('name'),
			'mobile' => $this->input->post('mobile'),
			'stream' => $this->input->post('stream'),
			'branch' => $this->input->post('branch'),
			'semester' => $this->input->post('semester'),
			'college' => $this->input->post('college'),
			'current_status' => $this->input->post('current_status'),
			'year' => $this->input->post('year'),
			'email' => $this->input->post('email'),
			'dob' => $this->input->post('dob'),
			'gender' => $this->input->post('gender'),
			];
			
			# Note: Mobile Number & Email ID can be edit only in case of empty value 
			
			$wheredata = array('id' => $userid);
			$result = $this->db->where($wheredata)->get('users');
			
			if ($result->num_rows()) 
			{
				
				$values = $result->row();
				
				$new_mobile = $updateData['mobile'];
				$new_email = $updateData['email'];
				
				$old_mobile=$values->mobile;
				$old_email=$values->email;
				
				# Update Profile without editing mobile and email id 
				
				if( $new_mobile==$old_mobile && $new_email==$old_email )
				{
					$updateData = [
					'name' => $this->input->post('name'),
					'stream' => $this->input->post('stream'),
					'branch' => $this->input->post('branch'),
					'semester' => $this->input->post('semester'),
					'college' => $this->input->post('college'),
					'current_status' => $this->input->post('current_status'),
					'year' => $this->input->post('year'),
					'dob' => $this->input->post('dob'),
					'gender' => $this->input->post('gender'),
					];
					
					$upresult = $this->db->where($wheredata)->update('users', $updateData);
					
					$data=$this->db->get_where("users",array("id"=>$this->input->post('userid')));
					$data=$data->row();
					
					if($data->image)
					{
						$data->image ="https://thedigicoders.com/public/uploads/profile_photo/".$data->image;
					}
					else
					{
						$data->image = null;
					}
					
					$output['res'] = 'success';
					$output['msg'] = 'Profile Updated successfully.';
					$output['data'] = [$data];
					
					echo json_encode($output);
					
				}
				
				# When User Change Email Address (in case of empty email)
				
				else if($new_email != $old_email) {
					
					$updateData = [
					'name' => $this->input->post('name'),
					'stream' => $this->input->post('stream'),
					'branch' => $this->input->post('branch'),
					'semester' => $this->input->post('semester'),
					'college' => $this->input->post('college'),
					'current_status' => $this->input->post('current_status'),
					'year' => $this->input->post('year'),
					'dob' => $this->input->post('dob'),
					'gender' => $this->input->post('gender'),
					'email' => $this->input->post('email'),
					];
					
					# Check Email ID is Unique or Not 
					$already_exist = $this->db->get_where('users',['email'=>$new_email]);
					if($already_exist->num_rows() == 0 )
					{
						
						$upresult = $this->db->where($wheredata)->update('users', $updateData);
						
						$data=$this->db->get_where("users",array("id"=>$this->input->post('userid')));
						$data=$data->row();
						
						if($data->image)
						{
							$data->image ="https://thedigicoders.com/public/uploads/profile_photo/".$data->image;
						}
						else
						{
							$data->image = null;
						}
						
						$output['res'] = 'success';
						$output['msg'] = 'Profile Updated successfully.';
						$output['data'] = [$data];
						
						echo json_encode($output);
						
						
					}
					else 
					{
						$output['res'] = 'error';
						$output['msg'] = 'Email ID already Registered.';
						$output['data'] = array();
						
						echo json_encode($output);
						
					}
					
				}
				
				# When User Change Mobile Number (in case of empty mobile number)
				
				else if($new_mobile != $old_mobile) {
					
					
					$otp=rand(1000,9999);
					// $otp=1234;
					$this->sendSms($this->input->post('mobile'),$otp);
					
					$updateData = [
					'name' => $this->input->post('name'),
					'stream' => $this->input->post('stream'),
					'branch' => $this->input->post('branch'),
					'semester' => $this->input->post('semester'),
					'college' => $this->input->post('college'),
					'current_status' => $this->input->post('current_status'),
					'year' => $this->input->post('year'),
					'dob' => $this->input->post('dob'),
					'gender' => $this->input->post('gender'),
					'mobile' => $this->input->post('mobile'),
					'otp'=>$otp
					];
					
					
					# Check Mobile Number is Unique or Not 
					$already_exist = $this->db->get_where('users',['mobile'=>$new_mobile]);
					if($already_exist->num_rows() == 0 )
					{
						
						$upresult = $this->db->where($wheredata)->update('users', $updateData);
						
						$data=$this->db->get_where("users",array("id"=>$this->input->post('userid')));
						$data=$data->row();
						
						if($data->image)
						{
							$data->image ="https://thedigicoders.com/public/uploads/profile_photo/".$data->image;
						}
						else
						{
							$data->image = null;
						}
						
						$output['res'] = 'success';
						$output['msg'] = 'Profile Updated successfully.';
						$output['data'] = [$data];
						
						echo json_encode($output);
						
					}
					else 
					{
						$output['res'] = 'error';
						$output['msg'] = 'Mobile Number already Registered.';
						$output['data'] = array();
						
						echo json_encode($output);
						
					}
					
				}
				
			}
			else
			{
				
				$output['res'] = 'error';
				$output['msg'] = 'User id invalid';
				$output['data'] = array();
				
				echo json_encode($output);
				
			}
			
			header("content-type:application/json");
			
		}
		
		# UserProfileImage Api Start Here 
		public function UserProfileimage()
		{
			$this->form_validation->set_rules('userid', 'User Id', 'required');
			// if ($this->form_validation->run() == FALSE OR empty($_FILES["image"]["name"]))
			// {
			// $output['res']="error";
			// $output['msg']="All fields is required.";
			// }
			if ($this->form_validation->run() == FALSE)
			{
				$output['res']="error";
				$output['msg']="User Id is required.";
			}
			elseif(empty($_FILES["image"]["name"]))
			{
				$output['res']="error";
				$output['msg']="Image fields is required.";
			}
			else
			{
				$data=$this->db->get_where("users",["id"=>$this->input->post('userid')]);
				if($data->num_rows()>0)
				{
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = time() . "_profile_photo." . $ext;
					
					$config['upload_path']   = './public/uploads/profile_photo/';
					$config['allowed_types'] = 'jpg|png|jpeg|webp';
					$config['max_size']      = 10000; // In KB
					$config['file_name']     = $filename;
					$this->upload->initialize($config);
					
					if ($this->upload->do_upload('image')) 
					{
						$this->db->where('id',$this->input->post('userid'));
						$res= $this->db->update("users", array('image' => $filename));
						if($res)
						{
							$data=$this->db->get_where("users",array("id"=>$this->input->post('userid')));
							$data=$data->row();
							$output['res']="success";
							$output['msg']="Profile update successfully.";
							$data->image ="https://thedigicoders.com/public/uploads/profile_photo/".$data->image;
							$output['data']=$data;
						}
						else{
							$output['res']="error";
							$output['msg']="Something went wrong.";
						}
					}
					
					else
					{
						$output['res']="error";
						$output['msg']="Image Uploaded Failed";
					}
				}
				else
				{
					$output['res']="error";
					$output['msg']="No data found";
				}
			}
			$this->printResponse($output);
		}
		
		
		# Check Students Permissions 
		public function StudentPermissions()
		{
			$this->form_validation->set_rules('userid', 'User Id', 'required');
			
			if ($this->form_validation->run() == FALSE)
			{
				$output['res']="error";
				$output['msg']="User Id is required.";
			}
			else
			{
				$data=$this->db->get_where("users",["id"=>$this->input->post('userid')]);
				
				if($data->num_rows()>0)
				{
			
					$data = array(
						"id_card" => "false"
					);
			
					$output['data']=$data;
					$output['res']="success";
					$output['msg']="Data Found.";	
				
				}
				else
				{
					$output['res']="error";
					$output['msg']="No data found";
				}
			}
			
			$this->printResponse($output);
		}
		
		
		
		# countApi here 
		public function CountVidoes()
		{
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = []; 
			
			$videoid = $this->input->post('videoid');
			$sel=$this->db->query("select * from manage_videos where id='$videoid'");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$id = $user->id;
					$viewcount=$user->count;
					$st = '1';
					$viewcount=$st+$viewcount;
					$this->db->query("update manage_videos set count='$viewcount' where id='$id' ");
					$data = $this->db->where(['id'=>$id])->get('manage_videos')->result();
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Video Count's found";
				$output['data'] = $data;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Video Count's not found";
			}
			$this->printResponse($output);
		}
		
		# TechnologyVideosView
		public function CountTechnologyVideos()
		{
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = []; 
			
			$videoid = $this->input->post('videoid');
			$sel=$this->db->query("select * from technology_videos where id='$videoid'");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				foreach($sel->result() as $user)
				{
					$id = $user->id;
					$viewcount=$user->count;
					$st = '1';
					$viewcount=$st+$viewcount;
					$this->db->query("update technology_videos set count='$viewcount' where id='$id' ");
					$data = $this->db->where(['id'=>$id])->get('technology_videos')->result();
					
				}  
				
				$output['res'] = "success";
				$output['msg'] = "Video Count's found";
				$output['data'] = $data;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Video Count's not found";
			}
			$this->printResponse($output);
		}
		
		
		# Wishlist Api 
		public function Wishlist()
		{
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = []; 
			
			$user_id = $this->input->post('user_id');
			$type_id = $this->input->post('type_id');
			$type = $this->input->post('type');
			// $video_type = $this->input->post('video_type');
			
			if(!empty($type=='Video'))
			{
				if($this->db->get_where("wishlist",array("user_id"=>$user_id,"type"=>$type,"video_id"=>$type_id))->num_rows()>0)
				{
					//delete
					$query1=$this->db->query("DELETE FROM wishlist WHERE user_id='$user_id' and video_id='$type_id' and type='$type' ");
					
					if($query1)
					{
						$output['res'] = 'success';
						$output['msg'] = 'Remove Wishlist Successfuly!';
					}
					else
					{
						$output['res'] = 'error';
						$output['msg'] = 'Something  went wrong!';
					}
					
				}
				else
				{
					// insert
					$data_arr = array(
					"user_id" => $user_id,
					"video_id" => $type_id,
					"type" => $type,
					// "video_type" => $video_type,
					"status" => 'true',
					"date" => date('Y-m-d')
					);
					
					$res=$this->db->insert("wishlist",$data_arr);
					if($res){
						$output['res'] = "success";
						$output['msg']="Video addded to wishlist.";
					}
					else{
						$output['res'] = 'error';
						$output['msg']="Something went wrong.";
					}
				}
			}
			else if(!empty($type=='News'))
			{
				
				if($this->db->get_where("wishlist",array("user_id"=>$user_id,"type"=>$type,"video_id"=>$type_id))->num_rows()>0){
					//delete
					$query1=$this->db->query("DELETE FROM wishlist WHERE user_id='$user_id' and video_id='$type_id' and type='$type'");
					
					if($query1)
					{
						$output['res'] = 'success';
						$output['msg'] = 'Remove Wishlist Successfuly!';
						
					}
					else
					{
						$output['res'] = 'error';
						$output['msg'] = 'Something  went wrong!';
					}
					
					}else{
					// insert
					$data_arr = array(
					"user_id" => $user_id,
					"video_id" => $type_id,
					"type" => $type,
					"status" => 'true',
					"date" => date('Y-m-d')
					);
					
					$res=$this->db->insert("wishlist",$data_arr);
					if($res){
						$output['res'] = "success";
						$output['msg'] = "News Addded to Wishlist.";
					}
					else{
						$output['res'] = 'error';
						$output['msg']="Something went wrong.";
					}
				}
			}
			else if(!empty($type=='Pdf'))
			{
				if($this->db->get_where("wishlist",array("user_id"=>$user_id,"type"=>$type,"video_id"=>$type_id))->num_rows()>0){
					//delete
					$query1=$this->db->query("DELETE FROM wishlist WHERE user_id='$user_id' and video_id='$type_id' and type='$type'");
					
					if($query1)
					{
						$output['res'] = 'success';
						$output['msg'] = 'Delete Wishlist Successfuly!';
						
					}
					else
					{
						$output['res'] = 'error';
						$output['msg'] = 'Something  went wrong!';
					}
					
					}else{
					// insert
					$data_arr = array(
					"user_id" => $user_id,
					"video_id" => $type_id,
					"type" => $type,
					"status" => 'true',
					"date" => date('Y-m-d')
					);
					
					$res=$this->db->insert("wishlist",$data_arr);
					if($res){
						$output['res'] = "success";
						$output['msg'] = "PDF Addded to Wishlist.";
					}
					else{
						$output['res'] = 'error';
						$output['msg']="Something went wrong.";
					}
				}
			}
			
			$this->printResponse($output);
		}
		
		
		
		# Wishlist Count Here 
		public function WishlistShow()
		{
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = []; 
			
			$user_id = $this->input->post('user_id');
			$type = $this->input->post('type');
			
			$sel=$this->db->query("select * from wishlist where user_id='$user_id' && type='$type'");
			$users=array();
			if($sel->num_rows()>0)
			{ 
				$users=array();
				$i=0;
				foreach($sel->result() as $user)
				{
					$video_id = $user->video_id;
					// for trending news 
					if(!empty($type=='News'))
					{
						$newsdata = $this->db->query("select * from trending where id='$video_id'")->row();
						if(!empty($newsdata))
						{
							$user->newsdata = $newsdata;
							$newsdata->newsimage= "https://thedigicoders.com/public/uploads/trending/".$newsdata->image;
							
							$authorid = $newsdata->author_id;
							$authordata = $this->db->get_where('authors',array('id'=>$authorid))->row();
							$authorname= $authordata->name;
							$authormedia= $authordata->media;
							$authorimg= $authordata->image;
							$user->authorname=$authorname;
							$user->authormedia=$authormedia;
							$user->authorimage= "https://thedigicoders.com/public/uploads/authors/".$authorimg;
						}
						
						$News = $this->db->query("select * from wishlist where user_id='$user_id' AND video_id='$video_id' AND type='News'");
						if(!empty($News->num_rows()>0))
						{
							$wishlist_status = "true";
						}
						else 
						{
							$wishlist_status = "false";
						}
						$user->wishlist_status= $wishlist_status;
						// end News 
						
						$output['res'] = "success";
						$output['msg'] = "Wishlist Count's found111";
						// if(!empty($newsdata))
						// {
						// array_push($users,$user);
						// }
						// $output['data'][$i]= $users;
						$output['data'][$i]= $user;
						$i++;
					} 
					elseif(!empty($type=='Pdf'))
					{
						$pdfdata = $this->db->query("select * from technology_pdf where id='$video_id'")->row();
						if(!empty($pdfdata))
						{
							$user->pdfdata = $pdfdata;
							// $pdfdata->pdfdata= "https://thedigicoders.com/public/uploads/technology_pdf/".$pdfdata->image;
							
							$icon = $pdfdata->image;
							$pdfdata->pdf_url = base_url('pdf_viewer/web/viewer.php?url=') . base_url('public/uploads/technology_pdf/').$icon; 
							$pdfdata->webpdfurl = base_url('public/uploads/technology_pdf/').$icon;
							// end here 
							
						}
						$Pdf = $this->db->query("select * from wishlist where user_id='$user_id' AND video_id='$video_id' AND type='Pdf'");
						if(!empty($Pdf->num_rows()>0))
						{
							$wishlist_status = "true";
						}
						else 
						{
							$wishlist_status = "false";
						}
						$user->wishlist_status= $wishlist_status;
						// end News 
						
						$output['res'] = "success";
						$output['msg'] = "Wishlist Count's found222";
						$output['data'][$i]= $user;
						$i++;
					}  
					// end News
					
					// start Video
					elseif(!empty($type=='Video'))
					{
						
						$videodata = $this->db->query("select * from technology_videos where id='$video_id'")->row();
						if(!empty($videodata))
						{
							$user->videodata= $videodata;
							$videodata->image = "https://thedigicoders.com/public/uploads/technology_videos/".$videodata->image;
						}
						
						$Video = $this->db->query("select * from wishlist where user_id='$user_id' AND video_id='$video_id' AND type='Video'");
						
						if(!empty($Video->num_rows()>0))
						{
							$wishlist_status = "true";
						}
						else 
						{
							$wishlist_status = "false";
						}
						$user->wishlist_status= $wishlist_status;
						
						
						$output['res'] = "success";
						$output['msg'] = "Wishlist Count's found222";
						if(!empty($videodata))
						{
							$output['data'][$i]= $user;
							$i++;
						}
						// end Video 
					}
				}
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Wishlist Count's not found";
			}
			$this->printResponse($output);
		}
		
		# Firebase App Token Start Here
		public function Token()
		{
			$table = "app_token";
			
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = "";
			
			if (empty($_POST)) {
				$output['msg'] = 'Something Went Wrong. Try Again !';
				} else {
				
				if ($this->form_validation->run('Token')) {
					
					if (empty($this->input->post('userid'))) {
						$_POST['userid'] = 0;
					}
					
					$token = $this->input->post('token');
					$userid = $this->input->post('userid');
					
					$whereData = [
					"userid" => $this->input->post('userid'),
					];
					
					$result = $this->db->where($whereData)->get($table);
					$count = $result->num_rows();
					if ($count) 
					{
						$data_to_update = array(
						"userid" => $this->input->post('userid'),
						"token" => $this->input->post('token')
						);
						
						$query1 = $this->db->where($whereData)->update($table, $data_to_update);
						if ($query1) 
						{
							$aResult = $this->db->query("select * from app_token where userid='$userid' AND token='$token'");
							$upres = $aResult->row();
							$output['res'] = "success";
							$output['msg'] = "Token Update.";
							$output['data'] = $upres;
						}
						else 
						{
							$output['res'] = "error";
							$output['msg'] = "Token Not Update.";
						}
						
						} else {
						$data_to_insert = array(
						"userid" => $this->input->post('userid'),
						"token" => $this->input->post('token'),
						"date" => date('Y-m-d'),
						"time" => date('h:i'),
						"status" => 'true',
						);
						$query = $this->db->insert($table, $data_to_insert);
						if ($query) 
						{
							$aResult = $this->db->query("select * from app_token where userid='$userid' AND token='$token'");
							$upres = $aResult->row();
							$output['res'] = "success";
							$output['msg'] = "Token Saved.";
							$output['data'] = $upres;
						} 
						else 
						{
							$output['res'] = "error";
							$output['msg'] = "Try !again";
						}
					}
					
					} else {
					$msg = explode('</p>', validation_errors());
					$output['msg'] = str_ireplace('<p>', '', $msg[0]);
				}
			}
			$this->printResponse($output);
		}
		
		# Shoe Notification Start Here 
		public function Noification(){
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = [];
			
			$sel=$this->db->order_by('id', 'DESC')->get('manage_notification');
			if($sel->num_rows()){
				$dataarray= array();
				foreach($sel->result() as $row){
					$dataarray[]=$row;
				}
				$output['res'] = 'success';
				$output['msg'] = 'Notification Available';
				$output['data'] = $dataarray;
				}else{
				$output['res'] = 'error';
				$output['msg'] = 'Notification Unavailabe';
				
			}
			$json = json_encode($output, JSON_UNESCAPED_SLASHES);
			$cache_dir = FCPATH . 'public' . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR;
			if (!is_dir($cache_dir)) {
				@mkdir($cache_dir, 0755, TRUE);
			}
			if (is_dir($cache_dir) && is_writable($cache_dir) && !empty($json)) {
				$cache_file = $cache_dir . 'api_notification.json';
				$tmp_file = $cache_file . '.' . getmypid() . '.tmp';
				if (@file_put_contents($tmp_file, $json, LOCK_EX) !== FALSE) {
					@rename($tmp_file, $cache_file);
				}
			}
			header("Content-type: application/json; charset=utf-8");
			header("Cache-Control: public, max-age=60");
			echo $json;
		}
		
		
		# Job All Data Api 
		public function JobDetailsAll()
		{
			$output['res'] = "error";
			$output['msg'] = "error";
			$output['data'] = []; 
			
			$sel=$this->db->order_by('id', 'DESC')->get('job_details');
			$users=array();
			if($sel->num_rows()>0)
			{ 
				
				$users=array();
				foreach($sel->result() as $user)
				{
					$users[]=$user;
					$user->image = "https://thedigicoders.com/public/uploads/job_details/".$user->image;
				}  
				$output['res'] = "success";
				$output['msg'] = "Job Details's found";
				$output['data'] = $users;
			}
			else
			{
				$output['res'] = "error";
				$output['msg'] = "Job Details's not found";
			} 
			$this->printResponse($output);
			
		}
		# Banner APi End Here
		
		
	
		# =============================================
		# BLOG API - Start Here
		# =============================================

		/**
		 * GET All Blogs
		 * URL: https://thedigicoders.com/api/blogs
		 * Returns a clean JSON array of active blogs with live views_count.
		 */
		public function GetAllBlogs()
		{
			// Allow CORS so other websites can query it directly
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
			header("Access-Control-Allow-Headers: Content-Type, Authorization");
			header("Content-Type: application/json; charset=utf-8");

			if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
				exit(0);
			}

			// Get optional location parameter (lucknow, kanpur, gorakhpur)
			$location = $this->input->get('location');

			$this->db->select("b.*, (SELECT COUNT(DISTINCT ip_address) FROM blog_views WHERE blog_id = b.id) AS views_count");
			$this->db->from('blog b');
			$this->db->where('b.status', 'true');
			if (!empty($location)) {
				$this->db->where('b.location', $location);
			}
			$this->db->order_by('b.id', 'DESC');
			$blogs = $this->db->get()->result();

			// Format image path and cast views_count to int
			foreach ($blogs as $blog) {
				$blog->views_count = (int)($blog->views_count ?? 0);
				if (!empty($blog->img)) {
					$blog->img = "https://thedigicoders.com/public/uploads/blog/" . $blog->img;
				}
			}

			echo json_encode($blogs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}

		/**
		 * POST / GET Track Blog View
		 * URL: https://thedigicoders.com/api/blogs/track-view
		 * Parameters: blog_id (required), ip_address (optional)
		 */
		public function TrackBlogView()
		{
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
			header("Access-Control-Allow-Headers: Content-Type, Authorization");
			header("Content-Type: application/json; charset=utf-8");

			if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
				exit(0);
			}

			$blog_id = $this->input->post('blog_id');
			if (empty($blog_id)) {
				$blog_id = $this->input->get('blog_id');
			}

			// Check JSON payload if sent as application/json
			if (empty($blog_id)) {
				$raw_input = file_get_contents('php://input');
				if (!empty($raw_input)) {
					$json_input = json_decode($raw_input, true);
					if (!empty($json_input['blog_id'])) {
						$blog_id = $json_input['blog_id'];
					}
				}
			}

			if (empty($blog_id)) {
				echo json_encode(['status' => false, 'message' => 'blog_id is required'], JSON_UNESCAPED_SLASHES);
				return;
			}

			// Extract IP address (Supports client-side header / param / fallback)
			$user_ip = $this->input->post('ip_address');
			if (empty($user_ip)) {
				$user_ip = $this->input->get('ip_address');
			}
			if (empty($user_ip) && !empty($json_input['ip_address'])) {
				$user_ip = $json_input['ip_address'];
			}
			if (empty($user_ip)) {
				if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
					$ip_list = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
					$user_ip = trim($ip_list[0]);
				} elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
					$user_ip = $_SERVER['HTTP_CLIENT_IP'];
				} else {
					$user_ip = $this->input->ip_address();
				}
			}
			if (empty($user_ip) || $user_ip === '0.0.0.0') {
				$user_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
			}

			// Check if IP + blog_id already exists in blog_views table
			$already_viewed = $this->db->get_where('blog_views', [
				'blog_id' => $blog_id,
				'ip_address' => $user_ip
			])->row();

			if (!$already_viewed) {
				// Record IP view in blog_views
				$this->db->insert('blog_views', [
					'blog_id' => $blog_id,
					'ip_address' => $user_ip,
					'created_at' => date('Y-m-d H:i:s')
				]);

				// If views_count column exists in blog table, increment it as well
				if ($this->db->field_exists('views_count', 'blog')) {
					$this->db->set('views_count', 'views_count + 1', FALSE);
					$this->db->where('id', $blog_id);
					$this->db->update('blog');
				}
			}

			// Fetch total unique views count from blog_views table
			$total_views = (int)$this->db->where('blog_id', $blog_id)->count_all_results('blog_views');

			echo json_encode([
				'status' => true,
				'message' => 'View tracked successfully',
				'blog_id' => (int)$blog_id,
				'views_count' => $total_views
			], JSON_UNESCAPED_SLASHES);
		}

		# BLOG API - End Here
		# =============================================

		# =============================================
		# PLACEMENT API - Start Here
		# =============================================

		/**
		 * Shared helper: builds placement rows, rendered card HTML, and card CSS.
		 */
		private function _build_placement_card_bundle()
		{
			$this->load->model('Placement_model');

			$filters = array(
				'active_only'  => true,
				'year'         => $this->input->get('year'),
				'recruiter_id' => $this->input->get('recruiter_id'),
				'search'       => $this->input->get('search'),
				'sort'         => $this->input->get('sort') ?: 'latest',
			);

			$limit_raw = $this->input->get('limit');
			$limit = (!empty($limit_raw) && is_numeric($limit_raw) && (int) $limit_raw > 0) ? (int) $limit_raw : null;

			$rows = $this->Placement_model->get_placements($filters, $limit, 0);

			$fa_css = '<link id="dg-pl-fa-css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">';
			$card_styles = $this->load->view('Home/include/placement_card_styles', [], TRUE);
			$embed_styles = "<style id=\"dg-pl-embed-grid-css\">\n"
				. ".dg-pl-embed-wrap, .dg-pl-embed-wrap * { box-sizing: border-box; }\n"
				. ".dg-pl-embed-wrap { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; width: 100%; }\n"
				. ".dg-pl-embed-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(265px, 1fr)); gap: 20px; align-items: stretch; }\n"
				. ".dg-pl-embed-grid .pl-card { height: 100%; }\n"
				. "</style>";

			$cards_inner = '';
			foreach ($rows as $row) {
				// Render exact card HTML before mutating photo/company_logo to full URLs
				$card_html = trim($this->load->view('Home/include/placement_card', [
					'row'             => $row,
					'placement_model' => $this->Placement_model,
				], TRUE));

				$pkg = $this->Placement_model->format_package_info($row);

				if (!empty($row->photo)) {
					$row->photo = base_url('public/uploads/placement/' . rawurlencode(trim($row->photo)));
				}
				if (!empty($row->company_logo)) {
					$row->company_logo = base_url('public/uploads/recruiters/' . rawurlencode(trim($row->company_logo)));
				} else {
					$row->company_logo = '';
				}
				$row->show_package = !empty($pkg['show']);
				$row->package_text = !empty($pkg['text']) ? $pkg['text'] : '';
				$row->card_html = $card_html;

				$cards_inner .= $card_html . "\n";
			}

			$css_bundle = $fa_css . "\n" . $card_styles . "\n" . $embed_styles;
			$html_bundle = '<div class="dg-pl-embed-wrap"><div class="dg-pl-embed-grid">' . $cards_inner . '</div></div>';

			return [
				'rows'     => $rows,
				'css'      => $css_bundle,
				'styles'   => $card_styles . "\n" . $embed_styles,
				'fa_href'  => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
				'html'     => $html_bundle,
				'total'    => count($rows),
			];
		}

		/**
		 * GET All Placements (Backward-compatible JSON + Card Design HTML/CSS)
		 * URLs:
		 *   https://thedigicoders.com/api/placements                -> JSON array (each item includes card_html, photo, company_logo, package_text)
		 *   https://thedigicoders.com/api/placements?format=bundle  -> JSON { success, total, css, html, data }
		 *   https://thedigicoders.com/api/placements?format=html    -> Ready-to-render text/html widget (CSS + Cards)
		 */
		public function GetAllPlacements()
		{
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET, OPTIONS");
			if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
				exit(0);
			}

			$format = strtolower(trim((string) $this->input->get('format')));
			$bundle = $this->_build_placement_card_bundle();

			if ($format === 'html') {
				header("Content-Type: text/html; charset=utf-8");
				echo $bundle['css'] . "\n" . $bundle['html'];
				return;
			}

			header("Content-Type: application/json; charset=utf-8");
			if ($format === 'bundle') {
				echo json_encode([
					'success' => true,
					'total'   => $bundle['total'],
					'css'     => $bundle['css'],
					'html'    => $bundle['html'],
					'data'    => $bundle['rows'],
				], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
				return;
			}

			echo json_encode($bundle['rows'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}

		/**
		 * GET Ready-to-Render Placement Cards HTML + CSS
		 * URL: https://thedigicoders.com/api/placements/html
		 */
		public function GetPlacementCardsHtml()
		{
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET, OPTIONS");
			header("Content-Type: text/html; charset=utf-8");
			if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
				exit(0);
			}

			$bundle = $this->_build_placement_card_bundle();
			echo $bundle['css'] . "\n" . $bundle['html'];
		}

		/**
		 * GET 1-Line Embeddable JS Widget for External Websites
		 * Usage on external site:
		 *   <div id="digicoders-placements" data-limit="12"></div>
		 *   <script src="https://thedigicoders.com/api/placements/embed"></script>
		 */
		public function PlacementEmbedJs()
		{
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET");
			header("Content-Type: application/javascript; charset=utf-8");

			$bundle = $this->_build_placement_card_bundle();
			$styles_json = json_encode($bundle['styles'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			$html_json   = json_encode($bundle['html'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
			$fa_href     = json_encode($bundle['fa_href'], JSON_UNESCAPED_SLASHES);

			echo <<<JS
(function() {
	var faHref = {$fa_href};
	var stylesHtml = {$styles_json};
	var widgetHtml = {$html_json};

	function ensureStyles() {
		if (!document.getElementById('dg-pl-fa-css') && !document.querySelector('link[href*="font-awesome"], link[href*="fontawesome"]')) {
			var link = document.createElement('link');
			link.id = 'dg-pl-fa-css';
			link.rel = 'stylesheet';
			link.href = faHref;
			document.head.appendChild(link);
		}
		if (!document.getElementById('dg-pl-card-styles-injected')) {
			var temp = document.createElement('div');
			temp.innerHTML = stylesHtml;
			var styles = temp.querySelectorAll('style');
			for (var s = 0; s < styles.length; s++) {
				if (s === 0) styles[s].id = 'dg-pl-card-styles-injected';
				document.head.appendChild(styles[s]);
			}
		}
	}

	function mountWidget() {
		ensureStyles();
		var container = document.getElementById('digicoders-placements');
		if (!container) return;

		container.innerHTML = widgetHtml;
		var limitAttr = parseInt(container.getAttribute('data-limit'), 10);
		if (!isNaN(limitAttr) && limitAttr > 0) {
			var cards = container.querySelectorAll('.pl-card');
			for (var i = limitAttr; i < cards.length; i++) {
				cards[i].parentNode.removeChild(cards[i]);
			}
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', mountWidget);
	} else {
		mountWidget();
	}
})();
JS;
		}

		# PLACEMENT API - End Here
		# =============================================

		# =============================================
		# SUCCESS STORIES & BRANCH ACTIVITY APIS - Helpers

		private function _prepare_json_api_response()
		{
			header("Access-Control-Allow-Origin: *");
			header("Access-Control-Allow-Methods: GET, OPTIONS");
			header("Access-Control-Allow-Headers: Content-Type, Authorization");
			header("Content-Type: application/json; charset=utf-8");

			if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
				exit(0);
			}
		}

		private function _apply_success_story_filters($search)
		{
			$this->db->from('success_stories');
			$this->db->where('status', 1);
			if ($search !== '') {
				$this->db->group_start();
				$this->db->like('title', $search);
				$this->db->or_like('description', $search);
				$this->db->group_end();
			}
		}

		private function _apply_branch_activity_filters($selected_branches, $search, $category_id = 0, $category_slug = '')
		{
			$this->db->from('branch_activity_gallery bag');
			$this->db->join('branch_activity_categories bac', 'bac.id = bag.category_id', 'left');
			$this->db->where('bag.status', 1);
			if (!empty($selected_branches)) {
				$this->db->where_in('bag.branch', $selected_branches);
			}
			if ((int) $category_id > 0) {
				$this->db->where('bag.category_id', (int) $category_id);
			} elseif ($category_slug !== '' && $category_slug !== 'all') {
				$this->db->group_start();
				$this->db->where('bac.slug', $category_slug);
				$this->db->or_where('LOWER(bac.category_name)', $category_slug);
				$this->db->group_end();
			}
			if ($search !== '') {
				$this->db->like('bag.activity_name', $search);
			}
		}

		# =============================================
		# SUCCESS STORIES API - Start Here

		/**
		 * GET Active Student Success Stories (YouTube Videos)
		 * URL:
		 *   GET https://thedigicoders.com/api/success-stories
		 * Optional Query Params:
		 *   ?limit=10&offset=0&search=keyword&format=raw
		 */
		public function GetSuccessStories()
		{
			$this->_prepare_json_api_response();

			$search = trim((string) $this->input->get('search', TRUE));
			$limit_raw = $this->input->get('limit');
			$offset_raw = $this->input->get('offset');
			$format = strtolower(trim((string) $this->input->get('format', TRUE)));

			$limit = (!empty($limit_raw) && is_numeric($limit_raw) && (int) $limit_raw > 0) ? (int) $limit_raw : 0;
			$offset = (is_numeric($offset_raw) && (int) $offset_raw >= 0) ? (int) $offset_raw : 0;

			$this->_apply_success_story_filters($search);
			$total = (int) $this->db->count_all_results();

			$this->_apply_success_story_filters($search);
			$this->db->order_by('sort_order', 'ASC');
			$this->db->order_by('id', 'ASC');
			if ($limit > 0) {
				$this->db->limit($limit, $offset);
			}
			$rows = $this->db->get()->result();

			$items = array();
			foreach ($rows as $r) {
				$vid = trim((string) ($r->youtube_video_id ?? ''));
				$items[] = array(
					'id'                   => (int) $r->id,
					'title'                => (string) ($r->title ?? ''),
					'description'          => $r->description !== null ? (string) $r->description : null,
					'youtube_url'          => (string) ($r->youtube_url ?? ''),
					'youtube_video_id'     => $vid,
					'embed_url'            => (string) ($r->embed_url ?? ''),
					'watch_url'            => $vid !== '' ? ('https://www.youtube.com/watch?v=' . $vid) : (string) ($r->youtube_url ?? ''),
					'thumbnail_url'        => $vid !== '' ? ('https://img.youtube.com/vi/' . $vid . '/hqdefault.jpg') : '',
					'thumbnail_maxres_url' => $vid !== '' ? ('https://img.youtube.com/vi/' . $vid . '/maxresdefault.jpg') : '',
					'sort_order'           => (int) ($r->sort_order ?? 0),
					'created_at'           => (string) ($r->created_at ?? ''),
					'updated_at'           => (string) ($r->updated_at ?? ''),
				);
			}

			if ($format === 'raw') {
				echo json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
				return;
			}

			echo json_encode(array(
				'status' => true,
				'total'  => $total,
				'count'  => count($items),
				'data'   => $items,
			), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}

		# SUCCESS STORIES API - End Here
		# =============================================

		# =============================================
		# BRANCH ACTIVITY GALLERY API - Start Here

		/**
		 * GET Branch-Wise Activity Gallery Photos (with optional branch filter)
		 * URL:
		 *   GET https://thedigicoders.com/api/branch-activities
		 *   GET https://thedigicoders.com/api/branch-activities?branch=lucknow
		 * Optional Query Params:
		 *   ?branch=lucknow|kanpur|gorakhpur (or comma-separated like lucknow,kanpur)
		 *   ?search=lab
		 *   ?limit=12&offset=0
		 *   ?group_by_branch=1
		 *   ?format=raw
		 */
		public function GetBranchActivities()
		{
			$this->_prepare_json_api_response();

			$this->load->model('BranchActivity_model');
			$branches_map = $this->BranchActivity_model->get_branches();

			$branch_param = strtolower(trim((string) $this->input->get('branch', TRUE)));
			$category_id = (int) $this->input->get('category_id');
			$category_slug = strtolower(trim((string) $this->input->get('category', TRUE)));
			$search = trim((string) $this->input->get('search', TRUE));
			$limit_raw = $this->input->get('limit');
			$offset_raw = $this->input->get('offset');
			$group_param = strtolower(trim((string) $this->input->get('group_by_branch', TRUE)));
			$format = strtolower(trim((string) $this->input->get('format', TRUE)));

			$limit = (!empty($limit_raw) && is_numeric($limit_raw) && (int) $limit_raw > 0) ? (int) $limit_raw : 0;
			$offset = (is_numeric($offset_raw) && (int) $offset_raw >= 0) ? (int) $offset_raw : 0;
			$group_by_branch = in_array($group_param, array('1', 'true', 'yes'), true);

			$selected_branches = array();
			if ($branch_param !== '' && $branch_param !== 'all') {
				$parts = explode(',', $branch_param);
				foreach ($parts as $p) {
					$p = trim($p);
					if ($p !== '') {
						$selected_branches[] = $p;
					}
				}
			}

			$this->_apply_branch_activity_filters($selected_branches, $search, $category_id, $category_slug);
			$total = (int) $this->db->count_all_results();

			$this->db->select('bag.*, bac.category_name, bac.slug AS category_slug');
			$this->_apply_branch_activity_filters($selected_branches, $search, $category_id, $category_slug);
			$this->db->order_by('bag.branch', 'ASC');
			$this->db->order_by('bag.sort_order', 'ASC');
			$this->db->order_by('bag.id', 'DESC');
			if ($limit > 0) {
				$this->db->limit($limit, $offset);
			}
			$rows = $this->db->get()->result();

			$items = array();
			$grouped = array();
			foreach ($rows as $r) {
				$b_slug = strtolower(trim((string) ($r->branch ?? '')));
				$rel_path = ltrim((string) ($r->image_path ?? ''), '/');
				$item = array(
					'id'            => (int) $r->id,
					'branch'        => $b_slug,
					'branch_name'   => isset($branches_map[$b_slug]) ? $branches_map[$b_slug] : ucfirst($b_slug),
					'category_id'   => !empty($r->category_id) ? (int) $r->category_id : null,
					'category_name' => !empty($r->category_name) ? (string) $r->category_name : null,
					'category_slug' => !empty($r->category_slug) ? (string) $r->category_slug : null,
					'activity_name' => (string) ($r->activity_name ?? ''),
					'image_path'    => $rel_path,
					'image_url'     => $rel_path !== '' ? base_url($rel_path) : '',
					'sort_order'    => (int) ($r->sort_order ?? 0),
					'created_at'    => (string) ($r->created_at ?? ''),
					'updated_at'    => (string) ($r->updated_at ?? ''),
				);
				$items[] = $item;
				if ($group_by_branch) {
					if (!isset($grouped[$b_slug])) {
						$grouped[$b_slug] = array(
							'branch'      => $b_slug,
							'branch_name' => $item['branch_name'],
							'items'       => array(),
						);
					}
					$grouped[$b_slug]['items'][] = $item;
				}
			}

			if ($format === 'raw') {
				echo json_encode($items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
				return;
			}

			$branches_meta = array();
			foreach ($branches_map as $slug => $label) {
				$branches_meta[] = array(
					'slug'  => $slug,
					'label' => $label,
				);
			}

			$cat_query = $this->db->from('branch_activity_categories')->where('status', 1);
			if (!empty($selected_branches)) {
				$cat_query->where_in('branch', $selected_branches);
			}
			$cat_rows = $cat_query->order_by('branch', 'ASC')->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get()->result();
			$categories_meta = array();
			foreach ($cat_rows as $cr) {
				$categories_meta[] = array(
					'id'            => (int) $cr->id,
					'branch'        => (string) $cr->branch,
					'category_name' => (string) $cr->category_name,
					'slug'          => (string) $cr->slug,
					'sort_order'    => (int) $cr->sort_order,
				);
			}

			$resp = array(
				'status'             => true,
				'branch_filter'      => $branch_param !== '' ? $branch_param : 'all',
				'category_filter'    => $category_id > 0 ? $category_id : ($category_slug !== '' ? $category_slug : 'all'),
				'available_branches' => $branches_meta,
				'categories'         => $categories_meta,
				'total'              => $total,
				'count'              => count($items),
				'data'               => $items,
			);
			if ($group_by_branch) {
				$resp['grouped'] = $grouped;
			}

			echo json_encode($resp, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		}

		# BRANCH ACTIVITY GALLERY API - End Here
		# =============================================

	# end code here    
}