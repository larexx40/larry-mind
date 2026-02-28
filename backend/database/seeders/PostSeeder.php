<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Ramsey\Uuid\Uuid;
use App\Helpers\ImageHelper;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing categories and users
        $categories = Category::all();
        $users = User::all();

        if ($categories->isEmpty() || $users->isEmpty()) {
            return;
        }

        $posts = [
            [
                'title' => 'Getting Started with Laravel 12',
                'slug' => 'getting-started-with-laravel-12',
                'excerpt' => 'Learn the basics of Laravel 12 and how to set up your first application.',
                'content' => 'Laravel 12 brings exciting new features to the table. In this comprehensive guide, we\'ll explore the latest improvements, including enhanced performance, new artisan commands, and improved developer experience. Whether you\'re new to Laravel or upgrading from an older version, this article will help you get up and running quickly.',
                'meta_title' => 'Getting Started with Laravel 12 - Complete Guide',
                'meta_description' => 'Learn Laravel 12 basics, setup, and new features in this comprehensive tutorial for beginners.',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'status' => 'published',
                'is_featured' => true,
                'views' => 1250,
                'category_id' => $categories->get(0)->id,
                'author_id' => $users->get(0)->id,
                'published_at' => now()->subDays(5),
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(5),
            ],
            [
                'title' => 'Advanced React Patterns You Should Know',
                'slug' => 'advanced-react-patterns',
                'excerpt' => 'Discover powerful React patterns that will take your development skills to the next level.',
                'content' => 'React development has evolved significantly over the years. In this article, we explore advanced patterns like Compound Components, Render Props, Higher-Order Components, and the modern Hooks-based approach. These patterns will help you write cleaner, more maintainable React applications.',
                'meta_title' => 'Advanced React Patterns - Professional Development Guide',
                'meta_description' => 'Master advanced React patterns including Hooks, Compound Components, and modern development techniques.',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'status' => 'published',
                'is_featured' => false,
                'views' => 890,
                'category_id' => $categories->get(1)->id,
                'author_id' => $users->get(1)->id,
                'published_at' => now()->subDays(3),
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(3),
            ],
            [
                'title' => 'Building RESTful APIs with Node.js',
                'slug' => 'building-restful-apis-nodejs',
                'excerpt' => 'A comprehensive guide to creating scalable RESTful APIs using Node.js and Express.',
                'content' => 'Node.js has become the go-to choice for building backend services. This tutorial covers everything from setting up your first Express server to implementing authentication, database integration, and deployment strategies. We\'ll also discuss best practices for API design and security.',
                'meta_title' => 'Building RESTful APIs with Node.js - Complete Tutorial',
                'meta_description' => 'Learn to build scalable RESTful APIs with Node.js, Express, and best practices.',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'status' => 'published',
                'is_featured' => true,
                'views' => 2100,
                'category_id' => $categories->get(2)->id,
                'author_id' => $users->get(0)->id,
                'published_at' => now()->subDays(1),
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(1),
            ],
            [
                'title' => 'Machine Learning Fundamentals for Beginners',
                'slug' => 'machine-learning-fundamentals',
                'excerpt' => 'Understanding the core concepts of machine learning and artificial intelligence.',
                'content' => 'Machine learning can seem intimidating, but understanding the fundamentals is key to mastering this field. This article breaks down complex concepts into simple, digestible pieces. We\'ll cover supervised vs unsupervised learning, neural networks, and practical applications you can start building today.',
                'meta_title' => 'Machine Learning Fundamentals - Beginner\'s Guide',
                'meta_description' => 'Learn machine learning basics, concepts, and applications in this beginner-friendly guide.',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'status' => 'draft',
                'is_featured' => false,
                'views' => 0,
                'category_id' => $categories->get(4)->id,
                'author_id' => $users->get(2)->id,
                'published_at' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'title' => 'Docker Best Practices for Production',
                'slug' => 'docker-best-practices-production',
                'excerpt' => 'Essential Docker practices for deploying applications to production environments.',
                'content' => 'Docker has revolutionized how we deploy and manage applications. In this guide, we cover production-ready Docker configurations, security considerations, performance optimization, and monitoring strategies. Learn from real-world examples and avoid common pitfalls.',
                'meta_title' => 'Docker Best Practices for Production - Expert Guide',
                'meta_description' => 'Master Docker deployment, security, and performance optimization for production environments.',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'status' => 'published',
                'is_featured' => false,
                'views' => 1560,
                'category_id' => $categories->get(5)->id,
                'author_id' => $users->get(1)->id,
                'published_at' => now()->subHours(12),
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subHours(12),
            ],
        ];

        foreach ($posts as $post) {
            Post::create(array_merge($post, ['id' => Uuid::uuid4()->toString()]));
        }
    }
}
