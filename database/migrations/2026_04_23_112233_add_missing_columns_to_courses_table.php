<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'level')) {
                $table->enum('level', ['débutant', 'intermédiaire', 'avancé'])->default('débutant');
            }
            if (!Schema::hasColumn('courses', 'duration')) {
                $table->integer('duration')->nullable();
            }
            if (!Schema::hasColumn('courses', 'published_at')) {
                $table->timestamp('published_at')->nullable();
            }
            if (!Schema::hasColumn('courses', 'author')) {
                $table->string('author')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['level', 'duration', 'published_at', 'author']);
        });
    }
};