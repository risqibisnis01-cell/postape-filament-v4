<?php

namespace App\Policies;

use App\Models\JournalEntry;
use App\Models\User;

class JournalEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('view_journal_entries');
    }

    public function create(User $user): bool
    {
        return $user->can('create_journal_entries');
    }

    public function update(User $user, JournalEntry $journalEntry): bool
    {
        // Usually better to void/reverse than edit, but allowing edit for now if permitted
        return $user->can('create_journal_entries');
    }

    public function delete(User $user, JournalEntry $journalEntry): bool
    {
        return $user->can('create_journal_entries');
    }
}
