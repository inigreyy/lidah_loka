<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateMenusTableAddFields extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['title', 'url', 'icon', 'order']);
            $table->string('name')->after('id');
            $table->text('description')->nullable()->after('name');
            $table->decimal('price', 10, 2)->default(0)->after('description');
            $table->string('image')->nullable()->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'price', 'image']);
            $table->string('title')->after('id');
            $table->string('url')->nullable()->after('title');
            $table->string('icon')->nullable()->after('url');
            $table->integer('order')->default(0)->after('icon');
        });
    }
}
