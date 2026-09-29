<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_sentence_scores_table extends CI_Migration {

    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ),
            'essay_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
            ),
            'sentence_index' => array(
                'type' => 'INT',
                'constraint' => 11,
            ),
            'total_score' => array(
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ),
            'attempts' => array(
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ),
            'average_score' => array(
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'default' => '0.00',
            ),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->add_key(array('essay_id', 'sentence_index'), FALSE, TRUE); // UNIQUE KEY
        $this->dbforge->create_table('sentence_scores');

        // Add foreign key constraint separately to avoid issues with some DB drivers
        $this->db->query('ALTER TABLE `sentence_scores` ADD CONSTRAINT `fk_essay_id` FOREIGN KEY (`essay_id`) REFERENCES `essays`(`id`) ON DELETE CASCADE;');
    }

    public function down()
    {
        $this->dbforge->drop_table('sentence_scores');
    }
}