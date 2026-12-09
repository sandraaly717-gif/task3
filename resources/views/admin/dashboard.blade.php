<div>
   <div class="container">
    <h1>Admin Dashboard</h1>

    
    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <div><h3>Total Posts: {{ $stats['total_posts'] }}</h3></div>
        <div><h3>Total Categories: {{ $stats['total_categories'] }}</h3></div>
        <div><h3>Total Users: {{ $stats['total_users'] }}</h3></div>
    </div>

    <h3>Posts per Category</h3>
    <ul>
        @foreach($stats['posts_per_cat'] as $cat)
            <li>{{ $cat->name }}: <strong>{{ $cat->posts_count }}</strong> posts</li>
        @endforeach
    </ul>

    <a href="{{ route('admin.posts.index') }}">Manage Posts</a> |
    <a href="{{ route('admin.categories.index') }}">Manage Categories</a>
</div>


</div>
