@props(['title', 'value', 'change', 'changeType' => 'positive', 'icon', 'iconColor'])

<div class="stat-card">
    <div class="stat-info">
        <h3>{{ $title }}</h3>
        <div class="value">{{ $value }}</div>
        <div class="change {{ $changeType }}">{{ $change }}</div>
    </div>
    <div class="stat-icon {{ $iconColor }}">
        <i class="{{ $icon }}"></i>
    </div>
</div>
