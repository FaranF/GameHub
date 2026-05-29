<?php

namespace App\Models;

use Database\Factories\ReviewVoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class review_vote extends Model
{
    /** @use HasFactory<ReviewVoteFactory> */
    use HasFactory;
}
