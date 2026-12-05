<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixFutureLearnersPoster extends Migration
{
    public function up()
    {
        $this->db->table('events')
            ->where('slug', 'future-learners-education-fair')
            ->update(['poster' => '/assets/posters/education-future-career-day.jpg']);
    }

    public function down()
    {
        $this->db->table('events')
            ->where('slug', 'future-learners-education-fair')
            ->update(['poster' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=85']);
    }
}
