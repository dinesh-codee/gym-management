<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Product;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class MemberController extends Controller implements HasMiddleware
{

    public static function middleware():array{
        return [
            new Middleware('permission:view members', only: ['index', 'show']),
            new Middleware('permission:edit members', only: ['edit', 'update']),
            new Middleware('permission:create members', only: ['create', 'store']),
            new Middleware('permission:delete members', only: ['destroy']),
        ];
    }
    public function member () {
        $members = Member::OrderBy('created_at', 'DESC')->paginate(10);
        return view ('members.frontendMember', compact('members'));
    }

     public function home ( ) {
        $memberships = Product::OrderBy('created_at', 'DESC')->paginate(10);
        return view ('welcome', compact('memberships'));
    }

    public function trainer () {
        $trainers = Trainer::OrderBy('created_at', 'DESC')->paginate(10);
        return view ('trainers.frontendTrainer', compact('trainers'));
    }

    public function membership(){
        $memberships = Product::OrderBy('created_at', 'DESC')->paginate(10);
        return view ('welcome', compact('memberships'));
    }

    public function purchaseMembership(){
        $purchases = User::OrderBy('created_at', 'DESC')->paginate(10);
        return view ('auth.register', compact('purchases'));
    }

}
