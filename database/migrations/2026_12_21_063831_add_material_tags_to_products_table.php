<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'image_back')) {
                $table->string('image_back')->nullable()->after('image');
            }

            if (! Schema::hasColumn('products', 'model_3d')) {
                $table->string('model_3d')->nullable()->after('image_back');
            }

            if (! Schema::hasColumn('products', 'material_tags')) {
                $table->json('material_tags')->nullable()->after('model_3d');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'material_tags')) {
                $table->dropColumn('material_tags');
            }
        });
    }
};
