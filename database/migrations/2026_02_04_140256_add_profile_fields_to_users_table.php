<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  

    /**
     * Reverse the migrations.
     */

     public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone')->nullable()->after('last_name');
            $table->string('address')->nullable()->after('phone');
            $table->string('city')->nullable()->after('address');
            $table->string('country')->nullable()->after('city');
            $table->string('avatar')->default('default-avatar.jpg')->after('country');
            $table->enum('role', ['user', 'admin', 'moderator'])->default('user')->after('avatar');
            $table->text('bio')->nullable()->after('role');
            $table->string('interest')->nullable()->after('bio');
            $table->timestamp('last_login_at')->nullable()->after('interest');
            $table->boolean('is_active')->default(true)->after('last_login_at');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name', 'last_name', 'phone', 'address',
                'city', 'country', 'avatar', 'role', 'bio',
                'interest', 'last_login_at', 'is_active'
            ]);
        });
    }
};
