<?php

// database/migrations/2025_xx_xx_add_slug_to_conveyors_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('conveyors', function (Blueprint $table) {
            $table->string('slug')->unique()->after('name');
        });

        // Generate slug untuk data lama
        $conveyors = DB::table('conveyors')->get();
        foreach ($conveyors as $item) {
            $slug = Str::slug($item->name);
            DB::table('conveyors')
                ->where('id', $item->id)
                ->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('conveyors', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};

