<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('corporate_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->unsignedSmallInteger('team_size')->nullable();
            $table->string('preferred_package')->nullable(); // starter, standard, premium
            $table->string('preferred_format')->nullable();  // online, on_site, hybrid
            $table->text('message')->nullable();
            $table->string('status')->default('new'); // new, in_discussion, proposal_sent, won, lost
            $table->text('notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamps();

            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corporate_inquiries');
    }
};
