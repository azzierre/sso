@php
$user = auth()->user();
$info = [
    ['label' => 'Full Name', 'value' => $user->name],
    ['label' => 'Email Address', 'value' => $user->email],
    ['label' => 'User Role', 'value' => ucfirst($user->role)],
    ['label' => 'Account Created', 'value' => $user->created_at->format('F d, Y')],
    ['label' => 'Last Updated', 'value' => $user->updated_at->format('F d, Y H:i')],
];
if($user->oidc_sub) $info[] = ['label' => 'Microsoft Account', 'value' => '<i class="fab fa-microsoft"></i> Connected'];
@endphp

<x-layout>
    <x-slot:title>User Profile - {{ config('app.name') }}</x-slot:title>

    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="profile-info">
                <h2>{{ $user->name }}</h2>
                <p><i class="fas fa-envelope"></i> {{ $user->email }}</p>
                <p style="margin-top: 0.25rem;"><i class="fas fa-shield-alt"></i> {{ ucfirst($user->role) }}</p>
            </div>
        </div>

        <div class="section-title"><i class="fas fa-info-circle"></i> Account Information</div>

        <div class="info-grid">
            @foreach($info as $item)
                <x-info-item :label="$item['label']" :value="$item['value']" />
            @endforeach
        </div>
    </div>

    <div class="profile-card">
        <div class="section-title"><i class="fas fa-cog"></i> Account Settings</div>
        <p style="color: #666; margin-bottom: 1.5rem;">Manage your account settings and preferences.</p>
        <button class="btn-primary"><i class="fas fa-edit"></i> Edit Profile</button>
    </div>
</x-layout>
