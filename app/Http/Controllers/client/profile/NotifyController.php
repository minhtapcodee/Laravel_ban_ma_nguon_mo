<?php
namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\client\profile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class NotifyController extends Controller
{
    public function view()
    {
        return view('client.profile.notify');
    }

}
