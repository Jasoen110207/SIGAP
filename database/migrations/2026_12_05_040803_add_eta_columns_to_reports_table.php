
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->decimal('eta_total_hours', 10, 2)->nullable();
            $table->decimal('eta_remaining_hours', 10, 2)->nullable();
            $table->dateTime('eta_estimated_completion_at')->nullable();
            $table->string('eta_model_version', 30)->nullable();
            $table->string('eta_prediction_status', 30)->nullable();
            $table->dateTime('eta_predicted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn([
                'eta_total_hours',
                'eta_remaining_hours',
                'eta_estimated_completion_at',
                'eta_model_version',
                'eta_prediction_status',
                'eta_predicted_at',
            ]);
        });
    }
};
