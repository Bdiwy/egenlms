<?php

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->after('group_id',function($table){
                $table->string('group_name')->nullable();
            });
        });

        Schema::table('settings', function (Blueprint $table) {

            $settings = Setting::select('id','group_id')->whereNotNull('group_id')->get();
            $con = new Controller;
            foreach ($settings as $setting)
            {
                $group_name = $setting->group_id;
                $groupID = $con->getGroupId($group_name, $setting->phone);
                Setting::find($setting->id)->update([
                    "group_name" => $group_name,
                    'group_id' => $groupID ?? "default"
                ]);
            }

        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            //
        });
    }
};
