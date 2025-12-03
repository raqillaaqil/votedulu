<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // === FIX POLLS TABLE ===
        if (Schema::hasTable('polls')) {
            // Pastikan kolom status ada dan enum values benar
            if (!Schema::hasColumn('polls', 'status')) {
                Schema::table('polls', function (Blueprint $table) {
                    $table->enum('status', ['active', 'completed', 'draft'])->default('draft')->after('end_date');
                });
            }

            // Update data yang ada
            DB::table('polls')->whereNull('status')->update(['status' => 'draft']);
        }

        // === FIX VOTES TABLE ===
        if (Schema::hasTable('votes')) {
            // Pastikan kolom choice_id ada
            if (!Schema::hasColumn('votes', 'choice_id')) {
                Schema::table('votes', function (Blueprint $table) {
                    $table->foreignId('choice_id')->after('poll_id')->nullable();
                    
                    // Set default value dari poll_choices jika ada
                    $firstChoice = DB::table('poll_choices')->first();
                    if ($firstChoice) {
                        DB::table('votes')->update(['choice_id' => $firstChoice->id]);
                    }
                });
            }

            // Buat choice_id tidak nullable setelah data diisi
            Schema::table('votes', function (Blueprint $table) {
                $table->foreignId('choice_id')->nullable(false)->change();
            });

            // Add foreign key constraint
            Schema::table('votes', function (Blueprint $table) {
                $table->foreign('choice_id')->references('id')->on('poll_choices')->onDelete('cascade');
            });
        }

        // === FIX POLL_CHOICES TABLE ===
        if (Schema::hasTable('poll_choices')) {
            // Tambah kolom vote_count jika belum ada
            if (!Schema::hasColumn('poll_choices', 'vote_count')) {
                Schema::table('poll_choices', function (Blueprint $table) {
                    $table->integer('vote_count')->default(0)->after('image');
                });
            }

            // Update vote_count dari data votes yang ada
            $choices = DB::table('poll_choices')->get();
            foreach ($choices as $choice) {
                $voteCount = DB::table('votes')->where('choice_id', $choice->id)->count();
                DB::table('poll_choices')->where('id', $choice->id)->update(['vote_count' => $voteCount]);
            }
        }
    }

    public function down()
    {
        // Safe rollback - jangan hapus data
    }
};