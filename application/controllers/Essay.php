<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Essay extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('essay_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $search_query = $this->input->get('q');
        $data['essays'] = $this->essay_model->get_all_essays($search_query);
        $data['recent_essays'] = $this->essay_model->get_recent_essays();
        $data['stats'] = $this->essay_model->get_overall_stats();
        
        $this->load->view('templates/header', array('title' => 'Trang chủ - Ôn tập song ngữ'));
        $this->load->view('essay/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function add() {
        $this->load->view('templates/header', array('title' => 'Thêm bài văn mới'));
        $this->load->view('essay/form', array('essay' => NULL));
        $this->load->view('templates/footer');
    }

    public function edit($id = NULL) {
        if (!$id) {
            show_404();
        }
        $essay = $this->essay_model->get_essay($id);
        if (!$essay) {
            show_404();
        }
        
        $this->load->view('templates/header', array('title' => 'Chỉnh sửa bài văn'));
        $this->load->view('essay/form', array('essay' => $essay));
        $this->load->view('templates/footer');
    }

    public function read($id = NULL) {
        if (!$id) {
            show_404();
        }
        $essay = $this->essay_model->get_essay($id);
        if (!$essay) {
            show_404();
        }
        
        $data['essay'] = $essay;
        
        $this->load->view('templates/header', array('title' => 'Đọc bài: ' . $essay['title']));
        $this->load->view('essay/read', $data);
        $this->load->view('templates/footer');
    }

    public function save() {
        $id = $this->input->post('id');
        
        $this->form_validation->set_rules('title', 'Tiêu đề', 'required');
        $this->form_validation->set_rules('content_en', 'Nội dung tiếng Anh', 'required');
        $this->form_validation->set_rules('content_vi', 'Nội dung tiếng Việt', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            if ($id) {
                $this->edit($id);
            } else {
                $this->add();
            }
        } else {
            $essay_data = array(
                'title' => $this->input->post('title'),
                'content_en' => $this->input->post('content_en'),
                'content_vi' => $this->input->post('content_vi')
            );
            
            if ($id) {
                $this->essay_model->update_essay($id, $essay_data);
                $this->session->set_flashdata('success', 'Đã cập nhật bài văn thành công!');
            } else {
                $this->essay_model->insert_essay($essay_data);
                $this->session->set_flashdata('success', 'Đã thêm bài văn mới thành công!');
            }
            redirect('');
        }
    }

    public function delete($id = NULL) {
        if (!$id) {
            show_404();
        }
        
        $this->essay_model->delete_essay($id);
        $this->session->set_flashdata('success', 'Đã xóa bài văn thành công!');
        redirect('');
    }

    public function practice($id = NULL) {
        if (!$id) {
            show_404();
        }
        $essay = $this->essay_model->get_essay($id);
        if (!$essay) {
            show_404();
        }
        
        $data['essay'] = $essay;
        $data['history'] = $this->essay_model->get_practice_history($id);
        
        $this->load->view('templates/header', array('title' => 'Chọn chế độ học: ' . $essay['title']));
        $this->load->view('essay/practice_select', $data);
        $this->load->view('templates/footer');
    }

    public function test($id = NULL, $mode = NULL) {
        if (!$id || !$mode || !in_array($mode, array('writing', 'cloze', 'flashcard'))) {
            show_404();
        }
        $essay = $this->essay_model->get_essay($id);
        if (!$essay) {
            show_404();
        }
        
        $data['essay'] = $essay;
        
        // Get sentences for practice, ordered by weakest score first
        $practice_data = $this->essay_model->get_sentences_for_practice($id);
        
        if (!$practice_data) {
            // Handle case where essay has no content
            $this->session->set_flashdata('error', 'Bài văn này không có nội dung để luyện tập.');
            redirect('essay/practice/' . $id);
        }

        $data['lines_en'] = array_column($practice_data, 'text_en');
        $data['lines_vi'] = array_column($practice_data, 'text_vi');
        $data['sentence_data'] = $practice_data;
        
        $view_name = 'test_' . $mode;
        
        $this->load->view('templates/header', array('title' => 'Luyện tập: ' . $essay['title']));
        $this->load->view('essay/' . $view_name, $data);
        $this->load->view('templates/footer');
    }

    public function save_result() {
        $essay_id = $this->input->post('essay_id');
        $mode = $this->input->post('mode');
        $score = $this->input->post('score');
        $duration = $this->input->post('duration');
        $sentence_scores = json_decode($this->input->post('sentence_scores'), TRUE);
        
        if ($essay_id && $mode && isset($score) && $duration !== NULL) {
            $this->essay_model->log_practice($essay_id, $mode, $score, $duration, $sentence_scores);
            
            // Set flash message
            $this->session->set_flashdata('success', 'Đã lưu kết quả luyện tập của bạn!');
            
            // Send JSON response
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'success'));
            return;
        }
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Dữ liệu không hợp lệ'));
    }

    public function touch_practice() {
        $essay_id = $this->input->post('essay_id');
        $sentence_score = json_decode($this->input->post('sentence_score'), TRUE);
        
        if ($essay_id) {
            $this->essay_model->touch_practice($essay_id, $sentence_score);
            header('Content-Type: application/json');
            echo json_encode(array('status' => 'success'));
            return;
        }
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Dữ liệu không hợp lệ'));
    }
}

