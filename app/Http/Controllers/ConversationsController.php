<?php
namespace App\Http\Controllers;

use Illuminate\View\View;

class ConversationsController extends Controller
{
    public function index() : View
    {
        $data = [
            'title' => 'redifined title from controllers',
        ];


        return View('conversations.index', $data);
    }

}
