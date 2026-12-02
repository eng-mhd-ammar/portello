<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);

function writeModel(string $root, string $module, string $class, string $body): void
{
    $path = "$root/Modules/$module/Models/$class.php";
    if (! is_dir(dirname($path))) {
        mkdir(dirname($path), 0755, true);
    }
    file_put_contents($path, $body);
}

/** @return array<string, mixed> */
function spec(): array
{
    $ws = 'Modules\\Core\\Models\\WorkspaceOwnedModel';

    return [
        ['Plans', 'Plan', 'Model', true, [
            'belongsToMany' => [['Feature', 'plan_features', ['is_enabled']]],
            'hasMany' => ['PlanLimit', 'Subscription'],
        ]],
        ['Plans', 'Feature', 'Model', false, [
            'belongsToMany' => [['Plan', 'plan_features', ['is_enabled']]],
        ]],
        ['Plans', 'PlanLimit', 'Model', false, [
            'belongsTo' => [['Plan', 'plan_id']],
        ]],
        ['Templates', 'TemplateCategory', 'Model', false, [
            'belongsToMany' => [['Template', 'template_category_template']],
        ]],
        ['Templates', 'TemplateTag', 'Model', false, [
            'belongsToMany' => [['Template', 'template_tag_template']],
        ]],
        ['Templates', 'Template', 'Model', true, [
            'belongsTo' => [['User', 'creator_user_id', 'IAM']],
            'belongsToMany' => [
                ['TemplateCategory', 'template_category_template'],
                ['TemplateTag', 'template_tag_template'],
            ],
            'hasMany' => [
                'TemplateVersion',
                'TemplateSubmission',
                ['TemplateListing', 'templateListings', null, 'Marketplace'],
            ],
        ]],
        ['Templates', 'TemplateVersion', 'Model', false, [
            'belongsTo' => [['Template', 'template_id']],
            'hasMany' => ['TemplateAsset', 'TemplateSubmission'],
        ]],
        ['Templates', 'TemplateAsset', 'Model', false, [
            'belongsTo' => [['TemplateVersion', 'template_version_id']],
        ]],
        ['Templates', 'TemplateSubmission', 'Model', false, [
            'belongsTo' => [
                ['Template', 'template_id'],
                ['TemplateVersion', 'template_version_id'],
                ['User', 'submitted_by_user_id', 'IAM'],
                ['User', 'reviewed_by_user_id', 'IAM', 'reviewedBy'],
            ],
        ]],
        ['Portfolio', 'Portfolio', $ws, true, [
            'belongsTo' => [
                ['TemplateVersion', 'template_version_id', 'Templates'],
            ],
            'hasMany' => [
                'PortfolioPage',
                'PortfolioSetting',
                'PortfolioPublication',
                ['Domain', 'domains', null, 'Domains'],
                ['Deployment', 'deployments', null, 'Deployment'],
                ['Media', 'media', null, 'Storage'],
            ],
        ]],
        ['Portfolio', 'PortfolioPage', $ws, true, [
            'belongsTo' => [['Portfolio', 'portfolio_id', 'Portfolio']],
            'hasMany' => [['PortfolioDocument', 'portfolioDocuments', null, 'Editor']],
        ]],
        ['Portfolio', 'PortfolioSetting', $ws, false, [
            'belongsTo' => [['Portfolio', 'portfolio_id', 'Portfolio']],
        ]],
        ['Portfolio', 'PortfolioPublication', $ws, false, [
            'belongsTo' => [
                ['Portfolio', 'portfolio_id', 'Portfolio'],
                ['Deployment', 'deployment_id', 'Deployment'],
            ],
        ]],
        ['Editor', 'PortfolioDocument', $ws, false, [
            'belongsTo' => [['PortfolioPage', 'portfolio_page_id', 'Portfolio']],
            'hasMany' => ['DocumentRevision'],
        ]],
        ['Editor', 'DocumentRevision', $ws, false, [
            'belongsTo' => [
                ['PortfolioDocument', 'portfolio_document_id'],
                ['User', 'created_by_user_id', 'IAM', 'createdBy'],
            ],
        ]],
        ['Billing', 'Subscription', $ws, false, [
            'belongsTo' => [['Plan', 'plan_id', 'Plans']],
            'hasMany' => ['SubscriptionItem', 'SubscriptionUsage'],
        ]],
        ['Billing', 'SubscriptionItem', 'Model', false, [
            'belongsTo' => [['Subscription', 'subscription_id']],
        ]],
        ['Billing', 'SubscriptionUsage', $ws, false, [
            'belongsTo' => [['Subscription', 'subscription_id']],
        ]],
        ['Billing', 'Invoice', $ws, false, [
            'hasMany' => ['Payment'],
        ]],
        ['Billing', 'Payment', $ws, false, [
            'belongsTo' => [['Invoice', 'invoice_id']],
            'hasMany' => ['PaymentTransaction', 'Refund'],
        ]],
        ['Billing', 'PaymentTransaction', 'Model', false, [
            'belongsTo' => [['Payment', 'payment_id']],
        ]],
        ['Billing', 'Refund', 'Model', false, [
            'belongsTo' => [['Payment', 'payment_id']],
        ]],
        ['Billing', 'WebhookEvent', 'Model', false, []],
        ['Marketplace', 'TemplateListing', 'Model', true, [
            'belongsTo' => [
                ['Template', 'template_id', 'Templates'],
                ['TemplateVersion', 'template_version_id', 'Templates'],
                ['User', 'creator_user_id', 'IAM', 'creator'],
            ],
            'hasMany' => ['TemplatePurchase', 'TemplateReview', 'TemplateRating'],
        ]],
        ['Marketplace', 'TemplatePurchase', $ws, false, [
            'belongsTo' => [
                ['TemplateListing', 'template_listing_id'],
                ['User', 'purchased_by_user_id', 'IAM', 'purchasedBy'],
            ],
            'hasMany' => [
                ['TemplateLicense', 'templateLicenses'],
                ['CreatorTransaction', 'creatorTransactions', null, 'Creator'],
            ],
        ]],
        ['Marketplace', 'TemplateLicense', $ws, false, [
            'belongsTo' => [
                ['TemplatePurchase', 'template_purchase_id'],
                ['TemplateVersion', 'template_version_id', 'Templates'],
            ],
        ]],
        ['Marketplace', 'TemplateReview', 'Model', true, [
            'belongsTo' => [
                ['TemplateListing', 'template_listing_id'],
                ['User', 'user_id', 'IAM'],
            ],
        ]],
        ['Marketplace', 'TemplateRating', 'Model', false, [
            'belongsTo' => [
                ['TemplateListing', 'template_listing_id'],
                ['User', 'user_id', 'IAM'],
            ],
        ]],
        ['Creator', 'CreatorProfile', 'Model', false, [
            'belongsTo' => [['User', 'user_id', 'IAM']],
            'hasOne' => ['CreatorEarning'],
            'hasMany' => ['CreatorTransaction', 'CreatorPayout'],
        ]],
        ['Creator', 'CreatorEarning', 'Model', false, [
            'belongsTo' => [['CreatorProfile', 'creator_profile_id']],
        ]],
        ['Creator', 'CreatorTransaction', 'Model', false, [
            'belongsTo' => [
                ['CreatorProfile', 'creator_profile_id'],
                ['TemplatePurchase', 'template_purchase_id', 'Marketplace'],
            ],
        ]],
        ['Creator', 'CreatorPayout', 'Model', false, [
            'belongsTo' => [['CreatorProfile', 'creator_profile_id']],
        ]],
        ['Domains', 'Domain', $ws, false, [
            'belongsTo' => [['Portfolio', 'portfolio_id', 'Portfolio']],
            'hasMany' => ['DomainVerification', 'SslCertificate'],
        ]],
        ['Domains', 'DomainVerification', 'Model', false, [
            'belongsTo' => [['Domain', 'domain_id']],
        ]],
        ['Domains', 'SslCertificate', 'Model', false, [
            'belongsTo' => [['Domain', 'domain_id']],
        ]],
        ['Deployment', 'Deployment', $ws, false, [
            'belongsTo' => [
                ['Portfolio', 'portfolio_id', 'Portfolio'],
                ['TemplateVersion', 'template_version_id', 'Templates'],
                ['DocumentRevision', 'document_revision_id', 'Editor'],
            ],
            'hasMany' => ['DeploymentArtifact', 'DeploymentLog', 'DeploymentRollback'],
        ]],
        ['Deployment', 'DeploymentArtifact', 'Model', false, [
            'belongsTo' => [['Deployment', 'deployment_id']],
        ]],
        ['Deployment', 'DeploymentLog', 'Model', false, [
            'belongsTo' => [['Deployment', 'deployment_id']],
        ]],
        ['Deployment', 'DeploymentRollback', 'Model', false, [
            'belongsTo' => [
                ['Deployment', 'deployment_id'],
                ['Deployment', 'previous_deployment_id', null, 'previousDeployment'],
                ['User', 'performed_by_user_id', 'IAM', 'performedBy'],
            ],
        ]],
        ['Storage', 'MediaFolder', $ws, false, [
            'belongsTo' => [['MediaFolder', 'parent_id', null, 'parent']],
            'hasMany' => [['MediaFolder', 'children', 'parent_id'], 'Media'],
        ]],
        ['Storage', 'Media', $ws, true, [
            'belongsTo' => [
                ['MediaFolder', 'media_folder_id'],
                ['Portfolio', 'portfolio_id', 'Portfolio'],
                ['User', 'uploaded_by_user_id', 'IAM', 'uploadedBy'],
            ],
        ]],
        ['Analytics', 'AnalyticsEvent', $ws, false, [
            'belongsTo' => [['Portfolio', 'portfolio_id', 'Portfolio']],
        ]],
        ['Analytics', 'PageView', $ws, false, [
            'belongsTo' => [['Portfolio', 'portfolio_id', 'Portfolio']],
        ]],
        ['Analytics', 'AnalyticsDailySummary', $ws, false, [
            'belongsTo' => [['Portfolio', 'portfolio_id', 'Portfolio']],
        ]],
        ['Moderation', 'Report', 'Model', false, [
            'belongsTo' => [['User', 'reporter_user_id', 'IAM', 'reporter']],
        ]],
        ['Moderation', 'ModerationAction', 'Model', false, [
            'belongsTo' => [
                ['Report', 'report_id'],
                ['User', 'moderator_user_id', 'IAM', 'moderator'],
            ],
        ]],
        ['Support', 'SupportTicket', 'Model', false, [
            'belongsTo' => [
                ['Workspace', 'workspace_id', 'Workspaces'],
                ['User', 'user_id', 'IAM'],
            ],
            'hasMany' => ['SupportMessage'],
        ]],
        ['Support', 'SupportMessage', 'Model', false, [
            'belongsTo' => [
                ['SupportTicket', 'support_ticket_id'],
                ['User', 'user_id', 'IAM'],
            ],
        ]],
        ['Audit', 'AuditLog', 'Model', false, [
            'belongsTo' => [['User', 'actor_user_id', 'IAM', 'actor']],
        ]],
        ['Admin', 'SystemSetting', 'Model', false, []],
    ];
}

function resolveClass(string $module, string $class): string
{
    return "Modules\\{$module}\\Models\\{$class}";
}

function renderModel(string $module, string $class, string $extends, bool $soft, array $relations): string
{
    $uses = [
        'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        'Illuminate\\Database\\Eloquent\\Relations\\BelongsToMany',
        'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
        'Illuminate\\Database\\Eloquent\\Relations\\HasOne',
    ];
    $importSet = [];

    foreach ($relations['belongsTo'] ?? [] as $row) {
        $m = $row[2] ?? $module;
        $importSet[] = resolveClass($m, $row[0]);
    }
    foreach ($relations['belongsToMany'] ?? [] as $row) {
        $importSet[] = resolveClass($module, $row[0]);
    }
    foreach ($relations['hasMany'] ?? [] as $row) {
        if (is_array($row)) {
            $importSet[] = resolveClass($row[3] ?? $module, $row[0]);
        } else {
            $importSet[] = resolveClass($module, $row);
        }
    }
    foreach ($relations['hasOne'] ?? [] as $row) {
        $importSet[] = resolveClass($module, is_string($row) ? $row : $row[0]);
    }

    if ($extends === 'Model') {
        $uses[] = 'Illuminate\\Database\\Eloquent\\Model';
    } else {
        $uses[] = $extends;
    }

    if ($soft) {
        $uses[] = 'Illuminate\\Database\\Eloquent\\SoftDeletes';
    }

    $importSet = array_unique($importSet);
    sort($importSet);
    $imports = implode("\n", array_map(static fn ($c) => "use {$c};", array_merge($uses, $importSet)));

    $methods = [];

    foreach ($relations['belongsTo'] ?? [] as $row) {
        [$related, $fk, $mod, $method] = array_pad($row, 4, null);
        $mod ??= $module;
        $method ??= lcfirst($related);
        $relatedFq = resolveClass($mod, $related);
        $methods[] = <<<PHP
    public function {$method}(): BelongsTo
    {
        return \$this->belongsTo({$related}::class, '{$fk}');
    }
PHP;
    }

    foreach ($relations['belongsToMany'] ?? [] as $row) {
        [$related, $pivot, $pivotCols] = array_pad($row, 3, []);
        $method = lcfirst($related).'s';
        $withPivot = $pivotCols === [] ? '' : "\n            ->withPivot(".implode(', ', array_map(static fn ($c) => "'{$c}'", $pivotCols)).')';
        $methods[] = <<<PHP
    public function {$method}(): BelongsToMany
    {
        return \$this->belongsToMany({$related}::class, '{$pivot}'){$withPivot};
    }
PHP;
    }

    foreach ($relations['hasMany'] ?? [] as $row) {
        if (is_array($row)) {
            [$related, $method, $fk, $mod] = array_pad($row, 4, null);
            $mod ??= $module;
            $method ??= lcfirst($related).'s';
            $fkLine = $fk ? ", '{$fk}'" : '';
            $methods[] = <<<PHP
    public function {$method}(): HasMany
    {
        return \$this->hasMany({$related}::class{$fkLine});
    }
PHP;
        } else {
            $method = lcfirst($row).'s';
            $methods[] = <<<PHP
    public function {$method}(): HasMany
    {
        return \$this->hasMany({$row}::class);
    }
PHP;
        }
    }

    foreach ($relations['hasOne'] ?? [] as $row) {
        $related = is_string($row) ? $row : $row[0];
        $method = lcfirst($related);
        $methods[] = <<<PHP
    public function {$method}(): HasOne
    {
        return \$this->hasOne({$related}::class);
    }
PHP;
    }

    $trait = $soft ? "\n    use SoftDeletes;" : '';
    $methodBody = $methods === [] ? '' : "\n\n".implode("\n\n", $methods)."\n";
    $base = $extends === 'Model' ? 'Model' : (substr(strrchr($extends, '\\') ?: '', 1) ?: 'WorkspaceOwnedModel');

    return <<<PHP
<?php

namespace Modules\\{$module}\\Models;

{$imports}

class {$class} extends {$base}
{{$trait}{$methodBody}}

PHP;
}

foreach (spec() as [$module, $class, $extends, $soft, $relations]) {
    writeModel($root, $module, $class, renderModel($module, $class, $extends, $soft, $relations));
}

echo count(spec())." spec models emitted.\n";
