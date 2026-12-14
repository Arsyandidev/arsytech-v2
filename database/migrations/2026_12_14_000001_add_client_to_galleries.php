<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('slug', 170)->nullable()->unique()->after('name');
        });

        $used = [];

        DB::table('clients')->orderBy('id')->get(['id', 'name'])->each(function ($client) use (&$used) {
            $base = Str::slug($client->name) ?: 'klien';
            $slug = $base;
            $i = 2;

            while (in_array($slug, $used, true)) {
                $slug = $base.'-'.$i++;
            }

            $used[] = $slug;
            DB::table('clients')->where('id', $client->id)->update(['slug' => $slug]);
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_id');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
