<?php

declare(strict_types=1);

/**
 * One table = one migration file, grouped under the feature module (Faz3a style).
 * Run: php database/scaffold/rebuild-migrations.php
 */
$root = dirname(__DIR__, 2);

$toDelete = glob("$root/Modules/**/Database/migrations/*.php", GLOB_BRACE) ?: [];
foreach (glob("$root/Modules/*/Database/migrations/*.php") as $path) {
    $toDelete[] = $path;
}
$toDelete = array_unique($toDelete);

$migrations = [];

$migrations[] = [
    'module' => 'IAM',
    'file' => '2026_12_02_000010_create_users_table.php',
    'up' => <<<'SQL'
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->softDeletes();
            $table->index(['email', 'deleted_at']);
            $table->timestamps();
        });
SQL,
    'down' => "Schema::dropIfExists('users');",
];

$migrations[] = [
    'module' => 'IAM',
    'file' => '2026_12_02_000011_create_password_reset_tokens_table.php',
    'up' => <<<'SQL'
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
SQL,
    'down' => "Schema::dropIfExists('password_reset_tokens');",
];

$migrations[] = [
    'module' => 'IAM',
    'file' => '2026_12_02_000012_create_sessions_table.php',
    'up' => <<<'SQL'
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
SQL,
    'down' => "Schema::dropIfExists('sessions');",
];

foreach (['roles', 'permissions'] as $i => $table) {
    $n = 20 + $i;
    $migrations[] = [
        'module' => 'IAM',
        'file' => sprintf('2026_12_02_0000%d_create_%s_table.php', $n, $table),
        'up' => <<<SQL
        Schema::create('{$table}', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->string('guard_name');
            \$table->timestamps();
            \$table->unique(['name', 'guard_name']);
        });
SQL,
        'down' => "Schema::dropIfExists('{$table}');",
    ];
}

$migrations[] = [
    'module' => 'IAM',
    'file' => '2026_12_02_000022_create_role_has_permissions_table.php',
    'up' => <<<'SQL'
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->unique(['role_id', 'permission_id']);
        });
SQL,
    'down' => "Schema::dropIfExists('role_has_permissions');",
];

$migrations[] = [
    'module' => 'IAM',
    'file' => '2026_12_02_000023_create_model_has_roles_table.php',
    'up' => <<<'SQL'
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->unsignedBigInteger('model_id');
            $table->string('model_type');
            $table->index(['model_id', 'model_type']);
        });
SQL,
    'down' => "Schema::dropIfExists('model_has_roles');",
];

$migrations[] = [
    'module' => 'IAM',
    'file' => '2026_12_02_000024_create_model_has_permissions_table.php',
    'up' => <<<'SQL'
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->unsignedBigInteger('model_id');
            $table->string('model_type');
            $table->index(['model_id', 'model_type']);
        });
SQL,
    'down' => "Schema::dropIfExists('model_has_permissions');",
];

$tableDefs = [
    ['Workspaces', '000030', 'workspaces', <<<'B'
            $table->id();
            $table->foreignId('owner_user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->boolean('is_personal')->default(false);
            $table->json('settings')->nullable();
            $table->softDeletes();
            $table->unique(['slug', 'deleted_at']);
            $table->timestamps();
B],
    ['Workspaces', '000031', 'workspace_members', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 32)->default('member');
            $table->foreignId('invited_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('joined_at')->nullable();
            $table->unique(['workspace_id', 'user_id']);
            $table->timestamps();
B],
    ['Workspaces', '000032', 'workspace_invitations', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->string('email');
            $table->string('token', 64)->unique();
            $table->string('role', 32)->default('member');
            $table->foreignId('invited_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
B],
    ['Plans', '000040', 'plans', <<<'B'
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->unique(['slug', 'deleted_at']);
            $table->timestamps();
B],
    ['Plans', '000041', 'features', <<<'B'
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
B],
    ['Plans', '000042', 'plan_features', <<<'B'
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->foreignId('feature_id')->constrained('features')->cascadeOnDelete();
            $table->boolean('is_enabled')->default(true);
            $table->unique(['plan_id', 'feature_id']);
B],
    ['Plans', '000043', 'plan_limits', <<<'B'
            $table->id();
            $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
            $table->string('limit_key');
            $table->unsignedBigInteger('limit_value')->nullable();
            $table->unique(['plan_id', 'limit_key']);
B],
    ['Templates', '000050', 'template_categories', <<<'B'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
B],
    ['Templates', '000051', 'template_tags', <<<'B'
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
B],
    ['Templates', '000052', 'templates', <<<'B'
            $table->id();
            $table->foreignId('creator_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('status', 32)->default('draft');
            $table->softDeletes();
            $table->unique(['slug', 'deleted_at']);
            $table->timestamps();
B],
    ['Templates', '000053', 'template_category_template', <<<'B'
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('template_category_id')->constrained('template_categories')->cascadeOnDelete();
            $table->unique(['template_id', 'template_category_id'], 'uniq_tmpl_category');
B],
    ['Templates', '000054', 'template_tag_template', <<<'B'
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('template_tag_id')->constrained('template_tags')->cascadeOnDelete();
            $table->unique(['template_id', 'template_tag_id'], 'uniq_tmpl_tag');
B],
    ['Templates', '000055', 'template_versions', <<<'B'
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->string('version', 32);
            $table->unsignedSmallInteger('schema_version')->default(1);
            $table->json('manifest')->nullable();
            $table->json('schema')->nullable();
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unique(['template_id', 'version']);
            $table->timestamps();
B],
    ['Templates', '000056', 'template_assets', <<<'B'
            $table->id();
            $table->foreignId('template_version_id')->constrained('template_versions')->cascadeOnDelete();
            $table->string('path');
            $table->string('disk')->default('local');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
B],
    ['Templates', '000057', 'template_submissions', <<<'B'
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('template_version_id')->constrained('template_versions')->cascadeOnDelete();
            $table->foreignId('submitted_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 32)->default('submitted');
            $table->text('feedback')->nullable();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
B],
    ['Portfolio', '000060', 'portfolios', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('template_version_id')->nullable()->constrained('template_versions')->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->unique(['workspace_id', 'slug', 'deleted_at']);
            $table->index(['workspace_id', 'deleted_at']);
            $table->timestamps();
B],
    ['Portfolio', '000061', 'portfolio_pages', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_home')->default(false);
            $table->softDeletes();
            $table->unique(['portfolio_id', 'slug', 'deleted_at']);
            $table->timestamps();
B],
    ['Portfolio', '000062', 'portfolio_settings', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->json('theme')->nullable();
            $table->json('seo')->nullable();
            $table->boolean('show_branding')->default(true);
            $table->timestamps();
B],
    ['Portfolio', '000063', 'portfolio_publications', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->unsignedBigInteger('deployment_id')->nullable()->index();
            $table->string('status', 32)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
B],
    ['Editor', '000070', 'portfolio_documents', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_page_id')->constrained('portfolio_pages')->cascadeOnDelete();
            $table->unsignedSmallInteger('schema_version')->default(1);
            $table->json('document')->nullable();
            $table->timestamps();
B],
    ['Editor', '000071', 'document_revisions', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_document_id')->constrained('portfolio_documents')->cascadeOnDelete();
            $table->unsignedInteger('revision_number');
            $table->json('document');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unique(['portfolio_document_id', 'revision_number'], 'uniq_doc_rev_no');
            $table->timestamps();
B],
    ['Billing', '000080', 'subscriptions', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->restrictOnDelete();
            $table->string('status', 32)->default('active');
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamps();
B],
    ['Billing', '000081', 'subscription_items', <<<'B'
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->string('item_type');
            $table->unsignedBigInteger('item_id');
            $table->index(['item_type', 'item_id']);
            $table->timestamps();
B],
    ['Billing', '000082', 'subscription_usage', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->string('limit_key');
            $table->unsignedBigInteger('used')->default(0);
            $table->string('period', 16)->nullable();
            $table->unique(['subscription_id', 'limit_key', 'period'], 'uniq_sub_usage_period');
            $table->timestamps();
B],
    ['Billing', '000083', 'invoices', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->string('number')->unique();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('pending');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
B],
    ['Billing', '000084', 'payments', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('pending');
            $table->string('provider', 64)->nullable();
            $table->string('provider_reference')->nullable()->index();
            $table->timestamps();
B],
    ['Billing', '000085', 'payment_transactions', <<<'B'
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->string('type', 32);
            $table->json('payload')->nullable();
            $table->timestamps();
B],
    ['Billing', '000086', 'refunds', <<<'B'
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('pending');
            $table->text('reason')->nullable();
            $table->timestamps();
B],
    ['Billing', '000087', 'webhook_events', <<<'B'
            $table->id();
            $table->string('provider', 64);
            $table->string('event_id')->unique();
            $table->string('event_type');
            $table->json('payload');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
B],
    ['Marketplace', '000090', 'template_listings', <<<'B'
            $table->id();
            $table->foreignId('template_id')->constrained('templates')->cascadeOnDelete();
            $table->foreignId('template_version_id')->nullable()->constrained('template_versions')->nullOnDelete();
            $table->foreignId('creator_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('draft');
            $table->softDeletes();
            $table->timestamps();
B],
    ['Marketplace', '000091', 'template_purchases', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('template_listing_id')->constrained('template_listings')->restrictOnDelete();
            $table->foreignId('purchased_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('completed');
            $table->timestamp('purchased_at');
            $table->timestamps();
B],
    ['Marketplace', '000092', 'template_licenses', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('template_purchase_id')->constrained('template_purchases')->cascadeOnDelete();
            $table->foreignId('template_version_id')->constrained('template_versions')->restrictOnDelete();
            $table->string('license_key')->unique();
            $table->string('status', 32)->default('active');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
B],
    ['Marketplace', '000093', 'template_reviews', <<<'B'
            $table->id();
            $table->foreignId('template_listing_id')->constrained('template_listings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->softDeletes();
            $table->timestamps();
B],
    ['Marketplace', '000094', 'template_ratings', <<<'B'
            $table->id();
            $table->foreignId('template_listing_id')->constrained('template_listings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->unique(['template_listing_id', 'user_id']);
            $table->timestamps();
B],
    ['Creator', '000100', 'creator_profiles', <<<'B'
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('display_name');
            $table->text('bio')->nullable();
            $table->string('status', 32)->default('pending');
            $table->json('payout_details')->nullable();
            $table->timestamps();
B],
    ['Creator', '000101', 'creator_earnings', <<<'B'
            $table->id();
            $table->foreignId('creator_profile_id')->constrained('creator_profiles')->cascadeOnDelete();
            $table->decimal('balance', 12, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->timestamps();
B],
    ['Creator', '000102', 'creator_transactions', <<<'B'
            $table->id();
            $table->foreignId('creator_profile_id')->constrained('creator_profiles')->cascadeOnDelete();
            $table->foreignId('template_purchase_id')->nullable()->constrained('template_purchases')->nullOnDelete();
            $table->string('type', 32);
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('commission_rate', 5, 4)->nullable();
            $table->decimal('commission_amount', 12, 2)->nullable();
            $table->timestamps();
B],
    ['Creator', '000103', 'creator_payouts', <<<'B'
            $table->id();
            $table->foreignId('creator_profile_id')->constrained('creator_profiles')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
B],
    ['Domains', '000110', 'domains', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->string('host')->unique();
            $table->string('type', 16)->default('custom');
            $table->boolean('is_primary')->default(false);
            $table->string('status', 32)->default('pending');
            $table->timestamps();
B],
    ['Domains', '000111', 'domain_verifications', <<<'B'
            $table->id();
            $table->foreignId('domain_id')->constrained('domains')->cascadeOnDelete();
            $table->string('method', 32);
            $table->string('token');
            $table->string('status', 32)->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
B],
    ['Domains', '000112', 'ssl_certificates', <<<'B'
            $table->id();
            $table->foreignId('domain_id')->constrained('domains')->cascadeOnDelete();
            $table->string('provider', 64)->nullable();
            $table->string('status', 32)->default('pending');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
B],
    ['Deployment', '000120', 'deployments', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->unsignedBigInteger('document_revision_id')->nullable()->index();
            $table->foreignId('template_version_id')->nullable()->constrained('template_versions')->nullOnDelete();
            $table->string('hosting_mode', 32)->default('shared_static');
            $table->string('status', 32)->default('pending');
            $table->string('build_id')->nullable()->index();
            $table->boolean('is_active')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->text('error_details')->nullable();
            $table->timestamps();
B],
    ['Deployment', '000121', 'deployment_artifacts', <<<'B'
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->string('disk')->default('local');
            $table->string('path');
            $table->string('checksum', 64)->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
B],
    ['Deployment', '000122', 'deployment_logs', <<<'B'
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->string('level', 16)->default('info');
            $table->text('message');
            $table->json('context')->nullable();
            $table->timestamps();
B],
    ['Deployment', '000123', 'deployment_rollbacks', <<<'B'
            $table->id();
            $table->foreignId('deployment_id')->constrained('deployments')->cascadeOnDelete();
            $table->foreignId('previous_deployment_id')->constrained('deployments')->restrictOnDelete();
            $table->foreignId('performed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
B],
    ['Storage', '000130', 'media_folders', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->string('name');
            $table->timestamps();
B],
    ['Storage', '000131', 'media', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('media_folder_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->foreignId('portfolio_id')->nullable()->constrained('portfolios')->nullOnDelete();
            $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk')->default('local');
            $table->string('path');
            $table->string('filename');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->softDeletes();
            $table->timestamps();
B],
    ['Analytics', '000140', 'analytics_events', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->nullable()->constrained('portfolios')->cascadeOnDelete();
            $table->string('event_name');
            $table->json('properties')->nullable();
            $table->timestamp('occurred_at');
            $table->index(['workspace_id', 'occurred_at']);
            $table->timestamps();
B],
    ['Analytics', '000141', 'page_views', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->string('path')->nullable();
            $table->string('referrer')->nullable();
            $table->timestamp('viewed_at');
            $table->index(['portfolio_id', 'viewed_at']);
            $table->timestamps();
B],
    ['Analytics', '000142', 'analytics_daily_summaries', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->date('summary_date');
            $table->unsignedBigInteger('page_views')->default(0);
            $table->unsignedBigInteger('unique_visitors')->default(0);
            $table->unique(['portfolio_id', 'summary_date']);
            $table->timestamps();
B],
    ['Notifications', '000150', 'notifications', <<<'B'
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
B],
    ['Moderation', '000151', 'reports', <<<'B'
            $table->id();
            $table->foreignId('reporter_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('reportable_type');
            $table->unsignedBigInteger('reportable_id');
            $table->string('reason');
            $table->text('details')->nullable();
            $table->string('status', 32)->default('open');
            $table->index(['reportable_type', 'reportable_id']);
            $table->timestamps();
B],
    ['Moderation', '000152', 'moderation_actions', <<<'B'
            $table->id();
            $table->foreignId('report_id')->nullable()->constrained('reports')->nullOnDelete();
            $table->foreignId('moderator_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 32);
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');
            $table->text('notes')->nullable();
            $table->index(['subject_type', 'subject_id']);
            $table->timestamps();
B],
    ['Support', '000153', 'support_tickets', <<<'B'
            $table->id();
            $table->foreignId('workspace_id')->nullable()->constrained('workspaces')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('subject');
            $table->string('status', 32)->default('open');
            $table->string('priority', 16)->default('normal');
            $table->timestamps();
B],
    ['Support', '000154', 'support_messages', <<<'B'
            $table->id();
            $table->foreignId('support_ticket_id')->constrained('support_tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
B],
    ['Audit', '000155', 'audit_logs', <<<'B'
            $table->id();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->index(['subject_type', 'subject_id']);
            $table->timestamps();
B],
    ['Admin', '000156', 'system_settings', <<<'B'
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
B],
];

foreach ($tableDefs as [$module, $suffix, $table, $body]) {
    $migrations[] = [
        'module' => $module,
        'file' => "2026_12_02_{$suffix}_create_{$table}_table.php",
        'up' => "Schema::create('{$table}', function (Blueprint \$table) {\n{$body}\n        });",
        'down' => "Schema::dropIfExists('{$table}');",
    ];
}

$migrations[] = [
    'module' => 'Portfolio',
    'file' => '2026_12_02_000124_add_deployment_foreign_key_to_portfolio_publications_table.php',
    'up' => <<<'SQL'
        Schema::table('portfolio_publications', function (Blueprint $table) {
            $table->foreign('deployment_id')
                ->references('id')
                ->on('deployments')
                ->nullOnDelete();
        });
SQL,
    'down' => <<<'SQL'
        Schema::table('portfolio_publications', function (Blueprint $table) {
            $table->dropForeign(['deployment_id']);
        });
SQL,
];

$migrations[] = [
    'module' => 'Deployment',
    'file' => '2026_12_02_000125_add_document_revision_foreign_key_to_deployments_table.php',
    'up' => <<<'SQL'
        Schema::table('deployments', function (Blueprint $table) {
            $table->foreign('document_revision_id')
                ->references('id')
                ->on('document_revisions')
                ->nullOnDelete();
        });
SQL,
    'down' => <<<'SQL'
        Schema::table('deployments', function (Blueprint $table) {
            $table->dropForeign(['document_revision_id']);
        });
SQL,
];

$stub = <<<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        %s
    }

    public function down(): void
    {
        %s
    }
};

PHP;

foreach ($toDelete as $path) {
    if (is_file($path)) {
        unlink($path);
    }
}

$written = 0;
foreach ($migrations as $m) {
    $dir = "$root/Modules/{$m['module']}/Database/migrations";
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $content = sprintf($stub, $m['up'], $m['down']);
    file_put_contents("$dir/{$m['file']}", $content);
    $written++;
}

echo 'Deleted '.count($toDelete)." old migrations.\n";
echo "Wrote {$written} single-table migrations (Faz3a style).\n";
