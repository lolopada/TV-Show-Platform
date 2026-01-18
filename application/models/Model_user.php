<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Model_user extends CI_Model {
	public function __construct()
	{
		$this->load->database();
	}

	public function searchEmail($email)
	{
		$resultat = $this->db->query('SELECT email FROM user WHERE email=?', [$email]);
		if($resultat->num_rows()!==1){
			$resultat=FALSE;
		}
		else{
			$resultat=TRUE;
		}
		return $resultat;
	}

	public function searchId($email)
	{
		$resultat = $this->db->query('SELECT id FROM user WHERE email=?', [$email]);
		
		return $resultat->row()->id;
	}

	public function searchMdp($email, $mdp)
	{
		$resultat = $this->db->query('SELECT password FROM user WHERE email=?', [$email]);
		if(password_verify($mdp,$resultat->row()->password)){
			$resultat=TRUE;
		}
		else{
			$resultat=FALSE;
		}
		return $resultat;
	}

	public function addUser($infoUser){
		$this->db->insert('user', $infoUser);
		return $this
			->db
			->insert_id();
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
             LEFT JOIN season s ON c.seasonNum = s.id 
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