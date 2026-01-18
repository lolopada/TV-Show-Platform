<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Model_profile extends CI_Model {
    public function __construct() {
        $this->load->database();
    }
    
    public function getUserInfo($user_id) {
        $query = $this->db->query('
        SELECT id, firstname, name, email FROM user WHERE id = ?', [$user_id]);
        return $query->row();
    }
    
    public function getUserReviews($user_id) {
        $query = $this->db->query(
            'SELECT c.*, t.name as tvshow_name, s.name as season_name, s.seasonNumber 
             FROM critique c 
             JOIN tvshow t ON c.tvshowId = t.id 
             LEFT JOIN season s ON c.seasonId = s.id 
             WHERE c.userId = ? 
             ORDER BY c.dateCreation DESC', 
            [$user_id]);
        
        return $query->result();
    }
    
    public function countUserReviews($user_id) {
        $result = $this->db->query('SELECT COUNT(*) as total FROM critique WHERE userId = ?', [$user_id])->row();
        return $result->total;
    }
    
    public function getUserAverageRating($user_id) {
        $result = $this->db->query('SELECT AVG(note) as average FROM critique WHERE userId = ?', [$user_id])->row();
        return $result->average ? round($result->average, 1) : 0;
    }
}