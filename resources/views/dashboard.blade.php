@php
$stats = [
    ['title' => "Today's Money", 'value' => '$53,000', 'change' => '+55%', 'type' => 'positive', 'icon' => 'fas fa-wallet', 'color' => 'pink'],
    ['title' => "Today's Users", 'value' => '2,300', 'change' => '+3%', 'type' => 'positive', 'icon' => 'fas fa-users', 'color' => 'blue'],
    ['title' => 'New Clients', 'value' => '+3,462', 'change' => '-2%', 'type' => 'negative', 'icon' => 'fas fa-user-plus', 'color' => 'green'],
    ['title' => 'Sales', 'value' => '$103,430', 'change' => '+5%', 'type' => 'positive', 'icon' => 'fas fa-shopping-cart', 'color' => 'orange'],
];
@endphp

<x-layout>
    <x-slot:title>Dashboard - {{ config('app.name') }}</x-slot:title>

    <div class="stats-grid">
        @foreach($stats as $stat)
            <x-stat-card :title="$stat['title']" :value="$stat['value']" :change="$stat['change']" 
                        :changeType="$stat['type']" :icon="$stat['icon']" :iconColor="$stat['color']" />
        @endforeach
    </div>

    <div class="welcome-section">
        <h2>Welcome back, {{ auth()->user()->name }}! 👋</h2>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Role:</strong> {{ auth()->user()->role }}</p>
        <p style="margin-top: 1rem;">You've successfully logged in using Microsoft authentication. Explore the dashboard to manage your account and access various features.</p>
    </div>
</x-layout>
