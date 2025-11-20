<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Chat_model');
        $this->load->library('session');
        
        // Vérifier si l'utilisateur est connecté
        if (!$this->session->userdata('user_id')) {
            redirect('login'); // Adapter selon votre système d'authentification
        }
    }

    /**
     * Page principale du chat - Liste des conversations
     */
    public function index() {
        $data['user_id'] = $this->session->userdata('user_id');
        $data['conversations'] = $this->Chat_model->get_conversations($data['user_id']);
        
        $this->load->view('chat/header');
        $this->load->view('chat/index', $data);
        $this->load->view('chat/footer');
    }

    /**
     * Page de conversation individuelle
     */
    public function conversation($contact_id = null) {
        if (!$contact_id) {
            redirect('chat');
        }

        $user_id = $this->session->userdata('user_id');
        
        $data['user_id'] = $user_id;
        $data['contact_id'] = $contact_id;
        $data['contact_info'] = $this->Chat_model->get_user_info($contact_id);
        $data['messages'] = $this->Chat_model->get_messages($user_id, $contact_id);
        
        // Marquer les messages comme lus
        $this->Chat_model->mark_as_read($user_id, $contact_id);
        
        $this->load->view('chat/header');
        $this->load->view('chat/conversation', $data);
        $this->load->view('chat/footer');
    }

    /**
     * Envoyer un message (AJAX)
     */
    public function send_message() {
        if ($this->input->is_ajax_request()) {
            $sender_id = $this->session->userdata('user_id');
            $receiver_id = $this->input->post('receiver_id');
            $content = trim($this->input->post('content'));

            if (!empty($content)) {
                $message_id = $this->Chat_model->send_message($sender_id, $receiver_id, $content);
                
                if ($message_id) {
                    $message = $this->Chat_model->get_message_by_id($message_id);
                    echo json_encode([
                        'success' => true,
                        'message' => $message
                    ]);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Erreur lors de l\'envoi']);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Message vide']);
            }
        }
    }

    /**
     * Récupérer les nouveaux messages (AJAX)
     */
    public function get_new_messages() {
        if ($this->input->is_ajax_request()) {
            $user_id = $this->session->userdata('user_id');
            $contact_id = $this->input->post('contact_id');
            $last_message_id = $this->input->post('last_message_id', 0);

            $messages = $this->Chat_model->get_new_messages($user_id, $contact_id, $last_message_id);
            
            // Marquer les nouveaux messages comme lus
            if (!empty($messages)) {
                $this->Chat_model->mark_as_read($user_id, $contact_id);
            }

            echo json_encode([
                'success' => true,
                'messages' => $messages
            ]);
        }
    }

    /**
     * Récupérer le nombre de messages non lus (AJAX)
     */
    public function get_unread_count() {
        if ($this->input->is_ajax_request()) {
            $user_id = $this->session->userdata('user_id');
            $conversations = $this->Chat_model->get_conversations($user_id);
            
            echo json_encode([
                'success' => true,
                'conversations' => $conversations
            ]);
        }
    }

    /**
     * Rechercher des utilisateurs (AJAX)
     */
    public function search_users() {
        if ($this->input->is_ajax_request()) {
            $query = $this->input->post('query');
            $user_id = $this->session->userdata('user_id');
            
            $users = $this->Chat_model->search_users($query, $user_id);
            
            echo json_encode([
                'success' => true,
                'users' => $users
            ]);
        }
    }
}
