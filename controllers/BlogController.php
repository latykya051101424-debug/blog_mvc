<?php
require_once 'vendor/autoload.php';
require_once 'models/Post.php';

class BlogController {
    public function showAllPosts(): void {
        $query = trim($_GET['query'] ?? '');
        $posts = Post::search($query);

        $parsedown = new Parsedown();
        $parsedown->setSafeMode(true);

        include 'views/postsView.php';
    }
}