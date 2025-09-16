<?php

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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                   ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('subscription_plan_id')->constrained('subscription_plans')->onDelete('cascade');
            $table->string('first_name')->nullable();
            $table->string('surname')->nullable();
            $table->string('email')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('subscription_id')->nullable(


            );
            $table->enum('subscription_type', ['premium', 'basic','trial']);
            $table->enum('payment_gateway', ['stripe', 'paypal']);
            $table->enum('status', ['active', 'inactive', 'canceled'])->default('active');
            $table->enum('type', ['monthly', 'yearly'])->default('monthly');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->dateTime('cancel_at')->nullable();
            $table->boolean('is_terms_conditions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
