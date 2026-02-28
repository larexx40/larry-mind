<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Ramsey\Uuid\Uuid;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing posts and users
        $posts = Post::where('status', 'published')->get();
        $users = User::all();

        if ($posts->isEmpty() || $users->isEmpty()) {
            return;
        }

        // Create parent comment first
        $graceCommentId = Uuid::uuid4()->toString();
        $comments = [
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'content' => 'Great article! This really helped me understand Laravel 12 better. The examples were clear and easy to follow.',
                'status' => 'approved',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'post_id' => $posts->has(0) ? $posts->get(0)->id : $posts->first()->id,
                'parent_id' => null,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Bob Smith',
                'email' => 'bob@example.com',
                'content' => 'I\'ve been using React for years, but this article taught me patterns I didn\'t know about. The section on Hooks was particularly valuable.',
                'status' => 'approved',
                'ip_address' => '192.168.1.101',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
                'post_id' => $posts->has(1) ? $posts->get(1)->id : $posts->first()->id,
                'parent_id' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Carol Davis',
                'email' => 'carol@example.com',
                'content' => 'This is exactly what I was looking for! The Node.js API tutorial is comprehensive and well-structured.',
                'status' => 'approved',
                'ip_address' => '192.168.1.102',
                'user_agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36',
                'post_id' => $posts->has(2) ? $posts->get(2)->id : $posts->first()->id,
                'parent_id' => null,
                'created_at' => now()->subHours(18),
                'updated_at' => now()->subHours(18),
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Eva Martinez',
                'email' => 'eva@example.com',
                'content' => 'As someone new to machine learning, this article was perfect. The explanations were clear and not too technical.',
                'status' => 'approved',
                'ip_address' => '192.168.1.103',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_7_1 like Mac OS X) AppleWebKit/605.1.15',
                'post_id' => $posts->has(3) ? $posts->get(3)->id : $posts->first()->id,
                'parent_id' => null,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Frank Chen',
                'email' => 'frank@example.com',
                'content' => 'The Docker practices mentioned here saved me hours of troubleshooting. Thanks for sharing!',
                'status' => 'approved',
                'ip_address' => '192.168.1.104',
                'user_agent' => 'Mozilla/5.0 (Android 11; Mobile; rv:68.0) Gecko/68.0 Firefox/88.0',
                'post_id' => $posts->has(4) ? $posts->get(4)->id : $posts->first()->id,
                'parent_id' => null,
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
            [
                'id' => $graceCommentId,
                'name' => 'Grace Lee',
                'email' => 'grace@example.com',
                'content' => 'This seems like spam content. Please moderate.',
                'status' => 'pending',
                'ip_address' => '192.168.1.105',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'post_id' => $posts->has(2) ? $posts->get(2)->id : $posts->first()->id,
                'parent_id' => null,
                'created_at' => now()->subHours(12),
                'updated_at' => now()->subHours(12),
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Henry Brown',
                'email' => 'henry@example.com',
                'content' => 'I disagree with the pending status. This is a legitimate question about the tutorial.',
                'status' => 'rejected',
                'ip_address' => '192.168.1.106',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
                'post_id' => $posts->has(2) ? $posts->get(2)->id : $posts->first()->id,
                'parent_id' => $graceCommentId, // Reply to Grace's comment
                'created_at' => now()->subHours(10),
                'updated_at' => now()->subHours(10),
            ],
        ];

        foreach ($comments as $comment) {
            Comment::create($comment);
        }
    }
}
