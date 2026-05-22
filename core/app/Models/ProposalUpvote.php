<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalUpvote extends Model
{
    protected $fillable = ['session_proposal_id', 'user_id'];

    public function proposal()
    {
        return $this->belongsTo(SessionProposal::class, 'session_proposal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
