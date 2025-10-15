<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->date('booking_date')->index();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->index();
            $table->enum('booking_type', ['full', 'half', 'custom'])->index();
            $table->enum('slot', ['first_half','second_half'])->nullable()->index();
            $table->timestamps();

            $table->index(['booking_date','starts_at','ends_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
}
