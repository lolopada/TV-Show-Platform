<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
        $this->load->model('model_tvshow');
        $this->load->model('model_review');
        $this->load->helper('session');
	}

    public function add_review($tvshow_id, $season_id=NULL) {
        if(!isSession()){
            redirect('user/auth');
            return;
        }

        $data['tvshow_id']=$tvshow_id;
        $data['seasons']=$this->model_tvshow->getSeasons($tvshow_id);
        $data['selected_season']=$season_id;
        $data['tvhshow_name']=$this->model_tvshow->getTvshowName($tvshow_id);

        $this->load->view('layout/con_withoutsearch_header');
        $this->load->view('add_review', $data);
        $this->load->view('layout/footer');
    }

    public function submit_review($tvshow_id) {
        
        if (!isSession()) {
            redirect('user/auth');
            return;
        }
        $user_id = $_SESSION['id'];
        $season_num=$this->input->post('season_num', TRUE);
        $note=$this->input->post('note', TRUE);
        $texte=$this->input->post('texte', TRUE);
        
        $this->load->library('form_validation');
        $this->form_validation->set_rules('note', 'Note', 'required|integer|greater_than[0]|less_than[6]');
        $this->form_validation->set_rules('texte', 'Critique', 'trim');
        
        if ($this->form_validation->run()==FALSE) {
            redirect('tvshow/index');
        } else {
            $critique = [
                'userId' => $user_id,
                'tvshowId' => $tvshow_id,
                'seasonNum' => ($season_num == "0") ? NULL : $season_num,
                'note' => $note,
                'texte' => ($texte === '') ? NULL : $texte];
            
            $resultat = $this->model_review->getOneReview($critique['tvshowId'], $critique['seasonNum'], $critique['userId']);

            if($resultat->num_rows()>0){
                $this->model_review->deleteReview($critique['tvshowId'], $critique['seasonNum'], $critique['userId']);
            }
            $this->model_review->ajouterReview($critique);
            
            redirect('tvshow/detail/'.$tvshow_id);
        }
    }
}
