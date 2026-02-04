<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Constructor - empty for now
     */
    public function __construct()
    {
        // Leave empty
    }

    /**
     * Check if user is authenticated and is admin
     */
    private function checkAdmin($user)
    {
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        
        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized. Admin access required.'], 403);
        }
        
        return null; // User is admin
    }

    /**
     * Get all posts created by the authenticated admin
     */
    public function adminPosts(Request $request)
    {
        // Manual admin check
        $adminCheck = $this->checkAdmin($request->user());
        if ($adminCheck) {
            return $adminCheck;
        }
        
        $posts = Post::with(['comments.user'])
                    ->where('user_id', $request->user()->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json($posts);
    }

    /**
     * Get all comments for a specific post
     */
    public function postComments(Request $request, $id)
    {
        // Manual admin check
        $adminCheck = $this->checkAdmin($request->user());
        if ($adminCheck) {
            return $adminCheck;
        }
        
        $post = Post::where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->firstOrFail();

        $post->load(['comments.user']);

        return response()->json($post->comments);
    }
    
    /**
     * Get dashboard statistics for admin
     */
    public function dashboardStats(Request $request)
    {
        // Manual admin check
        $adminCheck = $this->checkAdmin($request->user());
        if ($adminCheck) {
            return $adminCheck;
        }
        
        $user = $request->user();
        
        $stats = [
            'total_posts' => Post::where('user_id', $user->id)->count(),
            'total_comments' => $user->posts()->withCount('comments')->get()->sum('comments_count'),
            'recent_posts' => Post::where('user_id', $user->id)
                                ->withCount('comments')
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get()
        ];
        
        return response()->json($stats);
    }
}