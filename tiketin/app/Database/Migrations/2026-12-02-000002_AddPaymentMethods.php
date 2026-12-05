<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentMethods extends Migration
{
    public function up()
    {
        $fields = [
            'payment_type'=>['type'=>'VARCHAR','constraint'=>20,'null'=>true,'after'=>'provider_reference'],
            'payment_name'=>['type'=>'VARCHAR','constraint'=>100,'null'=>true,'after'=>'payment_type'],
            'account_number'=>['type'=>'VARCHAR','constraint'=>100,'null'=>true,'after'=>'payment_name'],
            'payment_reference'=>['type'=>'VARCHAR','constraint'=>100,'null'=>true,'after'=>'account_number'],
        ];
        $this->forge->addColumn('payments', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('payments', 'payment_type');
        $this->forge->dropColumn('payments', 'payment_name');
        $this->forge->dropColumn('payments', 'account_number');
        $this->forge->dropColumn('payments', 'payment_reference');
    }
}
