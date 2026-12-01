<?php

declare(strict_types=1);

namespace BDUHub\SchoolNotes\Providers;

use App\Modules\ExtensionServiceProvider;
use BDUHub\SchoolNotes\Models\SchoolNote;
use BDUHub\SchoolNotes\Policies\SchoolNotePolicy;
use Illuminate\Support\Facades\Gate;

final class SchoolNotesServiceProvider extends ExtensionServiceProvider
{
    public function moduleName(): string
    {
        return 'SchoolNotes';
    }

    protected function bootExtension(): void
    {
        Gate::policy(SchoolNote::class, SchoolNotePolicy::class);
    }
}
