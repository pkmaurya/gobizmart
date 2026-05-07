<?php
require 'includes/config.php';

$testimonials = [
    [
        'name' => 'Rahul Sharma',
        'role' => 'CEO, TechNova Solutions',
        'content' => 'GoBizMart has helped us reach clients we never thought possible. The visibility is unmatched.',
        'rating' => 5,
        'image' => 'https://i.pravatar.cc/150?u=rahul'
    ],
    [
        'name' => 'Sarah Johnson',
        'role' => 'Owner, Bloom Boutique',
        'content' => 'The interface is so easy to use. My business inquiry rate increased by 40% in just two months.',
        'rating' => 5,
        'image' => 'https://i.pravatar.cc/150?u=sarah'
    ],
    [
        'name' => 'Michael Chen',
        'role' => 'Founder, GreenEarth Exports',
        'content' => 'A must-have platform for any business looking to grow globally. Excellent support team.',
        'rating' => 4,
        'image' => 'https://i.pravatar.cc/150?u=michael'
    ]
];

$stmt = $pdo->prepare("INSERT INTO testimonials (name, role, content, rating, image) VALUES (?, ?, ?, ?, ?)");

foreach ($testimonials as $t) {
    $stmt->execute([$t['name'], $t['role'], $t['content'], $t['rating'], $t['image']]);
}

echo "Sample testimonials added.\n";
?>
