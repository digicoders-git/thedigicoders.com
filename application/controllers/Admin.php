<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		$this->load->helper('email_template');
		$this->load->model('Seo_model');
		$this->load->library('App');

		if ($this->session->userdata('AdminEmail')) {

		} else {

			redirect(base_url('Home/Login'));

		}
	}
	public function addpage()
	{
		if ($_POST) {


			// Slug generate
			$slug = url_title(
				$this->input->post('course_name') . '-training-in-' .
				$this->input->post('city_name'),
				'-',
				TRUE
			);

			// Slug duplicate check (optional but safe)
			$exists = $this->db
				->where('url_slug', $slug)
				->get('seo_pages')
				->num_rows();

			if ($exists > 0) {
				$slug = $slug . '-' . time();
			}

			$data_arr = array(
				'course_name' => $this->input->post('course_name'),
				'state_name' => $this->input->post('state_name'),
				'city_name' => $this->input->post('city_name'),
				'url_slug' => $slug,
				'title' => $this->input->post('title'),
				'heading' => $this->input->post('heading'),
				'content' => $this->input->post('content'),
				'meta_description' => $this->input->post('meta_description'),
				'keywords' => $this->input->post('keywords'),
				'date' => $this->data['date'],
				'time' => $this->data['time']
			);

			if ($this->db->insert('seo_pages', $data_arr)) {
				$this->session->set_flashdata('status', 'success');
				$this->session->set_flashdata('msg', 'SEO Page Added Successfully');
				redirect(base_url('Admin/Manageaddpage'));
			} else {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', 'Something Went Wrong');
				redirect(base_url('Admin/Manageaddpage'));
			}
		} else {
			// Form load
			$this->load->view('Admin/addpage');
		}
	}
	public function editpage()
	{
		if ($_POST) {
			$id = $this->input->post('id');

			$slug = url_title(
				$this->input->post('course_name') . '-training-in-' .
				$this->input->post('city_name'),
				'-',
				TRUE
			);

			$data_arr = array(
				'course_name' => $this->input->post('course_name'),
				'state_name' => $this->input->post('state_name'),
				'city_name' => $this->input->post('city_name'),
				'url_slug' => $slug,
				'title' => $this->input->post('title'),
				'heading' => $this->input->post('heading'),
				'content' => $this->input->post('content'),
				'meta_description' => $this->input->post('meta_description'),
				'keywords' => $this->input->post('keywords'),
				'date' => $this->data['date'],
				'time' => $this->data['time']
			);

			if ($this->db->where('id', $id)->update('seo_pages', $data_arr)) {
				$this->session->set_flashdata('status', 'success');
				$this->session->set_flashdata('msg', 'SEO Page Updated');
			} else {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', 'Something Went Wrong');
			}

			redirect(base_url('Admin/Manageaddpage'));
		} else {
			$id = $this->uri->segment(3);

			$data['userdata'] = $this->db
				->get_where('seo_pages', array('id' => $id))
				->row();

			$this->load->view('Admin/addpage', $data);
		}
	}
	public function deletepage()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			if ($this->db->where('id', $id)->delete('seo_pages')) {
				echo json_encode(['status' => 'success', 'msg' => 'SEO Page Deleted Successfully', 'title' => 'Success']);
			} else {
				echo json_encode(['status' => 'error', 'msg' => 'Failed to delete SEO Page', 'title' => 'Error!']);
			}
		} else {
			$id = $this->uri->segment(3);

			if ($this->db->where('id', $id)->delete('seo_pages')) {
				$this->session->set_flashdata('status', 'success');
				$this->session->set_flashdata('msg', 'SEO Page Deleted');
			} else {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', 'Delete Failed');
			}

			redirect(base_url('Admin/Manageaddpage'));
		}
	}
	public function Manageaddpage()
	{
		$data['userdata'] = $this->db
			->order_by('id', 'desc')
			->get('seo_pages')
			->result();

		$data['cities'] = $this->db
			->select('id, city_name')
			->where('status', 1)
			->order_by('city_name', 'ASC')
			->get('cities')
			->result();
		$data['states'] = $this->db
			->distinct()
			->select('state_name')
			->where('status', 1)
			->order_by('state_name', 'ASC')
			->get('cities')
			->result();

		$this->load->view('Admin/addpage', $data);
	}
	public function getCities()
	{
		$cities = $this->db
			->select('id, city_name')
			->where('status', 1)
			->order_by('city_name', 'ASC')
			->get('cities')
			->result();

		echo json_encode([
			'success' => true,
			'cities' => $cities
		]);
	}
	public function getCitiesByState()
	{
		$state_name = $this->input->post('state_name');

		$cities = $this->db
			->select('city_name')
			->where('state_name', $state_name)
			->where('status', 1)
			->order_by('city_name', 'ASC')
			->get('cities')
			->result();

		echo json_encode($cities);
	}

	public function addcity()
	{
		$response = ['success' => false, 'message' => ''];

		$city_name = trim($this->input->post('city_name', TRUE));
		$state_name = trim($this->input->post('state_name', TRUE));

		$status = $this->input->post('status', TRUE); // 1 or 0

		// Validation
		if ($city_name == '') {
			$response['message'] = 'City name is required';
			echo json_encode($response);
			return;
		}

		// Duplicate check
		$exists = $this->db
			->where('city_name', $city_name)
			->get('cities')
			->row();

		if ($exists) {
			$response['message'] = 'City already exists';
			echo json_encode($response);
			return;
		}

		// Insert data (table ke exactly according)
		$data = [
			'city_name' => ucwords(strtolower($city_name)),
			'state_name' => ucwords(strtolower($state_name)),
			'status' => ($status == 1) ? 1 : 0
			// created_at DB khud handle karega
		];

		if ($this->db->insert('cities', $data)) {
			$response['success'] = true;
			$response['message'] = 'City added successfully';
			$response['city_id'] = $this->db->insert_id();
			$response['city_name'] = $data['city_name'];
			$response['state_name'] = $data['state_name'];
		} else {
			$response['message'] = 'Database insert failed';
		}

		echo json_encode($response);
	}

	public function Test()
	{
		// ... existing test code ...
		$res = $this->db->query("select * from fee_deposit")->result();
		echo "<pre>";
		print_r($res);
	}

	public function TogglePaymentMode()
	{
		// Toggle logic based on current state (assuming single admin or global setting)
		// Or receive mode from POST
		if ($this->input->post('mode')) {
			$new_mode = $this->input->post('mode');

			// Update all admin rows or the main config row
			// Assuming we update the first admin row or all rows. 
			// Let's safe update all or specifically ID=1 if known.
			// Using query to update all for now as user didn't specify config table structure strictly.
			$this->db->update('admin_login', ['payment_mode' => $new_mode]);

			echo json_encode(['status' => 'success', 'msg' => 'Payment Mode Updated to ' . $new_mode]);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Mode not provided']);
		}
	}
	public function GetPaymentMode()
	{
		$res = $this->db->get('admin_login')->row();
		echo json_encode(['status' => 'success', 'mode' => isset($res->payment_mode) ? $res->payment_mode : 'cashfree']);
	}

	public function VerifySuperPassword()
	{
		$password = $this->input->post('password');
		$id = $this->session->userdata('AdminID');
		$admin = $this->db->get_where('admin_login', array('id' => $id))->row();

		if ($admin && $admin->password == md5($password)) {
			$this->session->set_userdata('super_verified', true);
			echo json_encode(array('status' => 'success', 'msg' => 'Access Granted'));
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid Password'));
		}
	}


	#Manage Setting 
	public function ManageSetting()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'AddFormElement') {
				$this->form_validation->set_rules('field', 'Form Fiels', 'required');
				$this->form_validation->set_rules('value', 'Form Value', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "All Fields Required", "title" => "", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = [
						"field_name" => $this->input->post('field'),
						"value" => $this->input->post('value'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					];

					if ($this->db->insert('form_element', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "Field Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Somethig Went Wrong", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
			if ($this->uri->segment(3) == 'Update') {

				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('field', 'Form Fiels', 'required');
				$this->form_validation->set_rules('value', 'Form Value', 'required');
				if ($this->form_validation->run() == false) {
					echo "Validation Error";
				} else {
					$data_arr = [
						"field_name" => $this->input->post('field'),
						"value" => $this->input->post('value'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					];
					$id = $this->input->post('id');
					$this->db->where('id', $id);
					if ($this->db->update('form_element', $data_arr)) {
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Register Element Successfully updated");
						redirect(base_url('Admin/ManageSetting'));
					} else {
						$this->session->set_flashdata("status", "error");
						$this->session->set_flashdata("msg", "Somethig went Wrong ");
						redirect(base_url('Admin/ManageSetting'));
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('form_element')->result();
			$this->load->view('Admin/Setting.php', $data);
		}

	}

	## manage Assignment 
	// public function ManageAssignment()
	// {
	// $this->load->view("Admin/ManageAssignment");
	// }


	public function ManageAssignment()
	{
		$data['assignment'] = $this->db->order_by('id', 'desc')->get('tbl_assignment')->result();

		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_assignment" . "." . $ext;

					$config['upload_path'] = './public/uploads/assignment/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif|pdf';
					$config['max_size'] = 9024;
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;

					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"batch_id" => $this->input->post('batch_id'),
						"title" => $this->input->post('title'),
						"due_date" => $this->input->post('due_date')

					);

					if ($upload_status == "true") {
						if ($this->db->insert('tbl_assignment', $data_arr)) { // Changed table name to 'assignment'
							echo json_encode(array("status" => "success", "msg" => "Assignment Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			// Updating an existing assignment entry
			if ($this->uri->segment(3) == 'Update') {
				// Fetching the existing data
				$userdata = $this->db->get_where('tbl_assignment', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img; // Default to old image if no new image is uploaded

				// Check if a new image is uploaded
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_assignment" . "." . $ext;

					// File upload configuration
					$config['upload_path'] = './public/uploads/assignment/';
					$config['allowed_types'] = 'jpg|png|jpeg|pdf';
					$config['max_size'] = 9024; // 9 MB
					$config['file_name'] = $filename;

					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					// Try to upload the file
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false"; // File upload failed
					} else {
						$upload_status = "true"; // File upload succeeded
					}
				}

				// Data array to update the assignment
				$data_arr = array(
					"image" => $filename,
					"batch_id" => $this->input->post('batch_id'),
					"title" => $this->input->post('title'),
					"due_date" => $this->input->post('due_date')
				);

				// Proceed only if file upload was successful or no new file was uploaded
				if ($upload_status == 'true') {
					if ($this->db->where('id', $userdata->id)->update('tbl_assignment', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							unlink('./public/uploads/assignment/' . $old_img);
						}


						// Send success JSON response instead of redirect
						echo json_encode(array(
							"status" => "success",
							"msg" => "Assignment Successfully Updated",
							"title" => "",
							"reload" => "true",
							"redirect" => "false"
						));
					} else {
						// Send error JSON response
						echo json_encode(array(
							"status" => "error",
							"msg" => "Something Went Wrong",
							"title" => "Update Failed",
							"reload" => "false",
							"redirect" => "false"
						));
					}
				} else {
					// Send file upload failure response
					echo json_encode(array(
						"status" => "error",
						"msg" => "File Upload Failed",
						"title" => "Upload Error",
						"reload" => "false",
						"redirect" => "false"
					));
				}
			}
		} else {
			$this->load->view('Admin/ManageAssignment', $data);
		}
	}

















	## manage StudentVideo 
	public function StudentVideo()
	{
		$this->load->view("Admin/StudentVideo");
	}
	## manage UploadPhotos 
	public function UploadPhotos()
	{
		$this->load->view("Admin/UploadPhotos");
	}

	## manege News 
	public function ManageNews()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('news')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_news" . "." . $ext;

					$config['upload_path'] = './public/uploads/news/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}


					$data_arr = array(
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($upload_status = "true") {
						if ($this->db->insert('news', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "News Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}
		} else {
			$this->load->view('Admin/News', $data);
		}
	}

	## View Webinar Registration 
	public function WebinarRegistration()
	{
		$webinar_id = $this->uri->segment(3);
		$complete_status = $this->uri->segment(4);
		$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('webinar_registration', array("webinar_id" => $webinar_id))->result();
		$this->load->view('Admin/WebinarRegistration', $data);

	}

	## manage WhatsAppGroup
	public function WhatsAppGroup()
	{
		if ($this->uri->segment(3)) {
			$this->form_validation->set_rules('grouplink', 'Group Link', 'required');
			if ($this->form_validation->run() == false) {
				echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "", "reload" => "false", "redirect" => 'false'));
			} else {
				$data_arr = [
					'url' => $this->input->post('grouplink'),
					'status' => 'true',
					'date' => $this->data['date'],
					'time' => $this->data['time']

				];

				$data = $this->db->get('whatsapp_group');
				if ($data->num_rows()) {
					$result = $data->row();
					$id = $result->id;
					if ($this->db->update('whatsapp_group', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "WhatsApp Link Successfully Added.", "title" => "", "reload" => "false", "redirect" => 'false'));
					} else {
						echo json_encode(array("error" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					if ($this->db->insert('whatsapp_group', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "Whatsapp Link Successfully Updated.", "title" => "", "reload" => "false", "redirect" => 'false'));
					} else {
						echo json_encode(array("error" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
		} else {
			$userdata['data'] = $this->db->get('whatsapp_group')->row();
			$this->load->view('Admin/WhatsappGroup', $userdata);
		}
	}

	## manage Banner
	public function ManageBanner()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Banner', 'required');
					if ($this->form_validation->run() == false) {
						echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$title_slug = preg_replace('/[^a-zA-Z0-9_-]/', '-', strtolower(trim($this->input->post('title'))));
					$title_slug = preg_replace('/-+/', '-', $title_slug);
					$title_slug = trim($title_slug, '-');
					if (empty($title_slug)) {
						$title_slug = "banner-" . time();
					} else {
						$title_slug = $title_slug . "-" . time();
					}
					$banner = $title_slug . "." . $ext;
					$config['upload_path'] = './public/uploads/banner/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $banner;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_banner = "false";
					} else {
						$upload_banner = "true";
						$source = './public/uploads/banner/' . $banner;
						$dest = './public/uploads/banner/' . $title_slug . '.webp';
						if ($this->_convertToWebP($source, $dest)) {
							unlink($source);
							$banner = $title_slug . '.webp';
						}
					}

					$data_arr = array(
						"image" => $banner,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
						"alt_text" => $this->input->post('alt_text'),
						"title" => $this->input->post('title')
					);

					if ($this->db->insert('banner', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "Banner Successfully Added.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("error" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			}

			if ($this->uri->segment(3) == 'Update') {
				$userdata = $this->db->get_where('banner', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$title_slug = preg_replace('/[^a-zA-Z0-9_-]/', '-', strtolower(trim($this->input->post('title'))));
					$title_slug = preg_replace('/-+/', '-', $title_slug);
					$title_slug = trim($title_slug, '-');
					if (empty($title_slug)) {
						$title_slug = "banner-" . time();
					} else {
						$title_slug = $title_slug . "-" . time();
					}
					$filename = $title_slug . "." . $ext;
					$config['upload_path'] = './public/uploads/banner/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$config['file_name'] = $filename;
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					} else {
						$upload_status = "true";
						$source = './public/uploads/banner/' . $filename;
						$dest = './public/uploads/banner/' . $title_slug . '.webp';
						if ($this->_convertToWebP($source, $dest)) {
							unlink($source);
							$filename = $title_slug . '.webp';
						}
					}
				}

				if ($upload_status == 'true') {
					$data_arr = array(
						"image" => $filename,
						"alt_text" => $this->input->post('alt_text'),
						"title" => $this->input->post('title')
					);

					if ($this->db->where('id', $userdata->id)->update('banner', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/banner/' . $old_img)) {
								unlink('./public/uploads/banner/' . $old_img);
							}
						}
						echo json_encode(array("status" => "success", "msg" => "Banner Successfully Updated.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					echo json_encode(array("status" => "error", "msg" => "Upload Error", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('banner')->result();
			$this->load->view('Admin/Banner', $data);
		}
	}






	## Manage News Ticker
	public function ManageNewsTicker()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('content', 'Content', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Content is required", "title" => "", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"icon" => $this->input->post('icon'),
						"content" => $this->input->post('content'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($this->db->insert('tbl_news_ticker', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "News Ticker Added Successfully.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			} elseif ($this->uri->segment(3) == 'Update') {
				$id = $this->input->post('id');
				if (empty($id)) {
					echo json_encode(array("status" => "error", "msg" => "ID Required", "title" => "", "reload" => "false", "redirect" => 'false'));
					return;
				}

				$data_arr = array(
					"icon" => $this->input->post('icon'),
					"content" => $this->input->post('content'),
					"date" => $this->data['date'],
					"time" => $this->data['time']
				);

				if ($this->db->where('id', $id)->update('tbl_news_ticker', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "News Ticker Updated Successfully.", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('tbl_news_ticker')->result();
			$this->load->view('Admin/ManageNewsTicker', $data);
		}
	}

	## Manage Impact Stats
	public function ManageImpactStats()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('count', 'Count', 'required');
				$this->form_validation->set_rules('label', 'Label', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Count and Label are required", "title" => "", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"icon" => $this->input->post('icon'),
						"count" => $this->input->post('count'),
						"label" => $this->input->post('label'),
						"color" => $this->input->post('color'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($this->db->insert('tbl_impact_stats', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "Impact Stat Added Successfully.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			} elseif ($this->uri->segment(3) == 'Update') {
				$id = $this->input->post('id');
				if (empty($id)) {
					echo json_encode(array("status" => "error", "msg" => "ID Required", "title" => "", "reload" => "false", "redirect" => 'false'));
					return;
				}

				$data_arr = array(
					"icon" => $this->input->post('icon'),
					"count" => $this->input->post('count'),
					"label" => $this->input->post('label'),
					"color" => $this->input->post('color'),
					"date" => $this->data['date'],
					"time" => $this->data['time']
				);

				if ($this->db->where('id', $id)->update('tbl_impact_stats', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Impact Stat Updated Successfully.", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('tbl_impact_stats')->result();
			$this->load->view('Admin/ManageImpactStats', $data);
		}
	}

	## Manage MOU Slider
	public function ManageMouSlider()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required", "title" => "", "reload" => "false", "redirect" => 'false'));
				} else {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$image = md5(time()) . "_mou_slider" . "." . $ext;
					$config['upload_path'] = './public/uploads/mou_slider/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$config['file_name'] = $image;

					if (!is_dir($config['upload_path'])) {
						mkdir($config['upload_path'], 0777, true);
					}

					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						echo json_encode(array("status" => "error", "msg" => $this->upload->display_errors(), "title" => "", "reload" => "false", "redirect" => 'false'));
					} else {
						$data_arr = array(
							"title" => $this->input->post('title'),
							"image" => $image,
							"status" => 'true',
							"date" => $this->data['date'],
							"time" => $this->data['time']
						);

						if ($this->db->insert('tbl_mou_image', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Slider Image Successfully Added.", "title" => "", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			} elseif ($this->uri->segment(3) == 'Update') {
				$id = $this->input->post('id');
				if (empty($id)) {
					echo json_encode(array("status" => "error", "msg" => "ID Required", "title" => "", "reload" => "false", "redirect" => 'false'));
					return;
				}

				$data_arr = array(
					"title" => $this->input->post('title'),
					"date" => $this->data['date'],
					"time" => $this->data['time']
				);

				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$image = md5(time()) . "_mou_slider" . "." . $ext;
					$config['upload_path'] = './public/uploads/mou_slider/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$config['file_name'] = $image;

					if (!is_dir($config['upload_path'])) {
						mkdir($config['upload_path'], 0777, true);
					}

					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if ($this->upload->do_upload('image')) {
						$data_arr['image'] = $image;

						// Remove old image
						$old_data = $this->db->get_where('tbl_mou_image', array('id' => $id))->row();
						if ($old_data && file_exists('./public/uploads/mou_slider/' . $old_data->image)) {
							unlink('./public/uploads/mou_slider/' . $old_data->image);
						}
					}
				}

				if ($this->db->where('id', $id)->update('tbl_mou_image', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Slider Image Successfully Updated.", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			} elseif ($this->uri->segment(3) == 'Delete') {
				$id = $this->input->post('id');
				$old_data = $this->db->get_where('tbl_mou_image', array('id' => $id))->row();
				if ($this->db->where('id', $id)->delete('tbl_mou_image')) {
					if ($old_data && file_exists('./public/uploads/mou_slider/' . $old_data->image)) {
						unlink('./public/uploads/mou_slider/' . $old_data->image);
					}
					echo json_encode(array("status" => "success", "msg" => "Deleted Successfully.", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('tbl_mou_image')->result();
			$this->load->view('Admin/ManageMouSlider', $data);
		}
	}

	## Manage HR
	public function ManageHR()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('hr_name', 'HR Name', 'required');
				$this->form_validation->set_rules('mobile', 'Mobile', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"hr_name" => $this->input->post('hr_name'),
						"mobile" => $this->input->post('mobile'),
						"position" => $this->input->post('position'),
						"status" => 'true',
						"created_date" => $this->data['date'],
						"created_time" => $this->data['time']
					);

					if ($this->db->insert('tbl_hr', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "HR Successfully Added.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			} elseif ($this->uri->segment(3) == 'Update') {
				$id = $this->input->post('id');
				if (empty($id)) {
					echo json_encode(array("status" => "error", "msg" => "ID Required", "title" => "", "reload" => "false", "redirect" => 'false'));
					return;
				}

				$data_arr = array(
					"hr_name" => $this->input->post('hr_name'),
					"mobile" => $this->input->post('mobile'),
					"position" => $this->input->post('position'),
					"created_date" => $this->data['date'],
					"created_time" => $this->data['time']
				);

				if ($this->db->where('id', $id)->update('tbl_hr', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "HR Successfully Updated.", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			} elseif ($this->uri->segment(3) == 'Delete') {
				$id = $this->input->post('id');
				if ($this->db->where('id', $id)->delete('tbl_hr')) {
					echo json_encode(array("status" => "success", "msg" => "Deleted Successfully.", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('tbl_hr')->result();
			$this->load->view('Admin/ManageHR', $data);
		}
	}

	## Manage Webinar
	## Manage Expert
	public function expert()
	{
		if ($this->uri->segment(3)) {
			if (strtolower($this->uri->segment(3)) == 'add') {
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'teamexpert', 'required');
					if ($this->form_validation->run() == false) {
						echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$title_slug = preg_replace('/[^a-zA-Z0-9_-]/', '-', strtolower(trim($this->input->post('title'))));
					$title_slug = preg_replace('/-+/', '-', $title_slug);
					$title_slug = trim($title_slug, '-');
					if (empty($title_slug)) {
						$title_slug = "expert-" . time();
					} else {
						$title_slug = $title_slug . "-" . time();
					}
					$expert = $title_slug . "." . $ext;
					$config['upload_path'] = './public/uploads/teamexpert/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $expert;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_banner = "false";
					} else {
						$upload_banner = "true";
						$source = './public/uploads/teamexpert/' . $expert;
						$dest = './public/uploads/teamexpert/' . $title_slug . '.webp';
						if ($this->_convertToWebP($source, $dest)) {
							unlink($source);
							$expert = $title_slug . '.webp';
						}
					}

					$data_arr = array(
						"Image" => $expert,
						"Display_status" => 'true',
						"Date" => $this->data['date'],
						"Time" => $this->data['time'],
						"Action" => "",
						"alt_text" => $this->input->post('alt_text'),
						"title" => $this->input->post('title')
					);

					if ($this->db->insert('teamexpert', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "teamexpert Successfully Added.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("error" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			}

			if (strtolower($this->uri->segment(3)) == 'update') {
				$userdata = $this->db->get_where('teamexpert', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->Image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$title_slug = preg_replace('/[^a-zA-Z0-9_-]/', '-', strtolower(trim($this->input->post('title'))));
					$title_slug = preg_replace('/-+/', '-', $title_slug);
					$title_slug = trim($title_slug, '-');
					if (empty($title_slug)) {
						$title_slug = "expert-" . time();
					} else {
						$title_slug = $title_slug . "-" . time();
					}
					$filename = $title_slug . "." . $ext;
					$config['upload_path'] = './public/uploads/teamexpert/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$config['file_name'] = $filename;
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					} else {
						$upload_status = "true";
						$source = './public/uploads/teamexpert/' . $filename;
						$dest = './public/uploads/teamexpert/' . $title_slug . '.webp';
						if ($this->_convertToWebP($source, $dest)) {
							unlink($source);
							$filename = $title_slug . '.webp';
						}
					}
				}

				if ($upload_status == 'true') {
					$data_arr = array(
						"Image" => $filename,
						"alt_text" => $this->input->post('alt_text'),
						"title" => $this->input->post('title')
					);

					if ($this->db->where('id', $userdata->id)->update('teamexpert', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/teamexpert/' . $old_img)) {
								unlink('./public/uploads/teamexpert/' . $old_img);
							}
						}
						echo json_encode(array("status" => "success", "msg" => "teamexpert Successfully Updated.", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					echo json_encode(array("status" => "error", "msg" => "Upload Error", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}
		} else {
			$data['experdata'] = $this->db->order_by('id', 'desc')->get('teamexpert')->result();
			$this->load->view('Admin/expert', $data);
		}
	}

	## Manage Webinar 
	public function ManageWebinar()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('college_name', 'College Name', 'required');
				$this->form_validation->set_rules('college_code', 'College Code', 'required');
				$this->form_validation->set_rules('webinar_date', 'Webinar Date ', 'required');
				$this->form_validation->set_rules('webinar_date', 'Webinar Date ', 'required');
				$this->form_validation->set_rules('duration', 'Webinar Duration ', 'required');
				$this->form_validation->set_rules('topic', 'Topic', 'required');
				$this->form_validation->set_rules('speaker', 'Speaker', 'required');
				$this->form_validation->set_rules('about_speaker', 'About The speaker', 'required');
				$this->form_validation->set_rules('plateform', 'Plateform', 'required');
				if (empty($_FILES['image']['name']) || empty($_FILES['logo']['name']) || empty($_POST['addmore'])) {
					$this->form_validation->set_rules('image', 'Banner', 'required');
					$this->form_validation->set_rules('logo', 'Logo', 'required');
					$this->form_validation->set_rules('addmore', 'About Webinar', 'required');
				}

				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				}

				$aboutwebinar = $this->input->post('addmore');
				$about_arr = implode(',', $aboutwebinar);
				if (!empty($_FILES['image']['name'])) {
					if (!empty($_FILES['logo']['name'])) {
						$this->load->library('upload');
						//upload Banner
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$banner = md5(time()) . "_webinarBanner" . "." . $ext;
						$config['upload_path'] = './public/uploads/webinar/';
						$config['allowed_types'] = 'jpg|png|jpeg';
						$config['max_size'] = 100; // In KB
						$filesize = $config['max_size'];
						$config['file_name'] = $banner;
						$this->upload->initialize($config);
						if (!$this->upload->do_upload('image')) {
							$upload_banner = "false";
						} else {
							$upload_banner = "true";
						}

						//upload college logo
						$ext2 = pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);
						$logo = md5(time()) . "_collegeLogo" . "." . $ext2;
						$config0['upload_path'] = './public/uploads/webinar/';
						$config0['allowed_types'] = 'jpg|png|jpeg';
						$config0['max_size'] = 8024; // In KB
						$filesize = $config0['max_size'];
						$config0['file_name'] = $logo;
						$this->upload->initialize($config0);
						if (!$this->upload->do_upload('logo')) {
							$upload_logo = "false";
						} else {
							$upload_logo = "true";
						}
					}
				}

				$data_arr = array(
					"college_name" => $this->input->post('college_name'),
					"college_code" => $this->input->post('college_code'),
					"webinar_date" => $this->input->post('webinar_date'),
					"duration" => $this->input->post('duration'),
					"topic" => $this->input->post('topic'),
					"speaker" => $this->input->post('speaker'),
					"about_speaker" => $this->input->post('about_speaker'),
					"about_webinar" => $about_arr,
					"plateform" => $this->input->post('plateform'),
					"image" => $banner,
					"college_logo" => $logo,
					"status" => 'true',
					"complete_status" => 'false',
					"date" => $this->data['date'],
					"time" => $this->data['time']
				);

				if ($upload_logo = 'true' && $upload_banner = "true") {
					if ($this->db->insert('webinar', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "Webinar Successfully Added.", "title" => "", "reload" => "false", "redirect" => 'false'));
					} else {
						echo json_encode(array("error" => "error", "msg" => "Something Went Wrong.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					echo json_encode(array("status" => "error", "msg" => "Logo Not Upload .", "title" => "", "reload" => "false", "redirect" => 'false'));
				}
			}

			if ($this->uri->segment(3) == 'Update') {

				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('college_name', 'College Name', 'required');
				$this->form_validation->set_rules('college_code', 'College Code', 'required');
				$this->form_validation->set_rules('webinar_date', 'Webinar Date ', 'required');
				$this->form_validation->set_rules('duration', 'Webinar Duration ', 'required');
				$this->form_validation->set_rules('topic', 'Topic', 'required');
				$this->form_validation->set_rules('speaker', 'Speaker', 'required');
				$this->form_validation->set_rules('about_speaker', 'About The speaker', 'required');
				$this->form_validation->set_rules('plateform', 'Plateform', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				} else {
					$this->load->library('upload');
					$userdata = $this->db->get_where('webinar', array("id" => $this->input->post('id')))->row();
					if (empty($_FILES['image']['name'])) {
						$banner = $userdata->image;
					}
					if (empty($_FILES['logo']['name'])) {
						$logo = $userdata->college_logo;
					}
					if (empty($_POST['addmore'])) {
						$about_arr = implode(',', $userdata->about_webinar);

					} else {
						$about_arr = implode(',', $this->input->post('addmore'));
					}


					if (!empty($_FILES['logo']['name'])) {
						$this->load->library('upload');
						//upload Banner
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$banner = md5(time()) . "_webinarBanner" . "." . $ext;
						$config['upload_path'] = './public/uploads/webinar/';
						$config['allowed_types'] = 'jpg|png|jpeg';
						$config['max_size'] = 100; // In KB
						$filesize = $config['max_size'];
						$config['file_name'] = $banner;
						$this->upload->initialize($config);
						if (!$this->upload->do_upload('image')) {
							$upload_banner = "false";
						} else {
							$upload_banner = "true";
							unlink('./public/uploads/webinar/' . $userdata->image);

						}
					}

					if (!empty($_FILES["logo"]["name"])) {
						//upload college logo
						$ext2 = pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);
						$logo = md5(time()) . "_collegeLogo" . "." . $ext2;
						$config0['upload_path'] = './public/uploads/webinar/';
						$config0['allowed_types'] = 'jpg|png|jpeg';
						$config0['max_size'] = 8024; // In KB
						$filesize = $config0['max_size'];
						$config0['file_name'] = $logo;
						$this->upload->initialize($config0);
						if (!$this->upload->do_upload('logo')) {
							$upload_logo = "false";
						} else {
							$upload_logo = "true";
							unlink('./public/uploads/webinar/' . $userdata->college_logo);
						}
					}




					$data_arr = array(
						"college_name" => $this->input->post('college_name'),
						"college_code" => $this->input->post('college_code'),
						"webinar_date" => $this->input->post('webinar_date'),
						"duration" => $this->input->post('duration'),
						"topic" => $this->input->post('topic'),
						"speaker" => $this->input->post('speaker'),
						"about_speaker" => $this->input->post('about_speaker'),
						"about_webinar" => $about_arr,
						"plateform" => $this->input->post('plateform'),
						"image" => $banner,
						"college_logo" => $logo,
						"status" => 'true',
						"complete_status" => 'false',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);


					if ($upload_logo == 'true' && $upload_banner == "true") {
						if ($this->db->where('id', $userdata->id)->update('webinar', $data_arr)) {
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Webinar Successfully updated");
							redirect(base_url('Admin/ManageWebinar'));
						} else {
							$this->session->set_flashdata("status", "error");
							$this->session->set_flashdata("msg", "Something Went Wrong ");
							redirect(base_url('Admin/ManageWebinar'));
						}
					} else {
						echo json_encode(array("status" => "error", "msg" => "Logo Not Upload .", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
		} else {
			$data['csfalse'] = $this->db->order_by('id', 'desc')->get_where('webinar', array('complete_status' => 'false'))->result();
			$data['cstrue'] = $this->db->order_by('id', 'desc')->get_where('webinar', array('complete_status' => 'true'))->result();
			$this->load->view('Admin/ManageWebinar', $data);
		}
	}

	##Admin Logout
	public function logout()
	{
		if ($this->uri->segment(3) == "logout" && $this->input->is_ajax_request()) {

			if (!empty($this->session->userdata('AdminEmail'))) {
				$email = $this->session->userdata('AdminEmail');
				$data_arr = array(
					"logout_date" => $this->data['date'],
					"logout_time" => $this->data['time'],
					"status" => 'false'
				);
				if ($this->db->where('email', $email)->update('admin_login', $data_arr)) {
					$this->session->sess_destroy();
					echo json_encode(array("status" => "success", "msg" => "Session destroy", "title" => "Welcome", "reload" => "false", "redirect" => 'true', "redirectLink" => base_url('Home/Login')));
				}
			} else {
				echo "session not found";
			}
		}
	}

	public function ManageFAQ()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('question', 'Question', 'required');
				$this->form_validation->set_rules('answer', 'Answer', 'required|trim');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"question" => $this->input->post('question'),
						"answer" => $this->input->post('answer'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($this->db->insert('faq', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "FAQ Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something went wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('question', 'Question', 'required');
				$this->form_validation->set_rules('answer', 'Answer', 'required|trim');
				if ($this->form_validation->run() == false) {
					$this->session->set_flashdata("status", "error");
					$this->session->set_flashdata("msg", "Form Validation Error");
					redirect(base_url('Admin/ManageFAQ'));
					// echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$data_arr = array(
						"question" => $this->input->post('question'),
						"answer" => $this->input->post('answer'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($this->db->where('id', $this->input->post('id'))->update('faq', $data_arr)) {
						// echo "updated";
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "FAQ Successfully Updated");
						redirect(base_url('Admin/ManageFAQ'));
					} else {
						echo "err";
						$this->session->set_flashdata("status", "error");
						$this->session->set_flashdata("msg", "Somethig Went wrong");
						redirect(base_url('Admin/ManageFAQ'));
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('faq')->result();
			$this->load->view('Admin/FAQ', $data);
		}
	}


	public function Blog()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {

				$upload_status = 'true';
				$ext = pathinfo($_FILES["img"]["name"], PATHINFO_EXTENSION);

				$title = $this->input->post('title');
				$title_slug = url_title($title, '-', TRUE);
				if (empty($title_slug)) {
					$title_slug = md5(time()) . "_blog";
				}
				$filename = $title_slug . "." . $ext;

				$config['upload_path'] = FCPATH . 'public/uploads/blog/';
				$config['allowed_types'] = 'jpg|png|jpeg|webp|gif|JPG|PNG|JPEG|WEBP|GIF';
				$config['max_size'] = 5120; // 5MB in KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('img')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
					$upload_data = $this->upload->data();
					$filename = $upload_data['file_name'];
				}


				$questions = $this->input->post('faq_questions');
				$answers = $this->input->post('faq_answers');
				$faqs = array();
				if (!empty($questions) && !empty($answers)) {
					for ($i = 0; $i < count($questions); $i++) {
						if (!empty(trim($questions[$i])) && !empty(trim($answers[$i]))) {
							$faqs[] = array(
								'question' => trim($questions[$i]),
								'answer' => trim($answers[$i])
							);
						}
					}
				}
				$faqs_json = !empty($faqs) ? json_encode($faqs, JSON_UNESCAPED_UNICODE) : null;

				$post_status = $this->input->post('status');
				$status_val = (!empty($post_status) && in_array($post_status, ['true', 'false'])) ? $post_status : 'true';

				$data_arr = array(
					"title" => $this->input->post('title'),
					"url" => $this->input->post('url'),
					"meta_title" => $this->input->post('meta_title'),
					"meta_description" => $this->input->post('meta_description'),
					"keywords" => $this->input->post('keywords'),
					"location" => $this->input->post('location'),
					"author_name" => !empty($this->input->post('author_name')) ? $this->input->post('author_name') : 'DigiCoders Team',
					"author_designation" => !empty($this->input->post('author_designation')) ? $this->input->post('author_designation') : 'Tech Expert',
					"img_alt" => $this->input->post('img_alt'),
					"canonical_url" => $this->input->post('canonical_url'),
					"content" => $this->input->post('content'),
					"img" => $filename,
					"faqs" => $faqs_json,
					"status" => $status_val,
					"date" => $this->data['date'],
					"time" => $this->data['time']
				);


				if ($this->db->insert('blog', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Blog Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something went wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				}

			}
			if ($this->uri->segment(3) == 'Update') {
				$upload_status = 'true';
				$userdata = $this->db->get_where('blog', array('id' => $this->input->post('id')))->row();

				if (!empty($_FILES["img"]["name"])) {
					$ext = pathinfo($_FILES["img"]["name"], PATHINFO_EXTENSION);

					$title = $this->input->post('title');
					$title_slug = url_title($title, '-', TRUE);
					if (empty($title_slug)) {
						$title_slug = md5(time()) . "_blog";
					}
					$filename = $title_slug . "." . $ext;

					$config['upload_path'] = FCPATH . 'public/uploads/blog/';
					$config['allowed_types'] = 'jpg|png|jpeg|webp|gif|JPG|PNG|JPEG|WEBP|GIF';
					$config['max_size'] = 5120; // 5MB in KB
					$config['file_name'] = $filename;

					// Load upload library and initialize configuration
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('img')) {
						$upload_status = "false";
					} else {
						$upload_status = "true";
						$upload_data = $this->upload->data();
						$filename = $upload_data['file_name'];
						if (!empty($userdata->img) && file_exists(FCPATH . 'public/uploads/blog/' . $userdata->img)) {
							unlink(FCPATH . 'public/uploads/blog/' . $userdata->img);
						}
					}
				} else {
					$filename = $userdata->img;
				}

				$questions = $this->input->post('faq_questions');
				$answers = $this->input->post('faq_answers');
				$faqs = array();
				if (!empty($questions) && !empty($answers)) {
					for ($i = 0; $i < count($questions); $i++) {
						if (!empty(trim($questions[$i])) && !empty(trim($answers[$i]))) {
							$faqs[] = array(
								'question' => trim($questions[$i]),
								'answer' => trim($answers[$i])
							);
						}
					}
				}
				$faqs_json = !empty($faqs) ? json_encode($faqs, JSON_UNESCAPED_UNICODE) : null;

				$post_status = $this->input->post('status');
				$status_val = (!empty($post_status) && in_array($post_status, ['true', 'false'])) ? $post_status : 'true';

				// Determine publish date/time: update publish date if changing from Draft to Published
				$pub_date = !empty($userdata->date) ? $userdata->date : $this->data['date'];
				$pub_time = !empty($userdata->time) ? $userdata->time : $this->data['time'];
				if ($userdata->status === 'false' && $status_val === 'true') {
					$pub_date = $this->data['date'];
					$pub_time = $this->data['time'];
				}

				$data_arr = array(
					"title" => $this->input->post('title'),
					"url" => $this->input->post('url'),
					"meta_title" => $this->input->post('meta_title'),
					"meta_description" => $this->input->post('meta_description'),
					"keywords" => $this->input->post('keywords'),
					"location" => $this->input->post('location'),
					"author_name" => !empty($this->input->post('author_name')) ? $this->input->post('author_name') : 'DigiCoders Team',
					"author_designation" => !empty($this->input->post('author_designation')) ? $this->input->post('author_designation') : 'Tech Expert',
					"img_alt" => $this->input->post('img_alt'),
					"canonical_url" => $this->input->post('canonical_url'),
					"content" => $this->input->post('content'),
					"img" => $filename,
					"faqs" => $faqs_json,
					"status" => $status_val,
					"date" => $pub_date,
					"time" => $pub_time
				);

				if ($upload_status === 'true') { // Ensure strict comparison here
					if ($this->db->where('id', $userdata->id)->update('blog', $data_arr)) {
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Blog Successfully Updated");
						redirect(base_url('Admin/Blog'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$data['userdata'] = $this->db->query("SELECT b.*, (SELECT COUNT(DISTINCT ip_address) FROM blog_views WHERE blog_id = b.id) AS views_count FROM blog b ORDER BY b.id DESC")->result();
			$this->load->view('Admin/Blog', $data);
		}
	}

	public function getBlogViewsDetails()
	{
		$blog_id = $this->input->post('blog_id');
		if (empty($blog_id)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid Blog ID'));
			return;
		}

		$views = $this->db->order_by('id', 'desc')->get_where('blog_views', array('blog_id' => $blog_id))->result();
		echo json_encode(array('status' => 'success', 'views' => $views));
	}


	//Admin Proifile
	public function profile()
	{
		$data['userdata'] = $this->db->where('admin_type', 'website')->get('admin_login')->result();
		$data['logindata'] = $this->db->order_by('id', 'desc')->get('tbl_adminlogindetails')->result();
		$this->load->view('Admin/Profile', $data);
	}

	##Change Password
	public function ManagePassword()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'ChangePassword') {
				$this->form_validation->set_rules('oldPassword', 'Old Password', 'required');
				$this->form_validation->set_rules('newPassword', 'New Password', 'required');
				$this->form_validation->set_rules('confirmPassword', 'Confirm Password', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$oldPassword = $this->input->post('oldPassword');
					$oldPassword = md5($oldPassword);
					$confirmPassword = $this->input->post('confirmPassword');
					$newPassword = $this->input->post('newPassword');
					if ($confirmPassword == $newPassword) {
						$newPassword = md5($newPassword);
						//select data form table 
						$query = $this->db->get_where('admin_login', array("password" => $oldPassword));
						if ($query->num_rows() > 0) {
							$data_arr = array(
								"password" => $newPassword
							);

							if ($this->db->update('admin_login', $data_arr)) {
								echo json_encode(array("status" => "success", "msg" => "Password Successfully Changed.", "title" => "Changed!", "reload" => "true", "redirect" => 'false'));
							} else {
								echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
							}
						} else {
							echo json_encode(array("status" => "error", "msg" => "Try ! Again , Old Password Not Matched.", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						//    echo "confirm password not match";
						echo json_encode(array("status" => "error", "msg" => "Confirm Password not matched", "title" => "Try ! Again, Confirm Password not match.", "reload" => "false", "redirect" => 'false'));
					}
				}
			}

			if ($this->uri->segment(3) == 'ChangeEmail') {
				$this->form_validation->set_rules('oldEmail', 'Old Email', 'required');
				$this->form_validation->set_rules('newEmail', 'New Email', 'required');
				$this->form_validation->set_rules('confirmEmail', 'Confirm Email', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$oldEmail = $this->input->post('oldEmail');

					$confirmEmail = $this->input->post('confirmEmail');
					$newEmail = $this->input->post('newEmail');
					if ($confirmEmail == $newEmail) {

						//select data form table 
						$query = $this->db->get_where('admin_login', array("email" => $oldEmail));
						if ($query->num_rows() > 0) {
							$data_arr = array(
								"email" => $newEmail
							);

							if ($this->db->update('admin_login', $data_arr)) {
								echo json_encode(array("status" => "success", "msg" => "Email Successfully Changed.", "title" => "Changed!", "reload" => "true", "redirect" => 'false'));
							} else {
								echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
							}
						} else {
							echo json_encode(array("status" => "error", "msg" => "Try ! Again , Old Password Not Matched.", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						//    echo "confirm password not match";
						echo json_encode(array("status" => "error", "msg" => "Confirm Password not matched", "title" => "Try ! Again, Confirm Password not match.", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
		} else {
			$this->load->view('Admin/ChangePassword');
		}
	}

	##Change ChangeTnxPassword
	public function ChangeTnxPassword()
	{
		$this->form_validation->set_rules('opass', 'Old Password', 'required');
		$this->form_validation->set_rules('npass', 'New Password', 'required');
		$this->form_validation->set_rules('cpass', 'Confirm Password', 'required');
		if ($this->form_validation->run() == false) {
			echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
		} else {
			$oldPassword = $this->input->post('opass');
			// var_dump($oldPassword);
			// die();
			$oldPassword = md5($oldPassword);
			$confirmPassword = $this->input->post('cpass');
			$newPassword = $this->input->post('npass');
			if ($confirmPassword == $newPassword) {
				$newPassword = md5($newPassword);
				//select data form table 
				$query = $this->db->get_where('admin_login', array("tnx_password" => $oldPassword));
				if ($query->num_rows() > 0) {
					$data_arr = array(
						"tnx_password" => $newPassword
					);

					if ($this->db->update('admin_login', $data_arr)) {
						echo json_encode(array("status" => "success", "msg" => "Tnx Password Successfully Changed.", "title" => "Changed!", "reload" => "true", "redirect" => 'true'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Something Went Wrong.", "title" => "Error!", "reload" => "true", "redirect" => 'true'));
					}
				} else {
					echo json_encode(array("status" => "error", "msg" => "Try ! Again , Old Password Not Matched.", "title" => "Error!", "reload" => "true", "redirect" => 'true'));
				}
			} else {
				//    echo "confirm password not match";
				echo json_encode(array("status" => "error", "msg" => "Confirm Password not matched", "title" => "Try ! Again, Confirm Password not match.", "reload" => "false", "redirect" => 'false'));
			}
		}


	}

	public function Registration()
	{
		$data['hr_list'] = $this->db->get_where('tbl_hr', array('status' => 'true'))->result();
		$this->db->select('registration.*, certificate.id as cert_id');
		$this->db->from('registration');
		$this->db->join('certificate', 'registration.id = certificate.refrence_no', 'left');
		$this->db->where('accept_status', 'pending');

		// Mode filter
		if (isset($_GET['mode']) && $_GET['mode'] != '') {
			$this->db->where('student_training_location', $_GET['mode']);
		}

		// Txn Status filter
		if (isset($_GET['tnxstatus']) && $_GET['tnxstatus'] != '') {
			$tnxstatus = $_GET['tnxstatus'];
			if ($tnxstatus == 'Failed') {
				$this->db->group_start();
				$this->db->where('txn_status', 'FAILED');
				$this->db->or_where('txn_status', 'PENDING');
				$this->db->group_end();
			} else {
				$this->db->where('txn_status', $tnxstatus);
			}
		}

		// Date filters
		if (isset($_GET['from']) && $_GET['from'] != '' && isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
			$this->db->where('registration.date <=', $_GET['to']);
		} elseif (isset($_GET['from']) && $_GET['from'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
		} elseif (isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date <=', $_GET['to']);
		}

		// Coupon Code filter
		if (isset($_GET['code']) && $_GET['code'] != '') {
			$this->db->where('couponcode', $_GET['code']);
		}

		// HR (Registration By) filter
		if (isset($_GET['hr']) && $_GET['hr'] != '') {
			$this->db->where('registration_by', $_GET['hr']);
		}

		$this->db->order_by('registration.id', 'desc');
		$data['userdata'] = $this->db->get()->result();

		$this->load->view("Admin/Registration", $data);
	}

	#Registeer Accepted
	public function RegistrationAccepted()
	{
		$data['hr_list'] = $this->db->get_where('tbl_hr', array('status' => 'true'))->result();
		$this->db->select('registration.*, certificate.id as cert_id');
		$this->db->from('registration');
		$this->db->join('certificate', 'registration.id = certificate.refrence_no', 'left');
		$this->db->where('accept_status', 'accept');

		// Mode filter
		if (isset($_GET['mode']) && $_GET['mode'] != '') {
			$this->db->where('student_training_location', $_GET['mode']);
		}

		// Txn Status filter
		if (isset($_GET['tnxstatus']) && $_GET['tnxstatus'] != '') {
			$tnxstatus = $_GET['tnxstatus'];
			if ($tnxstatus == 'Failed') {
				$this->db->group_start();
				$this->db->where('txn_status', 'FAILED');
				$this->db->or_where('txn_status', 'PENDING');
				$this->db->group_end();
			} else {
				$this->db->where('txn_status', $tnxstatus);
			}
		}

		// Date filters
		if (isset($_GET['from']) && $_GET['from'] != '' && isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
			$this->db->where('registration.date <=', $_GET['to']);
		} elseif (isset($_GET['from']) && $_GET['from'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
		} elseif (isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date <=', $_GET['to']);
		}

		// Coupon Code filter
		if (isset($_GET['code']) && $_GET['code'] != '') {
			$this->db->where('couponcode', $_GET['code']);
		}

		// HR (Registration By) filter
		if (isset($_GET['hr']) && $_GET['hr'] != '') {
			$this->db->where('registration_by', $_GET['hr']);
		}

		$this->db->order_by('registration.id', 'desc');
		$data['accepttdata'] = $this->db->get()->result();

		$this->load->view("Admin/RegistrationAccepted", $data);
	}

	#Export Contact
	public function ExportContact()
	{
		$this->db->select('*');
		$this->db->from('registration');
		$this->db->where('accept_status', 'accept');
		$this->db->where('id >', 1400);

		// Mode filter
		if (isset($_GET['mode']) && $_GET['mode'] != '') {
			$this->db->where('student_training_location', $_GET['mode']);
		}

		// Txn Status filter
		if (isset($_GET['tnxstatus']) && $_GET['tnxstatus'] != '') {
			$tnxstatus = $_GET['tnxstatus'];
			if ($tnxstatus == 'Failed') {
				$this->db->group_start();
				$this->db->where('txn_status', 'FAILED');
				$this->db->or_where('txn_status', 'PENDING');
				$this->db->group_end();
			} else {
				$this->db->where('txn_status', $tnxstatus);
			}
		}

		// Date filters
		if (isset($_GET['from']) && $_GET['from'] != '' && isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
			$this->db->where('registration.date <=', $_GET['to']);
		} elseif (isset($_GET['from']) && $_GET['from'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
		} elseif (isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date <=', $_GET['to']);
		}

		// Coupon Code filter
		if (isset($_GET['code']) && $_GET['code'] != '') {
			$this->db->where('couponcode', $_GET['code']);
		}

		$this->db->order_by('id', 'desc');
		$data['accepttdata'] = $this->db->get()->result();

		$this->load->view("Admin/ExportContact", $data);
	}

	public function AllRegistrations()
	{
		$data['hr_list'] = $this->db->get_where('tbl_hr', array('status' => 'true'))->result();
		$this->db->select('registration.*, certificate.id as cert_id');
		$this->db->from('registration');
		$this->db->join('certificate', 'registration.id = certificate.refrence_no', 'left');

		// Mode filter
		if (isset($_GET['mode']) && $_GET['mode'] != '') {
			$this->db->where('student_training_location', $_GET['mode']);
		}

		// Txn Status filter
		if (isset($_GET['tnxstatus']) && $_GET['tnxstatus'] != '') {
			$tnxstatus = $_GET['tnxstatus'];
			if ($tnxstatus == 'Failed') {
				$this->db->group_start();
				$this->db->where('txn_status', 'FAILED');
				$this->db->or_where('txn_status', 'PENDING');
				$this->db->group_end();
			} else {
				$this->db->where('txn_status', $tnxstatus);
			}
		}

		// Date filters
		if (isset($_GET['from']) && $_GET['from'] != '' && isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
			$this->db->where('registration.date <=', $_GET['to']);
		} elseif (isset($_GET['from']) && $_GET['from'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
		} elseif (isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date <=', $_GET['to']);
		}

		// Coupon Code filter
		if (isset($_GET['code']) && $_GET['code'] != '') {
			$this->db->where('couponcode', $_GET['code']);
		}

		// HR (Registration By) filter
		if (isset($_GET['hr']) && $_GET['hr'] != '') {
			$this->db->where('registration_by', $_GET['hr']);
		}

		$this->db->order_by('registration.id', 'desc');
		$data['accepttdata'] = $this->db->get()->result();

		$this->load->view("Admin/AllRegistrations", $data);
	}

	#Registeer Rejected
	public function RegistrationRejected()
	{
		$data['hr_list'] = $this->db->get_where('tbl_hr', array('status' => 'true'))->result();
		$this->db->select('registration.*, certificate.id as cert_id');
		$this->db->from('registration');
		$this->db->join('certificate', 'registration.id = certificate.refrence_no', 'left');
		$this->db->where('accept_status', 'reject');

		// Mode filter
		if (isset($_GET['mode']) && $_GET['mode'] != '') {
			$this->db->where('student_training_location', $_GET['mode']);
		}

		// Txn Status filter
		if (isset($_GET['tnxstatus']) && $_GET['tnxstatus'] != '') {
			$tnxstatus = $_GET['tnxstatus'];
			if ($tnxstatus == 'Failed') {
				$this->db->group_start();
				$this->db->where('txn_status', 'FAILED');
				$this->db->or_where('txn_status', 'PENDING');
				$this->db->group_end();
			} else {
				$this->db->where('txn_status', $tnxstatus);
			}
		}

		// Date filters
		if (isset($_GET['from']) && $_GET['from'] != '' && isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
			$this->db->where('registration.date <=', $_GET['to']);
		} elseif (isset($_GET['from']) && $_GET['from'] != '') {
			$this->db->where('registration.date >=', $_GET['from']);
		} elseif (isset($_GET['to']) && $_GET['to'] != '') {
			$this->db->where('registration.date <=', $_GET['to']);
		}

		// Coupon Code filter
		if (isset($_GET['code']) && $_GET['code'] != '') {
			$this->db->where('couponcode', $_GET['code']);
		}

		// HR (Registration By) filter
		if (isset($_GET['hr']) && $_GET['hr'] != '') {
			$this->db->where('registration_by', $_GET['hr']);
		}

		$this->db->order_by('registration.id', 'desc');
		$data['rejectdata'] = $this->db->get()->result();

		$this->load->view("Admin/RegistrationRejected", $data);
	}##certificate Manage
	public function ManageCertificate()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('ref_no', 'Reference No', 'required|trim');
				$this->form_validation->set_rules('mobile', 'Mobile No', 'required|trim');
				$this->form_validation->set_rules('tech', 'Technology', 'required|trim');
				$this->form_validation->set_rules('grade', 'Grade', 'required|trim');
				$this->form_validation->set_rules('traning_end_date', 'Traning End Date', 'required');
				$this->form_validation->set_rules('student_name', 'Student Name', 'required');
				$this->form_validation->set_rules('course', 'Course', 'required');
				$this->form_validation->set_rules('duration', 'Duration', 'required');
				$this->form_validation->set_rules('traning_start_date', 'Traning Start Date', 'required');
				$this->form_validation->set_rules('cerificate_issuedate', 'Cerificate Issue Date', 'required|trim');

				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$filename = "default.png";
					$upload_status = "true";

					if (!empty($_FILES['image']['name'])) {
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$filename = md5(time()) . "_certificate" . "." . $ext;
						$config['upload_path'] = './public/uploads/certificate/';
						$config['allowed_types'] = 'jpg|png|jpeg';
						$config['max_size'] = 100; // In KB
						$config['file_name'] = $filename;

						$this->upload->initialize($config);
						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
							echo json_encode(array("status" => "error", "msg" => $this->upload->display_errors(), "title" => "Upload Error", "reload" => "false", "redirect" => 'false'));
							return;
						}
					}

					if ($upload_status == "true") {
						$data_arr = array(
							"refrence_no" => $this->input->post('ref_no'),
							"full_ref_no" => "DCT/" . date('Y') . "/" . $this->input->post('ref_no'),
							"name" => $this->input->post('student_name'),
							"mobile" => $this->input->post('mobile'),
							"course" => $this->input->post('course'),
							"technology" => $this->input->post('tech'),
							"grade" => $this->input->post('grade'),
							"duration" => $this->input->post('duration'),
							"image" => $filename,
							"training_start_date" => $this->input->post('traning_start_date'),
							"training_end_date" => $this->input->post('traning_end_date'),
							"certificate_issue_date" => $this->input->post('cerificate_issuedate'),
							"status" => 'true',
							"date" => $this->data['date'],
							"time" => $this->data['time']
						);

						if ($this->db->insert('certificate', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Certificate Successfully Added.", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Database Error", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}
			if ($this->uri->segment(3) == 'Edit') {
				if ($this->uri->segment(4)) {
					$id = $this->uri->segment(4);
					$result = $this->db->get_where('certificate', array("id" => $id))->row_array();
					//  var_dump($result);
					echo json_encode($result);
				}
			}
			if ($this->uri->segment(3) == "Update") {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('ref_no', 'Reference No', 'required|trim');
				$this->form_validation->set_rules('mobile', 'Mobile No', 'required|trim');
				$this->form_validation->set_rules('tech', 'Technology', 'required|trim');
				$this->form_validation->set_rules('grade', 'Grade', 'required|trim');
				$this->form_validation->set_rules('traning_end_date', 'Traning End Date', 'required');
				$this->form_validation->set_rules('student_name', 'Student Name', 'required');
				$this->form_validation->set_rules('course', 'Course', 'required');
				$this->form_validation->set_rules('duration', 'Duration', 'required');
				$this->form_validation->set_rules('traning_start_date', 'Traning Start Date', 'required');
				$this->form_validation->set_rules('cerificate_issuedate', 'Cerificate Issue Date', 'required|trim');

				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$id = $this->input->post('id');
					$userdata = $this->db->get_where('certificate', array('id' => $id))->row();
					$filename = $userdata->image;
					$upload_status = "true";

					if (!empty($_FILES['image']['name'])) {
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$filename = md5(time()) . "_certificate" . "." . $ext;
						$config['upload_path'] = './public/uploads/certificate/';
						$config['allowed_types'] = 'jpg|png|jpeg';
						$config['max_size'] = 100; // In KB
						$config['file_name'] = $filename;
						$this->upload->initialize($config);
						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
							echo json_encode(array("status" => "error", "msg" => $this->upload->display_errors(), "title" => "Upload Error", "reload" => "false", "redirect" => 'false'));
							return;
						} else {
							if ($userdata->image && file_exists('./public/uploads/certificate/' . $userdata->image)) {
								unlink('./public/uploads/certificate/' . $userdata->image);
							}
						}
					}

					$data_arr = array(
						"refrence_no" => $this->input->post('ref_no'),
						"full_ref_no" => "DCT/" . date('Y') . "/" . $this->input->post('ref_no'),
						"name" => $this->input->post('student_name'),
						"mobile" => $this->input->post('mobile'),
						"course" => $this->input->post('course'),
						"technology" => $this->input->post('tech'),
						"grade" => $this->input->post('grade'),
						"duration" => $this->input->post('duration'),
						"image" => $filename,
						"training_start_date" => $this->input->post('traning_start_date'),
						"training_end_date" => $this->input->post('traning_end_date'),
						"certificate_issue_date" => $this->input->post('cerificate_issuedate'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($upload_status == 'true') {
						if ($this->db->where('id', $id)->update('certificate', $data_arr)) {
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Certificate Successfully Updated");
							redirect(base_url('Admin/ManageCertificate'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Update Failed", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('certificate')->result();
			$this->load->view("Admin/ManageCertificate", $data);
		}
	}

	public function ImportCertificates()
	{
		$this->load->view('Admin/ImportCertificates', $this->data);
	}

	public function DownloadCertificateSample()
	{
		$this->load->helper('download');
		$csv_data = "Ref No,Example Ref No,Name,Training Type,Technology,Duration,From Date,To Date,Date of Issue,Grade\n";
		$csv_data .= "1234,DCT/2024/1234,John Doe,Vocational Training,PHP,45 days,2024-01-01,2024-02-15,2024-03-01,A+\n";
		force_download('certificate_sample.csv', $csv_data);
	}

	public function ImportProcessAjax($action = '')
	{
		if ($action == 'upload') {
			if (empty($_FILES['excel_file']['name'])) {
				echo json_encode(['status' => 'error', 'msg' => 'No file selected']);
				return;
			}

			$config['upload_path'] = './public/uploads/temp/';
			$config['allowed_types'] = 'xls|xlsx';
			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, true);
			}

			$this->upload->initialize($config);
			if (!$this->upload->do_upload('excel_file')) {
				echo json_encode(['status' => 'error', 'msg' => $this->upload->display_errors()]);
				return;
			}

			$upload_data = $this->upload->data();
			$file_path = $upload_data['full_path'];

			try {
				// Ensure autoloader or library is present
				if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
					echo json_encode(['status' => 'error', 'msg' => 'PhpSpreadsheet library not found. Please run "composer require phpoffice/phpspreadsheet"']);
					return;
				}

				$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
				$worksheet = $spreadsheet->getActiveSheet();
				$highestRow = $worksheet->getHighestRow();

				// Get preview (first 5 data rows)
				$preview = [];
				for ($i = 2; $i <= min(6, $highestRow); $i++) {
					$preview[] = $worksheet->rangeToArray('A' . $i . ':J' . $i, NULL, TRUE, FALSE)[0];
				}

				$this->session->unset_userdata('import_errors');
				$this->session->unset_userdata('import_missing_mobile');
				$this->session->unset_userdata('import_duplicates');

				echo json_encode([
					'status' => 'success',
					'temp_file' => $upload_data['file_name'],
					'total_rows' => $highestRow - 1,
					'preview' => $preview
				]);
			} catch (\Exception $e) {
				echo json_encode(['status' => 'error', 'msg' => 'Error reading file: ' . $e->getMessage()]);
			}
		}

		if ($action == 'process') {
			$temp_file = $this->input->post('temp_file');
			$start = $this->input->post('start');
			$limit = $this->input->post('limit');
			$file_path = './public/uploads/temp/' . $temp_file;

			if (!file_exists($file_path)) {
				echo json_encode(['status' => 'error', 'msg' => 'Temporary file not found']);
				return;
			}

			try {
				$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
				$worksheet = $spreadsheet->getActiveSheet();

				$imported = 0;
				$duplicates = 0;
				$missing = 0;
				$errors = 0;

				$error_list = $this->session->userdata('import_errors') ?: [];
				$missing_list = $this->session->userdata('import_missing_mobile') ?: [];
				$duplicates_list = $this->session->userdata('import_duplicates') ?: [];

				$highestRow = $worksheet->getHighestRow();

				for ($row = $start + 1; $row < $start + 1 + $limit; $row++) {
					if ($row > $highestRow)
						break;

					$rowData = $worksheet->rangeToArray('A' . $row . ':J' . $row, NULL, TRUE, FALSE)[0];
					if (empty($rowData[0]))
						continue;

					$ref_no = trim($rowData[0]);
					$full_ref_no = trim($rowData[1]);
					$name = trim($rowData[2]);
					$course = trim($rowData[3]);
					$tech = trim($rowData[4]);
					$duration = trim($rowData[5]);

					$start_date = $this->_formatDate($rowData[6]);
					$end_date = $this->_formatDate($rowData[7]);
					$issue_date = $this->_formatDate($rowData[8]);
					$grade = trim($rowData[9]);

					// Check duplicate
					$check = $this->db->get_where('certificate', ['refrence_no' => $ref_no])->row();
					if ($check) {
						$duplicates++;
						$duplicates_list[] = array_merge($rowData, ['Reason' => 'Already exists in database']);
						continue;
					}

					// Mobile fetch
					$reg = $this->db->get_where('registration', ['id' => $ref_no])->row();
					$mobile = $reg ? $reg->mobile : 'Missing';

					if ($mobile == 'Missing') {
						$missing++;
						$missing_list[] = $rowData;
					}

					$insert_data = [
						'refrence_no' => $ref_no,
						'full_ref_no' => $full_ref_no ?: ("DCT/" . date('Y') . "/" . $ref_no),
						'name' => $name,
						'mobile' => $mobile,
						'course' => $course,
						'technology' => $tech,
						'grade' => $grade,
						'duration' => $duration,
						'image' => 'default.png',
						'training_start_date' => $start_date,
						'training_end_date' => $end_date,
						'certificate_issue_date' => $issue_date,
						'status' => 'true',
						'date' => date('Y-m-d'),
						'time' => date('H:i:s')
					];

					if ($this->db->insert('certificate', $insert_data)) {
						$imported++;
					} else {
						$errors++;
						$error_list[] = array_merge($rowData, ['Error' => $this->db->error()['message']]);
					}
				}

				$this->session->set_userdata('import_errors', $error_list);
				$this->session->set_userdata('import_missing_mobile', $missing_list);
				$this->session->set_userdata('import_duplicates', $duplicates_list);

				echo json_encode([
					'status' => 'success',
					'imported' => $imported,
					'duplicates' => $duplicates,
					'missing' => $missing,
					'errors' => $errors
				]);

			} catch (\Exception $e) {
				echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
			}
		}
	}

	public function DownloadImportReport($type = 'errors')
	{
		$this->load->helper('download');
		if ($type == 'errors') {
			$data = $this->session->userdata('import_errors');
			$filename = 'import_errors_' . date('Ymd_His') . '.csv';
		} elseif ($type == 'missing_mobile') {
			$data = $this->session->userdata('import_missing_mobile');
			$filename = 'missing_mobile_' . date('Ymd_His') . '.csv';
		} elseif ($type == 'duplicates') {
			$data = $this->session->userdata('import_duplicates');
			$filename = 'duplicate_records_' . date('Ymd_His') . '.csv';
		}

		if (empty($data)) {
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', 'No data available to download');
			redirect('Admin/ImportCertificates');
		}

		$header_extra = "";
		if ($type == 'errors')
			$header_extra = ",Error";
		if ($type == 'duplicates')
			$header_extra = ",Reason";

		$header = "Ref No,Example Ref No,Name,Training Type,Technology,Duration,From Date,To Date,Date of Issue,Grade" . $header_extra . "\n";
		$csv_content = $header;
		foreach ($data as $row) {
			$csv_content .= implode(',', array_map(function ($val) {
				return '"' . str_replace('"', '""', $val) . '"';
			}, (array) $row)) . "\n";
		}

		force_download($filename, $csv_content);
	}

	private function _formatDate($date)
	{
		if (is_numeric($date)) {
			return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date)->format('Y-m-d');
		}
		if (empty($date))
			return date('Y-m-d');
		$d = strtotime($date);
		return $d ? date('Y-m-d', $d) : date('Y-m-d');
	}

	##Admin/ManageFinalYearProject
	public function ManageFinalYearProject()
	{


		$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('final_year_project', array('accept_status' => 'pending'))->result();
		$data['accepttdata'] = $this->db->order_by('id', 'desc')->get_where('final_year_project', array('accept_status' => 'accept'))->result();
		$data['rejectdata'] = $this->db->order_by('id', 'desc')->get_where('final_year_project', array('accept_status' => 'reject'))->result();

		// $data['userdata'] = $this->db->order_by('id', 'desc')->get_where('final_year_project',array("status"=>"true"))->result();
		// $data['userdata1'] = $this->db->order_by('id', 'desc')->get_where('final_year_project',array("status"=>"false"))->result();
		$this->load->view("Admin/FinaYlearProject", $data);
	}

	##manage Appreciation 
	public function ManageAppreciation()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_Appreciation" . "." . $ext;
					$config['upload_path'] = './public/uploads/appreciation/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('appreciation', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Partner Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit apprec
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$userdata = $this->db->get_where('appreciation', array('id' => $this->input->post('id')))->row();
					$oldimg = $userdata->image;
					if (empty($_FILES['image']['name'])) {
						$filename = $userdata->image;
					} else {
						$upload_status = "true";
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$filename = md5(time()) . "_Appreciation" . "." . $ext;
						$config['upload_path'] = './public/uploads/appreciation/';
						$config['allowed_types'] = 'jpg|png|jpeg';
						$config['max_size'] = 100; // In KB
						$filesize = $config['max_size'];
						$config['file_name'] = $filename;
						// image upload code initilization
						$this->upload->initialize($config);
						$this->load->library('upload', $config);

						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
						} else {
							if ($oldimg && file_exists('./public/uploads/appreciation/' . $oldimg)) {
								unlink('./public/uploads/appreciation/' . $oldimg);
							}
						}
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($this->db->where('id', $userdata->id)->update('appreciation', $data_arr)) {

						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Appreciation Successfully Updated");
						redirect(base_url('Admin/ManageAppreciation'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('appreciation')->result();
			$this->load->view("Admin/Appreciation", $data);
		}
	}

	##manage Advisory
	public function ManageAdvisory()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_Advisory" . "." . $ext;
					$config['upload_path'] = './public/uploads/advisory/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('advisory', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Advisory Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit apprec
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_Advisory" . "." . $ext;
					$config['upload_path'] = './public/uploads/advisory/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('advisory', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "advisory";
						$unlink_filename = $img;
						$unlink_folder = "advisory";
						if ($this->db->where('id', $userdata->id)->update('advisory', $data_arr)) {
							if (!empty($_FILES['image']['name'])) {
								if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
									unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
								}
							}
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Advisory Successfully Updated");
							redirect(base_url('Admin/ManageAdvisory'));
						} else {
							echo "error";
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('advisory')->result();
			$this->load->view("Admin/Advisory", $data);
		}
	}

	##Manage Gallery
	public function ManageGallery()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('category', 'Category', 'required|trim');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_photo" . "." . $ext;
					$config['upload_path'] = './public/uploads/gallery/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"category" => $this->input->post('category'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('gallery', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Picture Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit apprec
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_photo" . "." . $ext;
					$config['upload_path'] = './public/uploads/gallery/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"category" => $this->input->post('category'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('gallery', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "gallery";
						$unlink_filename = $img;
						$unlink_folder = "gallery";

						if ($this->db->where('id', $userdata->id)->update('gallery', $data_arr)) {
							if (!empty($_FILES['image']['name'])) {
								if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
									unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
								}
							}
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Picture Successfully Updated");
							redirect(base_url('Admin/ManageGallery'));
						} else {
							echo "error";
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('gallery')->result();
			$this->load->view("Admin/Gallery", $data);
		}
	}


	##Manage Farwell
	public function ManageFarwell()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('category', 'Category', 'required|trim');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_photo" . "." . $ext;
					$config['upload_path'] = './public/uploads/farwell/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"category" => $this->input->post('category'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('farwell/', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Picture Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit apprec
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_photo" . "." . $ext;
					$config['upload_path'] = './public/uploads/farwell/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"category" => $this->input->post('category'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('farwell', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "farwell";
						$unlink_filename = $img;
						$unlink_folder = "farwell";

						if ($this->db->where('id', $userdata->id)->update('farwell', $data_arr)) {
							if (!empty($_FILES['image']['name'])) {
								if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
									unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
								}
							}
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Picture Successfully Updated");
							redirect(base_url('Admin/ManageFarwell'));
						} else {
							echo "error";
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('farwell')->result();
			$this->load->view("Admin/Farwell", $data);
		}
	}


	##Manage placement
	public function placement()
	{
		$this->load->model('Placement_model');
		$package_modes = $this->Placement_model->get_package_modes();

		if ($this->uri->segment(3) == 'Add') {
			$student_name = trim((string) $this->input->post('student_name', TRUE));
			$college_name = trim((string) $this->input->post('college_name', TRUE));
			$job_role = trim((string) $this->input->post('job_role', TRUE));
			$recruiter_id = (int) $this->input->post('recruiter_id');
			$placement_year = (int) $this->input->post('placement_year');
			$package_display_mode = trim((string) $this->input->post('package_display_mode', TRUE));
			$package_amount = trim((string) $this->input->post('package_amount', TRUE));
			$status = ($this->input->post('status') === 'false') ? 'false' : 'true';
			$display_order = (int) $this->input->post('display_order');
			$is_featured = ($this->input->post('is_featured') === '1' || $this->input->post('is_featured') === 'on') ? 1 : 0;
			$featured_order = max(0, (int) $this->input->post('featured_order'));
			$is_top_placement = ($this->input->post('is_top_placement') === '1' || $this->input->post('is_top_placement') === 'on') ? 1 : 0;

			if ($is_featured === 1 && $status === 'true' && $this->Placement_model->count_featured_placements() >= 10) {
				echo json_encode(array("status" => "error", "msg" => "Maximum 10 active placements can be featured at once. Unfeature an existing one first.", "title" => "Featured Limit Reached", "reload" => "false", "redirect" => 'false'));
				return;
			}

			if ($student_name === '' || $college_name === '' || $recruiter_id <= 0 || $placement_year < 2015 || $placement_year > ((int) date('Y') + 2)) {
				echo json_encode(array("status" => "error", "msg" => "Please fill Student Name, College Name, Recruiter/Company, and valid Placement Year.", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				return;
			}
			if (!array_key_exists($package_display_mode, $package_modes)) {
				echo json_encode(array("status" => "error", "msg" => "Invalid Package Display Option selected.", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				return;
			}
			if ($package_display_mode === 'actual_package' && $package_amount === '') {
				echo json_encode(array("status" => "error", "msg" => "Package Amount is required when Show Package is selected.", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				return;
			}
			if ($package_display_mode !== 'actual_package') {
				$package_amount = null;
			}
			$recruiter = $this->db->get_where('tbl_recruiters', array('id' => $recruiter_id))->row();
			if (!$recruiter) {
				echo json_encode(array("status" => "error", "msg" => "Selected Recruiter/Company does not exist.", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				return;
			}
			if (empty($_FILES['image']['name'])) {
				echo json_encode(array("status" => "error", "msg" => "Student Photo is required.", "title" => "Validation Error", "reload" => "false", "redirect" => 'false'));
				return;
			}

			if (!is_dir('./public/uploads/placement/')) {
				mkdir('./public/uploads/placement/', 0777, true);
			}
			$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
			$base_slug = url_title($student_name, '-', TRUE);
			$filename = (!empty($base_slug) ? $base_slug : 'placement') . "-" . time() . "." . $ext;
			$config['upload_path'] = './public/uploads/placement/';
			$config['allowed_types'] = 'jpg|png|jpeg|JPG|PNG|JPEG|webp|WEBP';
			$config['max_size'] = 500; // KB
			$config['file_name'] = $filename;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('image')) {
				$upload_err = strip_tags($this->upload->display_errors());
				echo json_encode(array("status" => "error", "msg" => $upload_err ?: "Image upload failed (max 500 KB, JPG/PNG/WEBP).", "title" => "Upload Error!", "reload" => "false", "redirect" => 'false'));
				return;
			}

			$uploadData = $this->upload->data();
			$filename = $uploadData['file_name'];
			$alt_text = $student_name . ' placed at ' . $recruiter->name . ' - DigiCoders Technologies';
			$title = $student_name . ' - ' . $recruiter->name . ' (' . $placement_year . ')';

			$data_arr = array(
				"student_name"         => $student_name,
				"photo"                => $filename,
				"college_name"         => $college_name,
				"job_role"             => $job_role !== '' ? $job_role : null,
				"placement_year"       => $placement_year,
				"package_amount"       => $package_amount,
				"package_display_mode" => $package_display_mode,
				"recruiter_id"         => $recruiter_id,
				"display_order"        => $display_order,
				"is_featured"          => $is_featured,
				"featured_order"       => $featured_order,
				"is_top_placement"     => $is_top_placement,
				"banner"               => 'placement',
				"status"               => $status,
				"alt_text"             => $alt_text,
				"title"                => $title,
			);

			if ($this->db->insert('placement', $data_arr)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array("status" => "success", "msg" => "Placement Record Added Successfully", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
			} else {
				echo json_encode(array("status" => "error", "msg" => "Database error: Could not save placement record.", "title" => "Error", "reload" => "false", "redirect" => 'false'));
			}
			return;
		}

		if ($this->uri->segment(3) == 'Update') {
			$id = (int) $this->input->post('id');
			$userdata = $this->db->get_where('placement', array('id' => $id))->row();
			$is_ajax = $this->input->is_ajax_request();
			if (!$userdata) {
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => "Placement record not found.", "title" => "Error"));
					return;
				}
				redirect(base_url('Admin/placement'));
				return;
			}

			$student_name = trim((string) $this->input->post('student_name', TRUE));
			$college_name = trim((string) $this->input->post('college_name', TRUE));
			$job_role = trim((string) $this->input->post('job_role', TRUE));
			$recruiter_id = (int) $this->input->post('recruiter_id');
			$placement_year = (int) $this->input->post('placement_year');
			$package_display_mode = trim((string) $this->input->post('package_display_mode', TRUE));
			$package_amount = trim((string) $this->input->post('package_amount', TRUE));
			$status = ($this->input->post('status') === 'false') ? 'false' : 'true';
			$display_order = (int) $this->input->post('display_order');
			$is_featured = ($this->input->post('is_featured') === '1' || $this->input->post('is_featured') === 'on') ? 1 : 0;
			$featured_order = max(0, (int) $this->input->post('featured_order'));
			$is_top_placement = ($this->input->post('is_top_placement') === '1' || $this->input->post('is_top_placement') === 'on') ? 1 : 0;

			if ($is_featured === 1 && $status === 'true' && $this->Placement_model->count_featured_placements($id) >= 10) {
				$err = "Maximum 10 active placements can be featured at once. Unfeature an existing one first.";
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => $err, "title" => "Featured Limit Reached"));
					return;
				}
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("msg", $err);
				redirect(base_url('Admin/placement'));
				return;
			}

			if ($student_name === '' || $college_name === '' || $recruiter_id <= 0 || $placement_year < 2015 || $placement_year > ((int) date('Y') + 2)) {
				$err = "Please fill Student Name, College Name, Recruiter/Company, and valid Placement Year.";
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => $err, "title" => "Validation Error"));
					return;
				}
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("msg", $err);
				redirect(base_url('Admin/placement'));
				return;
			}
			if (!array_key_exists($package_display_mode, $package_modes)) {
				$err = "Invalid Package Display Option selected.";
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => $err, "title" => "Validation Error"));
					return;
				}
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("msg", $err);
				redirect(base_url('Admin/placement'));
				return;
			}
			if ($package_display_mode === 'actual_package' && $package_amount === '') {
				$err = "Package Amount is required when Show Package is selected.";
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => $err, "title" => "Validation Error"));
					return;
				}
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("msg", $err);
				redirect(base_url('Admin/placement'));
				return;
			}
			if ($package_display_mode !== 'actual_package') {
				$package_amount = null;
			}
			$recruiter = $this->db->get_where('tbl_recruiters', array('id' => $recruiter_id))->row();
			if (!$recruiter) {
				$err = "Selected Recruiter/Company does not exist.";
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => $err, "title" => "Validation Error"));
					return;
				}
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("msg", $err);
				redirect(base_url('Admin/placement'));
				return;
			}

			$old_img = $userdata->photo;
			$filename = $old_img;
			if (!empty($_FILES['photo']['name'])) {
				$ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
				$base_slug = url_title($student_name, '-', TRUE);
				$filename = (!empty($base_slug) ? $base_slug : 'placement') . "-" . time() . "." . $ext;
				$config['upload_path'] = './public/uploads/placement/';
				$config['allowed_types'] = 'jpg|png|jpeg|JPG|PNG|JPEG|webp|WEBP';
				$config['max_size'] = 500; // KB
				$config['file_name'] = $filename;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				if (!$this->upload->do_upload('photo')) {
					$upload_err = strip_tags($this->upload->display_errors());
					if ($is_ajax) {
						echo json_encode(array("status" => "error", "msg" => $upload_err ?: "Image upload failed.", "title" => "Upload Error"));
						return;
					}
					$this->session->set_flashdata("status", "error");
					$this->session->set_flashdata("msg", $upload_err);
					redirect(base_url('Admin/placement'));
					return;
				}
				$uploadData = $this->upload->data();
				$filename = $uploadData['file_name'];
			}

			$alt_text = $student_name . ' placed at ' . $recruiter->name . ' - DigiCoders Technologies';
			$title = $student_name . ' - ' . $recruiter->name . ' (' . $placement_year . ')';

			$data_arr = array(
				"student_name"         => $student_name,
				"photo"                => $filename,
				"college_name"         => $college_name,
				"job_role"             => $job_role !== '' ? $job_role : null,
				"placement_year"       => $placement_year,
				"package_amount"       => ($package_display_mode === 'actual_package') ? $package_amount : null,
				"package_display_mode" => $package_display_mode,
				"recruiter_id"         => $recruiter_id,
				"display_order"        => $display_order,
				"is_featured"          => $is_featured,
				"featured_order"       => $featured_order,
				"is_top_placement"     => $is_top_placement,
				"banner"               => 'placement',
				"status"               => $status,
				"alt_text"             => $alt_text,
				"title"                => $title,
			);

			if ($this->db->where('id', $userdata->id)->update('placement', $data_arr)) {
				if (!empty($_FILES['photo']['name']) && $old_img && is_file('./public/uploads/placement/' . $old_img)) {
					@unlink('./public/uploads/placement/' . $old_img);
				}
				$this->_invalidate_placement_cache();
				if ($is_ajax) {
					echo json_encode(array("status" => "success", "msg" => "Placement Record Updated Successfully", "title" => "Updated!"));
					return;
				}
				$this->session->set_flashdata("status", "success");
				$this->session->set_flashdata("msg", "Placement Record Updated Successfully");
				redirect(base_url('Admin/placement'));
			} else {
				if ($is_ajax) {
					echo json_encode(array("status" => "error", "msg" => "Failed to update placement record.", "title" => "Error"));
					return;
				}
				echo "error";
			}
			return;
		}

		// List placements with optional search/filter
		$filters = array(
			'active_only'   => false,
			'search'        => trim((string) $this->input->get('search', TRUE)),
			'recruiter_id'  => trim((string) $this->input->get('recruiter_id', TRUE)),
			'year'          => trim((string) $this->input->get('year', TRUE)),
			'status'        => trim((string) $this->input->get('status', TRUE)),
			'featured_only' => ($this->input->get('featured', TRUE) === '1'),
			'top_only'      => ($this->input->get('featured', TRUE) === 'top'),
			'sort'          => 'custom',
		);

		$data['userdata'] = $this->Placement_model->get_placements($filters);
		$data['recruiters'] = $this->Placement_model->get_recruiters(array('active_only' => true, 'order_by_name' => true));
		$data['all_recruiters'] = $this->Placement_model->get_recruiters(array('active_only' => false, 'order_by_name' => true));
		$data['years'] = $this->Placement_model->get_active_years();
		$data['package_modes'] = $package_modes;
		$data['filters'] = $filters;
		$data['featured_count'] = $this->Placement_model->count_featured_placements();
		$data['placement_model'] = $this->Placement_model;
		$this->load->view("Admin/placement", $data);
	}

	/**
	 * Bulk-delete multiple placement records and clean up their photos.
	 */
	public function BulkDeletePlacements()
	{
		$raw_ids = $this->input->post('ids');
		if (!is_array($raw_ids) || empty($raw_ids)) {
			echo json_encode(array('status' => 'error', 'msg' => 'No placement records selected.'));
			return;
		}

		$ids = array_values(array_unique(array_filter(array_map('intval', $raw_ids), function ($v) {
			return $v > 0;
		})));
		if (empty($ids)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid placement IDs provided.'));
			return;
		}

		$rows = $this->db->select('id, photo')->where_in('id', $ids)->get('placement')->result();
		if (empty($rows)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Selected placement records not found.'));
			return;
		}

		$this->db->where_in('id', $ids);
		if ($this->db->delete('placement')) {
			foreach ($rows as $row) {
				if (!empty($row->photo) && is_file('./public/uploads/placement/' . $row->photo)) {
					@unlink('./public/uploads/placement/' . $row->photo);
				}
			}
			$this->_invalidate_placement_cache();
			$deleted = count($rows);
			echo json_encode(array(
				'status'        => 'success',
				'deleted_count' => $deleted,
				'msg'           => $deleted . ' placement record(s) deleted successfully.',
			));
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Database error while deleting selected placements.'));
		}
	}

	/**
	 * Quick-toggle Featured Top 10 status & order for a placement record.
	 */
	public function ToggleFeaturedPlacement()
	{
		$id = (int) $this->input->post('id');
		$is_featured = ((int) $this->input->post('is_featured') === 1) ? 1 : 0;
		$featured_order = max(0, (int) $this->input->post('featured_order'));

		$row = $this->db->get_where('placement', array('id' => $id))->row();
		if (!$row) {
			echo json_encode(array('status' => 'error', 'msg' => 'Placement record not found.'));
			return;
		}

		$this->load->model('Placement_model');
		if ($is_featured === 1 && $row->status === 'true' && $this->Placement_model->count_featured_placements($id) >= 10) {
			echo json_encode(array('status' => 'error', 'msg' => 'Maximum 10 active placements can be featured at once. Unfeature another student first.'));
			return;
		}

		if ($is_featured === 1 && $featured_order === 0) {
			$featured_order = $this->Placement_model->count_featured_placements($id) + 1;
		}

		$this->db->where('id', $id)->update('placement', array(
			'is_featured'    => $is_featured,
			'featured_order' => $featured_order,
		));
		$this->_invalidate_placement_cache();

		echo json_encode(array(
			'status'         => 'success',
			'featured_count' => $this->Placement_model->count_featured_placements(),
			'featured_order' => $featured_order,
			'msg'            => $is_featured ? 'Marked as Top 10 Featured Placement.' : 'Removed from Top 10 Featured Placements.',
		));
	}

	/**
	 * Admin CRUD for Upcoming Technical Training Batches (/technical-training & landing pages).
	 */
	public function UpcomingBatches()
	{
		$this->load->model('Upcoming_batch_model');
		$action = $this->uri->segment(3);

		if ($action === 'Add') {
			$batch_date = trim((string) $this->input->post('batch_date', TRUE));
			$title = trim((string) $this->input->post('title', TRUE));
			$programs = trim((string) $this->input->post('programs', TRUE));
			$duration = trim((string) $this->input->post('duration', TRUE));
			$branch_mode = trim((string) $this->input->post('branch_mode', TRUE));
			$batch_timing = trim((string) $this->input->post('batch_timing', TRUE));
			$display_order = (int) $this->input->post('display_order');
			$status = ($this->input->post('status') === '0') ? 0 : 1;

			if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $batch_date)) {
				echo json_encode(array('status' => 'error', 'title' => 'Validation Error', 'msg' => 'Please enter a valid Batch Start Date.'));
				return;
			}
			if ($title === '') {
				$title = 'Batch — ' . date('d M Y', strtotime($batch_date));
			}
			if ($programs === '') {
				$programs = 'All Technical Training & Internship Programs';
			}
			if ($branch_mode === '') {
				$branch_mode = 'Lucknow, Kanpur, Gorakhpur & Online';
			}

			$inserted = $this->Upcoming_batch_model->create_batch(array(
				'batch_date'    => $batch_date,
				'title'         => $title,
				'programs'      => $programs,
				'duration'      => $duration !== '' ? $duration : null,
				'branch_mode'   => $branch_mode,
				'batch_timing'  => $batch_timing !== '' ? $batch_timing : null,
				'display_order' => $display_order,
				'status'        => $status,
			));

			if ($inserted) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'title' => 'Added', 'msg' => 'Upcoming batch added successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'title' => 'Error', 'msg' => 'Failed to add upcoming batch.'));
			}
			return;
		}

		if ($action === 'Update') {
			$id = (int) $this->input->post('id');
			$existing = $this->Upcoming_batch_model->get_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'title' => 'Error', 'msg' => 'Batch record not found.'));
				return;
			}

			$batch_date = trim((string) $this->input->post('batch_date', TRUE));
			$title = trim((string) $this->input->post('title', TRUE));
			$programs = trim((string) $this->input->post('programs', TRUE));
			$duration = trim((string) $this->input->post('duration', TRUE));
			$branch_mode = trim((string) $this->input->post('branch_mode', TRUE));
			$batch_timing = trim((string) $this->input->post('batch_timing', TRUE));
			$display_order = (int) $this->input->post('display_order');
			$status = ($this->input->post('status') === '0') ? 0 : 1;

			if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $batch_date)) {
				echo json_encode(array('status' => 'error', 'title' => 'Validation Error', 'msg' => 'Please enter a valid Batch Start Date.'));
				return;
			}
			if ($title === '') {
				$title = 'Batch — ' . date('d M Y', strtotime($batch_date));
			}

			$updated = $this->Upcoming_batch_model->update_batch($id, array(
				'batch_date'    => $batch_date,
				'title'         => $title,
				'programs'      => $programs !== '' ? $programs : 'All Technical Training & Internship Programs',
				'duration'      => $duration !== '' ? $duration : null,
				'branch_mode'   => $branch_mode !== '' ? $branch_mode : 'Lucknow, Kanpur, Gorakhpur & Online',
				'batch_timing'  => $batch_timing !== '' ? $batch_timing : null,
				'display_order' => $display_order,
				'status'        => $status,
			));

			if ($updated) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'title' => 'Updated', 'msg' => 'Upcoming batch updated successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'title' => 'Error', 'msg' => 'Failed to update upcoming batch.'));
			}
			return;
		}

		if ($action === 'ToggleStatus') {
			$id = (int) $this->input->post('id');
			$row = $this->Upcoming_batch_model->get_by_id($id);
			if (!$row) {
				echo json_encode(array('status' => 'error', 'msg' => 'Batch not found.'));
				return;
			}
			$new_status = ((int) $row->status === 1) ? 0 : 1;
			$this->Upcoming_batch_model->update_batch($id, array('status' => $new_status));
			$this->_invalidate_placement_cache();
			echo json_encode(array('status' => 'success', 'new_status' => $new_status));
			return;
		}

		if ($action === 'Delete') {
			$id = (int) $this->input->post('id');
			if ($id > 0 && $this->Upcoming_batch_model->delete_batch($id)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Batch deleted successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Failed to delete batch.'));
			}
			return;
		}

		$data['batches'] = $this->Upcoming_batch_model->get_all_batches();
		$this->load->view('Admin/UpcomingBatches', $data);
	}


	##Manage Review
	public function ManageReview()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('name', 'Title', 'required|trim');
				$this->form_validation->set_rules('position', 'Position', 'required');
				$this->form_validation->set_rules('message', 'Message', 'required|trim');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_review" . "." . $ext;
					$config['upload_path'] = './public/uploads/review/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"name" => $this->input->post('name'),
						"position" => $this->input->post('position'),
						"message" => $this->input->post('message'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('review', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Review Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit Review
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('name', 'Title', 'required|trim');
				$this->form_validation->set_rules('position', 'Position', 'required');
				$this->form_validation->set_rules('message', 'Message', 'required|trim');

				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$imgdata = $this->db->get_where('review', array('id' => $this->input->post('id')))->row();
					if (empty($_FILES['image']['name'])) {
						$filename = $imgdata->image;
					} else {
						$upload_status = "true";
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$filename = md5(time()) . "_review" . "." . $ext;
						$config['upload_path'] = './public/uploads/review/';
						$config['allowed_types'] = 'jpg|png|jpeg';
						$config['max_size'] = 100; // In KB
						$filesize = $config['max_size'];
						$config['file_name'] = $filename;
						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
						} else {
							$upload_status = "true";
							if ($imgdata->image && file_exists('./public/uploads/review/' . $imgdata->image)) {
								unlink('./public/uploads/review/' . $imgdata->image);
							}
						}


					}

					$data_arr = array(
						"name" => $this->input->post('name'),
						"position" => $this->input->post('position'),
						"message" => $this->input->post('message'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('review', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;


					if ($this->db->where('id', $userdata->id)->update('review', $data_arr)) {
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Review Successfully Updated");
						redirect(base_url('Admin/ManageReview'));
					} else {
						echo "error";

					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('review')->result();
			$this->load->view("Admin/Review", $data);
		}
	}

	##Manage Contact
	public function ManageContact()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('name', 'Title', 'required|trim');
				$this->form_validation->set_rules('position', 'Position', 'required');
				$this->form_validation->set_rules('message', 'Message', 'required|trim');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_review" . "." . $ext;
					$config['upload_path'] = './public/uploads/review/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"name" => $this->input->post('name'),
						"position" => $this->input->post('position'),
						"message" => $this->input->post('message'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('review', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Review Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}
		} else {
			$data['active'] = $this->db->order_by('id', 'desc')->get_where('contact', array('status' => 'true'))->result();
			$data['inactive'] = $this->db->order_by('id', 'desc')->get_where('contact', array('status' => 'false'))->result();
			$this->load->view("Admin/ContactList", $data);
		}
	}

	##Manage Contact
	public function DeleteAllContact()
	{

		$this->db->delete("contact", array("status" => "true"));
		redirect(base_url("Admin/ManageContact"));

	}

	##Manage Review
	public function ManageVideo()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('url', 'Video Url', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_thumbnails" . "." . $ext;
					$config['upload_path'] = './public/uploads/videos/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"video_url" => $this->input->post('url'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('videos', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Video Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit Video
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('url', 'Video Url', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_thumbnails" . "." . $ext;
					$config['upload_path'] = './public/uploads/videos/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"video_url" => $this->input->post('url'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('videos', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "videos";
						$unlink_filename = $img;
						$unlink_folder = "videos";
						if ($this->db->where('id', $userdata->id)->update('videos', $data_arr)) {
							if (!empty($_FILES['image']['name'])) {
								if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
									unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
								}
							}
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Videos Successfully Updated");
							redirect(base_url('Admin/ManageVideo'));
						} else {
							$this->session->set_flashdata("status", "error");
							$this->session->set_flashdata("msg", "Something Went Wrong");
							redirect(base_url('Admin/ManageVideo'));
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('videos')->result();
			$this->load->view("Admin/VideoList", $data);
		}
	}


	##Manage Modal
	public function ManageModal()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'UpdateContent') {
				$data_arr = array(
					"description" => $this->input->post('description'),
					"btn1_text" => $this->input->post('btn1_text'),
					"btn1_url" => $this->input->post('btn1_url'),
					"btn2_text" => $this->input->post('btn2_text'),
					"btn2_url" => $this->input->post('btn2_url'),
				);
				if ($this->db->where('id', 1)->update('tbl_modal_content', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Modal Content Successfully Updated", "title" => "Success!", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
				}
				return;
			}
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('url', 'Modal Url', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_modal" . "." . $ext;
					$config['upload_path'] = './public/uploads/modal_images/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;

					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"url" => $this->input->post('url'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'] . " " . $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('modal', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Modal Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit Modal
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('url', 'Modal Url', 'required');

				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$userdata = $this->db->get_where('modal', array('id' => $this->input->post('id')))->row();
					$filename = $userdata->image; // Default to existing image

					if (!empty($_FILES['image']['name'])) {
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$new_filename = md5(time()) . "_modal" . "." . $ext;

						$config['upload_path'] = './public/uploads/modal_images/';
						$config['allowed_types'] = 'jpg|png|jpeg|jpeg';
						$config['max_size'] = 100; // In KB
						$config['file_name'] = $new_filename;

						$this->load->library('upload', $config);
						$this->upload->initialize($config);

						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
						} else {
							// Delete old image only if upload is success
							if (file_exists('./public/uploads/modal_images/' . $filename)) {
								unlink('./public/uploads/modal_images/' . $filename);
							}
							$filename = $new_filename;
						}
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"url" => $this->input->post('url'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'] . " " . $this->data['time'],
					);

					if ($upload_status == 'true') {
						if ($this->db->where('id', $userdata->id)->update('modal', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Modal Successfully Updated", "title" => "Success!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						echo json_encode(array("status" => "error", "msg" => "File Upload Failed", "title" => "Upload Error!", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('modal')->result();
			$data['cities'] = $this->db->order_by('city_name', 'ASC')->get('cities')->result();
			$data['modal_content'] = $this->db->get_where('tbl_modal_content', array('id' => 1))->row();
			$this->load->view("Admin/ManageModal", $data);
		}
	}
	##Placement Partner
	public function PlacementPartner()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'true'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_PlacementPartner" . "." . $ext;
					$config['upload_path'] = './public/uploads/placement_partner/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('placement_partner', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Partner Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			//Edit placement_partner
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_PlacementPartner" . "." . $ext;
					$config['upload_path'] = './public/uploads/placement_partner/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->load->library('upload', $config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('placement_partner', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "placement_partner";
						$unlink_filename = $img;
						$unlink_folder = "placement_partner";

						if ($this->db->where('id', $userdata->id)->update('placement_partner', $data_arr)) {
							if (!empty($_FILES['image']['name'])) {
								if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
									unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
								}
							}
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Placement Partner Successfully Updated");
							redirect(base_url('Admin/PlacementPartner'));
						} else {
							echo "error";
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('placement_partner')->result();
			$this->load->view("Admin/PlacementPartner", $data);
		}
	}

	##manege Achievements
	public function Achievements()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_achievemens" . "." . $ext;
					$config['upload_path'] = './public/uploads/achievemens/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
						$error = $this->upload->display_errors('', '');
						echo json_encode(array("status" => "error", "msg" => $error, "title" => "Upload Error!", "reload" => "false", "redirect" => "false"));
						return;
					}
					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					if ($upload_status == 'true') {
						if ($this->db->insert('achievemens', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Achievemens Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}
			//Edit Achievemens
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_achievemens" . "." . $ext;
					$config['upload_path'] = './public/uploads/achievemens/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
						$error = $this->upload->display_errors('', '');
						echo json_encode(array("status" => "error", "msg" => $error, "title" => "Upload Error!", "reload" => "false", "redirect" => "false"));
						return;
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('achievemens', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "achievemens";
						$unlink_filename = $img;
						$unlink_folder = "achievemens";

						if ($this->db->where('id', $userdata->id)->update('achievemens', $data_arr)) {
							if (!empty($_FILES['image']['name'])) {
								if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
									unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
								}
							}
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Achievements Successfully Updated");
							redirect(base_url('Admin/Achievements'));
						} else {
							echo "error";
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('achievemens')->result();
			$this->load->view('Admin/Achievements', $data);
		}
	}
	##Manage MOU
	public function ManageMOU()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				// $this->form_validation->set_rules('season', 'Season', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validiatno Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_MOU" . "." . $ext;
					$config['upload_path'] = './public/uploads/mou/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						// "season" => $this->input->post('season'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);
					// var_dump($upload_status);die();

					if ($upload_status == 'true') {
						if ($this->db->insert('mou', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "MOU Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						echo json_encode(array("status" => "error", "msg" => "Image Upload Failed", "title" => "Upload Error!", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
			//Edit MOU
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('role', 'Role', 'required');
				// $this->form_validation->set_rules('season', 'Season', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = "true";
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_MOU" . "." . $ext;
					$config['upload_path'] = './public/uploads/mou/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"role" => $this->input->post('role'),
						// "season" => $this->input->post('season'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time'],
					);

					$userdata = $this->db->get_where('mou', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "mou";
						$unlink_filename = $img;
						$unlink_folder = "mou";
						if (file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
							unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
						}

						if ($this->db->where('id', $userdata->id)->update('mou', $data_arr)) {

							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "MOU Successfully Updated");
							redirect(base_url('Admin/ManageMOU'));
						} else {
							echo "error";
							// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
						}

					} else {
						$this->session->set_flashdata("status", "error");
						$this->session->set_flashdata("msg", "Image Upload Failed");
						redirect(base_url('Admin/ManageMOU'));
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'DESC')->get('mou')->result();
			$this->load->view("Admin/MOU", $data);
		}
	}

	##manage Event
	public function ManageEvent()
	{
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('event_date', 'Event Date', 'required');
				$this->form_validation->set_rules('description', 'Description', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_event" . "." . $ext;

					$config['upload_path'] = './public/uploads/event/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"event_date" => $this->input->post('event_date'),
						"image" => $filename,
						"description" => $this->input->post('description'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($upload_status == "true") {
						if ($this->db->insert('events', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Event Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			//Edit Event
			if ($this->uri->segment(3) == 'Update') {
				$this->form_validation->set_rules('id', 'ID', 'required');
				$this->form_validation->set_rules('title', 'Title', 'required|trim');
				$this->form_validation->set_rules('event_date', 'Event Date', 'required');
				$this->form_validation->set_rules('description', 'Description', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_event" . "." . $ext;

					$config['upload_path'] = './public/uploads/event/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					} else {
						$upload_status = "true";
					}

					$data_arr = array(
						"title" => $this->input->post('title'),
						"event_date" => $this->input->post('event_date'),
						"image" => $filename,
						"description" => $this->input->post('description'),
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					$userdata = $this->db->get_where('events', array('id' => $this->input->post('id')))->row();
					$img = $userdata->image;

					if ($upload_status == 'true') {
						$table_name = "events";
						$unlink_filename = $img;
						$unlink_folder = "event";
						if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
							unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
						}
						if ($this->db->where('id', $userdata->id)->update('events', $data_arr)) {
							$this->session->set_flashdata("status", "success");
							$this->session->set_flashdata("msg", "Event Successfully Updated");
							redirect(base_url('Admin/ManageEvent'));
						} else {
							echo "error";
						}
					}
				}
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('events')->result();
			$this->load->view('Admin/ManageEvent', $data);
		}
	}
	//manage slider


	public function ManageSlider()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('slider')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('title', 'Title', 'required');

				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}
				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_digicoders_sliders" . "." . $ext;

					$config['upload_path'] = './public/uploads/sliders/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"title" => $this->input->post('title'),

						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);

					if ($upload_status = "true") {
						if ($this->db->insert('slider', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Slider Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}
			//Edit slider
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('slider', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_Digicoders_slider" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/sliders/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"title" => $this->input->post('title'),

					"image" => $filename,
					"status" => 'true',
					"date" => $this->data['date'],
					"time" => $this->data['time'],
				);

				if ($upload_status = 'true') {
					$table_name = "slider";
					$unlink_filename = $old_img;
					$unlink_folder = "sliders";

					if ($this->db->where('id', $userdata->id)->update('slider', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Slider Successfully Updated");
						redirect(base_url('Admin/ManageSlider'));
					} else {
						echo "error";
						// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
					}
				}
				// end here 


			}
		} else {
			$this->load->view('Admin/ManageSlider', $data);
		}
	}
	//Manage Experts
	public function ManageExpertList()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('expert')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('name', 'Name', 'required');
				$this->form_validation->set_rules('role', 'Role', 'required');
				$this->form_validation->set_rules(
					'sequence',
					'Sequence',
					'required|is_unique[expert.sequence]',
					array('is_unique' => 'This sequence already exists.')
				);

				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}

				if ($this->form_validation->run() == false) {
					$errors = array();
					if (form_error('sequence')) {
						$errors['sequence'] = strip_tags(form_error('sequence'));
					}
					// Add other fields if necessary, but sequence is the main one requested
					if (empty($errors)) {
						$msg = strip_tags(validation_errors());
					} else {
						$msg = "Validation Error";
					}
					echo json_encode(array("status" => "error", "errors" => $errors, "title" => "Validation Error!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$name = $this->input->post('name');
					$role = $this->input->post('role');
					$filename = url_title($name, '-', TRUE) . '-' . url_title($role, '-', TRUE) . "." . $ext;

					$config['upload_path'] = './public/uploads/expert/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif|webp';
					$config['max_size'] = 8024; // In KB
					$config['file_name'] = $filename;
					$config['overwrite'] = FALSE;

					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
						$error_msg = $this->upload->display_errors('', '');
					} else {
						$upload_data = $this->upload->data();
						$filename = $upload_data['file_name'];
					}

					if ($upload_status == "true") {
						$data_arr = array(
							"name" => $this->input->post('name'),
							"role" => $this->input->post('role'),
							"sequence" => $this->input->post('sequence'),
							"image" => $filename,
							"status" => 'true',
							"date" => $this->data['date'],
							"time" => $this->data['time']
						);

						if ($this->db->insert('expert', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Expert Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Database Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						echo json_encode(array("status" => "error", "msg" => $error_msg, "title" => "Upload Error!", "reload" => "false", "redirect" => 'false'));
					}
				}
			}
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {
				$sequence = $this->input->post('sequence');
				$id = $this->input->post('id');

				$check = $this->db
					->where('sequence', $sequence)
					->where('id !=', $id)
					->get('expert')
					->row();

				if ($check) {
					echo json_encode(array("status" => "error", "errors" => array("sequence" => "Sequence already exists"), "title" => "Error!", "reload" => "false", "redirect" => 'false'));
					exit;
				}

				$userdata = $this->db->get_where('expert', array('id' => $id))->row();
				if (!$userdata) {
					echo json_encode(array("status" => "error", "msg" => "Expert record not found.", "title" => "Error!", "reload" => "false", "redirect" => 'false'));
					exit;
				}
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				$error_msg = "";

				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$name = $this->input->post('name');
					$role = $this->input->post('role');
					$filename = url_title($name, '-', TRUE) . '-' . url_title($role, '-', TRUE) . "." . $ext;

					$config['upload_path'] = './public/uploads/expert/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif|webp';
					$config['max_size'] = 8024; // In KB
					$config['file_name'] = $filename;
					$config['overwrite'] = FALSE;

					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
						$error_msg = $this->upload->display_errors('', '');
					} else {
						$upload_data = $this->upload->data();
						$filename = $upload_data['file_name'];
					}
				}

				$data_arr = array(
					"name" => $this->input->post('name'),
					"role" => $this->input->post('role'),
					"sequence" => $this->input->post('sequence'),
					"image" => $filename,
				);

				if ($upload_status == 'true') {
					if ($this->db->where('id', $userdata->id)->update('expert', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && $old_img != $filename && file_exists('./public/uploads/expert/' . $old_img)) {
								unlink('./public/uploads/expert/' . $old_img);
							}
						}
						echo json_encode(array("status" => "success", "msg" => "Expert Successfully Updated", "title" => "Success", "reload" => "true", "redirect" => 'false'));
					} else {
						echo json_encode(array("status" => "error", "msg" => "Database Error", "title" => "Error", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					echo json_encode(array("status" => "error", "msg" => $error_msg, "title" => "Upload Error!", "reload" => "false", "redirect" => 'false'));
				}
				// end here 


			}
		} else {
			$this->load->view('Admin/OurExperts', $data);
		}
	}

	// Manage Intern 
	public function Intern()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('intern')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$this->form_validation->set_rules('name', 'Name', 'required');
				$this->form_validation->set_rules('role', 'Role', 'required');
				if (empty($_FILES['image']['name'])) {
					$this->form_validation->set_rules('image', 'Image', 'required');
				}

				if ($this->form_validation->run() == false) {
					echo json_encode(array("status" => "error", "msg" => "Validation Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				} else {
					$upload_status = 'true';
					$name = $this->input->post('name');
					$role = $this->input->post('role');
					$filename = url_title($name, '-', TRUE) . '-' . url_title($role, '-', TRUE) . "." . $ext;

					$config['upload_path'] = './public/uploads/expert/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$config['overwrite'] = FALSE;
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"name" => $this->input->post('name'),
						"role" => $this->input->post('role'),
						"image" => $filename,
						"status" => 'true',
						"date" => $this->data['date'],
						"time" => $this->data['time']
					);




					if ($upload_status = "true") {

						if ($this->db->insert('intern', $data_arr)) {

							echo json_encode(array("status" => "success", "msg" => "Intern Successfully Added", "title" => "Successfully Added!", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}
			//Edit Intern
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('intern', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_intern" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/expert/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"name" => $this->input->post('name'),
					"role" => $this->input->post('role'),
					"image" => $filename,
				);

				if ($upload_status == 'true') {
					$table_name = "expert";
					$unlink_filename = $old_img;
					$unlink_folder = "expert";

					if ($this->db->where('id', $userdata->id)->update('intern', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Intern Successfully Updated");
						redirect(base_url('Admin/Intern'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/OurIntern', $data);
		}
	}



	// public function Test()
	// {
	// $res = $this->db->query("ALTER TABLE `registration` ADD `accept_status` VARCHAR(50) NOT NULL DEFAULT 'pending' AFTER `status`;");	
	// var_dump($res);
	// }

	##Dashboard
	public function Dashboard()
	{
		$tables = [
			'users',
			'registration',
			'achievemens',
			'webinar',
			'expert',
			'intern',
			'advisory',
			'appreciation',
			'certificate',
			'contact',
			'events',
			'final_year_project',
			'gallery',
			'placement',
			'mou',
			'news_letter',
			'placement_partner',
			'review',
			'videos',
			'banner',
			'news',
			'modal',
			'faq',
			'authors',
			'training',
			'subject',
			'semester',
			'paper_category',
			'technology',
			'technology_pdf',
			'manage_videos',
			'trending_videos',
			'technology_category',
			'technology_videos',
			'batch_category',
			'job_category',
			'job_details',
			'manage_notification'
		];

		$data = [];
		foreach ($tables as $table) {
			$query = $this->db->get($table);
			if (!$query) {
				log_message('error', "Failed to get table: $table");
				$data[$table] = 0;
			} else {
				$data[$table] = $query->num_rows();
			}
		}

		// Map table names to data keys used in view if different
		$data['allusers'] = $data['users'];
		$data['reg'] = $this->db->get_where('registration', array("status" => "true"))->num_rows();
		$data['achievemens'] = $data['achievemens'];
		$data['course'] = $data['subject'];
		$data['category'] = $data['paper_category'];
		$data['banners'] = $data['banner'];

		$this->load->model('Hiring_model');
		$data['hiring_stats'] = $this->Hiring_model->get_statistics();

		$this->load->view('Admin/Dashboard', $data);
	}

	public function NewsLetter()
	{
		$data['userdata'] = $this->db->order_by('id')->get('news_letter')->result();
		$this->load->view('Admin/NewsLetter', $data);
	}

	//Change Statuts
	public function CompleteStatus()
	{
		if ($this->input->post()) {
			$data = $this->input->post();
			$id = $data['id'];
			$complete_status = $data['complete_status'];
			$table_name = $data['tablename'];
			if ($complete_status == 'true') {
				$complete_status = 'false';
			} else {
				$complete_status = 'true';
			}

			$data_arr = array(
				"complete_status" => $complete_status,
			);

			$this->db->where('id', $id);
			if ($this->db->update($table_name, $data_arr)) {
				echo json_encode(array("status" => "success", "msg" => "Status Successfully Chamged.", "title" => "Changed", "reload" => "true", "redirect" => 'false'));
			} else {
				echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
			}
		}
	}

	##ChangeAcceptStatus
	public function ChangeAcceptStatus()
	{
		if ($this->input->post()) {
			$data = $this->input->post();
			$id = $data['id'];
			$accept_status = $data['accept_status'];
			$table_name = $data['tablename'];

			$data_arr = array(
				"accept_status" => $accept_status,
			);

			$this->db->where('id', $id);
			if ($this->db->update($table_name, $data_arr)) {
				echo json_encode(array("status" => "success", "msg" => "Status Successfully Chamged.", "title" => "Changed", "reload" => "true", "redirect" => 'false'));
			} else {
				echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
			}
		}
	}

	//Change Statuts
	public function ChangeStatus()
	{
		if ($this->input->post()) {
			$data = $this->input->post();
			$id = $data['id'];
			$status = $data['status'];
			$table_name = $data['tablename'];

			if (in_array($table_name, array('tbl_recruiters', 'success_stories', 'review_videos'), true)) {
				$status = ((int) $status === 1 || $status === '1' || $status === 'true') ? 0 : 1;
			} else {
				if ($status == 'true') {
					$status = 'false';
				} else {
					$status = 'true';
				}
			}

			$data_arr = array(
				"status" => $status,
			);
			if ($table_name == 'blog' && $status == 'true') {
				$data_arr["date"] = $this->data['date'];
				$data_arr["time"] = $this->data['time'];
			}

			$this->db->where('id', $id);
			if ($this->db->update($table_name, $data_arr)) {
				if (in_array($table_name, array('tbl_recruiters', 'placement', 'success_stories', 'review_videos'), true)) {
					$this->_invalidate_placement_cache();
				}
				echo json_encode(array("status" => "success", "msg" => "Status Successfully Changed.", "title" => "Changed", "reload" => "true", "redirect" => 'false'));
			} else {
				echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
			}
		}
	}

	public function deleteData()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$table = $this->input->post('tablename');
			if ($this->db->where('id', $id)->delete($table)) {
				if (in_array($table, array('tbl_recruiters', 'placement', 'success_stories', 'review_videos'), true)) {
					$this->_invalidate_placement_cache();
				}
				echo json_encode(['status' => 'success', 'msg' => 'Data Deleted Successfully', 'title' => 'Success']);
			} else {
				echo json_encode(['status' => 'error', 'msg' => 'Failed to delete data', 'title' => 'Error!']);
			}
		}
	}

	//Delete with files
	public function deleteWithFilename()
	{
		if ($this->input->post()) {
			$data = $this->input->post();
			$id = $data['id'];
			$table_name = $data['tablename'];


			$unlink_filename = $data['filename'];

			// Determine folder name based on table name
			if ($table_name == 'modal') {
				$unlink_folder = 'modal_images';
			} elseif ($table_name == 'intern') {
				$unlink_folder = 'expert';
			} elseif ($table_name == 'tbl_recruiters') {
				$unlink_folder = 'recruiters';
			} elseif ($table_name == 'slider') {
				$unlink_folder = 'sliders';
			} elseif ($table_name == 'tbl_training_gallery') {
				$unlink_folder = 'training_gallery';
			} else {
				$unlink_folder = $data['tablename'];
			}

			if ($table_name == 'tbl_recruiters') {
				$this->load->model('Placement_model');
				$assigned_cnt = $this->Placement_model->count_recruiter_placements($id);
				if ($assigned_cnt > 0) {
					echo json_encode(array("status" => "error", "msg" => "Cannot delete: $assigned_cnt placement(s) are assigned to this recruiter. Reassign them first.", "title" => "Recruiter In Use!", "reload" => "false", "redirect" => 'false'));
					return;
				}
			}

			// Delete from Database first
			$result = $this->db->where('id', $data['id'])->delete($data['tablename']);

			if ($result) {
				// Handle File Deletion
				if (!empty($data['filename'])) {
					$file_path = './public/uploads/' . $unlink_folder . '/' . $unlink_filename;
					if (file_exists($file_path)) {
						unlink($file_path);
					}
				}
				if ($table_name == 'tbl_recruiters' || $table_name == 'placement') {
					$this->_invalidate_placement_cache();
				}
				echo json_encode(array("status" => "success", "msg" => "Item Successfully Deleted", "title" => "Successfully Deleted!", "reload" => "true", "redirect" => 'false'));
			} else {
				echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
			}
		}
	}




	//Edit Data
	public function EditData()
	{
		$table = $this->uri->segment(3);
		$id = $this->uri->segment(4);
		$arr = [];
		if (empty($table) && empty($id)) {
			$arr['res'] = "error";
			$arr['msg'] = "Something went wrong!";
		} else {
			$userdata = $this->db->get_where($table, array('id' => $id));
			$cities = $this->db
				->select('id, city_name')
				->where('status', 1)
				->order_by('city_name', 'ASC')
				->get('cities')
				->result();

			$states = $this->db
				->distinct()
				->select('state_name')
				->where('status', 1)
				->get('cities')
				->result();

			if ($userdata->num_rows()) {
				$data['table'] = $table;
				$data['userdata'] = $userdata->row();
				$data['cities'] = $cities;
				$data['states'] = $states;
				if ($table === 'placement') {
					$this->load->model('Placement_model');
					$data['recruiters'] = $this->Placement_model->get_recruiters(array('active_only' => false, 'order_by_name' => true));
					$data['package_modes'] = $this->Placement_model->get_package_modes();
				}
				$this->load->view('Admin/Modal', $data);
			} else {
				$arr['res'] = "error";
				$arr['msg'] = "No data found!";
			}
		}
	}

	public function UploadSummernoteImage()
	{
		if (!empty($_FILES['image']['name'])) {
			$config['upload_path'] = './public/uploads/summernote/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|webp|JPG|JPEG|PNG|GIF|WEBP';
			$config['max_size'] = 100; // 5MB

			$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
			$clean_name = url_title(pathinfo($_FILES['image']['name'], PATHINFO_FILENAME), '-', TRUE);
			if (empty($clean_name)) {
				$clean_name = md5(time() . rand(1000, 9999));
			}
			$filename = time() . '_' . $clean_name . '.' . $ext;
			$config['file_name'] = $filename;

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, true);
			}

			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('image')) {
				echo $this->upload->display_errors();
			} else {
				$data = $this->upload->data();
				echo base_url('public/uploads/summernote/') . $data['file_name'];
			}
		}
	}


	# Trending news Start Here 




	# Trending News 
	public function TrendingNews()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('trending')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_trending" . "." . $ext;

					$config['upload_path'] = './public/uploads/trending/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						// "author" => $this->input->post('author'),
						"author_id" => $this->input->post('author_id'),
						"title" => $this->input->post('title'),
						"description" => $this->input->post('description'),
					);

					if ($upload_status = "true") {

						if ($this->db->insert('trending', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Trending News Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {
				// $this->form_validation->set_rules('id', 'ID', 'required');
				// $this->form_validation->set_rules('name', 'Name', 'required');
				// $this->form_validation->set_rules('role', 'Role', 'required');
				// if (empty($_FILES['image']['name']))
				// {
				// $this->form_validation->set_rules('image', 'Image', 'required');
				// }
				// if ($this->form_validation->run() == false)
				// {
				// echo json_encode(array("status" => "error", "msg" => "Validatino Error", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				// }
				// else
				// {
				$userdata = $this->db->get_where('trending', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_trending" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/trending/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					// "author" => $this->input->post('author'),
					"author_id" => $this->input->post('author_id'),
					"title" => $this->input->post('title'),
					"description" => $this->input->post('description'),
					"image" => $filename,
					"date" => $this->data['date']
				);


				// var_dump($img);
				// die();
				if ($upload_status == 'true') {
					$table_name = "trending";
					$unlink_filename = $old_img;
					$unlink_folder = "trending";

					if ($this->db->where('id', $userdata->id)->update('trending', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Trending Successfully Updated");
						redirect(base_url('Admin/TrendingNews'));
					} else {
						echo "error";
						// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
					}
				}

			}
			// }
		} else {

			$this->load->view('Admin/TrendingNews', $data);
		}
		// end here update 
	}

	# Trending news End Here 




	# Training Summer Apprenticeship Start Here 

	public function ManageTraining()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('training')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_training" . "." . $ext;

					$config['upload_path'] = './public/uploads/training/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"traning_type" => $this->input->post('traning_type')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('training', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Training Image Added Successfully ", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('training', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_training" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/training/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"traning_type" => $this->input->post('traning_type')
				);


				// var_dump($img);
				// die();
				if ($upload_status == 'true') {
					$table_name = "training";
					$unlink_filename = $old_img;
					$unlink_folder = "training";
					if ($this->db->where('id', $userdata->id)->update('training', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Training Successfully Updated");
						redirect(base_url('Admin/ManageTraining'));
					} else {
						echo "error";
					}

				}
				echo "error";
				// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
			}
		} else {
			$this->load->view('Admin/ManageTraining', $data);
		}
	}

	public function Users()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('users')->result();
		$this->load->view('Admin/Users', $data);
	}

	public function changeUserStatus()
	{
		$id = $this->input->post('id');
		$status = $this->input->post('status');
		if ($this->db->where('id', $id)->update('users', ['status' => $status])) {
			echo json_encode(['status' => 'success', 'msg' => 'User status updated successfully']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to update user status']);
		}
	}
	# Training Summer Apprenticeship End Here 





	// Manage Teacher 
	public function ManageTeacher()
	{
		$data['teacherdata'] = $this->db->order_by('id', 'desc')->get('tbl_teacher')->result();

		if ($this->uri->segment(3)) {
			// Add new batch entry
			if ($this->uri->segment(3) == 'Add') {
				$teacher_name = $this->input->post('teacher_name');

				$data_arr = array(
					"teacher_name" => $teacher_name,
					"date" => $this->data['date'],
				);

				if ($this->db->insert('tbl_teacher', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Teacher Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				}
			}

			// Update existing batch entry
			if ($this->uri->segment(3) == 'Update') {
				$teacher_name = $this->input->post('teacher_name');
				$teacher_id = $this->input->post('id');
				$userdata = $this->db->get_where('tbl_teacher', array('id' => $teacher_id))->row();

				$data_arr = array(
					"teacher_name" => $teacher_name,
				);

				if ($this->db->where('id', $userdata->id)->update('tbl_teacher', $data_arr)) {
					// Set flashdata for success
					$this->session->set_flashdata('status', 'success');
					$this->session->set_flashdata('msg', 'Teacher Successfully Updated');
				} else {
					// Set flashdata for error
					$this->session->set_flashdata('status', 'error');
					$this->session->set_flashdata('msg', 'Something Went Wrong');
				}
				redirect(base_url('Admin/ManageTeacher'));
			}



		} else {
			$this->load->view('Admin/ManageTeacher', $data);
		}
	}






	# Manage Batch Here 
	public function ManageBatch()
	{
		$data['batchdata'] = $this->db->order_by('id', 'desc')->get('tbl_batch')->result();

		if ($this->uri->segment(3)) {
			// Add new batch entry
			if ($this->uri->segment(3) == 'Add') {
				$batch_name = $this->input->post('batch_name');

				// Check if batch name already exists
				// $existing_batch = $this->db->get_where('tbl_batch', array('batch_name' => $batch_name))->row();
				// if ($existing_batch) {
				// echo json_encode(array("status" => "error", "msg" => "Batch name already exists", "title" => "Duplicate Entry", "reload" => "false", "redirect" => 'false'));
				// } else {
				$data_arr = array(
					"teacher_id" => $this->input->post('teacher_id'),
					"batch_name" => $batch_name,
					"time_from" => date('h:i A', strtotime($this->input->post('time_from'))),
					"time_to" => date('h:i A', strtotime($this->input->post('time_to'))),
					"room_no" => $this->input->post('room_no'),
					"start_from" => $this->input->post('start_from')
				);

				if ($this->db->insert('tbl_batch', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Batch Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
				}
				// }
			}

			// Update existing batch entry
			if ($this->uri->segment(3) == 'Update') {
				$batch_name = $this->input->post('batch_name');
				$batch_id = $this->input->post('id');

				// Check if batch name exists for other records (ignore current record)
				$existing_batch = $this->db->where('batch_name', $batch_name)->where('id !=', $batch_id)->get('tbl_batch')->row();

				if ($existing_batch) {
					echo json_encode(array("status" => "error", "msg" => "Batch name already exists", "title" => "Duplicate Entry", "reload" => "false", "redirect" => 'false'));
				} else {
					$userdata = $this->db->get_where('tbl_batch', array('id' => $batch_id))->row();

					$data_arr = array(
						"teacher_id" => $this->input->post('teacher_id'),
						"batch_name" => $batch_name,
						"time_from" => $this->input->post('time_from'),
						"time_to" => $this->input->post('time_to'),
						"room_no" => $this->input->post('room_no'),
						"start_from" => $this->input->post('start_from')
					);

					if ($this->db->where('id', $userdata->id)->update('tbl_batch', $data_arr)) {
						// Set flashdata for success
						$this->session->set_flashdata('status', 'success');
						$this->session->set_flashdata('msg', 'Teacher Successfully Updated');
					} else {
						// Set flashdata for error
						$this->session->set_flashdata('status', 'error');
						$this->session->set_flashdata('msg', 'Something Went Wrong');
					}
					redirect(base_url('Admin/ManageBatch'));
				}
			}
		} else {
			$this->load->view('Admin/ManageBatch', $data);
		}
	}








	# ManageAuthor Start Here 
	public function ManageAuthor()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('authors')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_authors" . "." . $ext;

					$config['upload_path'] = './public/uploads/authors/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;

					// image upload code initilization
					$this->upload->initialize($config);

					$this->load->library('upload', $config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"name" => $this->input->post('name'),
						"media" => $this->input->post('media')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('authors', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Author Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('authors', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_authors" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/authors/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"name" => $this->input->post('name'),
					"media" => $this->input->post('media'),
				);

				if ($upload_status == 'true') {
					$table_name = "authors";
					$unlink_filename = $old_img;
					$unlink_folder = "authors";


					if ($this->db->where('id', $userdata->id)->update('authors', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Author Successfully Updated");
						redirect(base_url('Admin/ManageAuthor'));
					} else {
						echo "error";
						// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
					}
				}

			}
			// }
		} else {
			$this->load->view('Admin/ManageAuthor', $data);
		}
		// end here update 
	}
	# Authors End Here 


	# ManageSubject Start Here 
	public function ManageCourse()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('subject')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_subject" . "." . $ext;

					$config['upload_path'] = './public/uploads/subject/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"subject" => $this->input->post('subject')
					);



					if ($upload_status = "true") {

						if ($this->db->insert('subject', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Subject Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('subject', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_subject" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/subject/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"subject" => $this->input->post('subject')
				);


				if ($upload_status == 'true') {
					$table_name = "subject";
					$unlink_filename = $old_img;
					$unlink_folder = "subject";

					if ($this->db->where('id', $userdata->id)->update('subject', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Subject Successfully Updated");
						redirect(base_url('Admin/ManageCourse'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/ManageCourse', $data);
		}
		// end here update 
	}

	# Subject End Here 




	# ManageSubject Start Here 
	public function ManageSemester()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('semester')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_semester" . "." . $ext;

					$config['upload_path'] = './public/uploads/semester/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					// $semester=implode(',', $this->input->post('semester'));

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"subject_id" => $this->input->post('subject_id'),
						"semester" => $this->input->post('semester')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('semester', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Semester Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('semester', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_semester" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/semester/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}
				// $semester=implode(',', $this->input->post('semester'));
				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"subject_id" => $this->input->post('subject_id'),
					"semester" => $this->input->post('semester')
				);


				if ($upload_status == 'true') {
					$table_name = "semester";
					$unlink_filename = $old_img;
					$unlink_folder = "semester";

					if ($this->db->where('id', $userdata->id)->update('semester', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Semester Successfully Updated");
						redirect(base_url('Admin/ManageSemester'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/ManageSemester', $data);
		}
		// end here update 
	}

	# Subject End Here 


	# PaperCategory Start Here 
	public function PaperCategory()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('paper_category')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_paper_category" . "." . $ext;

					$config['upload_path'] = './public/uploads/paper_category/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"subject_id" => $this->input->post('subject_id'),
						"semester_id" => $this->input->post('semester_id'),
						"category_name" => $this->input->post('category_name')
					);


					if ($upload_status = "true") {

						if ($this->db->insert('paper_category', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Category Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('paper_category', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_paper_category" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/paper_category/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"subject_id" => $this->input->post('subject_id'),
					"semester_id" => $this->input->post('semester_id'),
					"category_name" => $this->input->post('category_name')
				);


				if ($upload_status == 'true') {
					$table_name = "paper_category";
					$unlink_filename = $old_img;
					$unlink_folder = "paper_category";

					if ($this->db->where('id', $userdata->id)->update('paper_category', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Category Successfully Updated");
						redirect(base_url('Admin/PaperCategory'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/PaperCategory', $data);
		}
		// end here update 
	}

	# Paper Category End Here 

	# Semester Dropdown Code Start Here 
	public function SubCategoryDrop()
	{
		$subject_id = $this->input->post('subject_id');

		if (!empty($subject_id)) {
			$get = $this->db->get_where('semester', array('subject_id' => $subject_id))->result();
			echo "<option disabled='' selected=''>Select Semester</option>";
			foreach ($get as $each) {
				?>
				<option value="<?= $each->id ?>"><?= $each->semester ?></option>
				<?php
			}
		}
	}

	# Semester Dropdown Code End Here 



	# Category SubSub  Dropdown Code Start Here 
	public function SubSubCategoryDrop()
	{
		$semester_id = $this->input->post('semester_id');

		if (!empty($semester_id)) {
			$get = $this->db->get_where('paper_category', array('semester_id' => $semester_id))->result();
			echo "<option disabled='' selected=''>Select Category</option>";
			foreach ($get as $each) {
				?>
				<option value="<?= $each->id ?>"><?= $each->category_name ?></option>
				<?php
			}
		}
	}

	# Technology Category Sub Sub Sub Dropdown 
	# Category SubSub  Dropdown Code Start Here 
	public function SubSubSubCategoryDrop()
	{
		$category_id = $this->input->post('category_id');

		if (!empty($category_id)) {
			$get = $this->db->get_where('technology', array('category_id' => $category_id))->result();
			echo "<option disabled='' selected=''>Select Technology</option>";
			foreach ($get as $each) {
				?>
				<option value="<?= $each->id ?>"><?= $each->technology_name ?></option>
				<?php
			}
		}
	}

	# Semester Dropdown Code E	nd Here 


	# ManageTechnology Code End Here 
	public function ManageTechnology()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('technology')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology" . "." . $ext;

					$config['upload_path'] = './public/uploads/technology/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"subject_id" => $this->input->post('subject_id'),
						"semester_id" => $this->input->post('semester_id'),
						"category_id" => $this->input->post('category_id'),
						"technology_name" => $this->input->post('technology_name')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('technology', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Technology Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/technology/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"subject_id" => $this->input->post('subject_id'),
					"semester_id" => $this->input->post('semester_id'),
					"category_id" => $this->input->post('category_id'),
					"technology_name" => $this->input->post('technology_name')
				);

				if ($upload_status == 'true') {
					$table_name = "technology";
					$unlink_filename = $old_img;
					$unlink_folder = "technology";

					if ($this->db->where('id', $userdata->id)->update('technology', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Technology Successfully Updated");
						redirect(base_url('Admin/ManageTechnology'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/ManageTechnology', $data);
		}
		// end here update 
	}

	# ManageTechnology Code End Here 










	# ManageBatchCategory Category Code End Here 
	public function ManageBatchCategory()
	{

		$data['userdata'] = $this->db->order_by('id', 'desc')->get('batch_category')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {


				//year added form here ======================
				if ($this->uri->segment(4) == 'year') {

					if ($this->db->insert('batch_date', ['year' => $_POST['year'], 'date' => date('d-m-Y')])) {
						echo json_encode(array("status" => "success", "msg" => "Year Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
					} else {

						echo json_encode(array("status" => "error", "msg" => "Year Not added.", "title" => "", "reload" => "false", "redirect" => 'false'));
					}

				}
				//year added end form here ======================


				if ($this->uri->segment(4) == 'batch') {



					if (empty($_FILES['image']['name'])) {
						echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

					} else {
						$upload_status = 'true';
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$filename = md5(time()) . "_batch" . "." . $ext;

						$config['upload_path'] = './public/uploads/Batch/';
						$config['allowed_types'] = 'jpg|png|jpeg|jfif';
						$config['max_size'] = 8024; // In KB
						$filesize = $config['max_size'];
						$config['file_name'] = $filename;
						// image upload code initilization
						$this->upload->initialize($config);
						$this->load->library('upload', $config);

						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
						}

						$data_arr = array(
							"batch_category_img" => $filename,
							"date" => $this->data['date'],
							"batch_year_id" => $this->input->post('year_id'),
							"batch_category_name" => $this->input->post('batch_name'),

						);


						if ($upload_status = "true") {

							if ($this->db->insert('batch_category', $data_arr)) {
								echo json_encode(array("status" => "success", "msg" => "Batch Category Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
								// echo "success";
							} else {
								echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
								// echo "failed";
							}
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/technology/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"subject_id" => $this->input->post('subject_id'),
					"semester_id" => $this->input->post('semester_id'),
					"category_id" => $this->input->post('category_id'),
					"technology_name" => $this->input->post('technology_name')
				);

				if ($upload_status == 'true') {
					$table_name = "technology";
					$unlink_filename = $old_img;
					$unlink_folder = "technology";

					if ($this->db->where('id', $userdata->id)->update('technology', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Technology Successfully Updated");
						redirect(base_url('Admin/ManageTechnology'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/ManageBatchCategory', $data);
		}
		// end here update 
	}

	# ManageTechnology Code End Here 


	# Technology Pdf Start Here 
	public function TechnologyPdf1()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('technology_pdf')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				$data_arr = array(
					"date" => $this->data['date'],
					"subject_id" => $this->input->post('subject_id'),
					"semester_id" => $this->input->post('semester_id'),
					"category_id" => $this->input->post('category_id'),
					"technology_id" => $this->input->post('technology_id'),
					"pdf_name" => $this->input->post('pdf_name'),
					"pdf_url" => $this->input->post('pdf_url')
				);


				if ($this->db->insert('technology_pdf', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Technology Pdf Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
					// echo "success";
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
					// echo "failed";
				}

			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology_pdf', array('id' => $this->input->post('id')))->row();

				$data_arr = array(
					"date" => $this->data['date'],
					"subject_id" => $this->input->post('subject_id'),
					"semester_id" => $this->input->post('semester_id'),
					"category_id" => $this->input->post('category_id'),
					"technology_id" => $this->input->post('technology_id'),
					"pdf_name" => $this->input->post('pdf_name'),
					"pdf_url" => $this->input->post('pdf_url')
				);


				if ($this->db->where('id', $userdata->id)->update('technology_pdf', $data_arr)) {
					$this->session->set_flashdata("status", "success");
					$this->session->set_flashdata("msg", "Technology Pdf Successfully Updated");
					redirect(base_url('Admin/TechnologyPdf'));

				} else {
					echo "error";
					// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
				}
			}
		} else {
			$this->load->view('Admin/TechnologyPdf', $data);
		}
		// end here update 
	}



	# ManageTechnology Code End Here 
	public function TechnologyPdf()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('technology_pdf')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology_pdf" . "." . $ext;

					$config['upload_path'] = './public/uploads/technology_pdf/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif|pdf';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;

					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"date" => $this->data['date'],
						"image" => $filename,
						"subject_id" => $this->input->post('subject_id'),
						"semester_id" => $this->input->post('semester_id'),
						"category_id" => $this->input->post('category_id'),
						"technology_id" => $this->input->post('technology_id'),
						"pdf_name" => $this->input->post('pdf_name')
						// "pdf_url" => $this->input->post('pdf_url')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('technology_pdf', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Technology  Pdf Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 


			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology_pdf', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology_pdf" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/technology_pdf/';
				$config['allowed_types'] = 'jpg|png|jpeg|pdf';
				$config['max_size'] = 8024; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"date" => $this->data['date'],
					"image" => $filename,
					"subject_id" => $this->input->post('subject_id'),
					"semester_id" => $this->input->post('semester_id'),
					"category_id" => $this->input->post('category_id'),
					"technology_id" => $this->input->post('technology_id'),
					"pdf_name" => $this->input->post('pdf_name')
					// "pdf_url" => $this->input->post('pdf_url')
				);

				if ($upload_status == 'true') {
					$table_name = "technology_pdf";
					$unlink_filename = $old_img;
					$unlink_folder = "technology_pdf";

					if ($this->db->where('id', $userdata->id)->update('technology_pdf', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Technology Pdf Successfully Updated");
						redirect(base_url('Admin/TechnologyPdf'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/TechnologyPdf', $data);
		}
		// end here update 
	}

	# Technology Pdf End Here 




	# Manage Videos Start Here 
	public function ManageVideos()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('manage_videos')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_manage_videos" . "." . $ext;

					$config['upload_path'] = './public/uploads/manage_videos/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"author_id" => $this->input->post('author_id'),
						"video_type" => $this->input->post('video_type'),
						"url" => $this->input->post('url'),
						"title" => $this->input->post('title'),
						"short_desc" => $this->input->post('short_desc'),
						"description" => $this->input->post('description'),
					);

					if ($upload_status = "true") {

						if ($this->db->insert('manage_videos', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Videos News Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('manage_videos', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_manage_videos" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/manage_videos/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"author_id" => $this->input->post('author_id'),
					"video_type" => $this->input->post('video_type'),
					"url" => $this->input->post('url'),
					"title" => $this->input->post('title'),
					"short_desc" => $this->input->post('short_desc'),
					"description" => $this->input->post('description'),
				);


				if ($upload_status == 'true') {
					$table_name = "manage_videos";
					$unlink_filename = $old_img;
					$unlink_folder = "manage_videos";
					if ($this->db->where('id', $userdata->id)->update('manage_videos', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Videos Successfully Updated");
						redirect(base_url('Admin/ManageVideos'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/ManageVideos', $data);
		}
		// end here update 
	}


	# ManageVideos news End Here 



	# Trending Videos Start Here 
	public function TrendingVideos()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('trending_videos')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					if (!empty($_FILES['image']['name'])) {
						$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
						$filename = md5(time()) . "_trending_videos_image" . "." . $ext;

						$config['upload_path'] = './public/uploads/trending_videos_image/';
						$config['allowed_types'] = 'jpg|png|jpeg|jfif|mp4';
						$config['max_size'] = 8024; // In KB
						$filesize = $config['max_size'];
						$config['file_name'] = $filename;
						// image upload code initilization
						$this->upload->initialize($config);
						$this->load->library('upload', $config);
						if (!$this->upload->do_upload('image')) {
							$upload_status = "false";
						}
					}

					# upload video 
					if (!empty($_FILES['url']['name'])) {
						$ext1 = pathinfo($_FILES["url"]["name"], PATHINFO_EXTENSION);
						$filename1 = md5(time()) . "_trending_videos" . "." . $ext1;

						$config1['upload_path'] = './public/uploads/trending_videos/';
						$config1['allowed_types'] = 'jpg|png|jpeg|jfif|mp4';
						$config1['max_size'] = 20480; // In KB

						$filesize1 = $config1['max_size'];
						$config1['file_name'] = $filename1;
						// image upload code initilization
						$this->upload->initialize($config1);
						$this->load->library('upload', $config1);
						if (!$this->upload->do_upload('url')) {
							$upload_status = "false";
						}
					}
					// end here 

					// if (!$this->upload->do_upload('image'))
					// {
					// $upload_status = "false";
					// }

					$data_arr = array(
						"image" => $filename,
						"url" => $filename1,
						"date" => $this->data['date'],
						"author_id" => $this->input->post('author_id'),
						"video_type" => $this->input->post('video_type'),
						// "url" => $this->input->post('url'),
						"title" => $this->input->post('title')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('trending_videos', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Trending Videos Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('trending_videos', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$old_img1 = $userdata->url;
				$upload_status = 'true';
				$filename = $old_img;
				$filename1 = $old_img1;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_trending_videos_image" . "." . $ext;
					$config['upload_path'] = './public/uploads/trending_videos_image/';
					$config['allowed_types'] = 'jpg|png|jpeg';
					$config['max_size'] = 100; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}
				}




				if (!empty($_FILES['url']['name'])) {
					$ext1 = pathinfo($_FILES["url"]["name"], PATHINFO_EXTENSION);
					$filename1 = md5(time()) . "_trending_videos" . "." . $ext1;
					$config1['upload_path'] = './public/uploads/trending_videos/';
					$config1['allowed_types'] = 'jpg|png|jpeg|mp4';
					$config1['max_size'] = 20480; // In KB
					$filesize1 = $config1['max_size'];
					$config1['file_name'] = $filename1;
					// image upload code initilization
					$this->upload->initialize($config1);
					$this->load->library('upload', $config1);
					if (!$this->upload->do_upload('url')) {
						$upload_status = "false";
					}
				}

				// else
				// {
				// $upload_status = "true";
				// }

				$data_arr = array(
					"image" => $filename,
					"url" => $filename1,
					"date" => $this->data['date'],
					"author_id" => $this->input->post('author_id'),
					"video_type" => $this->input->post('video_type'),
					// "url" => $this->input->post('url'),
					"title" => $this->input->post('title')
				);


				if ($upload_status == 'true') {
					$table_name = "trending_videos";
					if ($this->db->where('id', $userdata->id)->update('trending_videos', $data_arr)) {
						// Unlink image if new one uploaded
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/trending_videos_image/' . $old_img)) {
								unlink('./public/uploads/trending_videos_image/' . $old_img);
							}
						}
						// Unlink video if new one uploaded
						if (!empty($_FILES['url']['name'])) {
							if ($old_img1 && file_exists('./public/uploads/trending_videos/' . $old_img1)) {
								unlink('./public/uploads/trending_videos/' . $old_img1);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Trending Videos Successfully Updated");
						redirect(base_url('Admin/TrendingVideos'));
					} else {
						echo "error";
					}

				}
			}
		} else {

			$this->load->view('Admin/TrendingVideos', $data);
		}
		// end here update 
	}

	# TrendingVideos news End Here


	# ManageTechnologyCategory Video Start Here  
	public function ManageTechnologyCategory()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('technology_category')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_subject" . "." . $ext;

					$config['upload_path'] = './public/uploads/technology_category/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"course" => $this->input->post('course')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('technology_category', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Technology Category Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology_category', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology_category" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/technology_category/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"course" => $this->input->post('course')
				);


				if ($upload_status == 'true') {
					if ($this->db->where('id', $userdata->id)->update('technology_category', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/technology_category/' . $old_img)) {
								unlink('./public/uploads/technology_category/' . $old_img);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Technology Category Successfully Updated");
						redirect(base_url('Admin/ManageTechnologyCategory'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/ManageTechnologyCategory', $data);
		}
		// end here update 
	}
	# ManageTechnologyCategory Video End Here 



	# ManageTechnologyVideo Start  Here 
	public function ManageTechnologyVideo()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('technology_videos', ['batch_category_id' => '0'])->result();

		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology_videos" . "." . $ext;

					$config['upload_path'] = './public/uploads/technology_videos/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);


					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"technology_category_id" => $this->input->post('technology_category_id'),
						"author_id" => $this->input->post('author_id'),
						"url" => $this->input->post('url'),
						"title" => $this->input->post('title'),
						"video_type" => $this->input->post('video_type'),
						"video_cost_type" => $this->input->post('video_cost_type'),
						"short_desc" => $this->input->post('short_desc'),
						"description" => $this->input->post('description')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('technology_videos', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Technology Video Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}


			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology_videos', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology_videos" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/technology_videos/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"technology_category_id" => $this->input->post('technology_category_id'),
					"author_id" => $this->input->post('author_id'),
					"url" => $this->input->post('url'),
					"title" => $this->input->post('title'),
					"video_type" => $this->input->post('video_type'),
					"video_cost_type" => $this->input->post('video_cost_type'),
					"short_desc" => $this->input->post('short_desc'),
					"description" => $this->input->post('description')
				);


				if ($upload_status == 'true') {
					if ($this->db->where('id', $userdata->id)->update('technology_videos', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/technology_videos/' . $old_img)) {
								unlink('./public/uploads/technology_videos/' . $old_img);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Technology Video Successfully Updated");
						redirect(base_url('Admin/ManageTechnologyVideo'));
					} else {
						echo "error";
					}

				}
			}
		} else {

			$this->load->view('Admin/ManageTechnologyVideo', $data);
		}
		// end here update 
	}
	# ManageVideos news End Here 


	# ManageTechnologyVideo Start  Here 
	public function ManageBatchVideo()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('technology_videos', ['batch_category_id !=' => '0'])->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_batch_videos" . "." . $ext;

					$config['upload_path'] = './public/uploads/batch_videos/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);


					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}

					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"technology_category_id" => $this->input->post('technology_category_id'),
						"author_id" => $this->input->post('author_id'),
						"url" => $this->input->post('url'),
						"title" => $this->input->post('title'),
						"video_type" => $this->input->post('video_type'),
						"batch_category_id" => $this->input->post('batch_category'),
						"short_desc" => $this->input->post('short_desc'),
						"description" => $this->input->post('description')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('technology_videos', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Batch Video Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}


			// start here update 
			//Edit Expert
			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('technology_videos', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_technology_videos" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/technology_videos/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"technology_category_id" => $this->input->post('technology_category_id'),
					"author_id" => $this->input->post('author_id'),
					"url" => $this->input->post('url'),
					"title" => $this->input->post('title'),
					"video_type" => $this->input->post('video_type'),
					"short_desc" => $this->input->post('short_desc'),
					"description" => $this->input->post('description')
				);


				if ($upload_status == 'true') {
					$table_name = "technology_videos";
					if ($this->db->where('id', $userdata->id)->update('technology_videos', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($old_img && file_exists('./public/uploads/technology_videos/' . $old_img)) {
								unlink('./public/uploads/technology_videos/' . $old_img);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Technology Video Successfully Updated");
						redirect(base_url('Admin/ManageTechnologyVideo'));
					} else {
						echo "error";
					}

				}
			}
		} else {

			$this->load->view('Admin/ManageBatchVideo', $data);
		}
		// end here update 
	}
	# ManageVideos news End Here 


	# JobCategory Start Here 
	public function JobCategory()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('job_category')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {

				$data_arr = array(
					"date" => $this->data['date'],
					"category_name" => $this->input->post('category_name')
				);


				if ($this->db->insert('job_category', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Job Category Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
					// echo "success";
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
					// echo "failed";
				}

			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('job_category', array('id' => $this->input->post('id')))->row();


				$data_arr = array(
					"date" => $this->data['date'],
					"category_name" => $this->input->post('category_name')
				);


				if ($this->db->where('id', $userdata->id)->update('job_category', $data_arr)) {
					$this->session->set_flashdata("status", "success");
					$this->session->set_flashdata("msg", "Job Category Successfully Updated");
					redirect(base_url('Admin/JobCategory'));

				} else {
					echo "error";
					// echo json_encode(array("status" => "error", "msg" => "Something Went Wrong .", "title" => "", "reload" => "true", "redirect" => 'false'));
				}
			}
		} else {
			$this->load->view('Admin/JobCategory', $data);
		}
		// end here update 
	}

	# Job category End Here 


	# JobDetails Start Here 
	public function JobDetails()
	{
		$data['userdata'] = $this->db->order_by('id', 'desc')->get('job_details')->result();
		if ($this->uri->segment(3)) {
			if ($this->uri->segment(3) == 'Add') {
				if (empty($_FILES['image']['name'])) {
					echo json_encode(array("status" => "error", "msg" => "Image Required.", "title" => "", "reload" => "false", "redirect" => 'false'));

				} else {
					$upload_status = 'true';
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_job_details" . "." . $ext;

					$config['upload_path'] = './public/uploads/job_details/';
					$config['allowed_types'] = 'jpg|png|jpeg|jfif';
					$config['max_size'] = 8024; // In KB
					$filesize = $config['max_size'];
					$config['file_name'] = $filename;
					$this->upload->initialize($config);
					// image upload code initilization
					if (!is_dir('./public/uploads/expert/')) {
						@mkdir('./public/uploads/expert/', 0755, true);
					}
					$this->load->library('upload', $config);
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('image')) {
						$upload_status = "false";
					}


					$data_arr = array(
						"image" => $filename,
						"date" => $this->data['date'],
						"jobcategory_id" => $this->input->post('jobcategory_id'),
						"job_title" => $this->input->post('job_title'),
						"company_name" => $this->input->post('company_name'),
						"job_role" => $this->input->post('job_role'),
						"location" => $this->input->post('location'),
						"salary" => $this->input->post('salary'),
						"job_shift" => $this->input->post('job_shift'),
						"job_mode" => $this->input->post('job_mode'),
						"mobile" => $this->input->post('mobile'),
						"email" => $this->input->post('email'),
						"website" => $this->input->post('website'),
						"education" => $this->input->post('education'),
						"experience" => $this->input->post('experience'),
						"skill" => $this->input->post('skill')
					);

					if ($upload_status = "true") {

						if ($this->db->insert('job_details', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Job Details Successfully Added", "title" => "", "reload" => "true", "redirect" => 'false'));
							// echo "success";
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something Went Wrong", "title" => "Something went wrong!", "reload" => "false", "redirect" => 'false'));
							// echo "failed";
						}
					}
				}
			}

			// start here update 

			if ($this->uri->segment(3) == 'Update') {

				$userdata = $this->db->get_where('job_details', array('id' => $this->input->post('id')))->row();
				$old_img = $userdata->image;
				$upload_status = 'true';
				$filename = $old_img;
				if (!empty($_FILES['image']['name'])) {
					$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
					$filename = md5(time()) . "_job_details" . "." . $ext;
				}
				$config['upload_path'] = './public/uploads/job_details/';
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size'] = 100; // In KB
				$filesize = $config['max_size'];
				$config['file_name'] = $filename;
				// image upload code initilization
				$this->upload->initialize($config);
				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$upload_status = "false";
				} else {
					$upload_status = "true";
				}

				$data_arr = array(
					"image" => $filename,
					"date" => $this->data['date'],
					"jobcategory_id" => $this->input->post('jobcategory_id'),
					"job_title" => $this->input->post('job_title'),
					"company_name" => $this->input->post('company_name'),
					"job_role" => $this->input->post('job_role'),
					"location" => $this->input->post('location'),
					"salary" => $this->input->post('salary'),
					"job_shift" => $this->input->post('job_shift'),
					"job_mode" => $this->input->post('job_mode'),
					"mobile" => $this->input->post('mobile'),
					"email" => $this->input->post('email'),
					"website" => $this->input->post('website'),
					"education" => $this->input->post('education'),
					"experience" => $this->input->post('experience'),
					"skill" => $this->input->post('skill')
				);


				if ($upload_status == 'true') {
					$table_name = "job_details";
					$unlink_filename = $old_img;
					$unlink_folder = "job_details";

					if ($this->db->where('id', $userdata->id)->update('job_details', $data_arr)) {
						if (!empty($_FILES['image']['name'])) {
							if ($unlink_filename && file_exists('./public/uploads/' . $unlink_folder . '/' . $unlink_filename)) {
								unlink('./public/uploads/' . $unlink_folder . '/' . $unlink_filename);
							}
						}
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Job Details Successfully Updated");
						redirect(base_url('Admin/JobDetails'));
					} else {
						echo "error";
					}

				}
			}
		} else {
			$this->load->view('Admin/JobDetails', $data);
		}
		// end here update 
	}

	# JobDetails End Here 


	# ManageNotificaion Start Here 
	public function ManageNotification()
	{
		// Ensure database tables exist automatically
		$this->_ensure_notification_tables();

		$action = $this->uri->segment(3);

		if ($action == 'Add') {
			$title = $this->input->post('title');
			$description = $this->input->post('description');
			$url = $this->input->post('url') ? $this->input->post('url') : base_url();
			$android_channel_id = $this->input->post('android_channel_id') ? $this->input->post('android_channel_id') : '0';
			$target_type = $this->input->post('target_type') ? $this->input->post('target_type') : 'all';

			$filename = '';
			$notifilename = '';

			if (!empty($_FILES["image"]["name"])) {
				$upload_dir = './public/uploads/manage_notification/';
				if (!file_exists($upload_dir)) {
					@mkdir($upload_dir, 0777, true);
				}

				$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
				$filename = md5(time()) . "_manage_notification." . $ext;

				$config['upload_path'] = $upload_dir;
				$config['allowed_types'] = 'jpg|png|jpeg|jfif|webp|gif';
				$config['max_size'] = 8024;
				$config['file_name'] = $filename;

				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				if ($this->upload->do_upload('image')) {
					$notifilename = base_url('public/uploads/manage_notification/') . $filename;
				}
			}

			// Query subscribers token list from SEPARATE TABLES
			$web_subscriptions = array();
			$app_tokens_list = array();

			if ($target_type == 'web' || $target_type == 'all') {
				if ($this->db->table_exists('tbl_web_push_tokens')) {
					$web_subscriptions = $this->db->get('tbl_web_push_tokens')->result();
				}
			}

			if ($target_type == 'app' || $target_type == 'all') {
				if ($this->db->table_exists('app_token')) {
					$app_tokens = $this->db->get('app_token')->result();
					foreach ($app_tokens as $a) {
						if (!empty($a->token)) {
							$app_tokens_list[] = $a->token;
						}
					}
				}
			}

			$sent_count = count($web_subscriptions) + count($app_tokens_list);

			$data_arr = array(
				'title' => $title,
				'body' => $description,
				'image' => $filename,
				'url' => $url,
				'date' => date('Y-m-d H:i:s'),
				'android_channel_id' => $android_channel_id,
				'target_type' => $target_type,
				'sent_count' => $sent_count
			);

			if ($this->db->insert('manage_notification', $data_arr)) {
				@unlink(FCPATH . 'public' . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'api_notification.json');
				$web_sent = 0;
				$app_sent = 0;

				// 1. Send VAPID Web Push (ShipperRJ style - No FCM Server Key needed!)
				if (!empty($web_subscriptions)) {
					$this->load->library('VapidPush');
					$vapid_payload = array(
						'title' => $title,
						'body' => $description,
						'message' => $description,
						'icon' => base_url('public/assets/images/favicon.png'),
						'badge' => base_url('public/assets/images/favicon.png'),
						'image' => !empty($filename) ? $notifilename : null,
						'url' => $url,
						'onClick' => $url
					);
					$web_sent = $this->vapidpush->sendMultiple($web_subscriptions, $vapid_payload);

					// Fallback for legacy web tokens without VAPID endpoint
					$legacy_web_tokens = array();
					foreach ($web_subscriptions as $ws) {
						if (empty($ws->endpoint) && !empty($ws->token)) {
							$legacy_web_tokens[] = $ws->token;
						}
					}
					if (!empty($legacy_web_tokens)) {
						if (empty($filename)) {
							$this->app->send_notification_multiple($android_channel_id, $description, $title, $legacy_web_tokens, $url);
						} else {
							$this->app->send_notification_multiple_image($android_channel_id, $description, $title, $notifilename, $legacy_web_tokens, $url);
						}
					}
				}

				// 2. Send Mobile App Push (FCM)
				if (!empty($app_tokens_list)) {
					$totaltoken = count($app_tokens_list);
					for ($start = 0; $start < $totaltoken; $start += 999) {
						$chunk_tokens = array_slice($app_tokens_list, $start, 999);
						if (empty($filename)) {
							$this->app->send_notification_multiple($android_channel_id, $description, $title, $chunk_tokens, $url);
						} else {
							$this->app->send_notification_multiple_image($android_channel_id, $description, $title, $notifilename, $chunk_tokens, $url);
						}
					}
					$app_sent = count($app_tokens_list);
				}

				echo json_encode(array("status" => "success", "msg" => "Push Notification broadcast dispatched! (Web VAPID Sent: " . $web_sent . ", App Sent: " . $app_sent . ")", "title" => "Success", "reload" => "true", "redirect" => 'false'));
			} else {
				echo json_encode(array("status" => "error", "msg" => "Failed to save notification in database.", "title" => "Error", "reload" => "false", "redirect" => 'false'));
			}
		} else if ($action == 'delete') {
			$id = $this->uri->segment(4);
			if ($id) {
				$notif = $this->db->get_where('manage_notification', array('id' => $id))->row();
				if ($notif && !empty($notif->image)) {
					$img_path = './public/uploads/manage_notification/' . $notif->image;
					if (file_exists($img_path)) {
						@unlink($img_path);
					}
				}
				$this->db->where('id', $id)->delete('manage_notification');
				@unlink(FCPATH . 'public' . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'api_notification.json');
				$this->session->set_flashdata('success', 'Notification deleted successfully');
			}
			redirect('Admin/ManageNotification');
		} else {
			// Fetch Notification Analytics & Data Lists from SEPARATE TABLES
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('manage_notification')->result();
			$data['admin_type'] = $this->session->userdata('admin_type');

			$web_subs = array();
			if ($this->db->table_exists('tbl_web_push_tokens')) {
				$web_subs = $this->db->order_by('id', 'desc')->get('tbl_web_push_tokens')->result();
			}

			$app_subs = array();
			if ($this->db->table_exists('app_token')) {
				$app_subs = $this->db->order_by('id', 'desc')->get('app_token')->result();
			}

			$data['web_subscribers_list'] = $web_subs;
			$data['app_subscribers_list'] = $app_subs;
			$data['web_subscribers'] = count($web_subs);
			$data['app_subscribers'] = count($app_subs);
			$data['total_subscribers'] = count($web_subs) + count($app_subs);
			$data['total_notifications'] = count($data['userdata']);

			$today_date = date('Y-m-d');
			$today_count = 0;
			foreach ($data['userdata'] as $n) {
				if (isset($n->date) && strpos($n->date, $today_date) === 0) {
					$today_count++;
				}
			}
			$data['today_notifications'] = $today_count;

			$this->load->view('Admin/ManageNotification', $data);
		}
	}

	/**
	 * Send Test Push Notification
	 */
	public function send_test_notification()
	{
		$this->load->library('App');
		$token = $this->input->post('token');
		$title = $this->input->post('title') ? $this->input->post('title') : 'DigiCoders Test Notification';
		$message = $this->input->post('message') ? $this->input->post('message') : 'This is a test push notification from DigiCoders Admin Dashboard.';
		$url = $this->input->post('url') ? $this->input->post('url') : base_url();

		$web_record = null;

		if (empty($token)) {
			// Pick latest web token from tbl_web_push_tokens first
			if ($this->db->table_exists('tbl_web_push_tokens')) {
				$latest = $this->db->order_by('id', 'desc')->get('tbl_web_push_tokens')->row();
				if ($latest) {
					$web_record = $latest;
					$token = !empty($latest->endpoint) ? $latest->endpoint : $latest->token;
				}
			}
			if (empty($token) && $this->db->table_exists('app_token')) {
				$latest = $this->db->order_by('id', 'desc')->get('app_token')->row();
				if ($latest) {
					$token = $latest->token;
				}
			}
		}

		if (empty($token)) {
			echo json_encode(array('status' => 'error', 'msg' => 'No active subscriber token found for testing. Please allow notification on website first.'));
			return;
		}

		// If test target is a VAPID Web Push subscription
		if ($web_record && !empty($web_record->endpoint)) {
			$this->load->library('VapidPush');
			$vapid_payload = array(
				'title' => $title,
				'body' => $message,
				'message' => $message,
				'icon' => base_url('public/assets/images/favicon.png'),
				'badge' => base_url('public/assets/images/favicon.png'),
				'url' => $url,
				'onClick' => $url
			);
			$sent = $this->vapidpush->sendNotification($web_record, $vapid_payload);
			if ($sent) {
				echo json_encode(array('status' => 'success', 'msg' => 'Test Web Push notification successfully delivered to browser!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Failed to deliver Web Push test notification to browser.'));
			}
			return;
		}

		try {
			$result = $this->app->send_notification_single($message, $title, $token, $url);
			$res_decoded = json_decode($result, true);

			if ($res_decoded && isset($res_decoded['failure']) && $res_decoded['failure'] > 0) {
				$fcm_err = isset($res_decoded['results'][0]['error']) ? $res_decoded['results'][0]['error'] : 'Unknown FCM Error';
				echo json_encode(array('status' => 'error', 'msg' => 'Firebase rejected test push: ' . $fcm_err, 'response' => $res_decoded));
			} else if ($res_decoded && isset($res_decoded['success']) && $res_decoded['success'] > 0) {
				echo json_encode(array('status' => 'success', 'msg' => 'Test notification successfully delivered to Firebase!', 'response' => $res_decoded));
			} else {
				echo json_encode(array('status' => 'success', 'msg' => 'Test notification request dispatched to Firebase.', 'response' => $result));
			}
		} catch (Exception $e) {
			echo json_encode(array('status' => 'error', 'msg' => 'Notification dispatch failed: ' . $e->getMessage()));
		}
	}

	/**
	 * Helper method to ensure DB tables exist
	 */
	private function _ensure_notification_tables()
	{
		$this->load->dbforge();

		if (!$this->db->table_exists('manage_notification')) {
			$fields = array(
				'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
				'title' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => FALSE),
				'body' => array('type' => 'TEXT', 'null' => FALSE),
				'image' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
				'url' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE),
				'android_channel_id' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => '0'),
				'target_type' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => 'all'),
				'sent_count' => array('type' => 'INT', 'constraint' => 11, 'default' => 0),
				'date' => array('type' => 'DATETIME', 'null' => TRUE)
			);
			$this->dbforge->add_field($fields);
			$this->dbforge->add_key('id', TRUE);
			$this->dbforge->create_table('manage_notification', TRUE);
		} else {
			if (!$this->db->field_exists('target_type', 'manage_notification')) {
				$this->dbforge->add_column('manage_notification', array(
					'target_type' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => 'all')
				));
			}
			if (!$this->db->field_exists('sent_count', 'manage_notification')) {
				$this->dbforge->add_column('manage_notification', array(
					'sent_count' => array('type' => 'INT', 'constraint' => 11, 'default' => 0)
				));
			}
			if (!$this->db->field_exists('android_channel_id', 'manage_notification')) {
				$this->dbforge->add_column('manage_notification', array(
					'android_channel_id' => array('type' => 'VARCHAR', 'constraint' => 50, 'default' => '0')
				));
			}
			if (!$this->db->field_exists('url', 'manage_notification')) {
				$this->dbforge->add_column('manage_notification', array(
					'url' => array('type' => 'VARCHAR', 'constraint' => 255, 'null' => TRUE)
				));
			}
		}

		// 1. Dedicated Table for Web Push Tokens
		if (!$this->db->table_exists('tbl_web_push_tokens')) {
			$fields = array(
				'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
				'token' => array('type' => 'TEXT', 'null' => FALSE),
				'browser' => array('type' => 'VARCHAR', 'constraint' => 100, 'null' => TRUE),
				'ip_address' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
				'user_agent' => array('type' => 'TEXT', 'null' => TRUE),
				'date' => array('type' => 'DATE', 'null' => TRUE),
				'time' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
				'status' => array('type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active')
			);
			$this->dbforge->add_field($fields);
			$this->dbforge->add_key('id', TRUE);
			$this->dbforge->create_table('tbl_web_push_tokens', TRUE);
		}

		// 2. Ensure app_token table for Mobile App strictly
		if (!$this->db->table_exists('app_token')) {
			$fields = array(
				'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
				'userid' => array('type' => 'INT', 'constraint' => 11, 'default' => 0),
				'token' => array('type' => 'TEXT', 'null' => FALSE),
				'date' => array('type' => 'DATE', 'null' => TRUE),
				'time' => array('type' => 'VARCHAR', 'constraint' => 50, 'null' => TRUE),
				'status' => array('type' => 'ENUM("true","false")', 'default' => 'true')
			);
			$this->dbforge->add_field($fields);
			$this->dbforge->add_key('id', TRUE);
			$this->dbforge->create_table('app_token', TRUE);
		}
	}

	# EditRegDetails 

	public function EditRegDetails($id)
	{
		$data['hr_list'] = $this->db->get_where('tbl_hr', array('status' => 'true'))->result();
		$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('registration', array('id' => $id))->row();
		$this->load->view('Admin/EditRegDetails', $data);
	}


	# UpdateReg 

	public function UpdateReg()
	{

		if ($this->uri->segment(3) == 'TnxStatus') {
			$id = $this->input->post('id');
			$tnxpass = md5($this->input->post('tnxpass'));
			$tnxdata = $this->db->get('admin_login')->row();
			if ($tnxpass == $tnxdata->tnx_password) {
				$data_arr = array(
					"txn_status" => $this->input->post('tnx')
				);
				$this->db->where('id', $id);

				if ($this->db->update('registration', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Successfully Updated.", "title" => "Success", "reload" => "true"));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something went wrong!", "title" => "Error", "reload" => "false"));
				}
			} else {
				echo json_encode(array("status" => "error", "msg" => "Wrong Tnx Password!", "title" => "Error", "reload" => "false"));
			}
		} else {
			$this->form_validation->set_rules('ApplicationFor', 'Training Type', 'required');
			$this->form_validation->set_rules('Technology', 'Technology', 'required');
			$this->form_validation->set_rules('Course', 'Course', 'required');
			$this->form_validation->set_rules('Year', 'Year', 'required');
			$this->form_validation->set_rules('Name', 'Student Name', 'required');
			$this->form_validation->set_rules('Father', 'Father Name', 'required');
			$this->form_validation->set_rules('Mobile1', 'Mobile No.', 'required');
			$this->form_validation->set_rules('College', 'College Name', 'required');

			$id = $this->input->post('id');
			if ($this->form_validation->run() == false) {
				redirect(base_url('Admin/EditRegDetails/') . $id);
			} else {
				$data_arr = array(
					"training_type" => $this->input->post('ApplicationFor'),
					"technology" => $this->input->post('Technology'),
					"student_name" => $this->input->post('Name'),
					"course" => $this->input->post('Course'),
					"father_name" => $this->input->post('Father'),
					"email" => $this->input->post('Email'),
					"edu_year" => $this->input->post('Year'),
					"college_name" => $this->input->post('College'),
					"mobile" => $this->input->post('Mobile1'),
					"alt_mobile" => $this->input->post('Mobile2'),
					"registration_by" => $this->input->post('registration_by')
				);
				$this->db->where('id', $id);

				if ($this->db->update('registration', $data_arr)) {
					$this->session->set_flashdata("status", "success");
					$this->session->set_flashdata("msg", "Successfully Updated.");
					redirect(base_url('Admin/Registration'));
				} else {
					$this->session->set_flashdata("status", "error");
					$this->session->set_flashdata("msg", "Somethig went wrong!");
					redirect(base_url('Admin/EditRegDetails/') . $id);
				}
			}
		}

	}

	#ManageBatch
	// public function ManageBatch()
	// {
	// $this->load->view("Admin/ManageBatch");
	// }

	#ManageStudent
	public function ManageStudent()
	{
		$batch_id = $this->uri->segment(3);
		$data['batch_id'] = $batch_id;
		$data['studentdata'] = $this->db->order_by('id', 'desc')->get_where('registration', array('accept_status' => 'accept'))->result();

		$batch = $this->db->select('student_id')->get_where('tbl_batch', array('id' => $batch_id))->row();
		if ($batch && !empty($batch->student_id)) {
			$student_ids_array = explode(',', $batch->student_id);
			$all_students = $this->db->order_by('id', 'desc')->get_where('registration', array('accept_status' => 'accept'))->result();

			$filtered_students = [];
			foreach ($all_students as $student) {
				if (in_array($student->id, $student_ids_array)) {
					$filtered_students[] = $student;
				}
			}
			$data['studentaddeddata'] = $filtered_students;
		} else {
			$data['studentaddeddata'] = [];
		}
		$this->load->view("Admin/ManageStudent", $data);
	}


	// Add Student Batch checked student 
	public function AddStudentCheckbox()
	{
		$student_ids = $this->input->post('student_ids');
		$batch_id = $this->input->post('batch_id');

		$response = array();
		if (!empty($batch_id)) {
			if (is_string($student_ids)) {
				$student_ids = explode(',', $student_ids);
			}

			if (is_array($student_ids) && !empty($student_ids)) {
				$batch_data = $this->db->get_where('tbl_batch', ['id' => $batch_id])->row();
				$existing_student_ids = !empty($batch_data) ? explode(',', $batch_data->student_id) : [];

				$merged_student_ids = array_unique(array_merge($existing_student_ids, $student_ids));

				$student_ids_str = implode(',', $merged_student_ids);
				$data = array(
					'student_id' => $student_ids_str
				);

				$this->db->where('id', $batch_id);
				$this->db->update('tbl_batch', $data);

				if ($this->db->affected_rows() > 0) {
					$response = array(
						'status' => 'success',
						'message' => 'Students updated for this batch.'
					);
				} else {
					$response = array(
						'status' => 'error',
						'message' => 'No changes were made or batch not found.'
					);
				}
			} else {
				$response = array(
					'status' => 'error',
					'message' => 'Student IDs are empty or invalid.'
				);
			}
		} else {
			$response = array(
				'status' => 'error',
				'message' => 'Batch ID missing.'
			);
		}
		echo json_encode($response);
	}



	// unchecked student function here from batch 
	public function updateBatchStudents()
	{
		$batch_id = $this->input->post('batch_id');
		$unchecked_ids = $this->input->post('unchecked_ids');

		if (!empty($batch_id) && !empty($unchecked_ids)) {
			$batch = $this->db->select('student_id')->get_where('tbl_batch', array('id' => $batch_id))->row();

			if ($batch && !empty($batch->student_id)) {
				$student_ids_array = explode(',', $batch->student_id);
				$updated_student_ids = array_diff($student_ids_array, $unchecked_ids);

				$updated_student_ids_str = implode(',', $updated_student_ids);
				$this->db->where('id', $batch_id);
				$this->db->update('tbl_batch', array('student_id' => $updated_student_ids_str));

				echo json_encode(['status' => 1, 'message' => 'Batch updated successfully']);
			} else {
				echo json_encode(['status' => 0, 'message' => 'Batch not found or no students']);
			}
		} else {
			echo json_encode(['status' => 0, 'message' => 'Invalid request']);
		}
	}



	#ManageAttandance
	// public function ManageAttandance()
	// {
	// $this->load->view("Admin/ManageAttandance");
	// }


	public function ManageAttendance()
	{
		if ($this->input->post()) {
			// Get and format date
			$date = date("Y-m-d", strtotime($this->input->post('date')));
			$data["date"] = $date;

			$batch_id = $this->input->post('batch_id');
			$data["batch_id"] = $batch_id;

			$batchData = $this->db->get_where('tbl_batch', ['id' => $batch_id])->row();
			$data["batchData"] = $batchData;

			if ($batchData && isset($batchData->student_id)) {
				$student_ids = $batchData->student_id;
				$student_ids_array = explode(',', $student_ids);

				if (!empty($student_ids_array)) {
					$this->db->where_in('id', $student_ids_array);
					$data["studentsData"] = $this->db->get('registration')->result();
				} else {
					$data["studentsData"] = [];
				}
			} else {
				$data["studentsData"] = [];
			}
			$this->load->view("Admin/ManageAttendance", $data);
		} else {
			$this->load->view("Admin/ManageAttendance");
		}
	}


	// Manage Attendance 
	public function AddStudentAttendance()
	{
		$date = $this->input->post('date');
		$batch_id = $this->input->post('batch_id');
		$student_ids = $this->input->post('student_ids');

		if (!empty($batch_id) && !empty($student_ids)) {
			$student_ids_imploded = implode(',', explode(',', $student_ids));
			$existing_record = $this->db->get_where('tbl_attendance', ['batch_id' => $batch_id, 'date' => $date])->row();

			if ($existing_record) {
				$existing_student_ids = $existing_record->student_id;
				$new_student_ids = array_unique(array_merge(explode(',', $existing_student_ids), explode(',', $student_ids_imploded)));
				$updated_student_ids = implode(',', $new_student_ids);
				$this->db->where('id', $existing_record->id);
				$this->db->update('tbl_attendance', ['student_id' => $updated_student_ids]);

				echo json_encode(['status' => 'success', 'message' => 'Attendance updated successfully.']);
			} else {
				$data = [
					'batch_id' => $batch_id,
					'student_id' => $student_ids_imploded,
					'date' => $date,
					'status' => 'Present'
				];

				$this->db->insert('tbl_attendance', $data);
				echo json_encode(['status' => 'success', 'message' => 'Attendance Added successfully.']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid data provided.']);
		}
	}
















	# ManageCoupon 
	public function ManageCoupon()
	{

		if ($this->uri->segment(3) == 'Add') {
			$this->form_validation->set_rules('name', 'Coupon Name', 'required');
			$this->form_validation->set_rules('code', 'Coupon Code', 'required');
			$this->form_validation->set_rules('amount', 'Coupon Amount', 'required');
			$this->form_validation->set_rules('max', 'Max Use', 'required');
			$this->form_validation->set_rules('desc', 'Description', 'required');
			$this->form_validation->set_rules('exp', 'Expiry Date', 'required');

			if ($this->form_validation->run() == true) {
				if (empty($this->db->get_where("tbl_coupon", ["code" => $this->input->post('code')])->row())) {
					if ($this->data['tnxpass'] == md5($this->input->post('tnxpass'))) {
						$data_arr = array(
							"name" => $this->input->post('name'),
							"code" => $this->input->post('code'),
							"amount" => $this->input->post('amount'),
							"description" => $this->input->post('desc'),
							"max_use" => $this->input->post('max'),
							"expiry_date" => $this->input->post('exp'),
							"status" => "true",
							"created_at" => $this->data['date'] . ' ' . $this->data['time'],
							"modified_at" => ""
						);
						if ($this->db->insert('tbl_coupon', $data_arr)) {
							echo json_encode(array("status" => "success", "msg" => "Successfully Add.", "title" => "Successfully Add.", "reload" => "false", "redirect" => 'false'));
						} else {
							echo json_encode(array("status" => "error", "msg" => "Something went wrong.", "title" => "Something went wrong.", "reload" => "false", "redirect" => 'false'));
						}
					} else {
						echo json_encode(array("status" => "error", "msg" => "Wrong Tnx Password!", "title" => "", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					echo json_encode(array("status" => "error", "msg" => "Coupon Code Already Exist.", "title" => "Coupon Code Already Exist.", "reload" => "false", "redirect" => 'false'));
				}
			} else {
				echo json_encode(array("status" => "error", "msg" => "All field are required.", "title" => "All field are required.", "reload" => "false", "redirect" => 'false'));
			}

		} else if ($this->uri->segment(3) == 'Update') {
			$this->form_validation->set_rules('name', 'Coupon Name', 'required');
			$this->form_validation->set_rules('code', 'Coupon Code', 'required');
			$this->form_validation->set_rules('amount', 'Coupon Amount', 'required');
			$this->form_validation->set_rules('max', 'Max Use', 'required');
			$this->form_validation->set_rules('desc', 'Description', 'required');
			$this->form_validation->set_rules('exp', 'Expiry date', 'required');

			$id = $this->input->post('id');
			if ($this->form_validation->run() == false) {
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("msg", "All fields are required.");
				redirect(base_url('Admin/ManageCoupon'));
				// echo json_encode(array("status" => "error", "msg" => "All field are required.", "title" => "All field are required.", "reload" => "true", "redirect" => 'false'));
			} else {
				if ($this->data['tnxpass'] == md5($this->input->post('tnxpass'))) {
					$data_arr = array(
						"name" => $this->input->post('name'),
						"code" => $this->input->post('code'),
						"amount" => $this->input->post('amount'),
						"description" => $this->input->post('desc'),
						"max_use" => $this->input->post('max'),
						"expiry_date" => $this->input->post('exp'),
						"status" => "true",
						"modified_at" => $this->data['date'] . ' ' . $this->data['time']
					);


					$this->db->where('id', $id);
					if ($this->db->update('tbl_coupon', $data_arr)) {
						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Successfully Updated.");
						redirect(base_url('Admin/ManageCoupon'));
						// echo json_encode(array("status" => "success", "msg" => "Successfully Updated.", "title" => "Successfully Updated.", "reload" => "false", "redirect" => 'false'));
					} else {
						$this->session->set_flashdata("status", "error");
						$this->session->set_flashdata("msg", "Somethig went wrong.");
						redirect(base_url('Admin/ManageCoupon'));
						// echo json_encode(array("status" => "error", "msg" => "Somethig went wrong.", "title" => "Somethig went wrong.", "reload" => "false", "redirect" => 'false'));
					}
				} else {
					$this->session->set_flashdata("status", "error");
					$this->session->set_flashdata("msg", "Wrong Tnx Password!");
					redirect(base_url('Admin/ManageCoupon'));
				}
			}
		} else {
			$date = $this->data["date"];
			$userdata = [];
			$userdata1 = [];
			// $data['userdata']=$this->db->get_where("tbl_coupon",["status"=>"true","expiry_date >="=>$this->data['date']])->result();
			// $data['userdata1']=$this->db->query("select * from tbl_coupon where status='false' OR expiry_date < '$date'")->result();
			$data1 = $this->db->get("tbl_coupon")->result();
			foreach ($data1 as $v) {
				$count = $this->db->get_where("registration", ['couponcode' => $v->code])->num_rows();
				if ($v->status == "true" && $v->expiry_date >= $this->data['date'] && $v->max_use > $count) {
					array_push($userdata, $v);
				} else {
					array_push($userdata1, $v);
				}
			}

			$data['userdata'] = $userdata;
			$data['userdata1'] = $userdata1;
			$this->load->view('Admin/ManageCoupon', $data);
		}

	}

	#AddStudent

	public function AddStudent()
	{
		$this->load->library('Common');
		if ($this->uri->segment(3) == 'Add') {
			$this->form_validation->set_rules('ApplicationFor', 'Application For', 'required');
			$this->form_validation->set_rules('student_training_location', 'Student Training Location', 'required');
			$this->form_validation->set_rules('Technology', 'Technology', 'required');
			$this->form_validation->set_rules('Course', 'Course', 'required');
			$this->form_validation->set_rules('Year', 'Year', 'required');
			$this->form_validation->set_rules('Name', 'Name', 'required');
			$this->form_validation->set_rules('Father', 'Father', 'required');
			// $this->form_validation->set_rules('Email', 'Email', 'required');
			$this->form_validation->set_rules('Mobile1', 'Mobile Number', 'required');
			// $this->form_validation->set_rules('Mobile2', 'Alternate Mobile Number');
			$this->form_validation->set_rules('College', 'College', 'required');
			$this->form_validation->set_rules('Fee', 'Fee Type', 'required');
			$this->form_validation->set_rules('Amount', 'Amount', 'required');
			// $this->form_validation->set_rules('remark', 'Remark', 'required');
			if ($this->form_validation->run() == false) {
				//  echo "validation err";
				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("status", "Validation Error");
				redirect(base_url('Admin/AddStudent'));
			} else {
				if ($this->data['tnxpass'] == md5($this->input->post('tnxpass'))) {

					$amount = $this->input->post('Amount');
					$code = $this->input->post('coupon');
					$count = $this->db->get_where("registration", ['couponcode' => $code])->num_rows();
					$coupondata = $this->db->order_by("id", "desc")->get_where('tbl_coupon', array('code' => $code, "max_use >" => $count, "status" => "true", "expiry_date >=" => $this->data['date']))->row();
					if (!empty($coupondata)) {
						$code = $code;
						$camount = $coupondata->amount;
					} else {
						$code = "";
						$camount = "";
					}
					// echo "insert without data";
					$txnid = time() . rand(1000, 9999);
					$userid = "DCT" . $txnid;

					$data_arr = array(
						// "txn_id" => $txnid,
						"userid" => $userid,
						"student_training_location" => $this->input->post('student_training_location'),
						"training_type" => $this->input->post('ApplicationFor'),
						"technology" => $this->input->post('Technology'),
						"student_name" => $this->input->post('Name'),
						"course" => $this->input->post('Course'),
						"father_name" => $this->input->post('Father'),
						"email" => $this->input->post('Email'),
						"edu_year" => $this->input->post('Year'),
						"college_name" => $this->input->post('College'),
						"mobile" => $this->input->post('Mobile1'),
						"alt_mobile" => $this->input->post('Mobile2'),
						"payment_type" => $this->input->post('Fee'),
						"response_bundle" => $this->input->post('remark'),
						"txn_id" => $this->input->post('tnxid'),
						"amount" => $amount,
						"status" => 'true',
						"txn_status" => $this->input->post('paystatus'),
						"date" => $this->data['date'],
						"time" => $this->data['time'],
						"txn_date_time" => $this->data['date'] . ' ' . $this->data['time'],
						"coupon_descount" => $camount,
						"couponcode" => $code,
						"registration_by" => $this->input->post('registration_by'),
					);

					if ($this->db->insert('registration', $data_arr)) {
						$data_arr = $this->db->insert_id();

						$this->session->set_flashdata("status", "success");
						$this->session->set_flashdata("msg", "Add Successfully");
						$data['userdata'] = $this->db->get_where('registration', array("id" => $data_arr))->row();
						$data['grouplink'] = $this->db->get('whatsapp_group')->row();
						// $this->load->view('Home/FeeReciept', $data);

						redirect(base_url('Admin/Registration'));

					} else {
						$this->session->set_flashdata("status", "error");
						$this->session->set_flashdata("msg", "Validation Error");
						redirect(base_url('Admin/AddStudent'));
					}
				} else {

					$this->session->set_flashdata("status", "error");
					$this->session->set_flashdata("msg", "Wrong Tnx Password!");
					redirect(base_url('Admin/AddStudent'));
				}


				//end else
			}
		} else {
			$data['hr_list'] = $this->db->get_where('tbl_hr', array('status' => 'true'))->result();
			$this->load->view('Admin/AddStudent', $data);
		}
	}

	public function NewPayment()
	{

		if (isset($_REQUEST['tnxstatus'])) {
			$tnxstatus = $_REQUEST['tnxstatus'];
			if ($tnxstatus == 'PAID') {
				$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'new', 'txn_status' => 'PAID'))->result();
			} else if ($tnxstatus == 'SUCCESS') {
				$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'new', 'txn_status' => 'SUCCESS'))->result();
			} else {
				$data['userdata'] = $this->db->query("select * from fee_deposit where accept_status='new' and txn_status='FAILED' or txn_status='PENDING' order by id desc")->result();
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'new'))->result();
		}

		$this->load->view('Admin/NewPayment', $data);
	}
	public function PaymentAccepted()
	{
		if (isset($_REQUEST['tnxstatus'])) {
			$tnxstatus = $_REQUEST['tnxstatus'];
			if ($tnxstatus == 'PAID') {
				$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'accept', 'txn_status' => 'PAID'))->result();
			} else if ($tnxstatus == 'SUCCESS') {
				$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'accept', 'txn_status' => 'SUCCESS'))->result();
			} else {
				$data['userdata'] = $this->db->query("select * from fee_deposit where accept_status='accept' and txn_status='FAILED' or txn_status='PENDING' order by id desc")->result();
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'accept'))->result();
		}

		$this->load->view('Admin/PaymentAccepted', $data);
	}

	public function PaymentRejected()
	{
		if (isset($_REQUEST['tnxstatus'])) {
			$tnxstatus = $_REQUEST['tnxstatus'];
			if ($tnxstatus == 'PAID') {
				$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'reject', 'txn_status' => 'PAID'))->result();
			} else if ($tnxstatus == 'SUCCESS') {
				$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'reject', 'txn_status' => 'SUCCESS'))->result();
			} else {
				$data['userdata'] = $this->db->query("select * from fee_deposit where accept_status='reject' and txn_status='FAILED' or txn_status='PENDING' order by id desc")->result();
			}
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get_where('fee_deposit', array('accept_status' => 'reject'))->result();
		}
		$this->load->view('Admin/PaymentRejected', $data);
	}

	public function feePay()
	{
		if ($this->uri->segment(3) == 'PayNow') {

			$this->form_validation->set_rules('regid', 'Registration ID', 'required');
			$this->form_validation->set_rules('technology', 'Technology', 'required');
			$this->form_validation->set_rules('Course', 'Course', 'required');
			$this->form_validation->set_rules('Year', 'Year', 'required');
			$this->form_validation->set_rules('Name', 'Name', 'required');
			$this->form_validation->set_rules('Mobile1', 'Mobile Number', 'required');
			$this->form_validation->set_rules('College', 'College', 'required');
			$this->form_validation->set_rules('Amount', 'Amount', 'required');
			$this->form_validation->set_rules('uid', 'User ID', 'required');
			$this->form_validation->set_rules('tnxid', 'Tnx ID', 'required');
			// $this->form_validation->set_rules('tnxpass', 'Tnx Password', 'required');
			// $this->form_validation->set_rules('DueAmount', 'DueAmount', 'required');
			// $this->form_validation->set_rules('PaidTo', 'PaidTo', 'required');
			// $this->form_validation->set_rules('TodayDate', 'TodayDate ', 'required');
			// $this->form_validation->set_rules('AmountInWord', 'AmountInWord ', 'required');
			// $this->form_validation->set_rules('SrNo', 'SrNo', 'required');
			// $this->form_validation->set_rules('Include', 'Include ', 'required');
			// $this->form_validation->set_rules('PaymentMode', 'PaymentMode ', 'required');
			// $this->form_validation->set_rules('Authorization', 'Authorization ', 'required');


			if ($this->form_validation->run()) {


				$this->session->set_flashdata("status", "error");
				$this->session->set_flashdata("status", "Validation Error");
				redirect(base_url('Admin/feePay'));
			} else {



				$amount = $this->input->post('Amount');
				// if($this->data['tnxpass']== md5($this->input->post('tnxpass')))
				// {
				if (empty($_POST['tnxid'])) {
					$tnx = '';
				} else {
					$tnx = $_POST['tnxid'];
				}

				$data_arr = array(
					"txn_id" => $tnx,
					"userid" => $this->input->post('uid'),
					"reg_id" => $this->input->post('regid'),
					"student_name" => $this->input->post('Name'),
					"mobile" => $this->input->post('Mobile1'),
					"amount" => $amount,
					"application_for" => $_POST['ApplicationFor'],
					"technology" => $_POST['technology'],
					"course" => $_POST['Course'],
					"year" => $_POST['Year'],
					"due_amount" => $_POST['DueAmount'],
					"paid_to" => $_POST['PaidTo'],
					"college" => $_POST['College'],
					"today_date" => $_POST['TodayDate'],
					"account_of" => $_POST['Account_of'],
					// "amount_in_word" => $AmountInWord,
					"sr_number" => $_POST['SrNo'],
					"payment_mode" => $_POST['PaymentMode'],
					"include" => $_POST['Include'],
					"authorization" => $_POST['Authorization'],
					"status" => 'true',
					"txn_status" => $this->input->post('paystatus'),
					"date" => $this->data['date'],
					"time" => $this->data['time'],
					"accept_status" => 'new',
				);


				// echo "<pre>";
				// var_dump($data_arr);
				// die();

				if ($this->db->insert('fee_deposit', $data_arr)) {
					$data_arr = $this->db->insert_id();
					$this->session->set_flashdata("status", "success");
					$this->session->set_flashdata("status", "Success");
					redirect(base_url('Admin/NewPayment'));
				} else {
					echo "something Went Wrong";

				}
				// }
				// else
				// {
				// echo "yes";
				// die();
				// $this->session->set_flashdata("status", "error");
				// $this->session->set_flashdata("msg", "Wrong Tnx Password!");
				// redirect(base_url('Admin/feePay'));
				// }

			}



		} else if ($this->uri->segment(3) == 'TnxStatus') {
			$id = $this->input->post('id');
			$tnxpass = md5($this->input->post('tnxpass'));
			if ($this->data['tnxpass'] == $tnxpass) {
				$data_arr = array(
					"txn_status" => $this->input->post('tnx')
				);
				$this->db->where('id', $id);

				if ($this->db->update('fee_deposit', $data_arr)) {
					echo json_encode(array("status" => "success", "msg" => "Successfully Updated.", "title" => "Success", "reload" => "true"));
				} else {
					echo json_encode(array("status" => "error", "msg" => "Something went wrong!", "title" => "Error", "reload" => "false"));
				}
			} else {
				echo json_encode(array("status" => "error", "msg" => "Wrong Tnx Password!", "title" => "Error", "reload" => "false"));
			}
		} else {
			$this->load->view('Admin/feePay');
		}

	}



	# Database Export Command Here 
	public function db_backup()
	{
		$this->load->helper('url');
		$this->load->helper('file');
		$this->load->helper('download');
		$this->load->library('zip');
		$this->load->dbutil();
		$db_format = array('format' => 'zip', 'filename' => 'my_db_backup.sql');
		$backup =& $this->dbutil->backup($db_format);
		$dbname = 'backup-on-' . date('Y-m-d') . '.zip';
		$save = 'assets/db_backup/' . $dbname;
		write_file($save, $backup);
		force_download($dbname, $backup);
	}


	// end here 
	// ==========================================
	// Manage Contact Numbers
	// ==========================================
	// ==========================================
	// Manage Contact Numbers
	// ==========================================
	public function ManageContactNumbers()
	{
		// Handle Add
		if ($this->uri->segment(3) == 'Add') {
			$data_arr = array(
				'number' => $this->input->post('number'),
				'type' => $this->input->post('type'),
				'status' => 'true'
			);
			if ($this->db->insert('tbl_contact_numbers', $data_arr)) {
				echo json_encode(['status' => 'success', 'msg' => 'Contact Number Added Successfully', 'title' => 'Success']);
			} else {
				echo json_encode(['status' => 'error', 'msg' => 'Something Went Wrong', 'title' => 'Error']);
			}
		}
		// Handle Update
		else if ($this->uri->segment(3) == 'Update') {
			$id = $this->input->post('id');
			$data_arr = array(
				'number' => $this->input->post('number'),
				'type' => $this->input->post('type')
			);
			if ($this->db->where('id', $id)->update('tbl_contact_numbers', $data_arr)) {
				echo json_encode(['status' => 'success', 'msg' => 'Contact Number Updated Successfully', 'title' => 'Success']);
			} else {
				echo json_encode(['status' => 'error', 'msg' => 'Something Went Wrong', 'title' => 'Error']);
			}
		}
		// List
		else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('tbl_contact_numbers')->result();
			$this->load->view('Admin/ManageContactNumbers', $data);
		}
	}

	// ==========================================
	// Manage Training Gallery
	// ==========================================
	public function ManageTrainingGallery()
	{
		// Handle Add
		if ($this->uri->segment(3) == 'Add') {

			$config['upload_path'] = './public/uploads/training_gallery/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg';
			$config['max_size'] = 100; // 5MB
			$config['encrypt_name'] = TRUE;

			$this->load->library('upload');
			$this->upload->initialize($config);

			if (!is_dir('./public/uploads/training_gallery/')) {
				mkdir('./public/uploads/training_gallery/', 0777, true);
			}

			if ($this->upload->do_upload('image')) {
				$data = $this->upload->data();
				$image = $data['file_name'];

				$data_arr = array(
					'image' => $image,
					'title' => $this->input->post('title'),
					'status' => 'true',
					'date' => $this->data['date'],
					'time' => $this->data['time']
				);

				if ($this->db->insert('tbl_training_gallery', $data_arr)) {
					echo json_encode(['status' => 'success', 'msg' => 'Image Added Successfully', 'title' => 'Success']);
				} else {
					echo json_encode(['status' => 'error', 'msg' => 'Database Error', 'title' => 'Error']);
				}
			} else {
				echo json_encode(['status' => 'error', 'msg' => $this->upload->display_errors('', ''), 'title' => 'Upload Error']);
			}
			// redirect(base_url('Admin/ManageTrainingGallery'));
		}
		// Handle Update
		else if ($this->uri->segment(3) == 'Update') {
			$id = $this->input->post('id');
			$data_arr = array(
				'title' => $this->input->post('title')
			);

			// Check if new image uploaded
			if (!empty($_FILES['image']['name'])) {
				$config['upload_path'] = './public/uploads/training_gallery/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = 100;
				$config['encrypt_name'] = TRUE;

				$this->load->library('upload');
				$this->upload->initialize($config);

				if ($this->upload->do_upload('image')) {
					$data = $this->upload->data();

					// Unlink old image
					$old_item = $this->db->get_where('tbl_training_gallery', array('id' => $id))->row();
					if ($old_item && $old_item->image && file_exists('./public/uploads/training_gallery/' . $old_item->image)) {
						unlink('./public/uploads/training_gallery/' . $old_item->image);
					}

					$data_arr['image'] = $data['file_name'];
				} else {
					echo json_encode(['status' => 'error', 'msg' => $this->upload->display_errors('', ''), 'title' => 'Upload Error']);
					return;
				}
			}

			if ($this->db->where('id', $id)->update('tbl_training_gallery', $data_arr)) {
				echo json_encode(['status' => 'success', 'msg' => 'Image Updated Successfully', 'title' => 'Success']);
			} else {
				echo json_encode(['status' => 'error', 'msg' => 'Something Went Wrong', 'title' => 'Error']);
			}
			// redirect(base_url('Admin/ManageTrainingGallery'));
		} else {
			$data['userdata'] = $this->db->order_by('id', 'desc')->get('tbl_training_gallery')->result();
			$this->load->view('Admin/ManageTrainingGallery', $data);
		}
	}

	public function ManageRecruiters()
	{
		$this->load->model('Placement_model');

		// Handle Add
		if ($this->uri->segment(3) == 'Add') {
			$company_name = trim((string) $this->input->post('name', TRUE));
			if ($company_name === '') {
				echo json_encode(['status' => 'error', 'msg' => 'Company / Recruiter Name is required.', 'title' => 'Validation Error']);
				return;
			}
			if (empty($_FILES['image']['name'])) {
				echo json_encode(['status' => 'error', 'msg' => 'Company Logo image is required.', 'title' => 'Validation Error']);
				return;
			}

			$config['upload_path'] = './public/uploads/recruiters/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|webp|JPG|PNG|JPEG|WEBP|GIF';
			$config['max_size'] = 500; // KB

			$file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
			$slug_name = url_title($company_name, 'dash', TRUE);
			$new_name = (!empty($slug_name) ? $slug_name : 'recruiter') . '-' . time() . '.' . $file_ext;
			$config['file_name'] = $new_name;

			$this->load->library('upload');
			$this->upload->initialize($config);

			if (!is_dir('./public/uploads/recruiters/')) {
				mkdir('./public/uploads/recruiters/', 0777, true);
			}

			if ($this->upload->do_upload('image')) {
				$uploadData = $this->upload->data();
				$image = $uploadData['file_name'];

				$data_arr = array(
					'logo'       => $image,
					'name'       => $company_name,
					'status'     => ($this->input->post('status') === '0') ? 0 : 1,
					'created_at' => $this->data['date'] . ' ' . $this->data['time']
				);

				if ($this->db->insert('tbl_recruiters', $data_arr)) {
					$this->_invalidate_placement_cache();
					echo json_encode(['status' => 'success', 'msg' => 'Recruiter Added Successfully', 'title' => 'Success']);
				} else {
					echo json_encode(['status' => 'error', 'msg' => 'Database Error', 'title' => 'Error']);
				}
			} else {
				echo json_encode(['status' => 'error', 'msg' => strip_tags($this->upload->display_errors('', '')), 'title' => 'Upload Error']);
			}
		}
		// Handle Update
		else if ($this->uri->segment(3) == 'Update') {
			$id = (int) $this->input->post('id');
			$company_name = trim((string) $this->input->post('name', TRUE));
			if ($id <= 0 || $company_name === '') {
				echo json_encode(['status' => 'error', 'msg' => 'Company / Recruiter Name is required.', 'title' => 'Validation Error']);
				return;
			}

			$data_arr = array(
				'name' => $company_name,
			);
			if ($this->input->post('status') !== NULL) {
				$data_arr['status'] = ($this->input->post('status') === '0') ? 0 : 1;
			}

			if (!empty($_FILES['image']['name'])) {
				$config['upload_path'] = './public/uploads/recruiters/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg|webp|JPG|PNG|JPEG|WEBP|GIF';
				$config['max_size'] = 500; // KB

				$file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
				$slug_name = url_title($company_name, 'dash', TRUE);
				$new_name = (!empty($slug_name) ? $slug_name : 'recruiter') . '-' . time() . '.' . $file_ext;
				$config['file_name'] = $new_name;

				$this->load->library('upload');
				$this->upload->initialize($config);

				if ($this->upload->do_upload('image')) {
					$uploadData = $this->upload->data();
					$old_recruiter = $this->db->get_where('tbl_recruiters', array('id' => $id))->row();
					if ($old_recruiter && $old_recruiter->logo && file_exists('./public/uploads/recruiters/' . $old_recruiter->logo)) {
						@unlink('./public/uploads/recruiters/' . $old_recruiter->logo);
					}
					$data_arr['logo'] = $uploadData['file_name'];
				} else {
					echo json_encode(['status' => 'error', 'msg' => strip_tags($this->upload->display_errors('', '')), 'title' => 'Upload Error']);
					return;
				}
			}

			if ($this->db->where('id', $id)->update('tbl_recruiters', $data_arr)) {
				$this->_invalidate_placement_cache();
				echo json_encode(['status' => 'success', 'msg' => 'Recruiter Updated Successfully', 'title' => 'Success']);
			} else {
				echo json_encode(['status' => 'error', 'msg' => 'Something Went Wrong', 'title' => 'Error']);
			}
		} else {
			$search = trim((string) $this->input->get('search', TRUE));
			$status_filter = trim((string) $this->input->get('status', TRUE));
			$filters = array('active_only' => ($status_filter === '1'), 'search' => $search);
			$recruiters = $this->Placement_model->get_recruiters($filters);
			if ($status_filter === '0') {
				$recruiters = array_values(array_filter($recruiters, function ($r) {
					return (int) $r->status === 0;
				}));
			}
			$data['userdata'] = $recruiters;
			$data['all_recruiters'] = $this->Placement_model->get_recruiters(array('active_only' => false, 'order_by_name' => true));
			$data['search'] = $search;
			$data['status_filter'] = $status_filter;
			$this->load->view('Admin/ManageRecruiters', $data);
		}
	}

	/**
	 * Safely delete a recruiter (blocking or reassigning linked placements first).
	 */
	public function DeleteRecruiter()
	{
		if (!$this->input->post('id')) {
			echo json_encode(['status' => 'error', 'msg' => 'Invalid recruiter ID.']);
			return;
		}
		$this->load->model('Placement_model');
		$id = (int) $this->input->post('id');
		$reassign_to = $this->input->post('reassign_to_id') ? (int) $this->input->post('reassign_to_id') : null;

		$res = $this->Placement_model->safe_delete_recruiter($id, $reassign_to);
		if ($res['status'] === 'success') {
			$this->_invalidate_placement_cache();
		}
		echo json_encode($res);
	}

	// Export Security Methods
	public function SendExportOTP()
	{
		$otp_code = rand(100000, 999999);
		$expiry = time() + 300; // 5 minutes

		$this->session->set_userdata('export_otp', $otp_code);
		$this->session->set_userdata('export_otp_expiry', $expiry);

		$target_admin_email = get_admin_notification_email();
		$this->load->library('email');
		$this->config->load('email', TRUE);
		$email_config = $this->config->item('email');
		$this->email->initialize($email_config);
		$this->email->from($email_config['smtp_user'], 'DigiCoders Security');
		$this->email->to($target_admin_email);
		$this->email->subject("[$otp_code] Export Data OTP Verification Code | thedigicoders.com Admin Panel");

		$admin_email = $this->session->userdata('AdminEmail') ? $this->session->userdata('AdminEmail') : $target_admin_email;
		$ip_addr = $this->input->ip_address();
		$date_time = date('d M Y, h:i A');

		$message = build_data_export_otp_email($otp_code, $admin_email, $date_time, $ip_addr);

		$this->email->message($message);

		if ($this->email->send()) {
			echo json_encode(['status' => 'success', 'msg' => 'Security OTP sent to ' . $target_admin_email]);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to send Security OTP.']);
		}
	}

	public function VerifyExportOTP()
	{
		$otp = $this->input->post('otp');
		$session_otp = $this->session->userdata('export_otp');
		$expiry = $this->session->userdata('export_otp_expiry');

		if ($otp == $session_otp && time() <= $expiry) {
			$this->session->set_userdata('export_verified', true);
			$this->session->set_userdata('export_verified_until', time() + 1800); // Verified for 30 minutes
			echo json_encode(['status' => 'success', 'msg' => 'Security check passed! Actions enabled.']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Invalid or Expired OTP. Action denied.']);
		}
	}

	public function CheckExportStatus()
	{
		$verified = $this->session->userdata('export_verified');
		$until = $this->session->userdata('export_verified_until');
		if ($verified && time() <= $until) {
			echo json_encode(['status' => 'success']);
		} else {
			echo json_encode(['status' => 'required']);
		}
	}

	public function ManageTrainingLinks()
	{
		$data['training_links'] = $this->db->order_by('id', 'desc')->get('tbl_seo_training_links')->result();
		$this->load->view('Admin/ManageTrainingLinks', $data);
	}

	public function AddTrainingLink()
	{
		if ($this->input->post()) {
			$name = $this->input->post('training_name');
			$slug = $this->input->post('url_slug');
			if (empty($slug)) {
				$slug = url_title($name, '-', TRUE);
			}

			$data_arr = array(
				'training_name' => $name,
				'url_slug' => $slug,
				'title' => $this->input->post('title'),
				'about_course' => $this->input->post('about_course'),
				'description' => $this->input->post('description'),
				'section_type' => $this->input->post('section_type'),
				'status' => 'true'
			);

			if ($this->db->insert('tbl_seo_training_links', $data_arr)) {
				$this->session->set_flashdata('status', 'success');
				$this->session->set_flashdata('msg', 'Training Link Added Successfully');
			} else {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', 'Failed to add training link');
			}
			redirect(base_url('Admin/ManageTrainingLinks'));
		}
	}

	public function UpdateTrainingLink()
	{
		if ($this->input->post()) {
			$id = $this->input->post('id');
			$name = $this->input->post('training_name');
			$slug = $this->input->post('url_slug');
			if (empty($slug)) {
				$slug = url_title($name, '-', TRUE);
			}

			$data_arr = array(
				'training_name' => $name,
				'url_slug' => $slug,
				'title' => $this->input->post('title'),
				'about_course' => $this->input->post('about_course'),
				'description' => $this->input->post('description'),
				'section_type' => $this->input->post('section_type')
			);

			if ($this->db->where('id', $id)->update('tbl_seo_training_links', $data_arr)) {
				$this->session->set_flashdata('status', 'success');
				$this->session->set_flashdata('msg', 'Training Link Updated Successfully');
			} else {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', 'Failed to update training link');
			}
			redirect(base_url('Admin/ManageTrainingLinks'));
		}
	}

	public function DeleteTrainingLink()
	{
		$id = $this->input->post('id');
		if ($this->db->where('id', $id)->delete('tbl_seo_training_links')) {
			echo json_encode(['status' => 'success', 'msg' => 'Training Link Deleted Successfully', 'title' => 'Success']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to delete Training Link', 'title' => 'Error!']);
		}
	}

	public function GetTrainingLinkData()
	{
		$id = $this->input->post('id');
		$data = $this->db->get_where('tbl_seo_training_links', ['id' => $id])->row();
		echo json_encode($data);
	}

	public function ManageDynamicGallery()
	{
		$data['categories'] = $this->db->get('tbl_gallery_categories')->result();
		$this->load->view('Admin/ManageGallery', $data);
	}

	public function AddDynamicGalleryCategory()
	{
		$name = $this->input->post('category_name');
		$slug = $this->input->post('slug');
		if (empty($slug)) {
			$slug = url_title($name, '-', TRUE);
		}

		$slug = $this->_make_unique_slug($slug);

		$thumbnail = '';
		if (!empty($_FILES['thumbnail']['name'])) {
			$config['upload_path'] = './public/uploads/category_thumbnails/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
			$config['encrypt_name'] = TRUE;

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, true);
			}

			$this->load->library('upload');
			$this->upload->initialize($config);

			if ($this->upload->do_upload('thumbnail')) {
				$upload_data = $this->upload->data();
				$thumbnail = $upload_data['file_name'];
			}
		}

		$data = [
			'category_name' => $name,
			'slug' => $slug,
			'h1_title' => $this->input->post('h1_title'),
			'description_text' => $this->input->post('description_text'),
			'thumbnail' => $thumbnail,
			'status' => $this->input->post('status') ?? 1
		];
		if ($this->db->insert('tbl_gallery_categories', $data)) {
			// Create folder
			$path = './public/uploads/category_images/' . $slug;
			if (!is_dir($path)) {
				mkdir($path, 0777, true);
			}
			echo json_encode(['status' => 'success', 'msg' => 'Category Added Successfully', 'title' => 'Success']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to add category', 'title' => 'Error']);
		}
	}

	public function UpdateDynamicGalleryCategory()
	{
		$id = $this->input->post('id');
		$name = $this->input->post('category_name');
		$slug = $this->input->post('slug');
		if (empty($slug)) {
			$slug = url_title($name, '-', TRUE);
		}

		$slug = $this->_make_unique_slug($slug, $id);

		$data = [
			'category_name' => $name,
			'slug' => $slug,
			'h1_title' => $this->input->post('h1_title'),
			'description_text' => $this->input->post('description_text'),
			'status' => $this->input->post('status')
		];

		if (!empty($_FILES['thumbnail']['name'])) {
			$config['upload_path'] = './public/uploads/category_thumbnails/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
			$config['encrypt_name'] = TRUE;

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, true);
			}

			$this->load->library('upload');
			$this->upload->initialize($config);

			if ($this->upload->do_upload('thumbnail')) {
				$upload_data = $this->upload->data();
				$data['thumbnail'] = $upload_data['file_name'];

				// Optional: unlink old thumbnail
				$old_cat = $this->db->get_where('tbl_gallery_categories', ['id' => $id])->row();
				if ($old_cat && $old_cat->thumbnail && file_exists('./public/uploads/category_thumbnails/' . $old_cat->thumbnail)) {
					unlink('./public/uploads/category_thumbnails/' . $old_cat->thumbnail);
				}
			}
		}
		if ($this->db->where('id', $id)->update('tbl_gallery_categories', $data)) {
			echo json_encode(['status' => 'success', 'msg' => 'Category Updated Successfully', 'title' => 'Success']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to update category', 'title' => 'Error']);
		}
	}

	private function _make_unique_slug($slug, $id = NULL)
	{
		$original_slug = $slug;
		$i = 1;
		while (true) {
			$this->db->where('slug', $slug);
			if ($id) {
				$this->db->where('id !=', $id);
			}
			$count = $this->db->count_all_results('tbl_gallery_categories');
			if ($count == 0) {
				break;
			}
			$slug = $original_slug . '-' . $i;
			$i++;
		}
		return $slug;
	}

	public function DeleteDynamicGalleryCategory()
	{
		$id = $this->input->post('id');
		// Delete items first
		$items = $this->db->get_where('tbl_gallery_items', ['category_id' => $id])->result();
		foreach ($items as $item) {
			if ($item->media_type == 'image' && file_exists('./public/' . $item->media_url)) {
				unlink('./public/' . $item->media_url);
			}
		}
		$this->db->where('category_id', $id)->delete('tbl_gallery_items');
		if ($this->db->where('id', $id)->delete('tbl_gallery_categories')) {
			echo json_encode(['status' => 'success', 'msg' => 'Category and items deleted', 'title' => 'Success']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to delete category', 'title' => 'Error']);
		}
	}

	public function ManageDynamicGalleryItems($cat_id)
	{
		$data['category'] = $this->db->get_where('tbl_gallery_categories', ['id' => $cat_id])->row();
		$data['items'] = $this->db->get_where('tbl_gallery_items', ['category_id' => $cat_id])->result();
		$this->load->view('Admin/ManageGalleryItems', $data);
	}

	public function AddDynamicGalleryItem()
	{
		$cat_id = $this->input->post('category_id');
		$category = $this->db->get_where('tbl_gallery_categories', ['id' => $cat_id])->row();
		$slug = $category ? $category->slug : 'general';
		$upload_path = './public/uploads/category_images/' . $slug . '/';
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0777, true);
		}

		$alt_text = $this->input->post('alt_text');
		$alt_slug = url_title($alt_text, '-', TRUE);
		if (empty($alt_slug)) {
			$alt_slug = 'photo';
		}
		$new_file_name = $slug . '-' . $alt_slug . '-digicoders';

		$config['upload_path'] = $upload_path;
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$config['file_name'] = $new_file_name;
		$config['overwrite'] = FALSE; // Append number if exists

		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		$media_url = $this->input->post('media_url');
		$media_type = $this->input->post('media_type');

		if ($media_type == 'image') {
			if (!$this->upload->do_upload('media_file')) {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', $this->upload->display_errors());
				redirect($_SERVER['HTTP_REFERER']);
			} else {
				$upload_data = $this->upload->data();
				$media_url = 'uploads/category_images/' . $slug . '/' . $upload_data['file_name'];
			}
		}

		$data = [
			'category_id' => $this->input->post('category_id'),
			'media_type' => $media_type,
			'media_url' => $media_url,
			'title' => $this->input->post('title'),
			'alt_text' => $this->input->post('alt_text')
		];

		if ($this->db->insert('tbl_gallery_items', $data)) {
			$this->session->set_flashdata('status', 'success');
			$this->session->set_flashdata('msg', 'Item Added Successfully');
		} else {
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', 'Failed to add item');
		}
		redirect($_SERVER['HTTP_REFERER']);
	}

	public function UpdateDynamicGalleryItem()
	{
		$id = $this->input->post('id');
		$item = $this->db->get_where('tbl_gallery_items', ['id' => $id])->row();

		$cat_id = $this->input->post('category_id');
		$category = $this->db->get_where('tbl_gallery_categories', ['id' => $cat_id])->row();
		$slug = $category ? $category->slug : 'general';
		$upload_path = './public/uploads/category_images/' . $slug . '/';
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0777, true);
		}

		$alt_text = $this->input->post('alt_text');
		$alt_slug = url_title($alt_text, '-', TRUE);
		if (empty($alt_slug)) {
			$alt_slug = 'photo';
		}
		$new_file_name = $slug . '-' . $alt_slug . '-digicoders';

		$config['upload_path'] = $upload_path;

		$media_url = $this->input->post('media_url');
		$media_type = $this->input->post('media_type');

		if ($media_type == 'image' && !empty($_FILES['media_file']['name'])) {
			$config['allowed_types'] = 'gif|jpg|png|jpeg';
			$config['file_name'] = $new_file_name;
			$config['overwrite'] = FALSE;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('media_file')) {
				$this->session->set_flashdata('status', 'error');
				$this->session->set_flashdata('msg', $this->upload->display_errors());
				redirect($_SERVER['HTTP_REFERER']);
			} else {
				$upload_data = $this->upload->data();
				$media_url = 'uploads/category_images/' . $slug . '/' . $upload_data['file_name'];
				if (file_exists('./public/' . $item->media_url)) {
					unlink('./public/' . $item->media_url);
				}
			}
		} elseif ($media_type == 'image') {
			$media_url = $item->media_url;
		}

		$data = [
			'media_type' => $media_type,
			'media_url' => $media_url,
			'title' => $this->input->post('title'),
			'alt_text' => $this->input->post('alt_text')
		];

		if ($this->db->where('id', $id)->update('tbl_gallery_items', $data)) {
			$this->session->set_flashdata('status', 'success');
			$this->session->set_flashdata('msg', 'Item Updated Successfully');
		} else {
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', 'Failed to update item');
		}
		redirect($_SERVER['HTTP_REFERER']);
	}

	public function DeleteDynamicGalleryItem()
	{
		$id = $this->input->post('id');
		$item = $this->db->get_where('tbl_gallery_items', ['id' => $id])->row();
		if ($item->media_type == 'image' && file_exists('./public/' . $item->media_url)) {
			unlink('./public/' . $item->media_url);
		}
		if ($this->db->where('id', $id)->delete('tbl_gallery_items')) {
			echo json_encode(['status' => 'success', 'msg' => 'Item deleted', 'title' => 'Success']);
		} else {
			echo json_encode(['status' => 'error', 'msg' => 'Failed to delete item', 'title' => 'Error']);
		}
	}

	private function _convertToWebP($source_path, $destination_path, $quality = 80)
	{
		if (!function_exists('imagewebp')) {
			return false;
		}
		$info = getimagesize($source_path);
		if ($info === false) {
			return false;
		}
		$mime = $info['mime'];
		switch ($mime) {
			case 'image/jpeg':
				$image = imagecreatefromjpeg($source_path);
				break;
			case 'image/png':
				$image = imagecreatefrompng($source_path);
				if (function_exists('imagepalettetotruecolor')) {
					imagepalettetotruecolor($image);
				}
				imagealphablending($image, true);
				imagesavealpha($image, true);
				break;
			case 'image/gif':
				$image = imagecreatefromgif($source_path);
				break;
			default:
				return false;
		}
		if (!$image) {
			return false;
		}
		$result = imagewebp($image, $destination_path, $quality);
		imagedestroy($image);
		return $result;
	}

	/**
	 * Session-backed CSRF helper for Admin Hiring endpoints.
	 *
	 * @param bool $regenerate
	 * @return string
	 */
	private function _hiring_admin_csrf($regenerate = FALSE)
	{
		$token = $this->session->userdata('admin_hiring_csrf');
		if ($regenerate || empty($token)) {
			$token = bin2hex(random_bytes(32));
			$this->session->set_userdata('admin_hiring_csrf', $token);
		}
		return $token;
	}

	/**
	 * Validate Admin Hiring CSRF token from POST or header.
	 *
	 * @return bool
	 */
	private function _verify_hiring_admin_csrf()
	{
		$session_token = (string) $this->session->userdata('admin_hiring_csrf');
		$posted_token = (string) $this->input->post('admin_hiring_csrf');
		if ($posted_token === '') {
			$posted_token = (string) $this->input->get_request_header('X-CSRF-Token', TRUE);
		}
		return ($session_token !== '' && $posted_token !== '' && hash_equals($session_token, $posted_token));
	}

	/**
	 * Admin -> Hiring Management (Settings Page)
	 */
	public function HiringManagement()
	{
		$this->load->model('Hiring_model');
		$data['settings'] = $this->Hiring_model->get_settings(TRUE);
		$data['stats'] = $this->Hiring_model->get_statistics();
		$data['csrf_token'] = $this->_hiring_admin_csrf(FALSE);
		$this->load->view('Admin/HiringManagement', $data);
	}

	/**
	 * Admin -> Save Hiring Settings (POST)
	 */
	public function SaveHiringSettings()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_404();
			return;
		}

		$this->load->model('Hiring_model');

		if (!$this->_verify_hiring_admin_csrf()) {
			$new_token = $this->_hiring_admin_csrf(TRUE);
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'msg' => 'Security token expired. Please refresh and try again.', 'csrf_token' => $new_token));
				return;
			}
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', 'Security token expired. Please try again.');
			redirect(base_url('Admin/HiringManagement'));
			return;
		}

		$hiring_status = ((string) $this->input->post('hiring_status') === '1') ? 1 : 0;
		$announcement_visible = ((string) $this->input->post('announcement_visible') === '1') ? 1 : 0;
		$active_message = trim((string) $this->input->post('active_message', FALSE));
		$closed_message = trim((string) $this->input->post('closed_message', FALSE));
		$apply_button_text = trim((string) $this->input->post('apply_button_text', FALSE));
		$linkedin_url = trim((string) $this->input->post('linkedin_url', FALSE));

		$errors = array();
		if ($active_message === '' || mb_strlen($active_message) > 500) {
			$errors[] = 'Hiring Active Message is required (max 500 characters).';
		}
		if ($closed_message === '' || mb_strlen($closed_message) > 500) {
			$errors[] = 'Hiring Closed Message is required (max 500 characters).';
		}
		if ($apply_button_text === '' || mb_strlen($apply_button_text) > 100) {
			$errors[] = 'Apply Now Button Text is required (max 100 characters).';
		}
		$parsed_url = parse_url($linkedin_url);
		$scheme = isset($parsed_url['scheme']) ? strtolower($parsed_url['scheme']) : '';
		if ($linkedin_url === '' || mb_strlen($linkedin_url) > 500 || !filter_var($linkedin_url, FILTER_VALIDATE_URL) || !in_array($scheme, array('http', 'https'), TRUE)) {
			$errors[] = 'Please enter a valid LinkedIn URL starting with https:// or http://.';
		}

		if (!empty($errors)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'msg' => implode(' ', $errors), 'csrf_token' => $this->_hiring_admin_csrf(FALSE)));
				return;
			}
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', implode(' ', $errors));
			redirect(base_url('Admin/HiringManagement'));
			return;
		}

		$admin_id = $this->session->userdata('AdminID');
		$saved = $this->Hiring_model->save_settings(array(
			'hiring_status' => $hiring_status,
			'announcement_visible' => $announcement_visible,
			'active_message' => $active_message,
			'closed_message' => $closed_message,
			'apply_button_text' => $apply_button_text,
			'linkedin_url' => $linkedin_url,
		), $admin_id);

		$new_token = $this->_hiring_admin_csrf(TRUE);

		if ($saved) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array(
					'status' => 'success',
					'msg' => 'Hiring settings updated and live website cache refreshed.',
					'hiring_status' => $hiring_status,
					'csrf_token' => $new_token,
				));
				return;
			}
			$this->session->set_flashdata('status', 'success');
			$this->session->set_flashdata('msg', 'Hiring settings updated successfully.');
		} else {
			if ($this->input->is_ajax_request()) {
				echo json_encode(array('status' => 'error', 'msg' => 'Failed to save hiring settings.', 'csrf_token' => $new_token));
				return;
			}
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', 'Failed to save hiring settings.');
		}

		redirect(base_url('Admin/HiringManagement'));
	}

	/**
	 * Admin -> Hiring Applications Listing (Search, Filters, Pagination)
	 */
	public function HiringApplications()
	{
		$this->load->model('Hiring_model');

		$filters = array(
			'search' => trim((string) $this->input->get('search', TRUE)),
			'position' => trim((string) $this->input->get('position', TRUE)),
			'status' => trim((string) $this->input->get('status', TRUE)),
			'applied_date' => trim((string) $this->input->get('applied_date', TRUE)),
		);

		if ($filters['applied_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters['applied_date'])) {
			$filters['applied_date'] = '';
		}

		$per_page = 15;
		$page = max(1, (int) $this->input->get('page'));
		$total_rows = $this->Hiring_model->count_applications($filters);
		$total_pages = max(1, (int) ceil($total_rows / $per_page));
		if ($page > $total_pages) {
			$page = $total_pages;
		}
		$offset = ($page - 1) * $per_page;

		$data = array(
			'applications' => $this->Hiring_model->get_applications($filters, $per_page, $offset),
			'filters' => $filters,
			'positions' => $this->Hiring_model->get_allowed_positions(),
			'statuses' => $this->Hiring_model->get_allowed_statuses(),
			'stats' => $this->Hiring_model->get_statistics(),
			'total_rows' => $total_rows,
			'per_page' => $per_page,
			'current_page' => $page,
			'total_pages' => $total_pages,
			'csrf_token' => $this->_hiring_admin_csrf(FALSE),
		);

		$this->load->view('Admin/HiringApplications', $data);
	}

	/**
	 * Admin -> Application Detail View
	 */
	public function HiringApplicationView($id = 0)
	{
		$this->load->model('Hiring_model');
		$app = $this->Hiring_model->get_application((int) $id);
		if (!$app) {
			$this->session->set_flashdata('status', 'error');
			$this->session->set_flashdata('msg', 'Application not found.');
			redirect(base_url('Admin/HiringApplications'));
			return;
		}

		$data = array(
			'app' => $app,
			'statuses' => $this->Hiring_model->get_allowed_statuses(),
			'csrf_token' => $this->_hiring_admin_csrf(FALSE),
		);
		$this->load->view('Admin/HiringApplicationDetail', $data);
	}

	/**
	 * Admin -> Update Application Status (POST)
	 */
	public function UpdateHiringStatus()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_404();
			return;
		}
		$this->load->model('Hiring_model');

		if (!$this->_verify_hiring_admin_csrf()) {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid security token. Please refresh the page.'));
			return;
		}

		$id = (int) $this->input->post('id');
		$status = trim((string) $this->input->post('status', TRUE));

		if ($id <= 0 || !$this->Hiring_model->get_application($id)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Application not found.'));
			return;
		}

		if ($this->Hiring_model->update_status($id, $status)) {
			echo json_encode(array(
				'status' => 'success',
				'msg' => 'Application status updated to ' . $status . '.',
				'new_status' => $status,
			));
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid status or update failed.'));
		}
	}

	/**
	 * Admin -> Delete Application (POST)
	 */
	public function DeleteHiringApplication()
	{
		if (strtoupper($this->input->method()) !== 'POST') {
			show_404();
			return;
		}
		$this->load->model('Hiring_model');

		if (!$this->_verify_hiring_admin_csrf()) {
			echo json_encode(array('status' => 'error', 'msg' => 'Invalid security token. Please refresh the page.'));
			return;
		}

		$id = (int) $this->input->post('id');
		if ($id <= 0 || !$this->Hiring_model->get_application($id)) {
			echo json_encode(array('status' => 'error', 'msg' => 'Application not found.'));
			return;
		}

		if ($this->Hiring_model->delete_application($id)) {
			echo json_encode(array('status' => 'success', 'msg' => 'Application deleted successfully.'));
		} else {
			echo json_encode(array('status' => 'error', 'msg' => 'Failed to delete application.'));
		}
	}

	/**
	 * Admin -> Authorized Resume View / Download
	 */
	public function DownloadHiringResume($id = 0)
	{
		$this->load->model('Hiring_model');
		$app = $this->Hiring_model->get_application((int) $id);
		if (!$app) {
			show_404();
			return;
		}

		$file_path = $this->Hiring_model->resolve_safe_resume_path($app->resume_path);
		if ($file_path === FALSE || !is_file($file_path)) {
			show_error('Resume file not found on server.', 404);
			return;
		}

		$inline = ($this->input->get('mode') === 'inline');
		$safe_name_part = preg_replace('/[^a-zA-Z0-9_-]+/', '_', (string) $app->full_name);
		$safe_name_part = trim($safe_name_part, '_');
		if ($safe_name_part === '') {
			$safe_name_part = 'Candidate';
		}
		$download_name = 'Resume_' . $app->application_code . '_' . $safe_name_part . '.pdf';

		if (ob_get_level() > 0) {
			@ob_end_clean();
		}

		header('Content-Type: application/pdf');
		header('X-Content-Type-Options: nosniff');
		header('Cache-Control: private, no-store, max-age=0, must-revalidate');
		header('Pragma: public');
		header('Content-Length: ' . filesize($file_path));
		header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $download_name . '"');

		readfile($file_path);
		exit;
	}

	/**
	 * Manage Success Story Videos (CRUD + YouTube URL Extraction & Validation)
	 */
	public function ManageSuccessStories()
	{
		$this->load->model('SuccessStory_model');
		$action = $this->uri->segment(3);

		if ($action == 'Add') {
			$youtube_url = trim((string) $this->input->post('youtube_url', TRUE));
			$yt = $this->SuccessStory_model->extract_youtube_info($youtube_url);
			if (!$yt['valid']) {
				echo json_encode(array('status' => 'error', 'msg' => $yt['error'], 'title' => 'Invalid YouTube URL'));
				return;
			}

			$title = trim((string) $this->input->post('title', TRUE));
			$description = trim((string) $this->input->post('description', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = ($this->input->post('sort_order') !== '' && $this->input->post('sort_order') !== null)
				? (int) $this->input->post('sort_order')
				: $this->SuccessStory_model->get_next_sort_order();

			$data_arr = array(
				'title'            => $title,
				'description'      => ($description !== '') ? $description : null,
				'youtube_url'      => $yt['clean_url'],
				'youtube_video_id' => $yt['video_id'],
				'embed_url'        => $yt['embed_url'],
				'status'           => $status,
				'sort_order'       => $sort_order,
			);

			if ($this->db->insert('success_stories', $data_arr)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Success Story Video Added Successfully', 'title' => 'Added!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Database error while saving video.', 'title' => 'Error'));
			}
			return;
		}

		if ($action == 'Update') {
			$id = (int) $this->input->post('id');
			$existing = $this->db->get_where('success_stories', array('id' => $id))->row();
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Success Story record not found.', 'title' => 'Error'));
				return;
			}

			$youtube_url = trim((string) $this->input->post('youtube_url', TRUE));
			$yt = $this->SuccessStory_model->extract_youtube_info($youtube_url);
			if (!$yt['valid']) {
				echo json_encode(array('status' => 'error', 'msg' => $yt['error'], 'title' => 'Invalid YouTube URL'));
				return;
			}

			$title = trim((string) $this->input->post('title', TRUE));
			$description = trim((string) $this->input->post('description', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = (int) $this->input->post('sort_order');

			$data_arr = array(
				'title'            => $title,
				'description'      => ($description !== '') ? $description : null,
				'youtube_url'      => $yt['clean_url'],
				'youtube_video_id' => $yt['video_id'],
				'embed_url'        => $yt['embed_url'],
				'status'           => $status,
				'sort_order'       => $sort_order,
			);

			if ($this->db->where('id', $id)->update('success_stories', $data_arr)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Success Story Updated Successfully', 'title' => 'Updated!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Database error while updating video.', 'title' => 'Error'));
			}
			return;
		}

		if ($action == 'UpdateOrder') {
			$id = (int) $this->input->post('id');
			$sort_order = (int) $this->input->post('sort_order');
			if ($id <= 0) {
				echo json_encode(array('status' => 'error', 'msg' => 'Invalid record ID.'));
				return;
			}
			if ($this->db->where('id', $id)->update('success_stories', array('sort_order' => $sort_order))) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Sort order updated.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not update sort order.'));
			}
			return;
		}

		$data['userdata'] = $this->SuccessStory_model->get_stories(false);
		$data['next_sort'] = $this->SuccessStory_model->get_next_sort_order();
		$this->load->view('Admin/ManageSuccessStories', $data);
	}

	/**
	 * Manage Review YouTube Videos (CRUD, Duplicate Prevention, Live Iframe Preview)
	 */
	public function ManageReviewVideos()
	{
		$this->load->model('ReviewVideo_model');
		$action = $this->uri->segment(3);

		if ($action == 'Add') {
			$youtube_url = trim((string) $this->input->post('youtube_url', TRUE));
			$yt = $this->ReviewVideo_model->extract_youtube_info($youtube_url);
			if (!$yt['valid']) {
				echo json_encode(array('status' => 'error', 'msg' => $yt['error'], 'title' => 'Invalid YouTube URL'));
				return;
			}

			if ($this->ReviewVideo_model->exists_by_video_id($yt['video_id'])) {
				echo json_encode(array('status' => 'error', 'msg' => 'This YouTube video (ID: ' . $yt['video_id'] . ') already exists in Review Videos.', 'title' => 'Duplicate Video'));
				return;
			}

			$title = trim((string) $this->input->post('title', TRUE));
			$description = trim((string) $this->input->post('description', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = ($this->input->post('sort_order') !== '' && $this->input->post('sort_order') !== null)
				? (int) $this->input->post('sort_order')
				: $this->ReviewVideo_model->get_next_sort_order();

			$data_arr = array(
				'title'            => ($title !== '') ? $title : null,
				'description'      => ($description !== '') ? $description : null,
				'youtube_url'      => $yt['clean_url'],
				'youtube_video_id' => $yt['video_id'],
				'embed_url'        => $yt['embed_url'],
				'status'           => $status,
				'sort_order'       => $sort_order,
			);

			if ($this->db->insert('review_videos', $data_arr)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Review Video Added Successfully', 'title' => 'Added!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Database error while saving video.', 'title' => 'Error'));
			}
			return;
		}

		if ($action == 'Update') {
			$id = (int) $this->input->post('id');
			$existing = $this->db->get_where('review_videos', array('id' => $id))->row();
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Review video record not found.', 'title' => 'Error'));
				return;
			}

			$youtube_url = trim((string) $this->input->post('youtube_url', TRUE));
			$yt = $this->ReviewVideo_model->extract_youtube_info($youtube_url);
			if (!$yt['valid']) {
				echo json_encode(array('status' => 'error', 'msg' => $yt['error'], 'title' => 'Invalid YouTube URL'));
				return;
			}

			if ($this->ReviewVideo_model->exists_by_video_id($yt['video_id'], $id)) {
				echo json_encode(array('status' => 'error', 'msg' => 'Another Review Video already uses this YouTube ID (' . $yt['video_id'] . '). Duplicate videos are not allowed.', 'title' => 'Duplicate Video'));
				return;
			}

			$title = trim((string) $this->input->post('title', TRUE));
			$description = trim((string) $this->input->post('description', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = (int) $this->input->post('sort_order');

			$data_arr = array(
				'title'            => ($title !== '') ? $title : null,
				'description'      => ($description !== '') ? $description : null,
				'youtube_url'      => $yt['clean_url'],
				'youtube_video_id' => $yt['video_id'],
				'embed_url'        => $yt['embed_url'],
				'status'           => $status,
				'sort_order'       => $sort_order,
			);

			if ($this->db->where('id', $id)->update('review_videos', $data_arr)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Review Video Updated Successfully', 'title' => 'Updated!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Database error while updating video.', 'title' => 'Error'));
			}
			return;
		}

		if ($action == 'UpdateOrder') {
			$id = (int) $this->input->post('id');
			$sort_order = (int) $this->input->post('sort_order');
			if ($id <= 0) {
				echo json_encode(array('status' => 'error', 'msg' => 'Invalid record ID.'));
				return;
			}
			if ($this->db->where('id', $id)->update('review_videos', array('sort_order' => $sort_order))) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Sort order updated.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not update sort order.'));
			}
			return;
		}

		$data['userdata'] = $this->ReviewVideo_model->get_videos(false);
		$data['next_sort'] = $this->ReviewVideo_model->get_next_sort_order();
		$this->load->view('Admin/ManageReviewVideos', $data);
	}

	/**
	 * Manage Branch Activity Gallery (Lucknow, Kanpur, Gorakhpur)
	 */
	public function ManageBranchActivities()
	{
		$this->load->model('BranchActivity_model');
		$action = $this->uri->segment(3);
		$allowed_branches = array_keys($this->BranchActivity_model->get_branches());

		if ($action == 'Add') {
			$branch = strtolower(trim((string) $this->input->post('branch', TRUE)));
			$category_id = (int) $this->input->post('category_id');
			$activity_name = trim((string) $this->input->post('activity_name', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = ($this->input->post('sort_order') !== '' && $this->input->post('sort_order') !== null)
				? (int) $this->input->post('sort_order')
				: $this->BranchActivity_model->get_next_sort_order($branch);

			if (!in_array($branch, $allowed_branches, true)) {
				echo json_encode(array('status' => 'error', 'msg' => 'Please select a valid branch.', 'title' => 'Invalid Branch'));
				return;
			}
			if ($category_id > 0) {
				$cat_row = $this->BranchActivity_model->get_category_by_id($category_id);
				if (!$cat_row || strtolower((string) $cat_row->branch) !== $branch) {
					$category_id = 0;
				}
			}
			if ($activity_name === '') {
				echo json_encode(array('status' => 'error', 'msg' => 'Activity Name is required.', 'title' => 'Validation Error'));
				return;
			}
			if (empty($_FILES['image']['name'])) {
				echo json_encode(array('status' => 'error', 'msg' => 'Please select an activity image.', 'title' => 'Image Required'));
				return;
			}

			$upload_dir = FCPATH . 'public/uploads/branch_activities/';
			if (!is_dir($upload_dir)) {
				@mkdir($upload_dir, 0755, true);
			}

			$config = array(
				'upload_path'   => $upload_dir,
				'allowed_types' => 'jpg|jpeg|png|webp',
				'max_size'      => 5120,
				'file_name'     => 'activity_' . $branch . '_' . time() . '_' . rand(100, 999),
			);
			$this->load->library('upload');
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('image')) {
				echo json_encode(array('status' => 'error', 'msg' => strip_tags($this->upload->display_errors()), 'title' => 'Upload Failed'));
				return;
			}

			$upload_data = $this->upload->data();
			$image_path = 'public/uploads/branch_activities/' . $upload_data['file_name'];

			$insert_data = array(
				'branch'        => $branch,
				'category_id'   => $category_id > 0 ? $category_id : null,
				'activity_name' => $activity_name,
				'image_path'    => $image_path,
				'sort_order'    => $sort_order,
				'status'        => $status,
			);

			if ($this->db->insert('branch_activity_gallery', $insert_data)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Activity photo added successfully.', 'title' => 'Added!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Database error while saving activity.', 'title' => 'Error'));
			}
			return;
		}

		if ($action == 'Update') {
			$id = (int) $this->input->post('id');
			$existing = $this->BranchActivity_model->get_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Activity record not found.', 'title' => 'Error'));
				return;
			}

			$branch = strtolower(trim((string) $this->input->post('branch', TRUE)));
			$category_id = (int) $this->input->post('category_id');
			$activity_name = trim((string) $this->input->post('activity_name', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = (int) $this->input->post('sort_order');

			if (!in_array($branch, $allowed_branches, true) || $activity_name === '') {
				echo json_encode(array('status' => 'error', 'msg' => 'Branch and Activity Name are required.', 'title' => 'Validation Error'));
				return;
			}
			if ($category_id > 0) {
				$cat_row = $this->BranchActivity_model->get_category_by_id($category_id);
				if (!$cat_row || strtolower((string) $cat_row->branch) !== $branch) {
					$category_id = 0;
				}
			}

			$image_path = $existing->image_path;
			if (!empty($_FILES['image']['name'])) {
				$upload_dir = FCPATH . 'public/uploads/branch_activities/';
				if (!is_dir($upload_dir)) {
					@mkdir($upload_dir, 0755, true);
				}

				$config = array(
					'upload_path'   => $upload_dir,
					'allowed_types' => 'jpg|jpeg|png|webp',
					'max_size'      => 5120,
					'file_name'     => 'activity_' . $branch . '_' . time() . '_' . rand(100, 999),
				);
				$this->load->library('upload');
				$this->upload->initialize($config);

				if (!$this->upload->do_upload('image')) {
					echo json_encode(array('status' => 'error', 'msg' => strip_tags($this->upload->display_errors()), 'title' => 'Upload Failed'));
					return;
				}
				$upload_data = $this->upload->data();
				$image_path = 'public/uploads/branch_activities/' . $upload_data['file_name'];

				if (strpos((string) $existing->image_path, 'public/uploads/branch_activities/') === 0 && is_file(FCPATH . $existing->image_path)) {
					@unlink(FCPATH . $existing->image_path);
				}
			}

			$update_data = array(
				'branch'        => $branch,
				'category_id'   => $category_id > 0 ? $category_id : null,
				'activity_name' => $activity_name,
				'image_path'    => $image_path,
				'sort_order'    => $sort_order,
				'status'        => $status,
			);

			if ($this->db->where('id', $id)->update('branch_activity_gallery', $update_data)) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Activity updated successfully.', 'title' => 'Updated!'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not update activity.', 'title' => 'Error'));
			}
			return;
		}

		if ($action == 'ToggleStatus') {
			$id = (int) $this->input->post('id');
			$existing = $this->BranchActivity_model->get_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Record not found.'));
				return;
			}
			$new_status = ((int) $existing->status === 1) ? 0 : 1;
			if ($this->db->where('id', $id)->update('branch_activity_gallery', array('status' => $new_status))) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'new_status' => $new_status));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Failed to update status.'));
			}
			return;
		}

		if ($action == 'Delete') {
			$id = (int) $this->input->post('id');
			$existing = $this->BranchActivity_model->get_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Record not found.'));
				return;
			}
			if ($this->db->where('id', $id)->delete('branch_activity_gallery')) {
				if (strpos((string) $existing->image_path, 'public/uploads/branch_activities/') === 0 && is_file(FCPATH . $existing->image_path)) {
					@unlink(FCPATH . $existing->image_path);
				}
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Activity deleted successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not delete activity.'));
			}
			return;
		}

		if ($action == 'CategoryAdd') {
			$branch = strtolower(trim((string) $this->input->post('branch', TRUE)));
			$category_name = trim((string) $this->input->post('category_name', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = ($this->input->post('sort_order') !== '' && $this->input->post('sort_order') !== null)
				? (int) $this->input->post('sort_order')
				: $this->BranchActivity_model->get_next_category_sort_order($branch);

			if (!in_array($branch, $allowed_branches, true) || $category_name === '') {
				echo json_encode(array('status' => 'error', 'msg' => 'Valid Branch and Category Name are required.'));
				return;
			}
			$slug = url_title($category_name, '-', TRUE) ?: ('cat-' . time());

			if ($this->db->insert('branch_activity_categories', array(
				'branch'        => $branch,
				'category_name' => $category_name,
				'slug'          => $slug,
				'sort_order'    => $sort_order,
				'status'        => $status,
			))) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Category added successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not add category.'));
			}
			return;
		}

		if ($action == 'CategoryUpdate') {
			$id = (int) $this->input->post('id');
			$existing = $this->BranchActivity_model->get_category_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Category not found.'));
				return;
			}
			$branch = strtolower(trim((string) $this->input->post('branch', TRUE)));
			$category_name = trim((string) $this->input->post('category_name', TRUE));
			$status = ($this->input->post('status') === '0') ? 0 : 1;
			$sort_order = (int) $this->input->post('sort_order');

			if (!in_array($branch, $allowed_branches, true) || $category_name === '') {
				echo json_encode(array('status' => 'error', 'msg' => 'Valid Branch and Category Name are required.'));
				return;
			}
			$slug = url_title($category_name, '-', TRUE) ?: ('cat-' . $id);

			if ($this->db->where('id', $id)->update('branch_activity_categories', array(
				'branch'        => $branch,
				'category_name' => $category_name,
				'slug'          => $slug,
				'sort_order'    => $sort_order,
				'status'        => $status,
			))) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Category updated successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not update category.'));
			}
			return;
		}

		if ($action == 'CategoryToggleStatus') {
			$id = (int) $this->input->post('id');
			$existing = $this->BranchActivity_model->get_category_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Category not found.'));
				return;
			}
			$new_status = ((int) $existing->status === 1) ? 0 : 1;
			$this->db->where('id', $id)->update('branch_activity_categories', array('status' => $new_status));
			$this->_invalidate_placement_cache();
			echo json_encode(array('status' => 'success', 'new_status' => $new_status));
			return;
		}

		if ($action == 'CategoryDelete') {
			$id = (int) $this->input->post('id');
			$existing = $this->BranchActivity_model->get_category_by_id($id);
			if (!$existing) {
				echo json_encode(array('status' => 'error', 'msg' => 'Category not found.'));
				return;
			}
			$this->db->where('category_id', $id)->update('branch_activity_gallery', array('category_id' => null));
			if ($this->db->where('id', $id)->delete('branch_activity_categories')) {
				$this->_invalidate_placement_cache();
				echo json_encode(array('status' => 'success', 'msg' => 'Category deleted successfully.'));
			} else {
				echo json_encode(array('status' => 'error', 'msg' => 'Could not delete category.'));
			}
			return;
		}

		$filter_branch = strtolower(trim((string) $this->input->get('branch')));
		if (!in_array($filter_branch, $allowed_branches, true)) {
			$filter_branch = '';
		}
		$data['branches'] = $this->BranchActivity_model->get_branches();
		$data['filter_branch'] = $filter_branch;
		$data['categories'] = $this->BranchActivity_model->get_categories($filter_branch, false);
		$data['all_categories'] = $this->BranchActivity_model->get_categories('', false);
		$data['activities'] = $this->BranchActivity_model->get_activities($filter_branch, false, 0, true);
		$this->load->view('Admin/ManageBranchActivities', $data);
	}

	/**
	 * Clear global footer cache and pre-CodeIgniter HTML page cache when recruiters or placements change.
	 */
	private function _invalidate_placement_cache()
	{
		$this->load->driver('cache', array('adapter' => 'file'));
		$this->cache->delete('home_global_footer_vars');

		$html_cache_dir = APPPATH . 'cache/html_pages/';
		if (is_dir($html_cache_dir)) {
			$files = @glob($html_cache_dir . '*.html');
			if (is_array($files)) {
				foreach ($files as $file) {
					@unlink($file);
				}
			}
		}
	}
}
