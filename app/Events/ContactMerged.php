<?php

namespace App\Events;

use App\Models\Contact;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ContactMerged
{
    use Dispatchable, SerializesModels;

    public Contact $master;
    public Contact $secondary;
    public array $summary;

    public function __construct(Contact $master, Contact $secondary, array $summary)
    {
        $this->master = $master;
        $this->secondary = $secondary;
        $this->summary = $summary;
    }
}
