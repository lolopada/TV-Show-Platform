<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tvshow extends CI_Controller {

    public function __construct(){
        parent::__construct();

        $this->load->model('model_tvshow');
        $this->load->model('model_review');
        $this->load->model('model_user');

        $this->load->helper('note');
        $this->load->helper('session');
    }
    
    public function index(){
        $query = $this->input->get('q') ?? '';
        $type = $this->input->get('type') ?? '';
        $min_note = $this->input->get('min_note') ?? '';
        $page = $this->input->get('page');
        if (!$page || $page < 1) {
            $page = 1; 
        }
        
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $results = $this->model_tvshow->search_tvshows($query, $type, $limit, $offset, $min_note);
        $total_results = $this->model_tvshow->count_search_tvshows($query, $type, $min_note);
        $genres = $this->model_tvshow->get_all_genres();
        $total_pages = ceil($total_results / $limit);

        $data = [
            'tvshow' => $results,
            'genres' => $genres,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'query' => $query,
            'type' => $type,
            'min_note' => $min_note,
            'message' => empty($results) ? "Aucune série trouvée." : ''
        ];

        if (isSession()) {
            $this->load->view('layout/con_header', $data);
        } else {
            $this->load->view('layout/header', $data);
        }
        
        $this->load->view('tvshow_list', $data);
        $this->load->view('layout/footer');
    }
    
    public function detail($id=NULL){
        if ($id===NULL) {
            redirect('tvshow');
        }
        
        $tvshow=$this->model_tvshow->getOnetvshow($id);
        $reviews=$this->model_review->getReviewsTvshow($id);
        
        if(isSession()){
            $this->load->view('layout/con_withoutsearch_header');
        }
        else{
            $this->load->view('layout/withoutsearch_header');
        }
        $this->load->view('tvshow_detail',['tvshow'=> $tvshow,'reviews'=> $reviews]);
        $this->load->view('layout/footer');
    }
    
    public function season($id=NULL){
        if ($id===NULL) {
            redirect('tvshow');
        }
        $season=$this->model_tvshow->getSeasonDetail($id);
        $reviews=$this->model_review->getReviewsSeason($season->tvShowId, $season->seasonNumber);
        
        
        if(isSession()){
            $this->load->view('layout/con_withoutsearch_header');
        }
        else{
            $this->load->view('layout/withoutsearch_header');
        }
        $this->load->view('season_detail',['season'=>$season,'reviews'=>$reviews]);
        $this->load->view('layout/footer');
    }

}