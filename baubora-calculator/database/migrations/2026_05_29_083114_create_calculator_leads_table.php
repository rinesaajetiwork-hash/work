<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calculator_leads', function (Blueprint $table) {
            $table->id();

            $table->string('first_name');

            $table->string('last_name')
                ->nullable();

            $table->string('email');

            $table->string('phone')
                ->nullable();

            $table->string('city')
                ->nullable();

            $table->string('postal_code')
                ->nullable();

            $table->string('property_type')
                ->nullable();

            $table->integer('living_area')
                ->nullable();

            $table->decimal('estimated_min_price', 12, 2)
                ->nullable();

            $table->decimal('estimated_max_price', 12, 2)
                ->nullable();

            $table->string('status')
                ->default('new');

            $table->json('answers_json')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calculator_leads');
    }
};
