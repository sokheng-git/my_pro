<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('books', function (Blueprint $table) {
        $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
        $table->foreignId('author_id')->nullable()->constrained()->onDelete('cascade');
    });
}

public function down(): void {
    Schema::table('books', function (Blueprint $table) {
        $table->dropForeign(['category_id']);
        $table->dropForeign(['author_id']);
        $table->dropColumn(['category_id', 'author_id']);
    });
}

};
