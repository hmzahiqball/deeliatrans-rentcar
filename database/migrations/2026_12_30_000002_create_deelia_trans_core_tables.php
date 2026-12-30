<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_type', 100);
            $table->string('license_plate', 20)->unique();
            $table->string('color', 50);
            $table->unsignedInteger('current_km')->default(0);
            $table->string('status', 30)->default('available')->index();
            $table->jsonb('latest_canvas_json')->nullable();
            $table->string('latest_canvas_image_path', 255)->nullable();
            $table->text('latest_health_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('rental_code', 30)->unique();
            $table->uuid('unique_token')->unique();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();

            $table->string('customer_id_number', 50)->nullable();
            $table->string('customer_name', 120)->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->text('customer_address')->nullable();
            $table->string('customer_instagram', 80)->nullable();

            $table->timestampTz('start_at')->index();
            $table->timestampTz('end_at')->index();
            $table->timestampTz('actual_return_at')->nullable();
            $table->unsignedInteger('duration_days')->default(1);

            $table->bigInteger('base_price')->default(0);
            $table->bigInteger('delivery_fee')->default(0);
            $table->bigInteger('pickup_fee')->default(0);
            $table->bigInteger('extension_fee')->default(0);
            $table->bigInteger('penalty_fee')->default(0);
            $table->bigInteger('total_amount')->default(0);

            $table->string('payment_status', 20)->default('unpaid')->index();
            $table->string('rental_status', 20)->default('draft')->index();

            $table->boolean('terms_accepted')->default(false);
            $table->timestampTz('terms_accepted_at')->nullable();
            $table->string('customer_signature_path', 255)->nullable();
            $table->string('admin_signature_path', 255)->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'rental_status']);
        });

        Schema::create('vehicle_health_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('rental_id')->nullable()->constrained('rentals')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->string('category', 30);
            $table->string('severity', 20)->default('minor');
            $table->string('side', 20)->nullable();
            $table->text('description');
            $table->string('photo_path', 255)->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();

            $table->index(['vehicle_id', 'is_resolved']);
        });

        Schema::create('rental_guarantees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->string('guarantee_type', 20);
            $table->string('other_type_label', 80)->nullable();
            $table->string('owner_name', 120);
            $table->string('file_path', 255);
            $table->boolean('is_sensitive')->default(true);
            $table->string('return_status', 20)->default('held');
            $table->timestamps();

            $table->index('rental_id');
        });

        Schema::create('vehicle_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('inspected_by')->constrained('users')->restrictOnDelete();
            $table->string('inspection_type', 20);
            $table->unsignedInteger('odometer_km')->default(0);
            $table->unsignedTinyInteger('fuel_level')->default(4);
            $table->jsonb('equipment_checklist');
            $table->jsonb('canvas_annotations')->nullable();
            $table->string('canvas_image_path', 255)->nullable();
            $table->text('general_notes')->nullable();
            $table->timestampTz('inspected_at');
            $table->timestamps();

            $table->unique(['rental_id', 'inspection_type']);
        });

        Schema::create('rental_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->string('payment_category', 30);
            $table->string('payment_method', 20);
            $table->bigInteger('amount');
            $table->string('proof_image_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestampTz('paid_at');
            $table->timestamps();

            $table->index('rental_id');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 50)->index();
            $table->string('target_type', 50);
            $table->unsignedBigInteger('target_id');
            $table->string('ip_address', 45)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->index(['target_type', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('rental_payments');
        Schema::dropIfExists('vehicle_inspections');
        Schema::dropIfExists('rental_guarantees');
        Schema::dropIfExists('vehicle_health_logs');
        Schema::dropIfExists('rentals');
        Schema::dropIfExists('vehicles');
    }
};
