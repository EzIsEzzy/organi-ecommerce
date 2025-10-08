<?php

namespace App\View\Components\contact_us;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContactMessage extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.user-site.contact-us.contact-message');
    }
}
