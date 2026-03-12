<?php

namespace App\Http\Controllers;

use App\Models\CompanyReview;
use App\Models\CompanyProduct;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PublicProfileController extends Controller
{
    public function show(Request $request, User $user)
    {
        $user->load(['company.category', 'company.subcategory', 'userLevel']);

        $products = collect();
        $reviews = collect();
        $ratingAverage = 0;
        $ratingCount = 0;
        $salesCount = 0;
        if ($user->company) {
            $products = CompanyProduct::query()
                ->where('company_id', $user->company->id)
                ->where('is_active', true)
                ->latest()
                ->take(12)
                ->get();

            $reviewQuery = CompanyReview::query()
                ->with('user:id,name')
                ->where('company_id', $user->company->id)
                ->latest();

            $ratingCount = (clone $reviewQuery)->count();
            $ratingAverage = $ratingCount > 0
                ? round((float) (clone $reviewQuery)->avg('rating'), 1)
                : 0;

            $reviews = $reviewQuery->take(6)->get();

            $salesCount = Order::query()
                ->where('company_id', $user->company->id)
                ->count();
        }

        $followersCount = (int) $user->followers()->count();
        $isFollowing = false;
        if ($request->user()) {
            $isFollowing = $request->user()->isFollowingUser($user->id);
        }

        return view('public.profile', [
            'user' => $user,
            'products' => $products,
            'reviews' => $reviews,
            'ratingAverage' => $ratingAverage,
            'ratingCount' => $ratingCount,
            'salesCount' => $salesCount,
            'followersCount' => $followersCount,
            'isFollowing' => $isFollowing,
            'canViewBloodType' => Gate::allows('view-user-blood', $user),
        ]);
    }

    public function toggleFollow(Request $request, User $user)
    {
        $actor = $request->user();

        if ($actor->id === $user->id) {
            return response()->json([
                'ok' => false,
                'message' => 'Nao e possivel seguir o proprio perfil.',
            ], 422);
        }

        $wasFollowing = $actor->isFollowingUser($user->id);

        if ($wasFollowing) {
            $actor->followingUsers()->detach($user->id);
        } else {
            $actor->followingUsers()->syncWithoutDetaching([$user->id]);
        }

        $followersCount = (int) $user->followers()->count();

        return response()->json([
            'ok' => true,
            'is_following' => !$wasFollowing,
            'followers_count' => $followersCount,
        ]);
    }
}
