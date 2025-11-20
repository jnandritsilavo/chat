<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Récupérer toutes les conversations de l'utilisateur
     */
    public function get_conversations($user_id) {
        // Récupérer tous les contacts avec qui l'utilisateur a échangé
        $sql = "SELECT 
                    contacts.contact_id,
                    CONCAT(u.first_name, ' ', u.name) as contact_name,
                    u.profile_photo as profile_picture,
                    (SELECT content FROM messages 
                     WHERE (sender_id = ? AND receiver_id = contacts.contact_id) 
                        OR (sender_id = contacts.contact_id AND receiver_id = ?)
                     ORDER BY created_at DESC LIMIT 1) as last_message,
                    (SELECT created_at FROM messages 
                     WHERE (sender_id = ? AND receiver_id = contacts.contact_id) 
                        OR (sender_id = contacts.contact_id AND receiver_id = ?)
                     ORDER BY created_at DESC LIMIT 1) as last_message_time,
                    (SELECT COUNT(*) FROM messages 
                     WHERE sender_id = contacts.contact_id 
                        AND receiver_id = ? 
                        AND is_read = 0) as unread_count
                FROM (
                    SELECT DISTINCT
                        CASE 
                            WHEN m.sender_id = ? THEN m.receiver_id
                            ELSE m.sender_id
                        END as contact_id
                    FROM messages m
                    WHERE m.sender_id = ? OR m.receiver_id = ?
                ) AS contacts
                LEFT JOIN system_user u ON u.uniqid = contacts.contact_id
                ORDER BY last_message_time DESC";

        $query = $this->db->query($sql, [
            $user_id, $user_id, $user_id, 
            $user_id, $user_id, $user_id,
            $user_id, $user_id
        ]);

        return $query->result_array();
    }

    /**
     * Récupérer les messages entre deux utilisateurs
     */
    public function get_messages($user_id, $contact_id, $limit = 50) {
        $this->db->select('m.*, 
                          CONCAT(s.first_name, " ", s.name) as sender_name, 
                          CONCAT(r.first_name, " ", r.name) as receiver_name')
                 ->from('messages m')
                 ->join('system_user s', 's.uniqid = m.sender_id', 'left')
                 ->join('system_user r', 'r.uniqid = m.receiver_id', 'left')
                 ->where('(m.sender_id = "' . $user_id . '" AND m.receiver_id = "' . $contact_id . '") 
                          OR (m.sender_id = "' . $contact_id . '" AND m.receiver_id = "' . $user_id . '")')
                 ->order_by('m.created_at', 'ASC')
                 ->limit($limit);

        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Récupérer les nouveaux messages depuis un ID donné
     */
    public function get_new_messages($user_id, $contact_id, $last_message_id) {
        $this->db->select('m.*, 
                          CONCAT(s.first_name, " ", s.name) as sender_name, 
                          CONCAT(r.first_name, " ", r.name) as receiver_name')
                 ->from('messages m')
                 ->join('system_user s', 's.uniqid = m.sender_id', 'left')
                 ->join('system_user r', 'r.uniqid = m.receiver_id', 'left')
                 ->where('m.id >', $last_message_id)
                 ->where('((m.sender_id = "' . $user_id . '" AND m.receiver_id = "' . $contact_id . '") 
                          OR (m.sender_id = "' . $contact_id . '" AND m.receiver_id = "' . $user_id . '"))')
                 ->order_by('m.created_at', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Envoyer un message
     */
    public function send_message($sender_id, $receiver_id, $content) {
        $data = [
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('messages', $data);
        return $this->db->insert_id();
    }

    /**
     * Récupérer un message par son ID
     */
    public function get_message_by_id($message_id) {
        $this->db->select('m.*, 
                          CONCAT(s.first_name, " ", s.name) as sender_name, 
                          CONCAT(r.first_name, " ", r.name) as receiver_name')
                 ->from('messages m')
                 ->join('system_user s', 's.uniqid = m.sender_id', 'left')
                 ->join('system_user r', 'r.uniqid = m.receiver_id', 'left')
                 ->where('m.id', $message_id);

        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Marquer les messages comme lus
     */
    public function mark_as_read($user_id, $sender_id) {
        $this->db->where('receiver_id', $user_id)
                 ->where('sender_id', $sender_id)
                 ->set('is_read', 1)
                 ->update('messages');
    }

    /**
     * Récupérer les informations d'un utilisateur
     */
    public function get_user_info($user_id) {
        $this->db->select('uniqid as id, 
                          CONCAT(first_name, " ", name) as name, 
                          first_name,
                          email_address as email, 
                          profile_photo as profile_picture')
                 ->from('system_user')
                 ->where('uniqid', $user_id);

        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Rechercher des utilisateurs
     */
    public function search_users($query, $exclude_user_id) {
        $this->db->select('uniqid as id, 
                          CONCAT(first_name, " ", name) as name, 
                          first_name,
                          email_address as email, 
                          profile_photo as profile_picture')
                 ->from('system_user')
                 ->where('uniqid !=', $exclude_user_id)
                 ->where('status', 1)
                 ->group_start()
                     ->like('first_name', $query)
                     ->or_like('name', $query)
                     ->or_like('email_address', $query)
                     ->or_like('alias', $query)
                 ->group_end()
                 ->limit(10);

        $result = $this->db->get();
        return $result->result_array();
    }

    /**
     * Compter les messages non lus
     */
    public function count_unread_messages($user_id) {
        $this->db->where('receiver_id', $user_id)
                 ->where('is_read', 0);

        return $this->db->count_all_results('messages');
    }
}
