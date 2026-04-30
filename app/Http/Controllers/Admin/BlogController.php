<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('user')->withCount('comments')->latest()->paginate(20);
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'nullable|string|max:500',
                'content' => 'required|string',
                'featured_image' => 'nullable|image|max:5120',
                'attachments.*' => 'nullable|file|max:10240',
                'status' => 'required|in:draft,published',
                'send_email' => 'boolean'
            ]);

            $data = $request->only(['title', 'excerpt', 'content', 'status']);
            $data['user_id'] = auth()->id();
            $data['slug'] = Str::slug($request->title);

            // Handle featured image
            if ($request->hasFile('featured_image')) {
                $data['featured_image'] = $request->file('featured_image')->store('blog-images', 'public');
            }

            // Handle attachments
            if ($request->hasFile('attachments')) {
                $attachments = [];
                foreach ($request->file('attachments') as $file) {
                    $attachments[] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $file->store('blog-attachments', 'public'),
                        'size' => $file->getSize()
                    ];
                }
                $data['attachments'] = $attachments;
            }

            if ($request->status === 'published') {
                $data['published_at'] = now();
            }

            $post = BlogPost::create($data);

            return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully!');
        } catch (\Exception $e) {
            \Log::error('Blog post creation failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create blog post: ' . $e->getMessage());
        }
    }

    public function edit(BlogPost $post)
    {
        return view('admin.blog.edit', compact('post'));
    }

    public function preview(BlogPost $post)
    {
        // Create a dummy user for preview
        $user = auth()->user();
        return view('admin.blog.preview', compact('post', 'user'));
    }

    public function showSendForm(BlogPost $post)
    {
        if ($post->status !== 'published') {
            return redirect()->route('admin.blog.index')->with('error', 'Only published posts can be sent.');
        }

        // Get user statistics for filtering
        $stats = [
            'total_users' => User::whereNotNull('email_verified_at')->count(),
            'free_users' => User::whereNotNull('email_verified_at')->where('subscription_plan', 'free')->count(),
            'premium_users' => User::whereNotNull('email_verified_at')->whereIn('subscription_plan', ['basic', 'pro', 'premium', 'enterprise'])->count(),
            'new_users' => User::whereNotNull('email_verified_at')->where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return view('admin.blog.send', compact('post', 'stats'));
    }

    public function sendEmail(Request $request, BlogPost $post)
    {
        $request->validate([
            'filter_type' => 'required|in:all,plan,registration_date',
            'plans' => 'required_if:filter_type,plan|array',
            'registration_days' => 'required_if:filter_type,registration_date|integer|min:1',
        ]);

        // Build query based on filters
        $query = User::whereNotNull('email_verified_at');

        switch ($request->filter_type) {
            case 'plan':
                $query->whereIn('subscription_plan', $request->plans);
                break;
            case 'registration_date':
                $query->where('created_at', '>=', now()->subDays($request->registration_days));
                break;
        }

        $users = $query->get();

        if ($users->count() === 0) {
            return back()->with('error', 'No users match the selected criteria.');
        }

        // Send emails
        $sentCount = 0;
        foreach ($users as $user) {
            try {
                Mail::to($user->email)->send(new \App\Mail\BlogPostNotification($post, $user));
                
                // Log the email
                \App\Models\BlogEmailLog::create([
                    'blog_post_id' => $post->id,
                    'user_id' => $user->id,
                    'sent_at' => now(),
                    'status' => 'sent',
                ]);
                
                $sentCount++;
            } catch (\Exception $e) {
                \Log::error('Failed to send blog email to ' . $user->email . ': ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.blog.index')->with('success', "Blog post sent to {$sentCount} users successfully!");
    }

    public function update(Request $request, BlogPost $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:5120',
            'attachments.*' => 'nullable|file|max:10240',
            'status' => 'required|in:draft,published',
            'send_email' => 'boolean'
        ]);

        $data = $request->only(['title', 'excerpt', 'content', 'status']);
        $data['slug'] = Str::slug($request->title);

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                \Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('blog-images', 'public');
        }

        // Handle attachments
        if ($request->hasFile('attachments')) {
            $attachments = $post->attachments ?? [];
            foreach ($request->file('attachments') as $file) {
                $attachments[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $file->store('blog-attachments', 'public'),
                    'size' => $file->getSize()
                ];
            }
            $data['attachments'] = $attachments;
        }

        if ($request->status === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        $post->update($data);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully!');
    }

    public function showReplies(BlogPost $post)
    {
        $comments = $post->comments()->with('user')->latest()->paginate(20);
        return view('admin.blog.replies', compact('post', 'comments'));
    }

    public function destroy(BlogPost $post)
    {
        if ($post->featured_image) {
            \Storage::disk('public')->delete($post->featured_image);
        }

        if ($post->attachments) {
            foreach ($post->attachments as $attachment) {
                \Storage::disk('public')->delete($attachment['path']);
            }
        }

        $post->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted successfully!');
    }

    private function sendToSubscribers(BlogPost $post)
    {
        $users = User::whereNotNull('email_verified_at')->get();
        
        \Log::info('Sending blog post emails', [
            'post_id' => $post->id,
            'post_title' => $post->title,
            'user_count' => $users->count()
        ]);

        if ($users->count() === 0) {
            \Log::warning('No verified users found to send blog emails');
            return;
        }

        foreach ($users as $user) {
            try {
                Mail::to($user->email)->send(new \App\Mail\BlogPostNotification($post, $user));
                \Log::info('Blog email sent successfully to: ' . $user->email);
            } catch (\Exception $e) {
                \Log::error('Failed to send blog email to ' . $user->email . ': ' . $e->getMessage());
            }
        }
        
        \Log::info('Finished sending blog post emails');
    }
}
