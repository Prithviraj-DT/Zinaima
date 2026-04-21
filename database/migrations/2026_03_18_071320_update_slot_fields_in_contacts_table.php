<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('mode')->nullable();
            $table->date('slotdate')->nullable();
            $table->time('slottime')->nullable();

            $table->dropColumn('slot'); // remove old column
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('slot')->nullable();

            $table->dropColumn(['mode','slotdate','slottime']);
        });
    }
};
