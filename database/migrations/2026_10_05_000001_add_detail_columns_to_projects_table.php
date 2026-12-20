<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug', 220)->nullable()->unique()->after('name');
            $table->string('short_description')->nullable()->after('slug');
            $table->string('role', 100)->nullable()->after('description');
            $table->date('project_date')->nullable()->after('status');
            $table->boolean('is_featured')->default(false)->after('project_date');
            $table->string('project_url')->nullable()->after('is_featured');
            $table->string('repository_url')->nullable()->after('project_url');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'short_description',
                'role',
                'project_date',
                'is_featured',
                'project_url',
                'repository_url',
            ]);
        });
    }
};
