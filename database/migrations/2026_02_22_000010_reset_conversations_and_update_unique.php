<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ResetConversationsAndUpdateUnique extends Migration
{
    public function up()
    {
        DB::table('messages')->delete();
        DB::table('conversations')->delete();

        Schema::table('conversations', function (Blueprint $table) {
            // Ensure FK indexes exist before dropping the composite unique index.
            $table->index('buyer_user_id');
            $table->index('seller_user_id');
            $table->index('order_id');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique('conversations_buyer_user_id_seller_user_id_order_id_unique');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->unique(['buyer_user_id', 'seller_user_id']);
        });
    }

    public function down()
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique(['buyer_user_id', 'seller_user_id']);
            $table->unique(['buyer_user_id', 'seller_user_id', 'order_id']);
        });
    }
}
