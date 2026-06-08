<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library(['session', 'form_validation']);
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $data['page'] = 'blogs/index';
        $this->load->view('layouts/main', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | LIST AJAX
    |--------------------------------------------------------------------------
    */
    public function list_ajax()
    {
        header('Content-Type: application/json');
        $blogs = $this->db->order_by('id', 'DESC')->get('blogs')->result();
        echo json_encode(['status' => 'success', 'data' => $blogs]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store()
    {
        header('Content-Type: application/json');

        // ✅ Validate title and description
        $this->form_validation->set_rules('title',       'Title',       'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'errors' => [
                    'title'       => strip_tags(form_error('title')),
                    'description' => strip_tags(form_error('description'))
                ]
            ]);
            return;
        }

        $image = '';

        // ✅ Handle image upload only if file is sent
        if (!empty($_FILES['image']['name']))
        {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 5000;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image'))
            {
                $uploadData = $this->upload->data();
                $image = 'uploads/' . $uploadData['file_name'];
            }
            else
            {
                echo json_encode([
                    'status' => 'error',
                    'errors' => ['image' => strip_tags($this->upload->display_errors())]
                ]);
                return;
            }
        }

        // ✅ Insert into DB
        $this->db->insert('blogs', [
            'title'       => $this->input->post('title'),
            'image'       => $image,
            'description' => $this->input->post('description'),
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Blog added successfully.']);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        header('Content-Type: application/json');
        $blog = $this->db->get_where('blogs', ['id' => $id])->row();

        if (!$blog) {
            echo json_encode(['status' => 'error', 'message' => 'Blog not found.']);
            return;
        }

        echo json_encode(['status' => 'success', 'data' => $blog]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update($id)
    {
        header('Content-Type: application/json');

        // ✅ Validate title and description
        $this->form_validation->set_rules('title',       'Title',       'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'errors' => [
                    'title'       => strip_tags(form_error('title')),
                    'description' => strip_tags(form_error('description'))
                ]
            ]);
            return;
        }

        // ✅ Fetch existing blog to keep old image if no new one uploaded
        $existing = $this->db->get_where('blogs', ['id' => $id])->row();
        $image = $existing ? $existing->image : '';

        // ✅ Handle new image upload if file is sent
        if (!empty($_FILES['image']['name']))
        {
            $config['upload_path']   = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 5000;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('image'))
            {
                // ✅ Delete old image from server if exists
                if (!empty($existing->image) && file_exists('./' . $existing->image)) {
                    unlink('./' . $existing->image);
                }

                $uploadData = $this->upload->data();
                $image = 'uploads/' . $uploadData['file_name'];
            }
            else
            {
                echo json_encode([
                    'status' => 'error',
                    'errors' => ['image' => strip_tags($this->upload->display_errors())]
                ]);
                return;
            }
        }

        // ✅ Update DB
        $this->db->where('id', $id)->update('blogs', [
            'title'       => $this->input->post('title'),
            'image'       => $image,
            'description' => $this->input->post('description'),
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Blog updated successfully.']);
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function delete($id)
    {
        header('Content-Type: application/json');

        // ✅ Delete image file from server before deleting DB record
        $blog = $this->db->get_where('blogs', ['id' => $id])->row();
        if ($blog && !empty($blog->image) && file_exists('./' . $blog->image)) {
            unlink('./' . $blog->image);
        }

        $this->db->where('id', $id)->delete('blogs');
        echo json_encode(['status' => 'success', 'message' => 'Blog deleted successfully.']);
    }
}