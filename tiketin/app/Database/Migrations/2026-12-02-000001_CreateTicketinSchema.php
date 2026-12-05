<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketinSchema extends Migration
{
    public function up()
    {
        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'name'=>['type'=>'VARCHAR','constraint'=>30], 'description'=>['type'=>'VARCHAR','constraint'=>150,'null'=>true]]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('roles', true);

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'role_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'name'=>['type'=>'VARCHAR','constraint'=>100],
            'email'=>['type'=>'VARCHAR','constraint'=>150],
            'password_hash'=>['type'=>'VARCHAR','constraint'=>255],
            'phone'=>['type'=>'VARCHAR','constraint'=>30,'null'=>true],
            'status'=>['type'=>'TINYINT','constraint'=>1,'default'=>1],
            'created_at'=>['type'=>'DATETIME','null'=>true], 'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey('email'); $this->forge->addForeignKey('role_id','roles','id','CASCADE','CASCADE');
        $this->forge->createTable('users', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'name'=>['type'=>'VARCHAR','constraint'=>100], 'description'=>['type'=>'TEXT','null'=>true], 'status'=>['type'=>'TINYINT','default'=>1]]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey('name'); $this->forge->createTable('event_categories', true);

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'organizer_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'category_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'title'=>['type'=>'VARCHAR','constraint'=>180],
            'slug'=>['type'=>'VARCHAR','constraint'=>200], 'description'=>['type'=>'TEXT','null'=>true],
            'poster'=>['type'=>'VARCHAR','constraint'=>255,'null'=>true], 'starts_at'=>['type'=>'DATETIME'],
            'ends_at'=>['type'=>'DATETIME','null'=>true], 'venue'=>['type'=>'VARCHAR','constraint'=>180],
            'address'=>['type'=>'VARCHAR','constraint'=>255,'null'=>true], 'timezone'=>['type'=>'VARCHAR','constraint'=>50,'default'=>'Asia/Jakarta'],
            'status'=>['type'=>'VARCHAR','constraint'=>30,'default'=>'Draft'], 'created_at'=>['type'=>'DATETIME','null'=>true], 'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey('slug'); $this->forge->addKey(['status','starts_at']); $this->forge->addForeignKey('organizer_id','users','id','CASCADE','CASCADE'); $this->forge->addForeignKey('category_id','event_categories','id','CASCADE','CASCADE');
        $this->forge->createTable('events', true);

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'event_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'name'=>['type'=>'VARCHAR','constraint'=>100], 'description'=>['type'=>'TEXT','null'=>true], 'price'=>['type'=>'INT','unsigned'=>true,'default'=>0],
            'quota'=>['type'=>'INT','unsigned'=>true,'default'=>0], 'reserved_qty'=>['type'=>'INT','unsigned'=>true,'default'=>0],
            'sold_qty'=>['type'=>'INT','unsigned'=>true,'default'=>0], 'max_per_order'=>['type'=>'INT','unsigned'=>true,'default'=>5],
            'sale_start'=>['type'=>'DATETIME'], 'sale_end'=>['type'=>'DATETIME'], 'status'=>['type'=>'TINYINT','default'=>1],
        ]);
        $this->forge->addKey('id', true); $this->forge->addKey(['event_id','status']); $this->forge->addForeignKey('event_id','events','id','CASCADE','CASCADE'); $this->forge->createTable('ticket_categories', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'event_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'officer_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'assigned_at'=>['type'=>'DATETIME'], 'status'=>['type'=>'TINYINT','default'=>1]]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey(['event_id','officer_id']); $this->forge->addForeignKey('event_id','events','id','CASCADE','CASCADE'); $this->forge->addForeignKey('officer_id','users','id','CASCADE','CASCADE'); $this->forge->createTable('event_officers', true);

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'code'=>['type'=>'VARCHAR','constraint'=>30],
            'customer_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'event_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'status'=>['type'=>'VARCHAR','constraint'=>30,'default'=>'Pending'], 'subtotal'=>['type'=>'INT','default'=>0], 'fee'=>['type'=>'INT','default'=>0],
            'tax'=>['type'=>'INT','default'=>0], 'discount'=>['type'=>'INT','default'=>0], 'total'=>['type'=>'INT','default'=>0],
            'expires_at'=>['type'=>'DATETIME'], 'created_at'=>['type'=>'DATETIME','null'=>true], 'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey('code'); $this->forge->addKey(['customer_id','status','expires_at']); $this->forge->addForeignKey('customer_id','users','id','RESTRICT','CASCADE'); $this->forge->addForeignKey('event_id','events','id','RESTRICT','CASCADE'); $this->forge->createTable('bookings', true);

        $this->forge->addField([
            'id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'booking_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'ticket_category_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'category_name_snapshot'=>['type'=>'VARCHAR','constraint'=>100],
            'unit_price_snapshot'=>['type'=>'INT','default'=>0], 'quantity'=>['type'=>'INT','unsigned'=>true], 'subtotal'=>['type'=>'INT','default'=>0],
        ]);
        $this->forge->addKey('id', true); $this->forge->addForeignKey('booking_id','bookings','id','CASCADE','CASCADE'); $this->forge->addForeignKey('ticket_category_id','ticket_categories','id','RESTRICT','CASCADE'); $this->forge->createTable('booking_items', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'booking_item_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'name'=>['type'=>'VARCHAR','constraint'=>100], 'email'=>['type'=>'VARCHAR','constraint'=>150]]);
        $this->forge->addKey('id', true); $this->forge->addForeignKey('booking_item_id','booking_items','id','CASCADE','CASCADE'); $this->forge->createTable('attendees', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'booking_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'provider'=>['type'=>'VARCHAR','constraint'=>50,'default'=>'demo'], 'provider_reference'=>['type'=>'VARCHAR','constraint'=>100,'null'=>true], 'amount'=>['type'=>'INT','default'=>0], 'status'=>['type'=>'VARCHAR','constraint'=>30,'default'=>'Pending'], 'paid_at'=>['type'=>'DATETIME','null'=>true], 'created_at'=>['type'=>'DATETIME','null'=>true]]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey('provider_reference'); $this->forge->addKey(['booking_id','status']); $this->forge->addForeignKey('booking_id','bookings','id','CASCADE','CASCADE'); $this->forge->createTable('payments', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'attendee_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'ticket_code'=>['type'=>'VARCHAR','constraint'=>50], 'qr_token_hash'=>['type'=>'CHAR','constraint'=>64], 'status'=>['type'=>'VARCHAR','constraint'=>30,'default'=>'Valid'], 'issued_at'=>['type'=>'DATETIME','null'=>true]]);
        $this->forge->addKey('id', true); $this->forge->addUniqueKey(['ticket_code','qr_token_hash']); $this->forge->addForeignKey('attendee_id','attendees','id','CASCADE','CASCADE'); $this->forge->createTable('e_tickets', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'e_ticket_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'officer_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'event_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true], 'result'=>['type'=>'VARCHAR','constraint'=>30], 'checked_at'=>['type'=>'DATETIME','null'=>true]]);
        $this->forge->addKey('id', true); $this->forge->addForeignKey('e_ticket_id','e_tickets','id','CASCADE','CASCADE'); $this->forge->addForeignKey('officer_id','users','id','CASCADE','CASCADE'); $this->forge->addForeignKey('event_id','events','id','CASCADE','CASCADE'); $this->forge->createTable('check_ins', true);

        $this->forge->addField(['id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true], 'user_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true], 'action'=>['type'=>'VARCHAR','constraint'=>100], 'object_type'=>['type'=>'VARCHAR','constraint'=>50], 'object_id'=>['type'=>'INT','constraint'=>11,'unsigned'=>true,'null'=>true], 'metadata_safe'=>['type'=>'TEXT','null'=>true], 'created_at'=>['type'=>'DATETIME','null'=>true]]);
        $this->forge->addKey('id', true); $this->forge->addKey(['object_type','object_id']); $this->forge->addForeignKey('user_id','users','id','SET NULL','CASCADE'); $this->forge->createTable('activity_logs', true);
    }

    public function down()
    {
        foreach (['activity_logs','check_ins','e_tickets','payments','attendees','booking_items','bookings','event_officers','ticket_categories','events','event_categories','users','roles'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
