<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
            ->constrained('users')
            ->onDelete('cascade');

            $table->foreignId('course_id')
            ->constrained('courses')
            ->onDelete('cascade');

            $table->string('application_number')->unique();

            $table->date('date_of_birth');
            $table->string('gender');
            $table->string('phone');
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('pincode');

            $table->string('parent_name');
            $table->string('parent_phone');

            $table->decimal('tenth_percentage', 5,2);
            $table->decimal('twelfth_percentage', 5,2);

             $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamp('submitted_at')->nullable();

            $table->text('rejected_reason')->nullable();

            $table->timestamps();
        });
    }

 
    public function down()
    {
        Schema::dropIfExists('admissions');
    }
};
