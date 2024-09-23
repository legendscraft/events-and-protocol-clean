<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permissions', function (Blueprint $table) {
            // Drop the existing unique index on 'uuid'
            $table->dropUnique('permissions_uuid_unique');

            // Modify the column 'uuid' to be CHAR(36) and unique
            $table->char('uuid', 36)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permissions', function (Blueprint $table) {
            // Reverse the modification
            $table->string('uuid')->change();
            $table->unique('uuid', 'permissions_uuid_unique'); // Add the unique index back
        });
    }
}
