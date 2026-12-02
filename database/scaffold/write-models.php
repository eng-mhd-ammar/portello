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

writeModel($root, 'IAM', 'Role', <<<'PHP'
<?php

namespace Modules\IAM\Models;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
}
PHP);

writeModel($root, 'IAM', 'Permission', <<<'PHP'
<?php

namespace Modules\IAM\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
}
PHP);

writeModel($root, 'IAM', 'User', <<<'PHP'
<?php

namespace Modules\IAM\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Creator\Models\CreatorProfile;
use Modules\Marketplace\Models\TemplatePurchase;
use Modules\Marketplace\Models\TemplateRating;
use Modules\Marketplace\Models\TemplateReview;
use Modules\Support\Models\SupportMessage;
use Modules\Support\Models\SupportTicket;
use Modules\Templates\Models\Template;
use Modules\Templates\Models\TemplateSubmission;
use Modules\Workspaces\Models\Workspace;
use Modules\Workspaces\Models\WorkspaceInvitation;
use Modules\Workspaces\Models\WorkspaceMember;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected string $guard_name = 'web';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    public function ownedWorkspaces(): HasMany
    {
        return $this->hasMany(Workspace::class, 'owner_user_id');
    }

    public function workspaceMembers(): HasMany
    {
        return $this->hasMany(WorkspaceMember::class);
    }

    public function workspaces(): BelongsToMany
    {
        return $this->belongsToMany(Workspace::class, 'workspace_members')
            ->withPivot(['role', 'joined_at'])
            ->withTimestamps();
    }

    public function workspaceInvitationsSent(): HasMany
    {
        return $this->hasMany(WorkspaceInvitation::class, 'invited_by_user_id');
    }

    public function templatesCreated(): HasMany
    {
        return $this->hasMany(Template::class, 'creator_user_id');
    }

    public function templateSubmissions(): HasMany
    {
        return $this->hasMany(TemplateSubmission::class, 'submitted_by_user_id');
    }

    public function templatePurchases(): HasMany
    {
        return $this->hasMany(TemplatePurchase::class, 'purchased_by_user_id');
    }

    public function templateReviews(): HasMany
    {
        return $this->hasMany(TemplateReview::class);
    }

    public function templateRatings(): HasMany
    {
        return $this->hasMany(TemplateRating::class);
    }

    public function creatorProfile(): HasOne
    {
        return $this->hasOne(CreatorProfile::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function supportMessages(): HasMany
    {
        return $this->hasMany(SupportMessage::class);
    }
}

PHP);

$workspaceModels = [
    'Workspaces' => [
        'Workspace' => <<<'PHP'
<?php

namespace Modules\Workspaces\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Analytics\Models\AnalyticsDailySummary;
use Modules\Analytics\Models\AnalyticsEvent;
use Modules\Analytics\Models\PageView;
use Modules\Billing\Models\Invoice;
use Modules\Billing\Models\Payment;
use Modules\Billing\Models\Subscription;
use Modules\Billing\Models\SubscriptionUsage;
use Modules\Domains\Models\Domain;
use Modules\Editor\Models\DocumentRevision;
use Modules\Editor\Models\PortfolioDocument;
use Modules\IAM\Models\User;
use Modules\Marketplace\Models\TemplateLicense;
use Modules\Marketplace\Models\TemplatePurchase;
use Modules\Portfolio\Models\Portfolio;
use Modules\Portfolio\Models\PortfolioPage;
use Modules\Portfolio\Models\PortfolioPublication;
use Modules\Portfolio\Models\PortfolioSetting;
use Modules\Deployment\Models\Deployment;
use Modules\Storage\Models\Media;
use Modules\Storage\Models\MediaFolder;
use Modules\Support\Models\SupportTicket;

class Workspace extends Model
{
    use SoftDeletes;

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(WorkspaceMember::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'workspace_members')
            ->withPivot(['role', 'joined_at'])
            ->withTimestamps();
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(WorkspaceInvitation::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function subscriptionUsages(): HasMany
    {
        return $this->hasMany(SubscriptionUsage::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    public function portfolioPages(): HasMany
    {
        return $this->hasMany(PortfolioPage::class);
    }

    public function portfolioSettings(): HasMany
    {
        return $this->hasMany(PortfolioSetting::class);
    }

    public function portfolioPublications(): HasMany
    {
        return $this->hasMany(PortfolioPublication::class);
    }

    public function portfolioDocuments(): HasMany
    {
        return $this->hasMany(PortfolioDocument::class);
    }

    public function documentRevisions(): HasMany
    {
        return $this->hasMany(DocumentRevision::class);
    }

    public function deployments(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function mediaFolders(): HasMany
    {
        return $this->hasMany(MediaFolder::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function templatePurchases(): HasMany
    {
        return $this->hasMany(TemplatePurchase::class);
    }

    public function templateLicenses(): HasMany
    {
        return $this->hasMany(TemplateLicense::class);
    }

    public function analyticsEvents(): HasMany
    {
        return $this->hasMany(AnalyticsEvent::class);
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class);
    }

    public function analyticsDailySummaries(): HasMany
    {
        return $this->hasMany(AnalyticsDailySummary::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }
}

PHP,
        'WorkspaceMember' => <<<'PHP'
<?php

namespace Modules\Workspaces\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\IAM\Models\User;

class WorkspaceMember extends Model
{
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by_user_id');
    }
}

PHP,
        'WorkspaceInvitation' => <<<'PHP'
<?php

namespace Modules\Workspaces\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\IAM\Models\User;

class WorkspaceInvitation extends Model
{
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by_user_id');
    }
}

PHP,
    ],
];

foreach ($workspaceModels as $module => $classes) {
    foreach ($classes as $class => $body) {
        writeModel($root, $module, $class, $body);
    }
}

$manifest = require __DIR__.'/models-manifest.php';

foreach ($manifest as $entry) {
    writeModel($root, $entry['module'], $entry['class'], $entry['body']);
}

echo "Models written.\n";
