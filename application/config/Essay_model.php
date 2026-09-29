<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Essay_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Chỉ lấy tối đa 6 records để hiển thị trên trang chính, có thể thêm tham số $search_query để lọc theo tiêu đề
    public function get_all_essays($search_query = NULL) {
        if ($search_query) {
            $this->db->like('title', $search_query);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->limit(6)->get('essays')->result_array();
    }

    public function get_recent_essays($limit = 3) {
        $this->db->where('last_practice_at IS NOT NULL');
        $this->db->order_by('last_practice_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('essays')->result_array();
    }

    public function get_essay($id) {
        return $this->db->get_where('essays', array('id' => $id))->row_array();
    }

    public function insert_essay($data) {
        // Calculate word count of English text
        $data['word_count'] = $this->calculate_word_count($data['content_en']);
        $this->db->insert('essays', $data);
        return $this->db->insert_id();
    }

    public function update_essay($id, $data) {
        if (isset($data['content_en'])) {
            $data['word_count'] = $this->calculate_word_count($data['content_en']);
        }
        $this->db->where('id', $id);
        return $this->db->update('essays', $data);
    }

    public function delete_essay($id) {
        $this->db->where('id', $id);
        $this->db->delete('essays');
        
        // Also delete related sentence scores
        $this->db->where('essay_id', $id);
        $this->db->delete('sentence_scores');
    }

    public function log_practice($essay_id, $mode, $score, $duration_seconds, $sentence_scores = NULL) {
        // Insert log
        $log_data = array(
            'essay_id' => $essay_id,
            'mode' => $mode,
            'score' => $score,
            'duration_seconds' => $duration_seconds
        );
        $this->db->insert('practice_logs', $log_data);

        // Update essay stats
        $this->db->set('practice_count', 'practice_count+1', FALSE);
        $this->db->set('last_score', $score);
        $this->db->set('last_practice_at', 'NOW()', FALSE);
        $this->db->where('id', $essay_id);
        $this->db->update('essays');

        // Update sentence scores if provided
        if (is_array($sentence_scores) && !empty($sentence_scores)) {
            $this->_update_sentence_scores($essay_id, $sentence_scores);
        }
        
        return TRUE;
    }

    public function touch_practice($essay_id, $sentence_score = NULL) {
        $this->db->set('last_practice_at', 'NOW()', FALSE);
        $this->db->where('id', $essay_id);
        $this->db->update('essays');

        if ($sentence_score !== NULL && is_array($sentence_score) && isset($sentence_score['index']) && isset($sentence_score['score'])) {
            $this->_update_sentence_scores($essay_id, array($sentence_score));
        }

        return TRUE;
    }
    
    private function _update_sentence_scores($essay_id, $scores) {
        // This function assumes a table 'sentence_scores' with columns:
        // `id`, `essay_id`, `sentence_index`, `total_score`, `attempts`, `average_score`
        // and a UNIQUE key on (`essay_id`, `sentence_index`)
        
        foreach ($scores as $score_data) {
            if (isset($score_data['index']) && isset($score_data['score'])) {
                $sql = "INSERT INTO sentence_scores (essay_id, sentence_index, total_score, attempts, average_score) 
                        VALUES (?, ?, ?, 1, ?)
                        ON DUPLICATE KEY UPDATE 
                        attempts = attempts + 1,
                        total_score = total_score + VALUES(total_score),
                        average_score = (total_score + VALUES(total_score)) / (attempts + 1)";
                
                $this->db->query($sql, array(
                    $essay_id, 
                    $score_data['index'], 
                    $score_data['score'], 
                    $score_data['score']
                ));
            }
        }
    }

    /**
     * Ghi lại kết quả luyện tập cho một câu duy nhất.
     *
     * @param int $essay_id ID của bài luận.
     * @param int $sentence_index Chỉ số của câu.
     * @param float $score Điểm số đạt được cho câu này.
     * @return bool
     */
    public function log_sentence_practice($essay_id, $sentence_index, $score) {
        $sql = "INSERT INTO sentence_scores (essay_id, sentence_index, total_score, attempts, average_score) 
                VALUES (?, ?, ?, 1, ?)
                ON DUPLICATE KEY UPDATE 
                attempts = attempts + 1,
                total_score = total_score + VALUES(total_score),
                average_score = (total_score + VALUES(total_score)) / (attempts + 1)";
        
        return $this->db->query($sql, array(
            $essay_id, 
            $sentence_index, 
            $score, 
            $score
        ));
    }

    public function get_sentences_for_practice($essay_id) {
        $essay = $this->get_essay($essay_id);
        if (!$essay) {
            return NULL;
        }

        // 1. Split content into lines
        $lines_en = array_filter(array_map('trim', explode("\n", $essay['content_en'])), 'strlen');
        $lines_vi = array_filter(array_map('trim', explode("\n", $essay['content_vi'])), 'strlen');
        $lines_en = array_values($lines_en);
        $lines_vi = array_values($lines_vi);
        
        // 2. Fetch scores from the database
        $scores_query = $this->db->get_where('sentence_scores', array('essay_id' => $essay_id));
        $scores = array();
        foreach ($scores_query->result_array() as $row) {
            $scores[$row['sentence_index']] = $row['average_score'];
        }

        // 3. Combine sentences with scores
        $sentence_data = array();
        $total_sentences = min(count($lines_en), count($lines_vi));
        for ($i = 0; $i < $total_sentences; $i++) {
            $sentence_data[] = array(
                'index' => $i,
                'text_en' => $lines_en[$i],
                'text_vi' => $lines_vi[$i],
                'avg_score' => isset($scores[$i]) ? $scores[$i] : NULL 
            );
        }
        
        // 4. Sort the sentence data: NULL scores first (un-practiced), then by lowest average score
        usort($sentence_data, function($a, $b) {
            if ($a['avg_score'] === NULL && $b['avg_score'] !== NULL) return -1;
            if ($a['avg_score'] !== NULL && $b['avg_score'] === NULL) return 1;
            if ($a['avg_score'] == $b['avg_score']) return 0;
            return ($a['avg_score'] < $b['avg_score']) ? -1 : 1;
        });
        
        // 5. Re-create the separate line arrays in the new order
        $sorted_lines_en = array();
        $sorted_lines_vi = array();
        foreach ($sentence_data as $data) {
            $sorted_lines_en[] = $data['text_en'];
            $sorted_lines_vi[] = $data['text_vi'];
        }

        return array(
            'lines_en' => $sorted_lines_en,
            'lines_vi' => $sorted_lines_vi
        );
    }

    public function get_practice_history($essay_id) {
        $this->db->where('essay_id', $essay_id);
        $this->db->order_by('practiced_at', 'DESC');
        return $this->db->get('practice_logs')->result_array();
    }

    public function get_overall_stats() {
        $stats = array();
        
        // Total essays
        $stats['total_essays'] = $this->db->count_all('essays');
        
        // Total practice runs
        $stats['total_practices'] = $this->db->count_all('practice_logs');
        
        // Average score
        $this->db->select_avg('score');
        $query = $this->db->get('practice_logs');
        $row = $query->row_array();
        $stats['avg_score'] = isset($row['score']) ? round($row['score'], 1) : 0;
        
        return $stats;
    }

    private function calculate_word_count($text) {
        // Simple clean word count, supporting Vietnamese and English unicode characters
        $clean_text = preg_replace('/[^\p{L}\p{N}\s]/u', '', strip_tags($text));
        $words = preg_split('/\s+/u', trim($clean_text));
        return empty($words[0]) ? 0 : count($words);
    }
}
