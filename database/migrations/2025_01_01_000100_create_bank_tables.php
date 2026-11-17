<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('username')->unique();
            $t->string('email')->unique();
            $t->string('password');
            $t->boolean('is_super')->default(false);
            $t->boolean('status')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->longText('value')->nullable();
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->decimal('amount', 18, 2);
            $t->decimal('charge', 18, 2)->default(0);
            $t->decimal('post_balance', 18, 2);
            $t->string('trx_type', 1); // + or -
            $t->string('trx', 40)->index();
            $t->string('details');
            $t->string('remark', 50)->nullable()->index();
            $t->timestamps();
        });

        Schema::create('deposit_methods', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('min_amount', 18, 2)->default(1);
            $t->decimal('max_amount', 18, 2)->default(100000);
            $t->decimal('fixed_charge', 18, 2)->default(0);
            $t->decimal('percent_charge', 8, 2)->default(0);
            $t->text('instruction')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('deposits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('method_id')->constrained('deposit_methods');
            $t->string('trx', 40)->unique();
            $t->decimal('amount', 18, 2);
            $t->decimal('charge', 18, 2)->default(0);
            $t->tinyInteger('status')->default(0); // 0 initiated 1 approved 2 pending 3 rejected
            $t->string('reference')->nullable();
            $t->text('note')->nullable();
            $t->string('proof')->nullable();
            $t->text('admin_feedback')->nullable();
            $t->timestamps();
        });

        Schema::create('withdraw_methods', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('min_amount', 18, 2)->default(1);
            $t->decimal('max_amount', 18, 2)->default(100000);
            $t->decimal('fixed_charge', 18, 2)->default(0);
            $t->decimal('percent_charge', 8, 2)->default(0);
            $t->string('account_label')->default('Account details');
            $t->text('instruction')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('withdrawals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('method_id')->constrained('withdraw_methods');
            $t->string('trx', 40)->unique();
            $t->decimal('amount', 18, 2);
            $t->decimal('charge', 18, 2)->default(0);
            $t->text('account_details');
            $t->tinyInteger('status')->default(2); // 1 approved 2 pending 3 rejected
            $t->text('admin_feedback')->nullable();
            $t->timestamps();
        });

        Schema::create('fdr_plans', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('interest_rate', 8, 2);
            $t->unsignedInteger('interval_days');
            $t->unsignedInteger('locked_days');
            $t->decimal('min_amount', 18, 2);
            $t->decimal('max_amount', 18, 2);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('fdrs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained('fdr_plans');
            $t->string('fdr_number', 30)->unique();
            $t->decimal('amount', 18, 2);
            $t->decimal('interest_rate', 8, 2);
            $t->unsignedInteger('interval_days');
            $t->unsignedInteger('locked_days');
            $t->date('next_installment_date')->nullable();
            $t->date('locked_until');
            $t->decimal('profit_paid', 18, 2)->default(0);
            $t->tinyInteger('status')->default(1); // 1 running 2 closed
            $t->timestamp('closed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('dps_plans', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('per_installment', 18, 2);
            $t->unsignedInteger('interval_days');
            $t->unsignedInteger('total_installment');
            $t->decimal('interest_rate', 8, 2);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('dps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained('dps_plans');
            $t->string('dps_number', 30)->unique();
            $t->decimal('per_installment', 18, 2);
            $t->unsignedInteger('interval_days');
            $t->unsignedInteger('total_installment');
            $t->decimal('interest_rate', 8, 2);
            $t->unsignedInteger('given_installment')->default(0);
            $t->date('next_installment_date')->nullable();
            $t->tinyInteger('status')->default(1); // 1 running 2 matured 3 closed
            $t->timestamp('closed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('loan_plans', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('min_amount', 18, 2);
            $t->decimal('max_amount', 18, 2);
            $t->decimal('per_installment_percent', 8, 2);
            $t->unsignedInteger('interval_days');
            $t->unsignedInteger('total_installment');
            $t->text('instruction')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('loans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained('loan_plans');
            $t->string('loan_number', 30)->unique();
            $t->decimal('amount', 18, 2);
            $t->decimal('per_installment', 18, 2);
            $t->decimal('percent', 8, 2);
            $t->unsignedInteger('interval_days');
            $t->unsignedInteger('total_installment');
            $t->unsignedInteger('given_installment')->default(0);
            $t->date('next_installment_date')->nullable();
            $t->tinyInteger('status')->default(0); // 0 pending 1 running 2 paid 3 rejected
            $t->text('admin_feedback')->nullable();
            $t->timestamp('approved_at')->nullable();
            $t->timestamps();
        });

        Schema::create('installments', function (Blueprint $t) {
            $t->id();
            $t->morphs('installmentable');
            $t->unsignedInteger('number')->default(1);
            $t->date('due_date');
            $t->decimal('amount', 18, 2);
            $t->decimal('delay_charge', 18, 2)->default(0);
            $t->timestamp('given_at')->nullable();
            $t->timestamps();
        });

        Schema::create('other_banks', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('min_limit', 18, 2)->default(1);
            $t->decimal('max_limit', 18, 2)->default(10000);
            $t->decimal('daily_limit', 18, 2)->default(50000);
            $t->decimal('monthly_limit', 18, 2)->default(200000);
            $t->unsignedInteger('daily_count')->default(10);
            $t->unsignedInteger('monthly_count')->default(50);
            $t->decimal('fixed_charge', 18, 2)->default(0);
            $t->decimal('percent_charge', 8, 2)->default(0);
            $t->string('processing_time')->default('1-2 business days');
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('beneficiaries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type', 10); // own | other
            $t->foreignId('bank_id')->nullable()->constrained('other_banks')->nullOnDelete();
            $t->string('short_name');
            $t->string('account_number', 60);
            $t->string('account_name');
            $t->timestamps();
        });

        Schema::create('transfers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type', 10); // own | other | wire
            $t->unsignedBigInteger('receiver_id')->nullable();
            $t->unsignedBigInteger('bank_id')->nullable();
            $t->string('trx', 40)->unique();
            $t->decimal('amount', 18, 2);
            $t->decimal('charge', 18, 2)->default(0);
            $t->string('recipient_name');
            $t->string('account_number', 60);
            $t->string('bank_name')->nullable();
            $t->json('details')->nullable();
            $t->tinyInteger('status')->default(0); // 0 pending 1 completed 2 rejected
            $t->text('admin_feedback')->nullable();
            $t->timestamps();
        });

        Schema::create('topup_countries', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('calling_code', 8);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('topup_operators', function (Blueprint $t) {
            $t->id();
            $t->foreignId('country_id')->constrained('topup_countries')->cascadeOnDelete();
            $t->string('name');
            $t->string('type', 20)->default('recharge'); // recharge bundle data pin
            $t->decimal('min_amount', 18, 2)->default(1);
            $t->decimal('max_amount', 18, 2)->default(100);
            $t->string('suggested_amounts')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('topups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('operator_id')->constrained('topup_operators');
            $t->string('trx', 40)->unique();
            $t->string('mobile', 40);
            $t->decimal('amount', 18, 2);
            $t->tinyInteger('status')->default(2); // 1 completed 2 pending 3 rejected
            $t->text('admin_feedback')->nullable();
            $t->timestamps();
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('ticket_no', 20)->unique();
            $t->string('subject');
            $t->tinyInteger('priority')->default(2); // 1 low 2 medium 3 high
            $t->tinyInteger('status')->default(0); // 0 open 1 answered 2 customer reply 3 closed
            $t->timestamp('last_reply_at')->nullable();
            $t->timestamps();
        });

        Schema::create('ticket_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $t->text('message');
            $t->json('attachments')->nullable();
            $t->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('subject');
            $t->text('message');
            $t->boolean('is_read')->default(false);
            $t->text('reply')->nullable();
            $t->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->timestamps();
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->integer('sort')->default(0);
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('role')->nullable();
            $t->text('quote');
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('address');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('routing_no')->nullable();
            $t->text('map_url')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->longText('content');
            $t->timestamps();
        });

        Schema::create('user_logins', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('ip', 45)->nullable();
            $t->string('browser')->nullable();
            $t->string('os')->nullable();
            $t->timestamps();
        });

        Schema::create('otps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('purpose', 30);
            $t->string('code');
            $t->timestamp('expires_at');
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['otps','user_logins','pages','branches','testimonials','faqs','subscribers','contact_messages','ticket_messages','tickets','topups','topup_operators','topup_countries','transfers','beneficiaries','other_banks','installments','loans','loan_plans','dps','dps_plans','fdrs','fdr_plans','withdrawals','withdraw_methods','deposits','deposit_methods','transactions','settings','admins'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
