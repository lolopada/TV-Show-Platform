<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');                                             

class Model_tvshow extends CI_Model {
	public function __construct(){
		$this->load->database();
	}
	
	public function getTvshow(){
		$query = $this->db->query("
			SELECT tvshow.name,tvshow.id,jpeg,
					(SELECT COUNT(*) from season
					 WHERE season.tvShowId = tvshow.id) as nbr,
					(SELECT AVG(note) FROM critique WHERE critique.tvshowId = tvshow.id) as average_rating
			FROM tvshow
			JOIN poster ON tvshow.posterId = poster.id"
	);
	return $query->result();
	}

	public function getOnetvshow($idtvshow='NULL'){
		$query = $this->db->query("
		SELECT tvshow.id, tvshow.name as name, tvshow.homepage, tvshow.overview,
		(SELECT COUNT(*) from season WHERE season.tvShowId = tvshow.id) as nbsaison,
		GROUP_CONCAT(genre.name SEPARATOR ', ') as genrestring,
		poster.jpeg,
		(SELECT AVG(note) FROM critique WHERE critique.tvshowId = tvshow.id) as average_rating
		FROM tvshow
		JOIN poster ON tvshow.posterId = poster.id
		JOIN tvshow_genre ON tvshow.id = tvshow_genre.tvShowId
		JOIN genre ON tvshow_genre.genreId = genre.id 
		
		WHERE tvshow.id=".$idtvshow);
		$result = $query->result();
		$tvshow = $result[0];
		
		$tvshow->seasons = $this->getSeasons($idtvshow);
		
		return $tvshow;
	}

	public function getSeasons($tvshowId){
		$query = $this->db->query("
			SELECT season.id, season.name, season.seasonNumber,season.posterId, poster.jpeg as poster_jpeg,
			(SELECT COUNT(*) FROM episode WHERE episode.seasonId = season.id) as episode_count
			FROM season
			JOIN poster ON season.posterId = poster.id
			WHERE season.tvShowId = ".$tvshowId."
			ORDER BY season.seasonNumber ASC");
		
		return $query->result();
	}

	public function getSeasonDetail($seasonId){
		$query = $this->db->query("
			SELECT season.id, season.name as season_name, season.seasonNumber,
			season.tvShowId, tvshow.name as tvshow_name, 
			poster.jpeg as poster_jpeg,
			(SELECT COUNT(*) FROM episode WHERE episode.seasonId = season.id) as episode_count,
			(SELECT AVG(note) FROM critique WHERE critique.tvshowId = tvshow.id AND critique.seasonNum = season.seasonNumber) as average_rating
			FROM season 
			JOIN tvshow ON season.tvShowId = tvshow.id
			JOIN poster ON season.posterId = poster.id
			WHERE season.id = ".$seasonId);
		
		$result = $query->result();

		$season = $result[0];
		
		$query2 = $this->db->query("
			SELECT id, name, overview, episodeNumber
			FROM episode
			WHERE seasonId = ".$seasonId."
			ORDER BY episodeNumber ASC");
		
		$season->episodes = $query2->result();
		
		return $season;
	}

	public function getTvshowName($tvshowId) {
		$query = $this->db->query("
			SELECT name 
			FROM tvshow 
			WHERE id = ".$tvshowId);
		
		$result = $query->row();
		return $result->name;
	}

	public function get_by_name($show_name) {
    $query = $this->db->query("
        SELECT tvshow.name, tvshow.id, jpeg,
               (SELECT COUNT(*) from season WHERE season.tvShowId = tvshow.id) as nbr,
               (SELECT AVG(note) FROM critique WHERE critique.tvshowId = tvshow.id) as average_rating
        FROM tvshow
        JOIN poster ON tvshow.posterId = poster.id
        WHERE tvshow.name LIKE '%".$this->db->escape_like_str($show_name)."%'
    ");
    return $query->result();
	}


	public function get_all_genres() {
    	return $this->db->get('genre')->result();
	}

	private function build_base_tvshow_query($name = '', $genre = '') {
        $sql = "
            SELECT tvshow.id, tvshow.name, poster.jpeg,
                (SELECT COUNT(*) FROM season WHERE season.tvShowId = tvshow.id) as nbr,
                (SELECT AVG(note) FROM critique WHERE critique.tvshowId = tvshow.id) as average_rating
            FROM tvshow
            JOIN poster ON tvshow.posterId = poster.id
            LEFT JOIN tvshow_genre ON tvshow.id = tvshow_genre.tvShowId
            LEFT JOIN genre ON tvshow_genre.genreId = genre.id
            WHERE 1 = 1
        ";

        if (!empty($name)) {
            $escaped_name = $this->db->escape_like_str($name);
            $sql .= " AND tvshow.name LIKE '%" . $escaped_name . "%'";
        }

        if (!empty($genre)) {
            $escaped_genre = $this->db->escape($genre);
            $sql .= " AND genre.name = " . $escaped_genre;
        }

        $sql .= " GROUP BY tvshow.id";
        return $sql;
    }

    private function apply_min_note_filter($sql, $min_note = null) {
        if (!empty($min_note)) {
            $min_note = floatval($min_note);
            $sql .= " HAVING average_rating >= " . $min_note;
        }
        return $sql;
    }

    public function search_tvshows($name = '', $genre = '', $limit = 10, $offset = 0, $min_note = null) {
        $sql = $this->build_base_tvshow_query($name, $genre);
        $sql = $this->apply_min_note_filter($sql, $min_note);
        $sql .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        return $this->db->query($sql)->result();
    }

    public function count_search_tvshows($name = '', $genre = '', $min_note = null) {
        $sql = "
            SELECT COUNT(DISTINCT tvshow.id) as total
            FROM tvshow
            LEFT JOIN tvshow_genre ON tvshow.id = tvshow_genre.tvShowId
            LEFT JOIN genre ON tvshow_genre.genreId = genre.id
            WHERE 1 = 1
        ";

        if (!empty($name)) {
            $escaped_name = $this->db->escape_like_str($name);
            $sql .= " AND tvshow.name LIKE '%" . $escaped_name . "%'";
        }

        if (!empty($genre)) {
            $escaped_genre = $this->db->escape($genre);
            $sql .= " AND genre.name = " . $escaped_genre;
        }

        if (!empty($min_note)) {
            $min_note = floatval($min_note);
            $sql .= " AND (SELECT AVG(note) FROM critique WHERE critique.tvshowId = tvshow.id) >= " . $min_note;
        }

        $query = $this->db->query($sql);
        $row = $query->row();
        return $row ? $row->total : 0;
    }
}