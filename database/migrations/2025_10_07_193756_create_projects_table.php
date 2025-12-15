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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('slug')->nullable()->comment('ЧПУ-ссылка для страницы');
            $table->string('title')->nullable()->comment('Мета-заголовок для SEO');
            $table->text('description')->nullable()->comment('Мета-описание для SEO');
            $table->text('keywords')->nullable()->comment('Ключевые фразы для SEO');

            $table->string('name')->comment('Название');
            $table->text('description')->nullable()->comment('Описание');
            $table->text('note')->nullable()->comment('Примечание');
            $table->longText('content')->nullable()->comment('Содержмое');
            $table->text('comment')->nullable()->comment('Комментарий');

            $table->string('group')->nullable()->comment('Группа');
            $table->json('tags')->nullable()->comment('Теги');

            $table->json('data')->nullable()->comment('Произвольные данные');

            $table->string('type')->nullable()->comment('Тип');
            $table->string('status')->nullable()->comment('Стадия');
            $table->string('version')->nullable()->comment('Версия');
            $table->string('link')->nullable()->comment('Гитхаб');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
