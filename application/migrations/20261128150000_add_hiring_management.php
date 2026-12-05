<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Migration: Add tbl_hiring_settings and tbl_hiring_applications
 */
class Migration_Add_hiring_management extends CI_Migration
{
    public function up()
    {
        if (!$this->db->table_exists('tbl_hiring_settings')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'hiring_status' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 0,
                    'null' => FALSE
                ),
                'active_message' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 500,
                    'default' => 'We are hiring! Apply now and become a part of TheDigiCoders team.',
                    'null' => FALSE
                ),
                'closed_message' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 500,
                    'default' => 'We are not hiring currently. For future opportunities, follow us on LinkedIn.',
                    'null' => FALSE
                ),
                'apply_button_text' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'default' => 'Apply Now',
                    'null' => FALSE
                ),
                'linkedin_url' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 500,
                    'default' => 'https://www.linkedin.com/company/digicoders/',
                    'null' => FALSE
                ),
                'announcement_visible' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'default' => 1,
                    'null' => FALSE
                ),
                'updated_by_admin' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => TRUE,
                    'default' => NULL
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => FALSE
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'null' => FALSE
                )
            ));
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tbl_hiring_settings', TRUE);

            $now = date('Y-m-d H:i:s');
            $this->db->insert('tbl_hiring_settings', array(
                'id' => 1,
                'hiring_status' => 0,
                'active_message' => 'We are hiring! Apply now and become a part of TheDigiCoders team.',
                'closed_message' => 'We are not hiring currently. For future opportunities, follow us on LinkedIn.',
                'apply_button_text' => 'Apply Now',
                'linkedin_url' => 'https://www.linkedin.com/company/digicoders/',
                'announcement_visible' => 1,
                'updated_by_admin' => NULL,
                'created_at' => $now,
                'updated_at' => $now
            ));
        }

        if (!$this->db->table_exists('tbl_hiring_applications')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => TRUE,
                    'auto_increment' => TRUE
                ),
                'application_code' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 32,
                    'null' => FALSE
                ),
                'apply_for' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => FALSE
                ),
                'other_position' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                    'null' => TRUE,
                    'default' => NULL
                ),
                'full_name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                    'null' => FALSE
                ),
                'email' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                    'null' => FALSE
                ),
                'mobile' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 15,
                    'null' => FALSE
                ),
                'message' => array(
                    'type' => 'TEXT',
                    'null' => TRUE
                ),
                'resume_path' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => FALSE
                ),
                "application_status ENUM('New','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected') NOT NULL DEFAULT 'New'",
                'applied_date' => array(
                    'type' => 'DATE',
                    'null' => FALSE
                ),
                'created_at' => array(
                    'type' => 'DATETIME',
                    'null' => FALSE
                ),
                'updated_at' => array(
                    'type' => 'DATETIME',
                    'null' => FALSE
                )
            ));
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tbl_hiring_applications', TRUE);

            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD UNIQUE KEY `uniq_application_code` (`application_code`)');
            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD KEY `idx_application_status` (`application_status`)');
            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD KEY `idx_apply_for` (`apply_for`)');
            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD KEY `idx_applied_date` (`applied_date`)');
            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD KEY `idx_email` (`email`)');
            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD KEY `idx_mobile` (`mobile`)');
            $this->db->query('ALTER TABLE `tbl_hiring_applications` ADD KEY `idx_created_at` (`created_at`)');
        }
    }

    public function down()
    {
        $this->dbforge->drop_table('tbl_hiring_applications', TRUE);
        $this->dbforge->drop_table('tbl_hiring_settings', TRUE);
    }
}
