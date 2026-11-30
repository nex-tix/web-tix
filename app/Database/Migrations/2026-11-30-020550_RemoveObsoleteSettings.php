<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveObsoleteSettings extends Migration
{
    protected array $obsoleteKeys = [
        'max_individual_per_tx',
        'min_group_size',
        'retention_months',
        'api_token_hours',
    ];

    public function up()
    {
        $this->db->table('settings')
            ->whereIn('setting_key', $this->obsoleteKeys)
            ->delete();
    }

    public function down()
    {
        $now = date('Y-m-d H:i:s');
        $defaults = [
            'min_group_size'        => '3',
            'max_individual_per_tx' => '2',
            'retention_months'      => '12',
            'api_token_hours'       => '12',
        ];

        foreach ($defaults as $key => $val) {
            $exists = $this->db->table('settings')->where('setting_key', $key)->countAllResults();
            if ($exists === 0) {
                $this->db->table('settings')->insert([
                    'setting_key'   => $key,
                    'setting_value' => $val,
                    'updated_by'    => null,
                    'created_at'    => $now,
                    'updated_at'    => null,
                ]);
            }
        }
    }
}
