<?php

use App\Support\SpamFilter;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->boolean('is_spam')->default(false)->after('message');
            $table->string('spam_reason', 255)->nullable()->after('is_spam');
            $table->index('is_spam');
        });

        // Sort the messages already received. Flagged ones move to the Spam view; nothing is deleted.
        DB::table('contact_submissions')->orderBy('id')->each(function ($row) {
            $reasons = SpamFilter::reasons((array) $row, $row->id);
            if ($reasons) {
                DB::table('contact_submissions')->where('id', $row->id)->update([
                    'is_spam'     => true,
                    'spam_reason' => mb_substr(implode('; ', $reasons), 0, 255),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropIndex(['is_spam']);
            $table->dropColumn(['is_spam', 'spam_reason']);
        });
    }
};
