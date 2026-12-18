<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Node;

class DeepController extends Controller
{
    public function view()
    {
        $pagination = Node::withCompleteTranslation(app()->getLocale())
            ->latest()->orderByDesc('id')->paginate(14);

        abort_if($pagination->currentPage() > $pagination->lastPage(), 404);

        return Controller::autoDiscoverView('home', [
            'posts' => $pagination->getCollection(),
            'pagination' => $pagination,
        ]);
    }
}
