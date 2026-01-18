<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');                                             

class Model_review extends CI_Model {
	public function __construct(){
		$this->load->database();
	}

	public function getOneReview($tvshowId, $seasonNum, $userId){
		if ($seasonNum!=NULL) {
			$query = $this->db->query(
				"SELECT * FROM critique 
				WHERE tvshowId=".$tvshowId."
				AND seasonNum=".$seasonNum."
				AND userId=".$userId.";"
			);
		} else {
			$query = $this->db->query(
            "SELECT * FROM critique 
            WHERE tvshowId=".$tvshowId."
            AND seasonNum is null
            AND userId=".$userId.";"
        );
		}
        return $query;
	}

	public function deleteReview($tvshowId, $seasonNum, $userId){
		$this->db->query(
            "DELETE FROM critique
            WHERE tvshowId=".$tvshowId."
            AND seasonNum=".$seasonNum."
            AND userId=".$userId.";"
            );
	}

	public function ajouterReview($tab){
		$this->db->insert('critique', $tab);
	}

	public function getReviewsTvshow($tvshowId) {
		$query = $this->db->query("
			SELECT critique.*, user.name, user.firstname
			FROM critique
			JOIN user ON user.id = critique.userId
			WHERE critique.tvshowId = ".$tvshowId."
			ORDER BY critique.dateCreation DESC");
		return $query->result();
	}

	public function getReviewsSeason($tvshowId, $seasonNum) {
		$query = $this->db->query("
			SELECT critique.*, user.name, user.firstname
			FROM critique
			JOIN user ON user.id = critique.userId
			WHERE critique.tvShowId = ".$tvshowId." 
			AND  critique.seasonNum = ".$seasonNum." 
			ORDER BY critique.dateCreation DESC");
		return $query->result();
	}

}