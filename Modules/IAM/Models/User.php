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
