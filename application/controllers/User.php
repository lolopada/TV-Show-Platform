<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		//$this->load->helper('html');
		//$this->load->helper('url');  //html et url chargé automatiquement dans config/autoload.php
		$this->load->helper('form');
        $this->load->helper('note_helper');
		$this->load->helper('session');

        $this->load->model('model_user');

		$this->filter = $this->input->get('filter') ?? 'all';
	}

	public function create()
	{
		$this->load->library('session');
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<div class="erreur-message">', '</div>');
		
		$this->form_validation->set_rules('name', 'Nom', 'required');
		$this->form_validation->set_rules('firstname', 'Prénom', 'required');
		$this->form_validation->set_rules('email', 'Adresse mail', 'valid_email');
		$this->form_validation->set_rules('password', 'current password', 'min_length[5]|required');
		$this->form_validation->set_rules('cpassword', 'confirm password', 'required|matches[password]');


		if ($this->form_validation->run() === FALSE){
			$this->load->view('layout/user_header');
			$this->load->view('create_user_form');
			$this->load->view('layout/footer');
		}else{
			$infoUser = array(
				'name' => $this->input->post('name'),
				'firstname' => $this->input->post('firstname'),
				'email' => $this->input->post('email'),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
			);
			$resEmail = $this->model_user->searchEmail($infoUser['email']);

			if($resEmail===TRUE){
				$this->load->view('layout/user_header');
				$this->session->set_flashdata('error', "L'adresse email a déjà un compte associé");
				$this->load->view('auth_user_form');
				$this->load->view('layout/footer');
			}
			else{
				$this->model_user->addUser($infoUser);
				$this->load->library('session');
				$_SESSION['name'] = $infoUser['name'];
				$_SESSION['firstname'] = $infoUser['firstname'];
				$_SESSION['email'] = $infoUser['email'];
				$_SESSION['id'] = $this->model_user->searchId($infoUser['email']);;
				redirect('tvshow');
			}

		}
	}

	public function auth()
	{	
		$this->load->library('session');
		$this->load->library('form_validation');
		
		$this->form_validation->set_error_delimiters('<div class="erreur-message">', '</div>');
		$this->form_validation->set_rules('email', 'Adresse mail', 'valid_email');
		$this->form_validation->set_rules('password', 'current password', 'min_length[5]|required');


		if ($this->form_validation->run() === FALSE){
			$this->load->view('layout/user_header');
			$this->load->view('auth_user_form');
			$this->load->view('layout/footer');
		}else{
			$this->load->view('layout/user_header');

			$email = $this->input->post('email');
			$password = $this->input->post('password');

			$resEmail = $this->model_user->searchEmail($email);
			if($resEmail===FALSE){
				$this->session->set_flashdata('error', "L'adresse email n'a pas de compte associé");
				$this->load->view('auth_user_form');
			}
			else{
				$resMdp = $this->model_user->searchMdp($email, $password);
				if($resMdp===TRUE){
					$this->load->library('session');
					$_SESSION['id'] = $this->model_user->searchId($email);
					$data = $this->model_user->getUserInfo($_SESSION['id']);
					$_SESSION['name'] = $data->name;
					$_SESSION['firstname'] = $data->firstname;
					$_SESSION['email'] = $data->email;
					redirect('tvshow');
				}
				else{
					$this->session->set_flashdata('error', "Le mot de passe est incorrect");
					$this->load->view('auth_user_form');
				}
			}
			$this->load->view('layout/footer');
		}
	}

	public function index() {
		
		if(!isSession()){
			redirect('tvshow');
		}
        $user_id = $_SESSION['id']; 
        
        
        $data['user'] = $_SESSION;
        
        
        $data['reviews'] = $this->model_user->getUserReviews($user_id);
        $data['total_reviews'] = $this->model_user->countUserReviews($user_id);
        $data['average_rating'] = $this->model_user->getUserAverageRating($user_id);
        
        $this->load->view('layout/user_header');
        $this->load->view('user_profile', $data);
        $this->load->view('layout/footer');
    }

    public function logout() {
        $this->load->library('session');
        $this->session->sess_destroy();
        redirect('tvshow/index');
    }
}
