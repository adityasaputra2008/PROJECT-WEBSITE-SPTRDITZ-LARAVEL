<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'tier_label')) {
                $table->string('tier_label', 32)->nullable()->after('compare_at_price');
            }

            if (! Schema::hasColumn('products', 'is_new')) {
                $table->boolean('is_new')->default(false)->after('tier_label');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = array_filter(['tier_label', 'is_new'], static fn (string $col): bool => Schema::hasColumn('products', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
